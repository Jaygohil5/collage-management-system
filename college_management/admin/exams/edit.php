<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

$conn = null;
require_once "../../config/database.php";

$id = intval($_GET["id"] ?? $_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

$error = "";

/* =========================
   FETCH EXAM
========================= */

$sql = "
    SELECT
        id,
        exam_name,
        semester,
        exam_date
    FROM exams
    WHERE id = ?
";

if (!($conn instanceof mysqli)) {
    die("Database connection is unavailable.");
}

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$exam = mysqli_fetch_assoc($result);

$exam_name = $exam["exam_name"];
$semester = $exam["semester"];
$exam_date = $exam["exam_date"];


/* =========================
   UPDATE EXAM
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $exam_name = trim($_POST["exam_name"] ?? "");
    $semester = trim($_POST["semester"] ?? "");
    $exam_date = $_POST["exam_date"] ?? "";

    if ($exam_name === "") {

        $error = "Exam name is required.";

    } elseif (
        $semester !== "" &&
        (!is_numeric($semester) || $semester < 1)
    ) {

        $error = "Please enter a valid semester.";

    } elseif ($exam_date === "") {

        $error = "Exam date is required.";

    } else {

        $semester_value = ($semester === "")
            ? null
            : intval($semester);

        $update_sql = "
            UPDATE exams
            SET
                exam_name = ?,
                semester = ?,
                exam_date = ?
            WHERE id = ?
        ";

        $update_stmt = mysqli_prepare(
            $conn,
            $update_sql
        );

        if (!$update_stmt) {

            $error = "SQL Prepare Error: " .
                     mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $update_stmt,
                "sisi",
                $exam_name,
                $semester_value,
                $exam_date,
                $id
            );

            if (mysqli_stmt_execute($update_stmt)) {

                header(
                    "Location: index.php?success=exam_updated"
                );

                exit();

            } else {

                $error = "Failed to update exam: " .
                         mysqli_stmt_error($update_stmt);
            }

            mysqli_stmt_close($update_stmt);
        }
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

    <title>Edit Exam - College Management</title>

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
            max-width: 800px;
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

        <a href="index.php" class="active">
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


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>Edit Exam</h3>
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

            <div class="card shadow-sm form-card">

                <div class="card-header">

                    <h5 class="mb-0">
                        Edit Exam
                    </h5>

                </div>

                <div class="card-body">

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger">
                            <?php
                            echo htmlspecialchars($error);
                            ?>
                        </div>

                    <?php endif; ?>


                    <form method="POST">

                        <input
                            type="hidden"
                            name="id"
                            value="<?php echo $id; ?>"
                        >


                        <!-- EXAM NAME -->

                        <div class="mb-3">

                            <label class="form-label">
                                Exam Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="exam_name"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $exam_name
                                    );
                                ?>"
                                required
                            >

                        </div>


                        <!-- SEMESTER -->

                        <div class="mb-3">

                            <label class="form-label">
                                Semester
                            </label>

                            <input
                                type="number"
                                name="semester"
                                class="form-control"
                                min="1"
                                value="<?php
                                    echo htmlspecialchars(
                                        $semester ?? ""
                                    );
                                ?>"
                            >

                        </div>


                        <!-- EXAM DATE -->

                        <div class="mb-3">

                            <label class="form-label">
                                Exam Date
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="exam_date"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $exam_date ?? ""
                                    );
                                ?>"
                                required
                            >

                        </div>


                        <!-- BUTTONS -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Update Exam
                            </button>

                            <a
                                href="view.php?id=<?php echo $id; ?>"
                                class="btn btn-info text-white"
                            >
                                View
                            </a>

                            <a
                                href="index.php"
                                class="btn btn-secondary"
                            >
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>