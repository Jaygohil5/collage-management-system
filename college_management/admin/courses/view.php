<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn) || !$conn) {
    die("Database connection is unavailable.");
}


// ==========================================
// GET COURSE ID
// ==========================================

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$course_id = (int) $_GET["id"];


// ==========================================
// GET COURSE DETAILS
// ==========================================

$sql = "
    SELECT *
    FROM courses
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $course_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


// ==========================================
// CHECK COURSE
// ==========================================

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$course = mysqli_fetch_assoc($result);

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
        Course Details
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
            Course Details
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
                        Course Details
                    </h3>

                    <p class="text-muted mb-0">
                        View complete course information
                    </p>

                </div>


                <div>

                    <a
                        href="edit.php?id=<?php
                            echo $course["id"];
                        ?>"
                        class="btn btn-warning"
                    >
                        ✏️ Edit
                    </a>


                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >
                        ← Back
                    </a>

                </div>

            </div>


            <!-- ==================================
                 COURSE INFORMATION
            =================================== -->

            <div class="row g-4">


                <!-- COURSE NAME -->

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h6 class="text-muted">
                            Course Name
                        </h6>

                        <h4>

                            <?php

                            echo htmlspecialchars(
                                $course["course_name"]
                            );

                            ?>

                        </h4>

                    </div>

                </div>


                <!-- COURSE CODE -->

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h6 class="text-muted">
                            Course Code
                        </h6>

                        <h4>

                            <span
                                class="badge bg-primary"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $course["course_code"]
                                );

                                ?>

                            </span>

                        </h4>

                    </div>

                </div>


                <!-- DURATION -->

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h6 class="text-muted">
                            Duration
                        </h6>

                        <p class="fs-5 mb-0">

                            <?php

                            echo htmlspecialchars(
                                $course["duration"]
                                ?: "Not provided"
                            );

                            ?>

                        </p>

                    </div>

                </div>


                <!-- COURSE ID -->

                <div class="col-md-6">

                    <div class="border rounded p-4 h-100">

                        <h6 class="text-muted">
                            Course ID
                        </h6>

                        <p class="fs-5 mb-0">

                            <?php

                            echo htmlspecialchars(
                                $course["id"]
                            );

                            ?>

                        </p>

                    </div>

                </div>


                <!-- DESCRIPTION -->

                <div class="col-12">

                    <div class="border rounded p-4">

                        <h6 class="text-muted">
                            Description
                        </h6>

                        <p class="mb-0">

                            <?php

                            if (
                                !empty(
                                    $course["description"]
                                )
                            ) {

                                echo nl2br(
                                    htmlspecialchars(
                                        $course["description"]
                                    )
                                );

                            } else {

                                echo "No description provided.";

                            }

                            ?>

                        </p>

                    </div>

                </div>


                <!-- CREATED DATE -->

                <div class="col-12">

                    <div class="border rounded p-4">

                        <h6 class="text-muted">
                            Created At
                        </h6>

                        <p class="mb-0">

                            <?php

                            if (
                                !empty(
                                    $course["created_at"]
                                )
                            ) {

                                echo date(
                                    "d-m-Y h:i A",
                                    strtotime(
                                        $course["created_at"]
                                    )
                                );

                            } else {

                                echo "Not available";

                            }

                            ?>

                        </p>

                    </div>

                </div>


            </div>


            <!-- BOTTOM BUTTONS -->

            <div class="mt-4">

                <a
                    href="edit.php?id=<?php
                        echo $course["id"];
                    ?>"
                    class="btn btn-warning"
                >
                    ✏️ Edit Course
                </a>


                <a
                    href="index.php"
                    class="btn btn-secondary"
                >
                    ← Back to Courses
                </a>

            </div>


        </div>

    </div>

</div>


</body>

</html>