<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";


// ==========================================
// GET STUDENT ID
// ==========================================

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$student_id = (int) $_GET["id"];


// ==========================================
// GET STUDENT DETAILS
// ==========================================

$sql = "
    SELECT
        s.*,
        c.course_name,
        c.course_code
    FROM students s
    LEFT JOIN courses c
        ON s.course_id = c.id
    WHERE s.id = ?
    LIMIT 1
";

global $conn;
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


// ==========================================
// CHECK STUDENT
// ==========================================

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$student = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Student Details
    </title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css">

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


    <a href="index.php">
        👨‍🎓 Students
    </a>


    <a href="#">
        👨‍🏫 Teachers
    </a>


    <a href="/courses/index.php">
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
            Student Details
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


    <!-- PAGE CONTENT -->

    <div class="dashboard-content">


        <!-- PAGE HEADER -->

        <div class="d-flex justify-content-between
                    align-items-center mb-4">

            <div>

                <h3>
                    Student Profile
                </h3>

                <p class="text-muted mb-0">
                    View complete student information
                </p>

            </div>


            <div>

                <a
                    href="edit.php?id=<?php
                        echo $student["id"];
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


        <!-- ==========================================
             STUDENT PROFILE
        ========================================== -->

        <div class="dashboard-table">


            <div class="row">


                <!-- PROFILE IMAGE -->

                <div class="col-md-3 text-center">

                    <?php

                    if (
                        !empty(
                            $student["profile_image"]
                        )
                    ) {

                        $image_path =
                            "../../assets/images/"
                            . $student["profile_image"];

                    ?>

                        <img
                            src="<?php
                                echo htmlspecialchars(
                                    $image_path
                                );
                            ?>"
                            alt="Student Photo"
                            class="img-fluid rounded"
                            style="
                                width: 180px;
                                height: 180px;
                                object-fit: cover;
                            "
                        >

                    <?php

                    } else {

                    ?>

                        <div
                            class="d-flex
                                   align-items-center
                                   justify-content-center"
                            style="
                                width: 180px;
                                height: 180px;
                                margin: auto;
                                background: #e9ecef;
                                border-radius: 10px;
                                font-size: 60px;
                            "
                        >
                            👤
                        </div>

                    <?php

                    }

                    ?>


                    <h5 class="mt-3">

                        <?php

                        echo htmlspecialchars(
                            $student["first_name"]
                            . " "
                            . $student["last_name"]
                        );

                        ?>

                    </h5>


                    <?php

                    if (
                        $student["status"]
                        === "Active"
                    ) {

                    ?>

                        <span class="badge bg-success">
                            Active
                        </span>

                    <?php

                    } else {

                    ?>

                        <span class="badge bg-secondary">
                            Inactive
                        </span>

                    <?php

                    }

                    ?>

                </div>


                <!-- BASIC INFORMATION -->

                <div class="col-md-9">


                    <h5 class="mb-3">
                        Basic Information
                    </h5>


                    <div class="row g-3">


                        <div class="col-md-6">

                            <strong>
                                Enrollment Number
                            </strong>

                            <p class="text-muted">

                                <?php

                                echo htmlspecialchars(
                                    $student["enrollment_no"]
                                );

                                ?>

                            </p>

                        </div>


                        <div class="col-md-6">

                            <strong>
                                Full Name
                            </strong>

                            <p class="text-muted">

                                <?php

                                echo htmlspecialchars(
                                    $student["first_name"]
                                    . " "
                                    . $student["last_name"]
                                );

                                ?>

                            </p>

                        </div>


                        <div class="col-md-6">

                            <strong>
                                Gender
                            </strong>

                            <p class="text-muted">

                                <?php

                                echo htmlspecialchars(
                                    $student["gender"]
                                    ?: "Not provided"
                                );

                                ?>

                            </p>

                        </div>


                        <div class="col-md-6">

                            <strong>
                                Date of Birth
                            </strong>

                            <p class="text-muted">

                                <?php

                                if (
                                    !empty(
                                        $student["dob"]
                                    )
                                ) {

                                    echo date(
                                        "d-m-Y",
                                        strtotime(
                                            $student["dob"]
                                        )
                                    );

                                } else {

                                    echo "Not provided";

                                }

                                ?>

                            </p>

                        </div>


                        <div class="col-md-6">

                            <strong>
                                Email
                            </strong>

                            <p class="text-muted">

                                <?php

                                echo htmlspecialchars(
                                    $student["email"]
                                    ?: "Not provided"
                                );

                                ?>

                            </p>

                        </div>


                        <div class="col-md-6">

                            <strong>
                                Phone
                            </strong>

                            <p class="text-muted">

                                <?php

                                echo htmlspecialchars(
                                    $student["phone"]
                                    ?: "Not provided"
                                );

                                ?>

                            </p>

                        </div>


                        <div class="col-12">

                            <strong>
                                Address
                            </strong>

                            <p class="text-muted">

                                <?php

                                echo nl2br(
                                    htmlspecialchars(
                                        $student["address"]
                                        ?: "Not provided"
                                    )
                                );

                                ?>

                            </p>

                        </div>


                    </div>

                </div>

            </div>


            <hr class="my-4">


            <!-- ======================================
                 ACADEMIC INFORMATION
            ======================================= -->

            <h5 class="mb-3">
                Academic Information
            </h5>


            <div class="row g-4">


                <div class="col-md-3">

                    <strong>
                        Course
                    </strong>

                    <p class="text-muted">

                        <?php

                        echo htmlspecialchars(
                            $student["course_name"]
                            ?? "Not provided"
                        );

                        ?>

                    </p>

                </div>


                <div class="col-md-3">

                    <strong>
                        Course Code
                    </strong>

                    <p class="text-muted">

                        <?php

                        echo htmlspecialchars(
                            $student["course_code"]
                            ?? "Not provided"
                        );

                        ?>

                    </p>

                </div>


                <div class="col-md-3">

                    <strong>
                        Semester
                    </strong>

                    <p class="text-muted">

                        <?php

                        echo htmlspecialchars(
                            $student["semester"]
                            ?? "Not provided"
                        );

                        ?>

                    </p>

                </div>


                <div class="col-md-3">

                    <strong>
                        Division
                    </strong>

                    <p class="text-muted">

                        <?php

                        echo htmlspecialchars(
                            $student["division"]
                            ?? "Not provided"
                        );

                        ?>

                    </p>

                </div>


                <div class="col-md-6">

                    <strong>
                        Admission Date
                    </strong>

                    <p class="text-muted">

                        <?php

                        if (
                            !empty(
                                $student["admission_date"]
                            )
                        ) {

                            echo date(
                                "d-m-Y",
                                strtotime(
                                    $student["admission_date"]
                                )
                            );

                        } else {

                            echo "Not provided";

                        }

                        ?>

                    </p>

                </div>


                <div class="col-md-6">

                    <strong>
                        Student Status
                    </strong>

                    <p>

                        <?php

                        if (
                            $student["status"]
                            === "Active"
                        ) {

                            echo
                            '<span class="badge bg-success">
                                Active
                            </span>';

                        } else {

                            echo
                            '<span class="badge bg-secondary">
                                Inactive
                            </span>';

                        }

                        ?>

                    </p>

                </div>


            </div>


            <hr class="my-4">


            <!-- ======================================
                 SYSTEM INFORMATION
            ======================================= -->

            <h5 class="mb-3">
                System Information
            </h5>


            <div class="row">


                <div class="col-md-6">

                    <strong>
                        Student ID
                    </strong>

                    <p class="text-muted">

                        <?php

                        echo htmlspecialchars(
                            $student["id"]
                        );

                        ?>

                    </p>

                </div>


                <div class="col-md-6">

                    <strong>
                        Created At
                    </strong>

                    <p class="text-muted">

                        <?php

                        if (
                            !empty(
                                $student["created_at"]
                            )
                        ) {

                            echo date(
                                "d-m-Y h:i A",
                                strtotime(
                                    $student["created_at"]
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

    </div>

</div>


</body>

</html>