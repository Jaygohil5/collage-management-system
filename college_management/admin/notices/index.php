<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Ensure the database connection variable is defined before queries run.
$conn = $conn ?? null;

if (!$conn instanceof mysqli) {
    die("Database connection is not available.");
}

$search = trim($_GET["search"] ?? "");


/* =========================
   SEARCH NOTICES
========================= */

if ($search !== "") {

    $sql = "
        SELECT
            id,
            title,
            description,
            notice_date,
            created_at
        FROM notices
        WHERE
            title LIKE ?
            OR description LIKE ?
            OR notice_date LIKE ?
        ORDER BY notice_date DESC, id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }

    $search_value = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $search_value,
        $search_value,
        $search_value
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "
        SELECT
            id,
            title,
            description,
            notice_date,
            created_at
        FROM notices
        ORDER BY notice_date DESC, id DESC
    ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die(
            "Notice Query Error: " .
            mysqli_error($conn)
        );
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

    <title>Notices - College Management</title>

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

        .table {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 0;
            font-size: 13px;
        }

        .table th,
        .table td {
            padding: 8px 6px;
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .table th:nth-child(1) {
            width: 5%;
        }

        .table th:nth-child(2) {
            width: 20%;
        }

        .table th:nth-child(3) {
            width: 38%;
        }

        .table th:nth-child(4) {
            width: 13%;
        }

        .table th:nth-child(5) {
            width: 24%;
        }

        .description-cell {
            max-height: 45px;
            overflow: hidden;
        }

        .action-buttons {
            white-space: nowrap;
        }

        .action-buttons .btn {
            font-size: 12px;
            padding: 4px 7px;
            margin: 1px;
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
    <a href="../results/index.php">📊 Results</a>
    <a href="index.php" class="active">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>Notices</h3>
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


        <!-- ================= PAGE CONTENT ================= -->

        <div class="container-fluid mt-4">


            <!-- SUCCESS MESSAGE -->

            <?php if (
                isset($_GET["success"])
            ): ?>

                <?php if (
                    $_GET["success"] === "notice_added"
                ): ?>

                    <div class="alert alert-success">
                        Notice added successfully.
                    </div>

                <?php elseif (
                    $_GET["success"] === "notice_updated"
                ): ?>

                    <div class="alert alert-success">
                        Notice updated successfully.
                    </div>

                <?php elseif (
                    $_GET["success"] === "notice_deleted"
                ): ?>

                    <div class="alert alert-success">
                        Notice deleted successfully.
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <!-- ERROR MESSAGE -->

            <?php if (
                isset($_GET["error"]) &&
                $_GET["error"] === "delete_failed"
            ): ?>

                <div class="alert alert-danger">
                    Failed to delete notice.
                </div>

            <?php endif; ?>


            <!-- HEADER -->

            <div
                class="d-flex justify-content-between align-items-center mb-3"
            >

                <h4 class="mb-0">
                    Notice List
                </h4>

                <a
                    href="add.php"
                    class="btn btn-primary"
                >
                    + Add Notice
                </a>

            </div>


            <!-- SEARCH -->

            <div class="card shadow-sm mb-3">

                <div class="card-body">

                    <form
                        method="GET"
                        action="index.php"
                        class="row g-2"
                    >

                        <div class="col-md-10">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search by title, description or date..."
                                value="<?php
                                    echo htmlspecialchars(
                                        $search
                                    );
                                ?>"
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

                </div>

            </div>


            <!-- NOTICE TABLE -->

            <div class="card shadow-sm">

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead class="table-dark">

                                <tr>

                                    <th>#</th>

                                    <th>Title</th>

                                    <th>Description</th>

                                    <th>Notice Date</th>

                                    <th>Actions</th>

                                </tr>

                            </thead>

                            <tbody>

                            <?php

                            $count = 1;

                            if (
                                mysqli_num_rows($result) > 0
                            ):

                            ?>

                                <?php while (
                                    $row =
                                    mysqli_fetch_assoc(
                                        $result
                                    )
                                ): ?>

                                    <tr>

                                        <!-- ID -->

                                        <td>
                                            <?php
                                            echo $count++;
                                            ?>
                                        </td>


                                        <!-- TITLE -->

                                        <td>

                                            <strong>
                                                <?php
                                                echo htmlspecialchars(
                                                    $row["title"]
                                                );
                                                ?>
                                            </strong>

                                        </td>


                                        <!-- DESCRIPTION -->

                                        <td>

                                            <div class="description-cell">

                                                <?php
                                                echo nl2br(
                                                    htmlspecialchars(
                                                        $row[
                                                            "description"
                                                        ]
                                                    )
                                                );
                                                ?>

                                            </div>

                                        </td>


                                        <!-- DATE -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $row[
                                                        "notice_date"
                                                    ]
                                                )
                                            ) {

                                                echo date(
                                                    "d-m-Y",
                                                    strtotime(
                                                        $row[
                                                            "notice_date"
                                                        ]
                                                    )
                                                );

                                            } else {

                                                echo "-";

                                            }

                                            ?>

                                        </td>


                                        <!-- ACTIONS -->

                                        <td class="action-buttons">

                                            <a
                                                href="view.php?id=<?php echo $row["id"]; ?>"
                                                class="btn btn-info btn-sm"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="edit.php?id=<?php echo $row["id"]; ?>"
                                                class="btn btn-warning btn-sm"
                                            >
                                                Edit
                                            </a>

                                            <a
                                                href="delete.php?id=<?php echo $row["id"]; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this notice?');"
                                            >
                                                Delete
                                            </a>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td
                                        colspan="5"
                                        class="text-center text-muted py-4"
                                    >
                                        No notices found.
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