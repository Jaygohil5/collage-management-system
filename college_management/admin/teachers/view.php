<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn)) {
    $conn = $mysqli ?? null;
}

/* Check Teacher ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$teacher_id = (int) $_GET["id"];

/* Get Teacher */

$sql = "
    SELECT *
    FROM teachers
    WHERE id = ?
    LIMIT 1
";

if (!$conn instanceof mysqli) {
    die("Database connection is unavailable.");
}

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $teacher_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

/* Teacher Not Found */

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$teacher = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Teacher</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css"
    >

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">
        College Management
    </div>

    <a href="../dashboard.php">
        🏠 Dashboard
    </a>

    <a href="../students/index.php">
        👨‍🎓 Students
    </a>

    <a href="../courses/index.php">
        🎓 Courses
    </a>

    <a href="index.php">
        👨‍🏫 Teachers
    </a>

    <a href="#">
        📚 Subjects
    </a>

    <a href="#">
        🕐 Lectures
    </a>

    <a href="#">
        📋 Attendance
    </a>

    <a href="#">
        📝 Exams
    </a>

    <a href="#">
        📊 Results
    </a>

    <a href="#">
        📢 Notices
    </a>

    <a href="../logout.php">
        🚪 Logout
    </a>

</div>


<!-- Main Content -->

<div class="main-content">

    <!-- Topbar -->

    <div class="topbar">

        <h4>Teacher Details</h4>

        <span>
            Welcome,
            <strong>
                <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
            </strong>
        </span>

    </div>


    <!-- Content -->

    <div class="dashboard-content">

        <div class="card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h5 class="mb-0">
                        Teacher Information
                    </h5>

                    <span
                        class="badge <?php echo $teacher["status"] === "Active" ? "bg-success" : "bg-danger"; ?>"
                    >
                        <?php echo htmlspecialchars($teacher["status"]); ?>
                    </span>

                </div>


                <div class="row">

                    <!-- Teacher Name -->

                    <div class="col-md-6 mb-4">

                        <strong>Teacher Name</strong>

                        <div class="mt-1">
                            <?php
                            echo htmlspecialchars(
                                $teacher["teacher_name"]
                            );
                            ?>
                        </div>

                    </div>


                    <!-- Email -->

                    <div class="col-md-6 mb-4">

                        <strong>Email</strong>

                        <div class="mt-1">
                            <?php
                            echo !empty($teacher["email"])
                                ? htmlspecialchars($teacher["email"])
                                : "-";
                            ?>
                        </div>

                    </div>


                    <!-- Phone -->

                    <div class="col-md-6 mb-4">

                        <strong>Phone</strong>

                        <div class="mt-1">
                            <?php
                            echo !empty($teacher["phone"])
                                ? htmlspecialchars($teacher["phone"])
                                : "-";
                            ?>
                        </div>

                    </div>


                    <!-- Qualification -->

                    <div class="col-md-6 mb-4">

                        <strong>Qualification</strong>

                        <div class="mt-1">
                            <?php
                            echo !empty($teacher["qualification"])
                                ? htmlspecialchars($teacher["qualification"])
                                : "-";
                            ?>
                        </div>

                    </div>


                    <!-- Department -->

                    <div class="col-md-6 mb-4">

                        <strong>Department</strong>

                        <div class="mt-1">
                            <?php
                            echo !empty($teacher["department"])
                                ? htmlspecialchars($teacher["department"])
                                : "-";
                            ?>
                        </div>

                    </div>


                    <!-- Joining Date -->

                    <div class="col-md-6 mb-4">

                        <strong>Joining Date</strong>

                        <div class="mt-1">

                            <?php

                            if (!empty($teacher["joining_date"])) {

                                echo date(
                                    "d-m-Y",
                                    strtotime($teacher["joining_date"])
                                );

                            } else {

                                echo "-";

                            }

                            ?>

                        </div>

                    </div>


                    <!-- Teacher ID -->

                    <div class="col-md-6 mb-4">

                        <strong>Teacher ID</strong>

                        <div class="mt-1">
                            <?php
                            echo htmlspecialchars(
                                $teacher["id"]
                            );
                            ?>
                        </div>

                    </div>


                    <!-- Created Date -->

                    <div class="col-md-6 mb-4">

                        <strong>Created At</strong>

                        <div class="mt-1">

                            <?php

                            if (!empty($teacher["created_at"])) {

                                echo date(
                                    "d-m-Y h:i A",
                                    strtotime($teacher["created_at"])
                                );

                            } else {

                                echo "-";

                            }

                            ?>

                        </div>

                    </div>

                </div>


                <!-- Buttons -->

                <div class="mt-3">

                    <a
                        href="edit.php?id=<?php echo $teacher["id"]; ?>"
                        class="btn btn-warning"
                    >
                        Edit Teacher
                    </a>

                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >
                        Back to Teachers
                    </a>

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