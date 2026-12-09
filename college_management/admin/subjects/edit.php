<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Normalize common database connection variable names from the config.
$conn = $GLOBALS["conn"] ?? $GLOBALS["mysqli"] ?? $GLOBALS["connection"] ?? null;


/* Get Subject ID */

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* Get Existing Subject */

$sql = "
    SELECT *
    FROM subjects
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$subject = mysqli_fetch_assoc($result);


if (!$subject) {
    header("Location: index.php");
    exit();
}


$error = "";


/* Update Subject */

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

        /* Update Query */

        $sql = "
            UPDATE subjects
            SET
                subject_name = ?,
                subject_code = ?,
                course_id = ?,
                semester = ?,
                teacher_id = ?
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssiiii",
            $subject_name,
            $subject_code,
            $course_id,
            $semester,
            $teacher_id,
            $id
        );


        if (mysqli_stmt_execute($stmt)) {

            header(
                "Location: index.php?success=subject_updated"
            );

            exit();

        } else {

            $error = "Failed to update subject.";
        }
    }
}


/* Fetch Courses */

$course_sql = "
    SELECT id, course_name
    FROM courses
    ORDER BY course_name ASC
";

$course_result = mysqli_query(
    $conn,
    $course_sql
);


/* Fetch Teachers */

$teacher_sql = "
    SELECT id, teacher_name
    FROM teachers
    ORDER BY teacher_name ASC
";

$teacher_result = mysqli_query(
    $conn,
    $teacher_sql
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Subject</title>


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
            Edit Subject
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


        <!-- Error -->

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">

                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

        <?php endif; ?>



        <!-- Edit Subject Card -->

        <div class="card">

            <div class="card-body">


                <h5 class="mb-4">
                    Edit Subject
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
                            value="<?php

                            echo htmlspecialchars(
                                $_POST["subject_name"]
                                ?? $subject["subject_name"]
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
                            value="<?php

                            echo htmlspecialchars(
                                $_POST["subject_code"]
                                ?? $subject["subject_code"]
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
                                mysqli_num_rows(
                                    $course_result
                                ) > 0
                            ):

                                while (
                                    $course =
                                    mysqli_fetch_assoc(
                                        $course_result
                                    )
                                ):

                                    $selected_course =
                                        (
                                            isset(
                                                $_POST["course_id"]
                                            )
                                            ? $_POST["course_id"]
                                            : $subject["course_id"]
                                        ) == $course["id"]
                                        ? "selected"
                                        : "";

                            ?>

                                <option
                                    value="<?php
                                    echo $course["id"];
                                    ?>"
                                    <?php
                                    echo $selected_course;
                                    ?>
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


                            <?php

                            $selected_semester =
                                $_POST["semester"]
                                ?? $subject["semester"];

                            ?>


                            <option
                                value="1"
                                <?php
                                echo $selected_semester == 1
                                    ? "selected"
                                    : "";
                                ?>
                            >
                                Semester 1
                            </option>


                            <option
                                value="2"
                                <?php
                                echo $selected_semester == 2
                                    ? "selected"
                                    : "";
                                ?>
                            >
                                Semester 2
                            </option>


                            <option
                                value="3"
                                <?php
                                echo $selected_semester == 3
                                    ? "selected"
                                    : "";
                                ?>
                            >
                                Semester 3
                            </option>


                            <option
                                value="4"
                                <?php
                                echo $selected_semester == 4
                                    ? "selected"
                                    : "";
                                ?>
                            >
                                Semester 4
                            </option>


                            <option
                                value="5"
                                <?php
                                echo $selected_semester == 5
                                    ? "selected"
                                    : "";
                                ?>
                            >
                                Semester 5
                            </option>


                            <option
                                value="6"
                                <?php
                                echo $selected_semester == 6
                                    ? "selected"
                                    : "";
                                ?>
                            >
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
                                mysqli_num_rows(
                                    $teacher_result
                                ) > 0
                            ):

                                while (
                                    $teacher =
                                    mysqli_fetch_assoc(
                                        $teacher_result
                                    )
                                ):

                                    $selected_teacher =
                                        (
                                            isset(
                                                $_POST["teacher_id"]
                                            )
                                            ? $_POST["teacher_id"]
                                            : $subject["teacher_id"]
                                        ) == $teacher["id"]
                                        ? "selected"
                                        : "";

                            ?>

                                <option
                                    value="<?php
                                    echo $teacher["id"];
                                    ?>"
                                    <?php
                                    echo $selected_teacher;
                                    ?>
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
                        class="btn btn-warning"
                    >
                        Update Subject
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