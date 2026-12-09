<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

if (!isset($conn) || !$conn) {
    die("Database connection is not available.");
}

$search = trim($_GET["search"] ?? "");

/* =========================
   FETCH EXAMS
========================= */

if ($search !== "") {

    $sql = "
        SELECT
            id,
            exam_name,
            semester,
            exam_date,
            created_at
        FROM exams
        WHERE
            exam_name LIKE ?
            OR CAST(semester AS CHAR) LIKE ?
            OR exam_date LIKE ?
        ORDER BY exam_date DESC, id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }

    $searchTerm = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "
        SELECT
            id,
            exam_name,
            semester,
            exam_date,
            created_at
        FROM exams
        ORDER BY exam_date DESC, id DESC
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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Exams - College Management</title>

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

        .exam-table {
            width: 100%;
            table-layout: fixed;
            font-size: 14px;
        }

        .exam-table th,
        .exam-table td {
            padding: 8px 6px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .exam-table th:nth-child(1) {
            width: 5%;
        }

        .exam-table th:nth-child(2) {
            width: 28%;
        }

        .exam-table th:nth-child(3) {
            width: 12%;
        }

        .exam-table th:nth-child(4) {
            width: 18%;
        }

        .exam-table th:nth-child(5) {
            width: 37%;
        }

        .action-buttons {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            font-size: 12px;
            padding: 4px 7px;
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
    <a href="index.php" class="active">📝 Exams</a>
    <a href="../results/index.php">📊 Results</a>
    <a href="../notices/index.php">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>Exams</h3>
            </div>

            <div>
                Welcome,
                <strong>
                    <?php echo htmlspecialchars($_SESSION["admin_username"] ?? "Admin"); ?>
                </strong>
            </div>

        </div>


        <!-- PAGE CONTENT -->

        <div class="container-fluid mt-4">

            <!-- HEADER -->

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="mb-0">
                    Exam List
                </h4>

                <a
                    href="add.php"
                    class="btn btn-primary"
                >
                    + Add Exam
                </a>

            </div>


            <!-- SUCCESS / ERROR MESSAGE -->

            <?php if (isset($_GET["success"])): ?>

                <?php if ($_GET["success"] === "exam_added"): ?>

                    <div class="alert alert-success">
                        Exam added successfully.
                    </div>

                <?php elseif ($_GET["success"] === "exam_updated"): ?>

                    <div class="alert alert-success">
                        Exam updated successfully.
                    </div>

                <?php elseif ($_GET["success"] === "exam_deleted"): ?>

                    <div class="alert alert-success">
                        Exam deleted successfully.
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <?php if (isset($_GET["error"])): ?>

                <?php if ($_GET["error"] === "delete_failed"): ?>

                    <div class="alert alert-danger">
                        Failed to delete exam.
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
                                placeholder="Search exam name, semester or date..."
                                value="<?php echo htmlspecialchars($search); ?>"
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


            <!-- EXAM TABLE -->

            <div class="card shadow-sm">

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover mb-0 exam-table">

                            <thead class="table-dark">

                                <tr>

                                    <th>#</th>

                                    <th>
                                        Exam Name
                                    </th>

                                    <th>
                                        Semester
                                    </th>

                                    <th>
                                        Exam Date
                                    </th>

                                    <th>
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php if (mysqli_num_rows($result) > 0): ?>

                                    <?php
                                    $count = 1;
                                    ?>

                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                        <tr>

                                            <td>
                                                <?php echo $count++; ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row["exam_name"]
                                                    );
                                                    ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?php
                                                echo $row["semester"] !== null
                                                    ? "Semester " . htmlspecialchars($row["semester"])
                                                    : "-";
                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                echo !empty($row["exam_date"])
                                                    ? date(
                                                        "d-m-Y",
                                                        strtotime($row["exam_date"])
                                                    )
                                                    : "-";
                                                ?>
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
                                                        onclick="return confirm('Are you sure you want to delete this exam?');"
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
                                            colspan="5"
                                            class="text-center py-4"
                                        >
                                            No exams found.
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