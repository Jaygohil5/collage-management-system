
<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is unavailable.");
}

$studentUserId = $_SESSION["student_id"];


/* Get Student ID */

$studentSql = "
    SELECT id
    FROM students
    WHERE user_id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $studentSql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentUserId
);

mysqli_stmt_execute($stmt);

$studentResult = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($studentResult);

mysqli_stmt_close($stmt);

if (!$student) {
    die("Student record not found.");
}

$studentId = $student["id"];


/* Get Student Subjects */

$sql = "
    SELECT
        subjects.id,
        subjects.subject_name,
        subjects.subject_code,
        subjects.semester,
        courses.course_name,
        teachers.teacher_name
    FROM student_subjects
    INNER JOIN subjects
        ON student_subjects.subject_id = subjects.id
    LEFT JOIN courses
        ON subjects.course_id = courses.id
    LEFT JOIN teachers
        ON subjects.teacher_id = teachers.id
    WHERE student_subjects.student_id = ?
    ORDER BY subjects.subject_name ASC
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentId
);

mysqli_stmt_execute($stmt);

$subjectsResult = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Subjects - Student Portal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
<link rel="stylesheet" href="../assets/css/student.css">
    <link
        rel="stylesheet"
        href="../assets/css/student.css"
    >

    <style>

        .subjects-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .subject-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            height: 100%;
            transition: 0.2s;
        }

        .subject-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .subject-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: #dbeafe;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .subject-box h5 {
            color: #1e293b;
            margin-bottom: 7px;
            font-size: 17px;
        }

        .subject-code {
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .subject-detail {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #e2e8f0;
            padding-top: 9px;
            margin-top: 9px;
        }

        .subject-detail span {
            color: #64748b;
            font-size: 12px;
        }

        .subject-detail strong {
            color: #334155;
            font-size: 12px;
            text-align: right;
        }

        .empty-subjects {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
        }

        .empty-subjects .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

    </style>

</head>

<body>

<div class="student-layout">


    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="sidebar-header">

            <h4>
                Student Portal
            </h4>

        </div>

        <a href="dashboard.php">
            🏠 Dashboard
        </a>

        <a href="profile.php">
            👤 My Profile
        </a>

        <a
            href="subjects.php"
            class="active"
        >
            📚 My Subjects
        </a>

        <a href="attendance.php">
            📋 Attendance
        </a>

        <a href="results.php">
            📊 Results
        </a>

        <a href="notices.php">
            📢 Notices
        </a>

        <a href="logout.php">
            🚪 Logout
        </a>

    </div>


    <!-- MAIN CONTENT -->

    <div class="main-content">


        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h3>
                    My Subjects
                </h3>

                <p>
                    Subjects assigned to you
                </p>

            </div>

            <div class="student-user">

                🎓 Student Portal

            </div>

        </div>


        <!-- SUBJECTS -->

        <div class="subjects-card">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h5 class="mb-1">
                        Assigned Subjects
                    </h5>

                    <small class="text-muted">
                        Your current subjects
                    </small>

                </div>

                <span class="badge bg-primary">

                    <?= mysqli_num_rows($subjectsResult) ?>
                    Subjects

                </span>

            </div>


            <?php if (mysqli_num_rows($subjectsResult) > 0): ?>

                <div class="row g-3">

                    <?php while ($subject = mysqli_fetch_assoc($subjectsResult)): ?>

                        <div class="col-xl-4 col-md-6">

                            <div class="subject-box">

                                <div class="subject-icon">
                                    📚
                                </div>


                                <h5>
                                    <?= htmlspecialchars(
                                        $subject["subject_name"]
                                    ) ?>
                                </h5>


                                <div class="subject-code">

                                    <?= htmlspecialchars(
                                        $subject["subject_code"]
                                    ) ?>

                                </div>


                                <div class="subject-detail">

                                    <span>
                                        Course
                                    </span>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $subject["course_name"] ?? "-"
                                        ) ?>
                                    </strong>

                                </div>


                                <div class="subject-detail">

                                    <span>
                                        Semester
                                    </span>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $subject["semester"] ?? "-"
                                        ) ?>
                                    </strong>

                                </div>


                                <div class="subject-detail">

                                    <span>
                                        Teacher
                                    </span>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $subject["teacher_name"] ?? "Not Assigned"
                                        ) ?>
                                    </strong>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

            <?php else: ?>

                <div class="empty-subjects">

                    <div class="empty-icon">
                        📚
                    </div>

                    <h5>
                        No Subjects Assigned
                    </h5>

                    <p>
                        Subjects assigned to you will appear here.
                    </p>

                </div>

            <?php endif; ?>

        </div>


    </div>

</div>

</body>

</html>
