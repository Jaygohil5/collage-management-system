<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    require_once __DIR__ . '/../../config/db.php';
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is not available.");
}

$search = trim($_GET["search"] ?? "");


/* =========================
   FETCH RESULTS
========================= */

if ($search !== "") {

    $sql = "
        SELECT
            results.id,
            results.marks,
            results.grade,

            students.enrollment_no,
            CONCAT(
                students.first_name,
                ' ',
                students.last_name
            ) AS student_name,

            subjects.subject_name,
            subjects.subject_code,

            exams.exam_name,
            exams.semester,
            exams.exam_date

        FROM results

        LEFT JOIN students
            ON results.student_id = students.id

        LEFT JOIN subjects
            ON results.subject_id = subjects.id

        LEFT JOIN exams
            ON results.exam_id = exams.id

        WHERE
            students.first_name LIKE ?
            OR students.last_name LIKE ?
            OR students.enrollment_no LIKE ?
            OR subjects.subject_name LIKE ?
            OR subjects.subject_code LIKE ?
            OR exams.exam_name LIKE ?
            OR results.grade LIKE ?

        ORDER BY results.id DESC
    ";

    if (!isset($conn) || !($conn instanceof mysqli)) {
        die("Database connection is not available.");
    }

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }

    $searchTerm = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "
        SELECT
            results.id,
            results.marks,
            results.grade,

            students.enrollment_no,
            CONCAT(
                students.first_name,
                ' ',
                students.last_name
            ) AS student_name,

            subjects.subject_name,
            subjects.subject_code,

            exams.exam_name,
            exams.semester,
            exams.exam_date

        FROM results

        LEFT JOIN students
            ON results.student_id = students.id

        LEFT JOIN subjects
            ON results.subject_id = subjects.id

        LEFT JOIN exams
            ON results.exam_id = exams.id

        ORDER BY results.id DESC
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("SQL Error: " . mysqli_error($conn));
    }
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

    <title>Results - College Management</title>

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

        .result-table {
            width: 100%;
            table-layout: fixed;
            font-size: 13px;
        }

        .result-table th,
        .result-table td {
            padding: 7px 5px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .result-table th:nth-child(1) {
            width: 4%;
        }

        .result-table th:nth-child(2) {
            width: 17%;
        }

        .result-table th:nth-child(3) {
            width: 12%;
        }

        .result-table th:nth-child(4) {
            width: 18%;
        }

        .result-table th:nth-child(5) {
            width: 13%;
        }

        .result-table th:nth-child(6) {
            width: 8%;
        }

        .result-table th:nth-child(7) {
            width: 28%;
        }

        .action-buttons {
            display: flex;
            gap: 3px;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            font-size: 11px;
            padding: 4px 6px;
        }

    </style>

</head>

<body>

<div class="d-flex">

    <!-- ================= SIDEBAR ================= -->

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
    <a href="../attendance/index.php">📋 Attendance</a>
    <a href="../exams/index.php">📝 Exams</a>
    <a href="index.php" class="active">📊 Results</a>
    <a href="../notices/index.php">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>Results</h3>
            </div>

            <div>
                Welcome,
                <strong>
                    <?php
                    echo htmlspecialchars(
                        $_SESSION["admin_username"] ?? "Admin"
                    );
                    ?>
                </strong>
            </div>

        </div>


        <!-- PAGE CONTENT -->

        <div class="container-fluid mt-4">

            <!-- HEADER -->

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="mb-0">
                    Result List
                </h4>

                <a
                    href="add.php"
                    class="btn btn-primary"
                >
                    + Add Result
                </a>

            </div>


            <!-- SUCCESS MESSAGE -->

            <?php if (isset($_GET["success"])): ?>

                <?php if ($_GET["success"] === "result_added"): ?>

                    <div class="alert alert-success">
                        Result added successfully.
                    </div>

                <?php elseif ($_GET["success"] === "result_updated"): ?>

                    <div class="alert alert-success">
                        Result updated successfully.
                    </div>

                <?php elseif ($_GET["success"] === "result_deleted"): ?>

                    <div class="alert alert-success">
                        Result deleted successfully.
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <!-- ERROR MESSAGE -->

            <?php if (isset($_GET["error"])): ?>

                <?php if ($_GET["error"] === "delete_failed"): ?>

                    <div class="alert alert-danger">
                        Failed to delete result.
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <!-- SEARCH -->

            <div class="card shadow-sm mb-3">

                <div class="card-body">

                    <form
                        method="GET"
                        class="row g-2"
                    >

                        <div class="col-md-10">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search student, enrollment, subject, exam or grade..."
                                value="<?php
                                    echo htmlspecialchars($search);
                                ?>"
                            >

                        </div>

                        <div class="col-md-2">

                            <button
                                type="submit"
                                class="btn btn-dark w-100"
                            >
                                🔍 Search
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- RESULTS TABLE -->

            <div class="card shadow-sm">

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover mb-0 result-table">

                            <thead class="table-dark">

                                <tr>

                                    <th>#</th>

                                    <th>
                                        Student
                                    </th>

                                    <th>
                                        Enrollment
                                    </th>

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
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php if (mysqli_num_rows($result) > 0): ?>

                                    <?php $count = 1; ?>

                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                        <tr>

                                            <td>
                                                <?php echo $count++; ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row["student_name"]
                                                    );
                                                    ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $row["enrollment_no"]
                                                );
                                                ?>
                                            </td>

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row["subject_name"]
                                                );
                                                ?>

                                                <small class="text-muted">
                                                    (<?php
                                                    echo htmlspecialchars(
                                                        $row["subject_code"]
                                                    );
                                                    ?>)
                                                </small>

                                            </td>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $row["exam_name"]
                                                );
                                                ?>
                                            </td>

                                            <td>

                                                <strong>
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row["marks"]
                                                    );
                                                    ?>
                                                </strong>

                                                <?php if (!empty($row["grade"])): ?>

                                                    <br>

                                                    <span class="badge bg-success">
                                                        <?php
                                                        echo htmlspecialchars(
                                                            $row["grade"]
                                                        );
                                                        ?>
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <td>

                                                <div class="action-buttons">

                                                    <a
                                                        href="view.php?id=<?php echo $row["id"]; ?>"
                                                        class="btn btn-sm btn-info text-white"
                                                    >
                                                        View
                                                    </a>

                                                    <a
                                                        href="edit.php?id=<?php echo $row["id"]; ?>"
                                                        class="btn btn-sm btn-warning"
                                                    >
                                                        Edit
                                                    </a>

                                                    <a
                                                        href="delete.php?id=<?php echo $row["id"]; ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this result?');"
                                                    >
                                                        Delete
                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>

                                        <td
                                            colspan="7"
                                            class="text-center py-4"
                                        >
                                            No results found.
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