<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    exit("Database connection is unavailable.");
}


// ===============================
// GET TOTAL COUNTS
// ===============================

function getCount(mysqli $conn, string $table): int
{
    $sql = "SELECT COUNT(*) AS total FROM `$table`";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return (int) ($row["total"] ?? 0);
    }

    return 0;
}


$total_students   = getCount($conn, "students");
$total_teachers   = getCount($conn, "teachers");
$total_courses    = getCount($conn, "courses");
$total_subjects   = getCount($conn, "subjects");
$total_lectures   = getCount($conn, "lectures");
$total_attendance = getCount($conn, "attendance");
$total_exams      = getCount($conn, "exams");
$total_results    = getCount($conn, "results");
$total_notices    = getCount($conn, "notices");


// ===============================
// RECENT NOTICES
// ===============================

$notice_sql = "
    SELECT id, title, notice_date
    FROM notices
    ORDER BY notice_date DESC, id DESC
    LIMIT 5
";

$notice_result = mysqli_query($conn, $notice_sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - College Management</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../assets/css/admin.css"
    >

    <style>

        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden !important;
        }

        .d-flex {
            min-width: 0;
        }

        .main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .container-fluid {
            max-width: 100%;
            overflow-x: hidden;
        }

        .dashboard-card {
            border: none;
            border-radius: 12px;
            transition: 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
        }

        .dashboard-icon {
            font-size: 32px;
        }

        .dashboard-number {
            font-size: 28px;
            font-weight: 700;
        }

        .quick-card {
            border-radius: 12px;
            transition: 0.2s;
        }

        .quick-card:hover {
            transform: translateY(-2px);
        }

        .notice-table {
            table-layout: fixed;
            width: 100%;
        }

        .notice-table th,
        .notice-table td {
            font-size: 14px;
            padding: 10px 8px;
            vertical-align: middle;
        }

        .notice-title {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

    </style>

</head>

<body>


<div class="d-flex">


    <!-- SIDEBAR -->

   <div class="sidebar">

    <div class="sidebar-header">
        <h4>College Management</h4>
    </div>

    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="students/index.php">👨‍🎓 Students</a>
    <a href="teachers/index.php">🧑‍🏫 Teachers</a>
    <a href="courses/index.php">🎓 Courses</a>
    <a href="subjects/index.php">📚 Subjects</a>
    <a href="lectures/index.php">🗓️ Lectures</a>
    <a href="attendance/index.php">📋 Attendance</a>
    <a href="exams/index.php">📝 Exams</a>
    <a href="results/index.php">📊 Results</a>
    <a href="notices/index.php">📢 Notices</a>
    <a href="logout.php">🚪 Logout</a>

</div>


    <!-- MAIN CONTENT -->

    <div class="main-content w-100">


        <!-- TOP HEADER -->

        <div class="container-fluid py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h3 class="mb-1">
                        Admin Dashboard
                    </h3>

                    <p class="text-muted mb-0">
                        College Management System
                    </p>

                </div>

                <div>

                    <span class="badge bg-primary px-3 py-2">
                        Admin Panel
                    </span>

                </div>

            </div>

        </div>


        <!-- STATISTICS -->

        <div class="container-fluid">

            <div class="row g-3">


                <!-- STUDENTS -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Students
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_students; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    👨‍🎓
                                </div>

                            </div>

                            <a
                                href="students/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Students
                            </a>

                        </div>

                    </div>

                </div>


                <!-- TEACHERS -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Teachers
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_teachers; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    🧑‍🏫
                                </div>

                            </div>

                            <a
                                href="teachers/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Teachers
                            </a>

                        </div>

                    </div>

                </div>


                <!-- COURSES -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Courses
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_courses; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    🎓
                                </div>

                            </div>

                            <a
                                href="courses/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Courses
                            </a>

                        </div>

                    </div>

                </div>


                <!-- SUBJECTS -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Subjects
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_subjects; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    📚
                                </div>

                            </div>

                            <a
                                href="subjects/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Subjects
                            </a>

                        </div>

                    </div>

                </div>


                <!-- LECTURES -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Lectures
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_lectures; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    🗓️
                                </div>

                            </div>

                            <a
                                href="lectures/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Lectures
                            </a>

                        </div>

                    </div>

                </div>


                <!-- ATTENDANCE -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Attendance
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_attendance; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    📋
                                </div>

                            </div>

                            <a
                                href="attendance/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Attendance
                            </a>

                        </div>

                    </div>

                </div>


                <!-- EXAMS -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Exams
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_exams; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    📝
                                </div>

                            </div>

                            <a
                                href="exams/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Exams
                            </a>

                        </div>

                    </div>

                </div>


                <!-- RESULTS -->

                <div class="col-xl-3 col-lg-4 col-md-6">

                    <div class="card dashboard-card shadow-sm h-100">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>

                                    <h6 class="text-muted">
                                        Results
                                    </h6>

                                    <div class="dashboard-number">
                                        <?php echo $total_results; ?>
                                    </div>

                                </div>

                                <div class="dashboard-icon">
                                    📊
                                </div>

                            </div>

                            <a
                                href="results/index.php"
                                class="btn btn-sm btn-outline-primary mt-3"
                            >
                                Manage Results
                            </a>

                        </div>

                    </div>

                </div>


            </div>


            <!-- NOTICES -->

            <div class="row mt-4">

                <div class="col-lg-8">

                    <div class="card shadow-sm border-0">

                        <div class="card-header bg-white">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5 class="mb-0">
                                    Recent Notices
                                </h5>

                                <a
                                    href="notices/index.php"
                                    class="btn btn-sm btn-primary"
                                >
                                    View All
                                </a>

                            </div>

                        </div>


                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table class="table table-hover mb-0 notice-table">

                                    <thead>

                                        <tr>

                                            <th style="width: 10%;">
                                                #
                                            </th>

                                            <th style="width: 60%;">
                                                Title
                                            </th>

                                            <th style="width: 30%;">
                                                Date
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>

                                        <?php

                                        if (
                                            $notice_result &&
                                            mysqli_num_rows($notice_result) > 0
                                        ) {

                                            $counter = 1;

                                            while (
                                                $notice =
                                                mysqli_fetch_assoc($notice_result)
                                            ) {

                                        ?>

                                            <tr>

                                                <td>
                                                    <?php echo $counter++; ?>
                                                </td>

                                                <td>

                                                    <div class="notice-title">

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $notice["title"]
                                                        );
                                                        ?>

                                                    </div>

                                                </td>

                                                <td>

                                                    <?php
                                                    echo date(
                                                        "d-m-Y",
                                                        strtotime(
                                                            $notice["notice_date"]
                                                        )
                                                    );
                                                    ?>

                                                </td>

                                            </tr>

                                        <?php

                                            }

                                        } else {

                                        ?>

                                            <tr>

                                                <td
                                                    colspan="3"
                                                    class="text-center text-muted py-4"
                                                >
                                                    No notices available.
                                                </td>

                                            </tr>

                                        <?php

                                        }

                                        ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- QUICK ACTIONS -->

                <div class="col-lg-4 mt-3 mt-lg-0">

                    <div class="card shadow-sm border-0">

                        <div class="card-header bg-white">

                            <h5 class="mb-0">
                                Quick Actions
                            </h5>

                        </div>

                        <div class="card-body">

                            <a
                                href="students/add.php"
                                class="btn btn-outline-primary w-100 mb-2"
                            >
                                ➕ Add Student
                            </a>

                            <a
                                href="teachers/add.php"
                                class="btn btn-outline-primary w-100 mb-2"
                            >
                                ➕ Add Teacher
                            </a>

                            <a
                                href="subjects/add.php"
                                class="btn btn-outline-primary w-100 mb-2"
                            >
                                ➕ Add Subject
                            </a>

                            <a
                                href="lectures/add.php"
                                class="btn btn-outline-primary w-100 mb-2"
                            >
                                ➕ Add Lecture
                            </a>

                            <a
                                href="exams/add.php"
                                class="btn btn-outline-primary w-100 mb-2"
                            >
                                ➕ Add Exam
                            </a>

                            <a
                                href="notices/add.php"
                                class="btn btn-outline-primary w-100"
                            >
                                ➕ Add Notice
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            <!-- NOTICE COUNT -->

            <div class="row mt-4 mb-4">

                <div class="col-md-4">

                    <div class="card quick-card shadow-sm border-0">

                        <div class="card-body">

                            <h6 class="text-muted">
                                Total Notices
                            </h6>

                            <h3 class="mb-0">
                                <?php echo $total_notices; ?>
                            </h3>

                        </div>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>