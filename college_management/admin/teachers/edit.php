<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

$conn = null;
require_once "../../config/database.php";

if (!isset($conn) && isset($connection)) {
    $conn = $connection;
}
if (!isset($conn) && isset($mysqli)) {
    $conn = $mysqli;
}
if (!($conn instanceof mysqli)) {
    die("Database connection is unavailable.");
}

$error = "";

/* Check Teacher ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$teacher_id = (int) $_GET["id"];

/* Get Existing Teacher */

$sql = "
    SELECT *
    FROM teachers
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $teacher_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$teacher = mysqli_fetch_assoc($result);


/* Update Teacher */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $teacher_name = trim($_POST["teacher_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $joining_date = $_POST["joining_date"] ?? "";
    $status = $_POST["status"] ?? "Active";


    /* Validation */

    if ($teacher_name === "") {

        $error = "Teacher name is required.";

    } elseif (
        $email !== "" &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $error = "Please enter a valid email address.";

    }


    /* Update */

    if ($error === "") {

        $update_sql = "
            UPDATE teachers
            SET
                teacher_name = ?,
                email = ?,
                phone = ?,
                qualification = ?,
                department = ?,
                joining_date = ?,
                status = ?
            WHERE id = ?
        ";

        $update_stmt = mysqli_prepare(
            $conn,
            $update_sql
        );

        mysqli_stmt_bind_param(
            $update_stmt,
            "sssssssi",
            $teacher_name,
            $email,
            $phone,
            $qualification,
            $department,
            $joining_date,
            $status,
            $teacher_id
        );


        if (mysqli_stmt_execute($update_stmt)) {

            header(
                "Location: index.php?success=teacher_updated"
            );

            exit();

        } else {

            $error = "Failed to update teacher.";

        }

    }


    /* Keep Entered Values */

    $teacher["teacher_name"] = $teacher_name;
    $teacher["email"] = $email;
    $teacher["phone"] = $phone;
    $teacher["qualification"] = $qualification;
    $teacher["department"] = $department;
    $teacher["joining_date"] = $joining_date;
    $teacher["status"] = $status;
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

    <title>Edit Teacher</title>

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

        <h4>
            Edit Teacher
        </h4>

        <span>

            Welcome,

            <strong>
                <?php
                echo htmlspecialchars(
                    $_SESSION["admin_username"]
                );
                ?>
            </strong>

        </span>

    </div>


    <!-- Content -->

    <div class="dashboard-content">

        <div class="card">

            <div class="card-body">

                <h5 class="mb-4">
                    Edit Teacher Information
                </h5>


                <!-- Error -->

                <?php if ($error !== ""): ?>

                    <div class="alert alert-danger">

                        <?php
                        echo htmlspecialchars($error);
                        ?>

                    </div>

                <?php endif; ?>


                <form method="POST">

                    <div class="row">


                        <!-- Teacher Name -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Teacher Name

                                <span class="text-danger">
                                    *
                                </span>

                            </label>

                            <input
                                type="text"
                                name="teacher_name"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $teacher["teacher_name"]
                                    );
                                ?>"
                                required
                            >

                        </div>


                        <!-- Email -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $teacher["email"] ?? ""
                                    );
                                ?>"
                            >

                        </div>


                        <!-- Phone -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Phone
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $teacher["phone"] ?? ""
                                    );
                                ?>"
                            >

                        </div>


                        <!-- Qualification -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Qualification
                            </label>

                            <input
                                type="text"
                                name="qualification"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $teacher["qualification"] ?? ""
                                    );
                                ?>"
                            >

                        </div>


                        <!-- Department -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Department
                            </label>

                            <input
                                type="text"
                                name="department"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $teacher["department"] ?? ""
                                    );
                                ?>"
                            >

                        </div>


                        <!-- Joining Date -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Joining Date
                            </label>

                            <input
                                type="date"
                                name="joining_date"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $teacher["joining_date"] ?? ""
                                    );
                                ?>"
                            >

                        </div>


                        <!-- Status -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option
                                    value="Active"
                                    <?php
                                    echo $teacher["status"] === "Active"
                                        ? "selected"
                                        : "";
                                    ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="Inactive"
                                    <?php
                                    echo $teacher["status"] === "Inactive"
                                        ? "selected"
                                        : "";
                                    ?>
                                >
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>


                    <!-- Buttons -->

                    <div class="mt-3">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update Teacher
                        </button>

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


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>