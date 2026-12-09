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

$error = "";


// ==========================================
// ADD COURSE
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $course_name = trim($_POST["course_name"] ?? "");
    $course_code = trim($_POST["course_code"] ?? "");
    $duration = trim($_POST["duration"] ?? "");
    $description = trim($_POST["description"] ?? "");


    // ======================================
    // VALIDATION
    // ======================================

    if ($course_name === "" || $course_code === "") {

        $error =
            "Course Name and Course Code are required.";

    }


    // ======================================
    // CHECK DUPLICATE COURSE CODE
    // ======================================

    if ($error === "") {

        $check_sql = "
            SELECT id
            FROM courses
            WHERE course_code = ?
            LIMIT 1
        ";

        $check_stmt = mysqli_prepare(
            $conn,
            $check_sql
        );

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $course_code
        );

        mysqli_stmt_execute($check_stmt);

        $check_result =
            mysqli_stmt_get_result($check_stmt);

        if (
            $check_result &&
            mysqli_num_rows($check_result) > 0
        ) {

            $error =
                "This course code already exists.";

        }
    }


    // ======================================
    // INSERT COURSE
    // ======================================

    if ($error === "") {

        $sql = "
            INSERT INTO courses
            (
                course_name,
                course_code,
                duration,
                description
            )
            VALUES (?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare(
            $conn,
            $sql
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $course_name,
            $course_code,
            $duration,
            $description
        );


        if (mysqli_stmt_execute($stmt)) {

            header(
                "Location: index.php?success=course_added"
            );

            exit();

        } else {

            $error =
                "Failed to add course.";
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

    <title>
        Add Course
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css"
    >

</head>


<body>


<!-- ==========================================
     SIDEBAR
========================================== -->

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


    <a href="#">
        👨‍🏫 Teachers
    </a>


    <a href="index.php">
        🎓 Courses
    </a>


    <a href="#">
        📚 Subjects
    </a>


    <a href="#">
        🗓 Lectures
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


<!-- ==========================================
     MAIN CONTENT
========================================== -->

<div class="main-content">


    <!-- TOP BAR -->

    <div class="topbar">

        <h4>
            Add Course
        </h4>


        <div>

            Welcome,
            <strong>

                <?php

                echo htmlspecialchars(
                    $_SESSION["admin_username"]
                );

                ?>

            </strong>

        </div>

    </div>


    <!-- CONTENT -->

    <div class="dashboard-content">


        <div class="dashboard-table">


            <!-- HEADER -->

            <div class="d-flex
                        justify-content-between
                        align-items-center
                        mb-4">

                <div>

                    <h3>
                        Add New Course
                    </h3>

                    <p class="text-muted mb-0">
                        Enter course information
                    </p>

                </div>


                <a
                    href="index.php"
                    class="btn btn-secondary"
                >
                    ← Back
                </a>

            </div>


            <!-- ERROR -->

            <?php if ($error !== ""): ?>

                <div class="alert alert-danger">

                    ❌

                    <?php

                    echo htmlspecialchars($error);

                    ?>

                </div>

            <?php endif; ?>


            <!-- FORM -->

            <form
                method="POST"
            >


                <!-- COURSE NAME -->

                <div class="mb-3">

                    <label class="form-label">

                        Course Name
                        <span class="text-danger">
                            *
                        </span>

                    </label>


                    <input
                        type="text"
                        name="course_name"
                        class="form-control"
                        placeholder="Example: Bachelor of Computer Applications"
                        value="<?php

                            echo htmlspecialchars(
                                $_POST["course_name"]
                                ?? ""
                            );

                        ?>"
                        required
                    >

                </div>


                <!-- COURSE CODE -->

                <div class="mb-3">

                    <label class="form-label">

                        Course Code
                        <span class="text-danger">
                            *
                        </span>

                    </label>


                    <input
                        type="text"
                        name="course_code"
                        class="form-control"
                        placeholder="Example: BCA"
                        value="<?php

                            echo htmlspecialchars(
                                $_POST["course_code"]
                                ?? ""
                            );

                        ?>"
                        required
                    >

                    <small class="text-muted">
                        Course code must be unique.
                    </small>

                </div>


                <!-- DURATION -->

                <div class="mb-3">

                    <label class="form-label">
                        Duration
                    </label>


                    <input
                        type="text"
                        name="duration"
                        class="form-control"
                        placeholder="Example: 3 Years"
                        value="<?php

                            echo htmlspecialchars(
                                $_POST["duration"]
                                ?? ""
                            );

                        ?>"
                    >

                </div>


                <!-- DESCRIPTION -->

                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>


                    <textarea
                        name="description"
                        class="form-control"
                        rows="5"
                        placeholder="Enter course description..."
                    ><?php

                        echo htmlspecialchars(
                            $_POST["description"]
                            ?? ""
                        );

                    ?></textarea>

                </div>


                <!-- BUTTONS -->

                <div class="mt-4">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        💾 Save Course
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


</body>

</html>