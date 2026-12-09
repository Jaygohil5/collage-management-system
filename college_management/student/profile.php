
<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$studentUserId = $_SESSION["student_id"];

$sql = "
    SELECT
        students.id,
        students.enrollment_no,
        students.first_name,
        students.last_name,
        students.gender,
        students.dob,
        students.email,
        students.phone,
        students.address,
        students.semester,
        students.division,
        students.admission_date,
        students.profile_image,
        students.status,
        courses.course_name,
        courses.course_code
    FROM students
    LEFT JOIN courses
        ON students.course_id = courses.id
    WHERE students.user_id = ?
    LIMIT 1
";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is not available.");
}

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentUserId
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$student) {
    die("Student record not found.");
}

$studentName =
    $student["first_name"] . " " . $student["last_name"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Profile - Student Portal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../assets/css/student.css"
    >

    <style>

        .profile-page-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .profile-heading {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .large-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #dbeafe;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 36px;
        }

        .profile-heading h4 {
            margin-bottom: 5px;
            color: #1e293b;
        }

        .profile-heading p {
            margin: 0;
            color: #64748b;
        }

        .profile-detail {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            height: 100%;
        }

        .profile-detail span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .profile-detail strong {
            color: #1e293b;
            font-size: 14px;
            word-break: break-word;
        }

        .section-title {
            color: #1e293b;
            font-size: 18px;
            font-weight: 600;
            margin: 25px 0 15px;
        }

    </style>

</head>
<link rel="stylesheet" href="../assets/css/student.css">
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

        <a
            href="profile.php"
            class="active"
        >
            👤 My Profile
        </a>

        <a href="subjects.php">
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
                    My Profile
                </h3>

                <p>
                    View your personal and academic information
                </p>

            </div>

            <div class="student-user">

                🎓
                <?= htmlspecialchars($student["enrollment_no"]) ?>

            </div>

        </div>


        <!-- PROFILE CARD -->

        <div class="profile-page-card">


            <!-- PROFILE HEADING -->

            <div class="profile-heading">

                <div class="large-avatar">
                    👤
                </div>

                <div>

                    <h4>
                        <?= htmlspecialchars($studentName) ?>
                    </h4>

                    <p>
                        <?= htmlspecialchars($student["enrollment_no"]) ?>
                    </p>

                </div>

            </div>


            <!-- PERSONAL INFORMATION -->

            <h5 class="section-title">
                Personal Information
            </h5>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            First Name
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["first_name"]) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Last Name
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["last_name"]) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Gender
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["gender"] ?? "-") ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Date of Birth
                        </span>

                        <strong>
                            <?= !empty($student["dob"])
                                ? date("d-m-Y", strtotime($student["dob"]))
                                : "-"
                            ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Email
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["email"] ?? "-") ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Phone
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["phone"] ?? "-") ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-12">

                    <div class="profile-detail">

                        <span>
                            Address
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["address"] ?? "-") ?>
                        </strong>

                    </div>

                </div>

            </div>


            <!-- ACADEMIC INFORMATION -->

            <h5 class="section-title">
                Academic Information
            </h5>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Enrollment Number
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["enrollment_no"]) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Course
                        </span>

                        <strong>
                            <?= htmlspecialchars(
                                $student["course_name"] ?? "Not Assigned"
                            ) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Course Code
                        </span>

                        <strong>
                            <?= htmlspecialchars(
                                $student["course_code"] ?? "-"
                            ) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Semester
                        </span>

                        <strong>
                            <?= htmlspecialchars(
                                $student["semester"] ?? "-"
                            ) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Division
                        </span>

                        <strong>
                            <?= htmlspecialchars(
                                $student["division"] ?? "-"
                            ) ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Admission Date
                        </span>

                        <strong>

                            <?= !empty($student["admission_date"])
                                ? date(
                                    "d-m-Y",
                                    strtotime(
                                        $student["admission_date"]
                                    )
                                )
                                : "-"
                            ?>

                        </strong>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="profile-detail">

                        <span>
                            Account Status
                        </span>

                        <strong>

                            <?php if ($student["status"] === "Active"): ?>

                                <span class="badge bg-success">
                                    Active
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Inactive
                                </span>

                            <?php endif; ?>

                        </strong>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>

</body>

</html>
