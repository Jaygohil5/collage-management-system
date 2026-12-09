
<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$studentUserId = $_SESSION["student_id"];

/*
|--------------------------------------------------------------------------
| Student Information
|--------------------------------------------------------------------------
*/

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

if (!isset($conn) || !$conn instanceof mysqli) {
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

$studentId = $student["id"];

$studentName =
    $student["first_name"] . " " . $student["last_name"];


/*
|--------------------------------------------------------------------------
| Attendance
|--------------------------------------------------------------------------
*/

$attendanceSql = "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Present') AS present,
        SUM(status = 'Absent') AS absent
    FROM attendance
    WHERE student_id = ?
";

$stmt = mysqli_prepare($conn, $attendanceSql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentId
);

mysqli_stmt_execute($stmt);

$attendanceResult = mysqli_stmt_get_result($stmt);

$attendance = mysqli_fetch_assoc($attendanceResult);

mysqli_stmt_close($stmt);

$totalAttendance = (int)($attendance["total"] ?? 0);
$presentAttendance = (int)($attendance["present"] ?? 0);
$absentAttendance = (int)($attendance["absent"] ?? 0);

$attendancePercentage = 0;

if ($totalAttendance > 0) {
    $attendancePercentage =
        round(
            ($presentAttendance / $totalAttendance) * 100,
            2
        );
}


/*
|--------------------------------------------------------------------------
| Results Count
|--------------------------------------------------------------------------
*/

$resultSql = "
    SELECT COUNT(*) AS total
    FROM results
    WHERE student_id = ?
";

$stmt = mysqli_prepare($conn, $resultSql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentId
);

mysqli_stmt_execute($stmt);

$resultData = mysqli_stmt_get_result($stmt);

$resultCount = mysqli_fetch_assoc($resultData);

$totalResults = (int)$resultCount["total"];

mysqli_stmt_close($stmt);


/*
|--------------------------------------------------------------------------
| Notices
|--------------------------------------------------------------------------
*/

$noticeSql = "
    SELECT
        id,
        title,
        description,
        notice_date
    FROM notices
    ORDER BY notice_date DESC, id DESC
    LIMIT 5
";

$noticeResult = mysqli_query($conn, $noticeSql);


/*
|--------------------------------------------------------------------------
| Recent Results
|--------------------------------------------------------------------------
*/

$recentResultSql = "
    SELECT
        results.marks,
        results.grade,
        subjects.subject_name,
        subjects.subject_code,
        exams.exam_name
    FROM results
    LEFT JOIN subjects
        ON results.subject_id = subjects.id
    LEFT JOIN exams
        ON results.exam_id = exams.id
    WHERE results.student_id = ?
    ORDER BY results.id DESC
    LIMIT 5
";

$stmt = mysqli_prepare($conn, $recentResultSql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $studentId
);

mysqli_stmt_execute($stmt);

$recentResults = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Student Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../assets/css/student.css"
    >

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

        <a
            href="dashboard.php"
            class="active"
        >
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


        <!-- TOP BAR -->

        <div class="topbar">

            <div>

                <h3>
                    Student Dashboard
                </h3>

                <p>
                    Welcome, <?= htmlspecialchars($studentName) ?>
                </p>

            </div>

            <div class="student-user">

                🎓
                <?= htmlspecialchars($student["enrollment_no"]) ?>

            </div>

        </div>


        <!-- PROFILE CARD -->

        <div class="profile-card">

            <div class="profile-info">

                <div class="profile-avatar">
                    👤
                </div>

                <div>

                    <h4>
                        <?= htmlspecialchars($studentName) ?>
                    </h4>

                    <p>
                        Enrollment No:
                        <strong>
                            <?= htmlspecialchars($student["enrollment_no"]) ?>
                        </strong>
                    </p>

                    <p>
                        <?= htmlspecialchars($student["course_name"] ?? "Course Not Assigned") ?>
                    </p>

                </div>

            </div>

            <a
                href="profile.php"
                class="btn btn-primary"
            >
                View Profile
            </a>

        </div>


        <!-- STAT CARDS -->

        <div class="row g-3 mt-1">

            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        📋
                    </div>

                    <div>

                        <h6>
                            Attendance
                        </h6>

                        <h3>
                            <?= $attendancePercentage ?>%
                        </h3>

                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        ✅
                    </div>

                    <div>

                        <h6>
                            Present
                        </h6>

                        <h3>
                            <?= $presentAttendance ?>
                        </h3>

                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        ❌
                    </div>

                    <div>

                        <h6>
                            Absent
                        </h6>

                        <h3>
                            <?= $absentAttendance ?>
                        </h3>

                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <div class="stat-icon">
                        📊
                    </div>

                    <div>

                        <h6>
                            Results
                        </h6>

                        <h3>
                            <?= $totalResults ?>
                        </h3>

                    </div>

                </div>

            </div>

        </div>


        <!-- COURSE INFORMATION -->

        <div class="content-card mt-4">

            <div class="card-title">

                <h5>
                    Academic Information
                </h5>

            </div>

            <div class="row">

                <div class="col-md-3">

                    <div class="info-box">

                        <span>
                            Course
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["course_name"] ?? "Not Assigned") ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="info-box">

                        <span>
                            Course Code
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["course_code"] ?? "-") ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="info-box">

                        <span>
                            Semester
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["semester"] ?? "-") ?>
                        </strong>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="info-box">

                        <span>
                            Division
                        </span>

                        <strong>
                            <?= htmlspecialchars($student["division"] ?? "-") ?>
                        </strong>

                    </div>

                </div>

            </div>

        </div>


        <!-- RECENT RESULTS + NOTICES -->

        <div class="row g-4 mt-1">


            <!-- RESULTS -->

            <div class="col-lg-7">

                <div class="content-card">

                    <div class="card-title">

                        <h5>
                            Recent Results
                        </h5>

                        <a href="results.php">
                            View All
                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>

                                <tr>

                                    <th>
                                        Subject
                                    </th>

                                    <th>
                                        Exam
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

                            <?php if (mysqli_num_rows($recentResults) > 0): ?>

                                <?php while ($row = mysqli_fetch_assoc($recentResults)): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars($row["subject_name"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row["exam_name"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($row["marks"]) ?>
                                        </td>

                                        <td>

                                            <span class="badge bg-success">

                                                <?= htmlspecialchars($row["grade"]) ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center"
                                    >
                                        No results available.
                                    </td>

                                </tr>

                            <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- NOTICES -->

            <div class="col-lg-5">

                <div class="content-card">

                    <div class="card-title">

                        <h5>
                            Latest Notices
                        </h5>

                        <a href="notices.php">
                            View All
                        </a>

                    </div>


                    <?php if ($noticeResult && mysqli_num_rows($noticeResult) > 0): ?>

                        <?php while ($notice = mysqli_fetch_assoc($noticeResult)): ?>

                            <div class="notice-item">

                                <div class="notice-icon">
                                    📢
                                </div>

                                <div>

                                    <h6>
                                        <?= htmlspecialchars($notice["title"]) ?>
                                    </h6>

                                    <small>

                                        <?= date(
                                            "d M Y",
                                            strtotime($notice["notice_date"])
                                        ) ?>

                                    </small>

                                </div>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="text-muted">
                            No notices available.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

        </div>


    </div>

</div>

</body>

</html>
```
