<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

$conn = $conn ?? $connection ?? $con ?? null;

if (!$conn instanceof mysqli) {
    die("Database connection unavailable.");
}

$message = "";
$message_type = "";


// ==========================================
// GET COURSES
// ==========================================

$courses = mysqli_query(
    $conn,
    "SELECT id, course_name, course_code
     FROM courses
     ORDER BY course_name ASC"
);


// ==========================================
// FORM SUBMISSION
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $enrollment_no = trim($_POST["enrollment_no"] ?? "");
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $course_id = $_POST["course_id"] ?? "";
    $semester = $_POST["semester"] ?? "";
    $division = trim($_POST["division"] ?? "");
    $admission_date = $_POST["admission_date"] ?? "";
    $status = $_POST["status"] ?? "Active";

    $profile_image = NULL;


    // ==========================================
    // BASIC VALIDATION
    // ==========================================

    if (
        $enrollment_no === "" ||
        $first_name === "" ||
        $last_name === "" ||
        $course_id === "" ||
        $semester === "" ||
        $division === ""
    ) {

        $message = "Please fill all required fields.";
        $message_type = "danger";

    } elseif (
        $email !== "" &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } else {


        // ==========================================
        // CHECK DUPLICATE ENROLLMENT
        // ==========================================

        $check_sql = "
            SELECT id
            FROM students
            WHERE enrollment_no = ?
            LIMIT 1
        ";

        $check_stmt = mysqli_prepare(
            $conn,
            $check_sql
        );

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $enrollment_no
        );

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result(
            $check_stmt
        );


        if (mysqli_num_rows($check_result) > 0) {

            $message = "Enrollment number already exists.";
            $message_type = "danger";

        } else {


            // ==========================================
            // PROFILE IMAGE UPLOAD
            // ==========================================

            if (
                isset($_FILES["profile_image"]) &&
                $_FILES["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {

                if (
                    $_FILES["profile_image"]["error"]
                    !== UPLOAD_ERR_OK
                ) {

                    $message = "There was an error uploading the image.";
                    $message_type = "danger";

                } else {

                    $allowed_types = [
                        "image/jpeg",
                        "image/png",
                        "image/webp"
                    ];

                    $file_type = mime_content_type(
                        $_FILES["profile_image"]["tmp_name"]
                    );

                    $file_size =
                        $_FILES["profile_image"]["size"];


                    if (!in_array(
                        $file_type,
                        $allowed_types,
                        true
                    )) {

                        $message =
                            "Only JPG, PNG and WEBP images are allowed.";

                        $message_type = "danger";

                    } elseif ($file_size > 2 * 1024 * 1024) {

                        $message =
                            "Profile image must be less than 2 MB.";

                        $message_type = "danger";

                    } else {

                        $extension = strtolower(
                            pathinfo(
                                $_FILES["profile_image"]["name"],
                                PATHINFO_EXTENSION
                            )
                        );

                        $new_filename =
                            uniqid("student_", true)
                            . "."
                            . $extension;

                        $upload_dir =
                            "../../assets/images/";

                        if (!is_dir($upload_dir)) {
                            mkdir(
                                $upload_dir,
                                0755,
                                true
                            );
                        }

                        $upload_path =
                            $upload_dir
                            . $new_filename;


                        if (
                            move_uploaded_file(
                                $_FILES["profile_image"]["tmp_name"],
                                $upload_path
                            )
                        ) {

                            $profile_image =
                                $new_filename;

                        } else {

                            $message =
                                "Failed to save profile image.";

                            $message_type = "danger";
                        }
                    }
                }
            }


            // ==========================================
            // INSERT STUDENT
            // ==========================================

            if ($message === "") {

                $sql = "
                    INSERT INTO students (
                        enrollment_no,
                        first_name,
                        last_name,
                        gender,
                        dob,
                        email,
                        phone,
                        address,
                        course_id,
                        semester,
                        division,
                        admission_date,
                        profile_image,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt = mysqli_prepare(
                    $conn,
                    $sql
                );


                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssssssisssss",
                    $enrollment_no,
                    $first_name,
                    $last_name,
                    $gender,
                    $dob,
                    $email,
                    $phone,
                    $address,
                    $course_id,
                    $semester,
                    $division,
                    $admission_date,
                    $profile_image,
                    $status
                );


                if (mysqli_stmt_execute($stmt)) {

                    header(
                        "Location: index.php?success=student_added"
                    );

                    exit();

                } else {

                    // Delete uploaded image if database insert fails
                    if (
                        $profile_image !== NULL &&
                        file_exists(
                            "../../assets/images/"
                            . $profile_image
                        )
                    ) {

                        unlink(
                            "../../assets/images/"
                            . $profile_image
                        );
                    }

                    $message =
                        "Error adding student: "
                        . mysqli_stmt_error($stmt);

                    $message_type = "danger";
                }
            }
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Student</title>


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


    <a href="#">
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
            Add Student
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


        <div class="mb-4">

            <h3>
                Add New Student
            </h3>

            <p class="text-muted">
                Enter student information below.
            </p>

        </div>


        <!-- MESSAGE -->

        <?php if ($message !== "") { ?>

            <div class="alert alert-<?php
                echo $message_type;
            ?>">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php } ?>


        <!-- FORM -->

        <div class="dashboard-table">

            <form
                method="POST"
                action="add.php"
                enctype="multipart/form-data"
            >


                <!-- ==============================
                     PERSONAL INFORMATION
                =============================== -->

                <h5 class="mb-3">
                    Personal Information
                </h5>


                <div class="row g-3">


                    <!-- Enrollment -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Enrollment Number
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="enrollment_no"
                            class="form-control"
                            required
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["enrollment_no"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- First Name -->

                    <div class="col-md-6">

                        <label class="form-label">
                            First Name
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="first_name"
                            class="form-control"
                            required
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["first_name"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Last Name -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Last Name
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="last_name"
                            class="form-control"
                            required
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["last_name"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Gender -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Gender
                        </label>

                        <select
                            name="gender"
                            class="form-select"
                        >

                            <option value="">
                                Select Gender
                            </option>

                            <option value="Male">
                                Male
                            </option>

                            <option value="Female">
                                Female
                            </option>

                            <option value="Other">
                                Other
                            </option>

                        </select>

                    </div>


                    <!-- DOB -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            name="dob"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["dob"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Email -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["email"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Phone -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            maxlength="20"
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["phone"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Address -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="1"
                        ><?php
                            echo htmlspecialchars(
                                $_POST["address"]
                                ?? ""
                            );
                        ?></textarea>

                    </div>

                </div>


                <hr class="my-4">


                <!-- ==============================
                     ACADEMIC INFORMATION
                =============================== -->

                <h5 class="mb-3">
                    Academic Information
                </h5>


                <div class="row g-3">


                    <!-- Course -->

                    <div class="col-md-6">

                        <label class="form-label">

                            Course
                            <span class="text-danger">*</span>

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

                            if ($courses) {

                                while (
                                    $course =
                                    mysqli_fetch_assoc($courses)
                                ) {

                            ?>

                                <option
                                    value="<?php
                                        echo $course["id"];
                                    ?>"
                                    <?php

                                    if (
                                        isset(
                                            $_POST["course_id"]
                                        ) &&
                                        $_POST["course_id"]
                                        == $course["id"]
                                    ) {

                                        echo "selected";
                                    }

                                    ?>
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $course["course_name"]
                                        . " ("
                                        . $course["course_code"]
                                        . ")"
                                    );

                                    ?>

                                </option>

                            <?php

                                }

                            }

                            ?>

                        </select>


                        <?php

                        if (
                            !$courses ||
                            mysqli_num_rows($courses) === 0
                        ) {

                        ?>

                            <small class="text-danger">

                                No courses available.
                                Please create a course first.

                            </small>

                        <?php

                        }

                        ?>

                    </div>


                    <!-- Semester -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Semester
                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="semester"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select
                            </option>

                            <?php

                            for (
                                $i = 1;
                                $i <= 8;
                                $i++
                            ) {

                            ?>

                                <option
                                    value="<?php echo $i; ?>"
                                    <?php

                                    if (
                                        isset(
                                            $_POST["semester"]
                                        ) &&
                                        $_POST["semester"]
                                        == $i
                                    ) {

                                        echo "selected";
                                    }

                                    ?>
                                >

                                    Semester
                                    <?php echo $i; ?>

                                </option>

                            <?php

                            }

                            ?>

                        </select>

                    </div>


                    <!-- Division -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Division
                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            name="division"
                            class="form-control"
                            placeholder="e.g. A"
                            required
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["division"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Admission Date -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Admission Date
                        </label>

                        <input
                            type="date"
                            name="admission_date"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $_POST["admission_date"]
                                    ?? ""
                                );
                            ?>"
                        >

                    </div>


                    <!-- Status -->

                    <div class="col-md-6">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select"
                        >

                            <option value="Active">
                                Active
                            </option>

                            <option value="Inactive">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>


                <hr class="my-4">


                <!-- ==============================
                     PROFILE PHOTO
                =============================== -->

                <h5 class="mb-3">
                    Profile Photo
                </h5>


                <div class="row">

                    <div class="col-md-6">

                        <label class="form-label">
                            Student Photo
                        </label>

                        <input
                            type="file"
                            name="profile_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            JPG, PNG or WEBP. Maximum 2 MB.
                        </small>

                    </div>

                </div>


                <hr class="my-4">


                <!-- BUTTONS -->

                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Save Student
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