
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
| Overall Attendance
|--------------------------------------------------------------------------
*/

$overallSql = "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Present') AS present,
        SUM(status = 'Absent') AS absent
    FROM attendance
    WHERE student_id = ?
";

$stmt = mysqli_prepare($conn, $overallSql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentId
);

mysqli_stmt_execute($stmt);

$overallResult = mysqli_stmt_get_result($stmt);

$overall = mysqli_fetch_assoc($overallResult);

mysqli_stmt_close($stmt);

$totalAttendance = (int)($overall["total"] ?? 0);
$totalPresent = (int)($overall["present"] ?? 0);
$totalAbsent = (int)($overall["absent"] ?? 0);

$overallPercentage = 0;

if ($totalAttendance > 0) {

    $overallPercentage =
        round(
            ($totalPresent / $totalAttendance) * 100,
            2
        );
}


/*
|--------------------------------------------------------------------------
| Subject Wise Attendance
|--------------------------------------------------------------------------
*/

$subjectSql = "
    SELECT
        subjects.id,
        subjects.subject_name,
        subjects.subject_code,

        COUNT(attendance.id) AS total_classes,

        SUM(
            attendance.status = 'Present'
        ) AS present_classes,

        SUM(
            attendance.status = 'Absent'
        ) AS absent_classes

    FROM subjects

    INNER JOIN student_subjects
        ON student_subjects.subject_id = subjects.id

    LEFT JOIN attendance
        ON attendance.subject_id = subjects.id
        AND attendance.student_id = ?

    WHERE student_subjects.student_id = ?

    GROUP BY
        subjects.id,
        subjects.subject_name,
        subjects.subject_code

    ORDER BY subjects.subject_name ASC
";

$stmt = mysqli_prepare($conn, $subjectSql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $studentId,
    $studentId
);

mysqli_stmt_execute($stmt);

$subjectResult = mysqli_stmt_get_result($stmt);


/*
|--------------------------------------------------------------------------
| Recent Attendance
|--------------------------------------------------------------------------
*/

$recentSql = "
    SELECT
        attendance.attendance_date,
        attendance.status,
        subjects.subject_name,
        subjects.subject_code,
        lectures.division,
        lectures.start_time,
        lectures.end_time

    FROM attendance

    LEFT JOIN subjects
        ON attendance.subject_id = subjects.id

    LEFT JOIN lectures
        ON attendance.lecture_id = lectures.id

    WHERE attendance.student_id = ?

    ORDER BY
        attendance.attendance_date DESC,
        attendance.id DESC

    LIMIT 10
";

$stmtRecent = mysqli_prepare(
    $conn,
    $recentSql
);

mysqli_stmt_bind_param(
    $stmtRecent,
    "i",
    $studentId
);

mysqli_stmt_execute($stmtRecent);

