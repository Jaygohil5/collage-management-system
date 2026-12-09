<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Support database configuration files that expose the connection as $con.
$conn = $conn ?? ($con ?? null);

if (!$conn instanceof mysqli) {
    die("Database connection is not available.");
}

$search = trim($_GET["search"] ?? "");


/* Search Attendance */

if ($search !== "") {

    $sql = "SELECT
                attendance.id,
                attendance.attendance_date,
                attendance.status,

                students.enrollment_no,
                CONCAT(students.first_name, ' ', students.last_name) AS student_name,

                subjects.subject_name,
                subjects.subject_code,

                lectures.division,
                lectures.start_time,
                lectures.end_time

            FROM attendance

            INNER JOIN students
                ON attendance.student_id = students.id

            INNER JOIN subjects
                ON attendance.subject_id = subjects.id

            LEFT JOIN lectures
                ON attendance.lecture_id = lectures.id

            WHERE
                students.first_name LIKE ?
                OR students.last_name LIKE ?
                OR students.enrollment_no LIKE ?
                OR subjects.subject_name LIKE ?
                OR subjects.subject_code LIKE ?
                OR attendance.status LIKE ?

            ORDER BY
                attendance.attendance_date DESC,
                attendance.id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }

    $searchTerm = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

} else {

    $sql = "SELECT
                attendance.id,
                attendance.attendance_date,
                attendance.status,

                students.enrollment_no,
                CONCAT(students.first_name, ' ', students.last_name) AS student_name,

                subjects.subject_name,
                subjects.subject_code,

                lectures.division,
                lectures.start_time,
                lectures.end_time

            FROM attendance

            INNER JOIN students
                ON attendance.student_id = students.id

            INNER JOIN subjects
                ON attendance.subject_id = subjects.id

            LEFT JOIN lectures
                ON attendance.lecture_id = lectures.id

            ORDER BY
                attendance.attendance_date DESC,
                attendance.id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }
}


/* Execute Query */

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance Management</title>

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

        .attendance-table {
            width: 100% !important;
            max-width: 100% !important;
            overflow: hidden !important;
        }

        .attendance-table table {
            width: 100% !important;
            max-width: 100% !important;
            table-layout: fixed !important;
            margin: 0;
            font-size: 13px;
        }

        .attendance-table th,
        .attendance-table td {
            padding: 8px 5px !important;
            vertical-align: middle;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .attendance-table th:nth-child(1),
        .attendance-table td:nth-child(1) {
            width: 4%;
        }

        .attendance-table th:nth-child(2),
        .attendance-table td:nth-child(2) {
            width: 18%;
        }

        .attendance-table th:nth-child(3),
        .attendance-table td:nth-child(3) {
            width: 12%;
        }

        .attendance-table th:nth-child(4),
        .attendance-table td:nth-child(4) {
            width: 19%;
        }

        .attendance-table th:nth-child(5),
        .attendance-table td:nth-child(5) {
            width: 10%;
        }

        .attendance-table th:nth-child(6),
        .attendance-table td:nth-child(6) {
            width: 10%;
        }

        .attendance-table th:nth-child(7),
        .attendance-table td:nth-child(7) {
            width: 9%;
        }

        .attendance-table th:nth-child(8),
        .attendance-table td:nth-child(8) {
            width: 18%;
        }

        .attendance-table .btn {
            padding: 3px 5px !important;
            font-size: 11px !important;
            margin: 1px;
        }

        .attendance-table td:last-child {
            white-space: nowrap;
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

    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="../students/index.php">👨‍🎓 Students</a>
    <a href="../teachers/index.php">🧑‍🏫 Teachers</a>
    <a href="../courses/index.php">🎓 Courses</a>
    <a href="../subjects/index.php">📚 Subjects</a>
    <a href="../lectures/index.php">🗓️ Lectures</a>
    <a href="index.php" class="active">📋 Attendance</a>
    <a href="../exams/index.php">📝 Exams</a>
    <a href="../results/index.php">📊 Results</a>
    <a href="../notices/index.php">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>


    <!-- Main Content -->

    <div class="main-content w-100">


        <!-- Topbar -->

        <div class="topbar">

            <h3>Attendance</h3>

            <div>
                Welcome,
                <strong>
                    <?= htmlspecialchars($_SESSION["admin_username"] ?? "Admin") ?>
                </strong>
            </div>

        </div>


        <div class="container-fluid p-4">


            <!-- Messages -->

            <?php if (isset($_GET["success"])): ?>

                <?php if ($_GET["success"] === "attendance_added"): ?>

                    <div class="alert alert-success">
                        Attendance added successfully.
                    </div>

                <?php elseif ($_GET["success"] === "attendance_updated"): ?>

                    <div class="alert alert-success">
                        Attendance updated successfully.
                    </div>

                <?php elseif ($_GET["success"] === "attendance_deleted"): ?>

                    <div class="alert alert-success">
                        Attendance deleted successfully.
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <?php if (
                isset($_GET["error"]) &&
                $_GET["error"] === "delete_failed"
            ): ?>

                <div class="alert alert-danger">
                    Failed to delete attendance.
                </div>

            <?php endif; ?>


            <!-- Page Header -->

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="mb-0">
                    Attendance List
                </h4>

                <a
                    href="add.php"
                    class="btn btn-primary"
                >
                    + Add Attendance
                </a>

            </div>


            <!-- Search -->

            <form
                method="GET"
                class="row g-2 mb-3"
            >

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search student, enrollment no, subject or status..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                </div>

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-secondary w-100"
                    >
                        Search
                    </button>

                </div>

            </form>


            <!-- Table -->

            <div class="card shadow-sm">

                <div class="card-body p-0">

                    <div class="attendance-table">

                        <table class="table table-bordered table-hover mb-0">

                            <thead class="table-dark">

                                <tr>

                                    <th>#</th>

                                    <th>Student</th>

                                    <th>Enrollment</th>

                                    <th>Subject</th>

                                    <th>Division</th>

                                    <th>Date</th>

                                    <th>Status</th>

                                    <th>Actions</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php

                            $count = 1;

                            if (mysqli_num_rows($result) > 0):

                                while ($row = mysqli_fetch_assoc($result)):

                            ?>

                                <tr>

                                    <td>
                                        <?= $count++ ?>
                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $row["student_name"]
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $row["enrollment_no"]
                                        ) ?>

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

                                        <?= htmlspecialchars(
                                            $row["division"] ?? "-"
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $row["attendance_date"]
                                        ) ?>

                                    </td>


                                    <td>

                                        <?php if (
                                            $row["status"] === "Present"
                                        ): ?>

                                            <span class="status-present">
                                                Present
                                            </span>

                                        <?php else: ?>

                                            <span class="status-absent">
                                                Absent
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <a
                                            href="view.php?id=<?= $row["id"] ?>"
                                            class="btn btn-info btn-sm text-white"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="edit.php?id=<?= $row["id"] ?>"
                                            class="btn btn-warning btn-sm"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= $row["id"] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this attendance record?');"
                                        >
                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            <?php

                                endwhile;

                            else:

                            ?>

                                <tr>

                                    <td
                                        colspan="8"
                                        class="text-center py-4"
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

    </div>

</div>

</body>

</html>