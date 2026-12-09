<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

$conn = $conn ?? ($con ?? null);

if (!$conn instanceof mysqli) {
    die("Database connection is not available.");
}

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

$error = "";


/* =========================
   FETCH EXISTING NOTICE
========================= */

$sql = "
    SELECT
        id,
        title,
        description,
        notice_date
    FROM notices
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$row = mysqli_fetch_assoc($result);


/* =========================
   UPDATE NOTICE
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $notice_date = trim($_POST["notice_date"] ?? "");


    /* =========================
       VALIDATION
    ========================= */

    if ($title === "") {

        $error = "Please enter notice title.";

    } elseif ($description === "") {

        $error = "Please enter notice description.";

    } elseif ($notice_date === "") {

        $error = "Please select notice date.";

    } else {


        /* =========================
           UPDATE DATABASE
        ========================= */

        $update_sql = "
            UPDATE notices
            SET
                title = ?,
                description = ?,
                notice_date = ?
            WHERE id = ?
        ";

        $update_stmt = mysqli_prepare(
            $conn,
            $update_sql
        );

        if (!$update_stmt) {

            die(
                "SQL Prepare Error: " .
                mysqli_error($conn)
            );

        }

        mysqli_stmt_bind_param(
            $update_stmt,
            "sssi",
            $title,
            $description,
            $notice_date,
            $id
        );


        if (mysqli_stmt_execute($update_stmt)) {

            header(
                "Location: index.php?success=notice_updated"
            );

            exit();

        } else {

            $error =
                "Update failed: " .
                mysqli_stmt_error(
                    $update_stmt
                );

        }

    }


    /* =========================
       KEEP FORM VALUES
    ========================= */

    $row["title"] = $title;
    $row["description"] = $description;
    $row["notice_date"] = $notice_date;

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

    <title>Edit Notice - College Management</title>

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

        .form-card {
            max-width: 900px;
        }

        textarea {
            resize: vertical;
            min-height: 150px;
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

        <a href="../attendance/index.php">
            📋 Attendance
        </a>

        <a href="../exams/index.php">
            📝 Exams
        </a>

        <a href="../results/index.php">
            📊 Results
        </a>

        <a href="index.php" class="active">
            📢 Notices
        </a>

        <a href="../logout.php">
            🚪 Logout
        </a>

    </div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>Edit Notice</h3>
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

            <div class="card shadow-sm form-card">

                <div class="card-header">

                    <h5 class="mb-0">
                        Edit Notice
                    </h5>

                </div>

                <div class="card-body">


                    <!-- ERROR -->

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger">

                            <?php
                            echo htmlspecialchars(
                                $error
                            );
                            ?>

                        </div>

                    <?php endif; ?>


                    <form
                        method="POST"
                        action="edit.php?id=<?php echo $id; ?>"
                    >


                        <!-- TITLE -->

                        <div class="mb-3">

                            <label
                                for="title"
                                class="form-label"
                            >
                                Notice Title
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control"
                                maxlength="200"
                                value="<?php
                                    echo htmlspecialchars(
                                        $row["title"]
                                    );
                                ?>"
                                required
                            >

                        </div>


                        <!-- DESCRIPTION -->

                        <div class="mb-3">

                            <label
                                for="description"
                                class="form-label"
                            >
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control"
                                required
                            ><?php
                                echo htmlspecialchars(
                                    $row["description"]
                                );
                            ?></textarea>

                        </div>


                        <!-- NOTICE DATE -->

                        <div class="mb-3">

                            <label
                                for="notice_date"
                                class="form-label"
                            >
                                Notice Date
                            </label>

                            <input
                                type="date"
                                id="notice_date"
                                name="notice_date"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $row["notice_date"]
                                    );
                                ?>"
                                required
                            >

                        </div>


                        <!-- BUTTONS -->

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update Notice
                        </button>

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>