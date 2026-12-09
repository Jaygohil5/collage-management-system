```php
<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is not configured.");
}

$studentUserId = $_SESSION["student_id"];


/* Get Student */

$studentSql = "
    SELECT
        id,
        enrollment_no,
        first_name,
        last_name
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

$studentName =
    $student["first_name"] . " " . $student["last_name"];


/*
|--------------------------------------------------------------------------
| Results
|--------------------------------------------------------------------------
*/

$resultSql = "
    SELECT
        results.id,
        results.marks,
        results.grade,

        subjects.subject_name,
        subjects.subject_code,

        exams.exam_name,
        exams.semester,
        exams.exam_date

    FROM results

    INNER JOIN subjects
        ON results.subject_id = subjects.id

    INNER JOIN exams
        ON results.exam_id = exams.id

    WHERE results.student_id = ?

    ORDER BY
        exams.exam_date DESC,
        subjects.subject_name ASC
";

$stmt = mysqli_prepare($conn, $resultSql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentId
);

mysqli_stmt_execute($stmt);

$results = mysqli_stmt_get_result($stmt);


/*
|--------------------------------------------------------------------------
| Result Summary
|--------------------------------------------------------------------------
*/

$summarySql = "
    SELECT
        COUNT(*) AS total_subjects,
        COALESCE(SUM(marks), 0) AS total_marks,
        COALESCE(AVG(marks), 0) AS average_marks
    FROM results
    WHERE student_id = ?
";

$stmtSummary = mysqli_prepare(
    $conn,
    $summarySql
);

mysqli_stmt_bind_param(
    $stmtSummary,
    "i",
    $studentId
);

mysqli_stmt_execute($stmtSummary);

$summaryResult = mysqli_stmt_get_result(
    $stmtSummary
);

$summary = mysqli_fetch_assoc(
    $summaryResult
);

$totalSubjects =
    (int)$summary["total_subjects"];

$totalMarks =
    (float)$summary["total_marks"];

$averageMarks =
    round(
        (float)$summary["average_marks"],
        2
);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Results - Student Portal</title>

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

        .result-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .result-stat {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .result-stat h6 {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .result-stat h2 {
            color: #1e293b;
            margin: 0;
            font-size: 28px;
        }

        .result-stat p {
            color: #94a3b8;
            margin: 5px 0 0;
            font-size: 12px;
        }

        .result-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .grade-badge {
            min-width: 45px;
            display: inline-block;
            text-align: center;
        }

        .empty-results {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
        }

        .empty-results-icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .result-table th {
            white-space: nowrap;
            font-size: 13px;
        }

        .result-table td {
            font-size: 13px;
            vertical-align: middle;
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

        <a href="subjects.php">
            📚 My Subjects
        </a>

        <a href="attendance.php">
            📋 Attendance
        </a>

        <a
            href="results.php"
            class="active"
        >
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
                    My Results
                </h3>

                <p>
                    <?= htmlspecialchars($studentName) ?>
                    -
                    <?= htmlspecialchars($student["enrollment_no"]) ?>
                </p>

            </div>

            <div class="student-user">
                📊 Results
            </div>

        </div>


        <!-- SUMMARY -->

        <div class="row g-3">


            <div class="col-lg-4 col-md-6">

                <div class="result-stat">

                    <div class="result-icon">
                        📚
                    </div>

                    <h6>
                        Total Subjects
                    </h6>

                    <h2>
                        <?= $totalSubjects ?>
                    </h2>

                    <p>
                        Subjects with results
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="result-stat">

                    <div class="result-icon">
                        📝
                    </div>

                    <h6>
                        Total Marks
                    </h6>

                    <h2>
                        <?= $totalMarks ?>
                    </h2>

                    <p>
                        Combined marks
                    </p>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="result-stat">

                    <div class="result-icon">
                        📈
                    </div>

                    <h6>
                        Average Marks
                    </h6>

                    <h2>
                        <?= $averageMarks ?>
                    </h2>

                    <p>
                        Average marks per subject
                    </p>

                </div>

            </div>

        </div>


        <!-- RESULTS TABLE -->

        <div class="result-card mt-4">

            <div class="card-title">

                <div>

                    <h5>
                        Examination Results
                    </h5>

                    <small class="text-muted">
                        Your marks and grades
                    </small>

                </div>

            </div>


            <?php if (mysqli_num_rows($results) > 0): ?>

                <div class="table-responsive">

                    <table class="table table-hover result-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Subject
                                </th>

                                <th>
                                    Code
                                </th>

                                <th>
                                    Exam
                                </th>

                                <th>
                                    Semester
                                </th>

                                <th>
                                    Exam Date
                                </th>

                                <th>
                                    Marks
                                </th>

                                <th>
                                    Grade
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $count = 1;

                        while ($row = mysqli_fetch_assoc($results)):

                        ?>

                            <tr>

                                <td>
                                    <?= $count++ ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $row["subject_name"]
                                        ) ?>
                                    </strong>

                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["subject_code"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["exam_name"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["semester"] ?? "-"
                                    ) ?>
                                </td>

                                <td>

                                    <?php if (
                                        !empty($row["exam_date"])
                                    ): ?>

                                        <?= date(
                                            "d-m-Y",
                                            strtotime(
                                                $row["exam_date"]
                                            )
                                        ) ?>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $row["marks"]
                                        ) ?>
                                    </strong>

                                    / 100

                                </td>

                                <td>

                                    <span
                                        class="badge bg-success grade-badge"
                                    >
                                        <?= htmlspecialchars(
                                            $row["grade"]
                                        ) ?>
                                    </span>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-results">

                    <div class="empty-results-icon">
                        📊
                    </div>

                    <h5>
                        No Results Available
                    </h5>

                    <p>
                        Your examination results will appear here.
                    </p>

                </div>

            <?php endif; ?>

        </div>


    </div>

</div>

</body>

</html>
