<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Normalize common database connection variable names.
$conn = $conn ?? $connection ?? $con ?? null;
if (!$conn instanceof mysqli) {
    die("Database connection is unavailable.");
}


/* Add Subject */

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $subject_name = trim($_POST["subject_name"] ?? "");
    $subject_code = trim($_POST["subject_code"] ?? "");
    $course_id = $_POST["course_id"] ?? "";
    $semester = $_POST["semester"] ?? "";
    $teacher_id = $_POST["teacher_id"] ?? "";


    /* Validation */

    if (
        $subject_name === "" ||
        $subject_code === "" ||
        $course_id === "" ||
        $semester === "" ||
        $teacher_id === ""
    ) {

        $error = "Please fill all required fields.";

    } else {

        /* Insert Subject */

        $sql = "
            INSERT INTO subjects
            (
                subject_name,
                subject_code,
                course_id,
                semester,
                teacher_id
            )
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssiii",
            $subject_name,
            $subject_code,
            $course_id,
            $semester,
            $teacher_id
        );


        if (mysqli_stmt_execute($stmt)) {

            header("Location: index.php?success=subject_added");
            exit();

        } else {

            $error = "Failed to add subject.";
        }
    }
}


/* Fetch Courses */

$course_sql = "
    SELECT id, course_name
    FROM courses
    ORDER BY course_name ASC
";

$course_result = mysqli_query($conn, $course_sql);


/* Fetch Teachers */

$teacher_sql = "
    SELECT id, teacher_name
    FROM teachers
    ORDER BY teacher_name ASC
";

$teacher_result = mysqli_query($conn, $teacher_sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Subject</title>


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


    <a href="../teachers/index.php">
        👨‍🏫 Teachers
    </a>


    <a href="index.php">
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
            Add Subject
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



    <!-- Dashboard Content -->

    <div class="dashboard-content">


        <!-- Error Message -->

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>



        <!-- Add Subject Card -->

        <div class="card">

            <div class="card-body">


                <h5 class="mb-4">
                    Add New Subject
                </h5>


                <form method="POST">


                    <!-- Subject Name -->

                    <div class="mb-3">

                        <label class="form-label">
                            Subject Name
                        </label>

                        <input
                            type="text"
                            name="subject_name"
                            class="form-control"
                            placeholder="Enter subject name"
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["subject_name"] ?? ""
                            );
                            ?>"
                            required
                        >

                    </div>



                    <!-- Subject Code -->

                    <div class="mb-3">

                        <label class="form-label">
                            Subject Code
                        </label>

                        <input
                            type="text"
                            name="subject_code"
                            class="form-control"
                            placeholder="Enter subject code"
                            value="<?php
                            echo htmlspecialchars(
                                $_POST["subject_code"] ?? ""
                            );
                            ?>"
                            required
                        >

                    </div>



                    <!-- Course -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course
                        </label>

                        <select
                            name="course_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Course
                            </option>


                            <?php

                            if (
                                $course_result &&
                                mysqli_num_rows($course_result) > 0
                            ):

                                while (
                                    $course =
                                    mysqli_fetch_assoc($course_result)
                                ):

                            ?>

                                <option
                                    value="<?php
                                    echo $course["id"];
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $course["course_name"]
                                    );
                                    ?>

                                </option>

                            <?php

                                endwhile;

                            endif;

                            ?>

                        </select>

                    </div>



                    <!-- Semester -->

                    <div class="mb-3">

                        <label class="form-label">
                            Semester
                        </label>

                        <select
                            name="semester"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Semester
                            </option>

                            <option value="1">
                                Semester 1
                            </option>

                            <option value="2">
                                Semester 2
                            </option>

                            <option value="3">
                                Semester 3
                            </option>

                            <option value="4">
                                Semester 4
                            </option>

                            <option value="5">
                                Semester 5
                            </option>

                            <option value="6">
                                Semester 6
                            </option>

                        </select>

                    </div>



                    <!-- Teacher -->

                    <div class="mb-4">

                        <label class="form-label">
                            Teacher
                        </label>

                        <select
                            name="teacher_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Teacher
                            </option>


                            <?php

                            if (
                                $teacher_result &&
                                mysqli_num_rows($teacher_result) > 0
                            ):

                                while (
                                    $teacher =
                                    mysqli_fetch_assoc($teacher_result)
                                ):

                            ?>

                                <option
                                    value="<?php
                                    echo $teacher["id"];
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $teacher["teacher_name"]
                                    );
                                    ?>

                                </option>

                            <?php

                                endwhile;

                            endif;

                            ?>

                        </select>

                    </div>



                    <!-- Buttons -->

                    <button
                        type="submit"
                        class="btn btn-success"
                    >
                        Add Subject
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



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>