$recentResult = mysqli_stmt_get_result(
    $stmtRecent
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

    <title>Attendance - Student Portal</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../assets/css/student.css"
    >
<link rel="stylesheet" href="../assets/css/student.css">
    <style>

        .attendance-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .attendance-stat {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            height: 100%;
        }

        .attendance-stat h6 {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .attendance-stat h2 {
            color: #1e293b;
            margin: 0;
            font-size: 28px;
        }

        .attendance-stat p {
            color: #94a3b8;
            margin: 5px 0 0;
            font-size: 12px;
        }

        .percentage-circle {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-weight: 700;
            font-size: 16px;
            margin: 0 auto 12px;
        }

        .subject-attendance {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            height: 100%;
        }

        .subject-attendance h5 {
            color: #1e293b;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .subject-code {
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
        }

        .attendance-progress {
            height: 8px;
            border-radius: 10px;
            background: #e2e8f0;
            overflow: hidden;
            margin: 12px 0;
        }

        .attendance-progress-bar {
            height: 100%;
            background: #2563eb;
            border-radius: 10px;
        }

        .attendance-numbers {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #64748b;
        }

        .empty-attendance {
            text-align: center;
            padding: 45px 20px;
            color: #64748b;
        }

        .empty-attendance-icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .table th {
            white-space: nowrap;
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

        <a
            href="attendance.php"
            class="active"
        >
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
                    Attendance
                </h3>

                <p>
                    <?= htmlspecialchars($studentName) ?>
                    -
                    <?= htmlspecialchars($student["enrollment_no"]) ?>
                </p>

            </div>

            <div class="student-user">
                📋 Attendance
            </div>

        </div>


        <!-- OVERALL STATISTICS -->

        <div class="row g-3">


            <div class="col-lg-3 col-md-6">

                <div class="attendance-stat text-center">

                    <div class="percentage-circle">

                        <?= $overallPercentage ?>%

                    </div>

                    <h6>
                        Overall Attendance
                    </h6>

                    <p>
                        Total attendance percentage
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="attendance-stat">

                    <h6>
                        Total Classes
                    </h6>

                    <h2>
                        <?= $totalAttendance ?>
                    </h2>

                    <p>
                        Classes recorded
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="attendance-stat">

                    <h6>
                        Present
                    </h6>

                    <h2>
                        <?= $totalPresent ?>
                    </h2>

                    <p>
                        Classes attended
                    </p>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="attendance-stat">

                    <h6>
                        Absent
                    </h6>

                    <h2>
                        <?= $totalAbsent ?>
                    </h2>

                    <p>
                        Classes missed
                    </p>

                </div>

            </div>

        </div>


        <!-- SUBJECT WISE ATTENDANCE -->

        <div class="attendance-card mt-4">

            <div class="card-title">

                <div>

                    <h5>
                        Subject-wise Attendance
                    </h5>

                    <small class="text-muted">
                        Attendance for each subject
                    </small>

                </div>

            </div>


            <?php if (mysqli_num_rows($subjectResult) > 0): ?>

                <div class="row g-3">

                    <?php while ($subject = mysqli_fetch_assoc($subjectResult)): ?>

                        <?php

                        $totalClasses =
                            (int)$subject["total_classes"];

                        $presentClasses =
                            (int)$subject["present_classes"];

                        $absentClasses =
                            (int)$subject["absent_classes"];

                        $percentage = 0;

                        if ($totalClasses > 0) {

                            $percentage =
                                round(
                                    ($presentClasses / $totalClasses) * 100,
                                    2
                                );
                        }

                        ?>

                        <div class="col-xl-4 col-md-6">

                            <div class="subject-attendance">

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


                                <div class="d-flex justify-content-between mt-3">

                                    <strong>
                                        <?= $percentage ?>%
                                    </strong>

                                    <span class="text-muted small">
                                        Attendance
                                    </span>

                                </div>


                                <div class="attendance-progress">

                                    <div
                                        class="attendance-progress-bar"
                                        style="width: <?= min($percentage, 100) ?>%;"
                                    ></div>

                                </div>


                                <div class="attendance-numbers">

                                    <span>
                                        Present:
                                        <?= $presentClasses ?>
                                    </span>

                                    <span>
                                        Absent:
                                        <?= $absentClasses ?>
                                    </span>

                                    <span>
                                        Total:
                                        <?= $totalClasses ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

            <?php else: ?>

                <div class="empty-attendance">

                    <div class="empty-attendance-icon">
                        📋
                    </div>

                    <h5>
                        No Attendance Records
                    </h5>

                    <p>
                        Your attendance records will appear here.
                    </p>

                </div>

            <?php endif; ?>

        </div>


        <!-- RECENT ATTENDANCE -->

        <div class="attendance-card mt-4">

            <div class="card-title">

                <div>

                    <h5>
                        Recent Attendance
                    </h5>

                    <small class="text-muted">
                        Latest attendance records
                    </small>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Subject
                            </th>

                            <th>
                                Date
                            </th>

                            <th>
                                Division
                            </th>

                            <th>
                                Time
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $count = 1;

                    if (mysqli_num_rows($recentResult) > 0):

                    ?>

                        <?php while ($row = mysqli_fetch_assoc($recentResult)): ?>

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

                                    <br>

                                    <small class="text-muted">
                                        <?= htmlspecialchars(
                                            $row["subject_code"]
                                        ) ?>
                                    </small>

                                </td>

                                <td>

                                    <?= date(
                                        "d-m-Y",
                                        strtotime(
                                            $row["attendance_date"]
                                        )
                                    ) ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["division"] ?? "-"
                                    ) ?>
                                </td>

                                <td>

                                    <?php if (
                                        !empty($row["start_time"]) &&
                                        !empty($row["end_time"])
                                    ): ?>

                                        <?= date(
                                            "h:i A",
                                            strtotime($row["start_time"])
                                        ) ?>

                                        -

                                        <?= date(
                                            "h:i A",
                                            strtotime($row["end_time"])
                                        ) ?>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if (
                                        $row["status"] === "Present"
                                    ): ?>

                                        <span class="badge bg-success">
                                            Present
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Absent
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="6"
                                class="text-center text-muted py-4"
                            >
                                No attendance records found.
                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


    </div>

</div>

</body>

</html>

