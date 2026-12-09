<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";


/* Get Subject ID */

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* Get Subject Details */

$sql = "
    SELECT
        subjects.*,
        courses.course_name,
        teachers.teacher_name
    FROM subjects
    LEFT JOIN courses
        ON subjects.course_id = courses.id
    LEFT JOIN teachers
        ON subjects.teacher_id = teachers.id
    WHERE subjects.id = ?
";

$stmt = mysqli_prepare($GLOBALS["conn"], $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$subject = mysqli_fetch_assoc($result);


/* Subject Not Found */

if (!$subject) {
    header("Location: index.php");
    exit();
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

    <title>View Subject</title>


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
            Subject Details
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


        <div class="card">

            <div class="card-body">


                <div
                    class="d-flex justify-content-between align-items-center mb-4"
                >

                    <h5 class="mb-0">
                        Subject Information
                    </h5>


                    <div>

                        <a
                            href="edit.php?id=<?php
                            echo $subject["id"];
                            ?>"
                            class="btn btn-warning"
                        >
                            Edit
                        </a>


                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Back
                        </a>

                    </div>

                </div>



                <!-- Subject Details -->

                <div class="table-responsive">

                    <table
                        class="table table-bordered"
                    >

                        <tr>

                            <th width="30%">
                                Subject Name
                            </th>

                            <td>
                                <?php

                                echo htmlspecialchars(
                                    $subject["subject_name"]
                                );

                                ?>
                            </td>

                        </tr>


                        <tr>

                            <th>
                                Subject Code
                            </th>

                            <td>
                                <?php

                                echo htmlspecialchars(
                                    $subject["subject_code"]
                                );

                                ?>
                            </td>

                        </tr>


                        <tr>

                            <th>
                                Course
                            </th>

                            <td>

                                <?php

                                echo !empty(
                                    $subject["course_name"]
                                )
                                    ? htmlspecialchars(
                                        $subject["course_name"]
                                    )
                                    : "-";

                                ?>

                            </td>

                        </tr>


                        <tr>

                            <th>
                                Semester
                            </th>

                            <td>

                                <?php

                                echo !empty(
                                    $subject["semester"]
                                )
                                    ? htmlspecialchars(
                                        $subject["semester"]
                                    )
                                    : "-";

                                ?>

                            </td>

                        </tr>


                        <tr>

                            <th>
                                Teacher
                            </th>

                            <td>

                                <?php

                                echo !empty(
                                    $subject["teacher_name"]
                                )
                                    ? htmlspecialchars(
                                        $subject["teacher_name"]
                                    )
                                    : "-";

                                ?>

                            </td>

                        </tr>


                        <tr>

                            <th>
                                Subject ID
                            </th>

                            <td>
                                <?php
                                echo $subject["id"];
                                ?>
                            </td>

                        </tr>

                    </table>

                </div>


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