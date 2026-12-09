<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* Get Attendance */

$sql = "SELECT
            attendance.id,
            attendance.attendance_date,
            attendance.status,

            students.enrollment_no,
            CONCAT(
                students.first_name,
                ' ',
                students.last_name
            ) AS student_name,

            subjects.subject_name,
            subjects.subject_code,

            lectures.division,
            lectures.lecture_date,
            lectures.start_time,
            lectures.end_time,
            lectures.room_no

        FROM attendance

        INNER JOIN students
            ON attendance.student_id = students.id

        INNER JOIN subjects
            ON attendance.subject_id = subjects.id

        LEFT JOIN lectures
            ON attendance.lecture_id = lectures.id

        WHERE attendance.id = ?";

if (!isset($conn) || !($conn instanceof mysqli)) {
    require_once __DIR__ . '/../../config/database.php';
}

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$attendance = mysqli_fetch_assoc($result);

if (!$attendance) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>View Attendance</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css"
    >

    <style>

        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden !important;
        }

        .main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
        }

        .attendance-details {
            max-width: 850px;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
        }

        .status-present {
            color: #198754;
            font-weight: 600;
        }

        .status-absent {
            color: #dc3545;
            font-weight: 600;
        }

    </style>

</head>

<body>

<div class="d-flex">


    <!-- Sidebar -->

    <div class="sidebar">

        <div class="sidebar-header">
            <h4>College Management</h4>
        </div>

        <a href="../dashboard.php">
            🏠 Dashboard
        </a>

        <a href="../students/index.php">
            👨‍🎓 Students
        </a>

        <a href="../teachers/index.php">
            🧑‍🏫 Teachers
        </a>

        <a href="../courses/index.php">
            🎓 Courses
        </a>

        <a href="../subjects/index.php">
            📚 Subjects
        </a>

        <a href="../lectures/index.php">
            🗓️ Lectures
        </a>

        <a href="index.php" class="active">
            📋 Attendance
        </a>

        <a href="../exams/index.php">
            📝 Exams
        </a>

        <a href="../results/index.php">
            📊 Results
        </a>

        <a href="../notices/index.php">
            📢 Notices
        </a>

        <a href="../logout.php">
            🚪 Logout
        </a>

    </div>


    <!-- Main Content -->

    <div class="main-content w-100">


        <!-- Topbar -->

        <div class="topbar">

            <h3>View Attendance</h3>

            <div>
                Welcome,
                <strong>
                    <?= htmlspecialchars(
                        $_SESSION["admin_username"] ?? "Admin"
                    ) ?>
                </strong>
            </div>

        </div>


        <div class="container-fluid p-4">

            <div class="attendance-details">

                <div class="card shadow-sm">

                    <div class="card-header">

                        <h5 class="mb-0">
                            Attendance Details
                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="row g-3">


                            <!-- Student -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Student
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["student_name"]
                                    ) ?>
                                </div>

                            </div>


                            <!-- Enrollment -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Enrollment No
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["enrollment_no"]
                                    ) ?>
                                </div>

                            </div>


                            <!-- Subject -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Subject
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["subject_name"]
                                    ) ?>

                                    <small class="text-muted">
                                        (
                                        <?= htmlspecialchars(
                                            $attendance["subject_code"]
                                        ) ?>
                                        )
                                    </small>
                                </div>

                            </div>


                            <!-- Division -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Division
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["division"] ?? "-"
                                    ) ?>
                                </div>

                            </div>


                            <!-- Attendance Date -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Attendance Date
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["attendance_date"]
                                    ) ?>
                                </div>

                            </div>


                            <!-- Status -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Status
                                </div>

                                <div>

                                    <?php if (
                                        $attendance["status"] === "Present"
                                    ): ?>

                                        <span class="status-present">
                                            Present
                                        </span>

                                    <?php else: ?>

                                        <span class="status-absent">
                                            Absent
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- Lecture Date -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Lecture Date
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["lecture_date"] ?? "-"
                                    ) ?>
                                </div>

                            </div>


                            <!-- Room -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Room No
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["room_no"] ?? "-"
                                    ) ?>
                                </div>

                            </div>


                            <!-- Start Time -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Start Time
                                </div>

                                <div>

                                    <?php if (
                                        !empty($attendance["start_time"])
                                    ): ?>

                                        <?= date(
                                            "h:i A",
                                            strtotime(
                                                $attendance["start_time"]
                                            )
                                        ) ?>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- End Time -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    End Time
                                </div>

                                <div>

                                    <?php if (
                                        !empty($attendance["end_time"])
                                    ): ?>

                                        <?= date(
                                            "h:i A",
                                            strtotime(
                                                $attendance["end_time"]
                                            )
                                        ) ?>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- Attendance ID -->

                            <div class="col-md-6">

                                <div class="detail-label">
                                    Attendance ID
                                </div>

                                <div>
                                    <?= htmlspecialchars(
                                        $attendance["id"]
                                    ) ?>
                                </div>

                            </div>

                        </div>


                        <!-- Buttons -->

                        <div class="mt-4 d-flex gap-2">

                            <a
                                href="edit.php?id=<?= $attendance["id"] ?>"
                                class="btn btn-warning"
                            >
                                Edit
                            </a>

                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >
                                Back
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>