<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

$conn = null;

if (!isset($conn) || $conn === null) {
    require_once __DIR__ . "/../../config/database.php";
}

if (!isset($conn) || $conn === null) {
    die("Database connection not available.");
}


// ==========================================
// GET STUDENT ID
// ==========================================

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$student_id = (int) $_GET["id"];


// ==========================================
// FETCH STUDENT
// ==========================================

$sql = "
    SELECT *
    FROM students
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$student = mysqli_fetch_assoc($result);


// ==========================================
// UPDATE STUDENT
// ==========================================

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $enrollment_no = trim($_POST["enrollment_no"] ?? "");
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $dob = $_POST["dob"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $course_id = !empty($_POST["course_id"])
        ? (int) $_POST["course_id"]
        : null;
    $semester = !empty($_POST["semester"])
        ? (int) $_POST["semester"]
        : null;
    $division = trim($_POST["division"] ?? "");
    $admission_date = $_POST["admission_date"] ?? "";
    $status = $_POST["status"] ?? "Active";


    // ======================================
    // VALIDATION
    // ======================================

    if (
        $enrollment_no === "" ||
        $first_name === "" ||
        $last_name === ""
    ) {
        $error = "Please fill all required fields.";
    }


    // Email validation

    if (
        $error === "" &&
        $email !== "" &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $error = "Please enter a valid email address.";
    }


    // ======================================
    // CHECK DUPLICATE ENROLLMENT
    // ======================================

    if ($error === "") {

        $check_sql = "
            SELECT id
            FROM students
            WHERE enrollment_no = ?
            AND id != ?
            LIMIT 1
        ";

        $check_stmt = mysqli_prepare(
            $conn,
            $check_sql
        );

        mysqli_stmt_bind_param(
            $check_stmt,
            "si",
            $enrollment_no,
            $student_id
        );

        mysqli_stmt_execute($check_stmt);

        $check_result =
            mysqli_stmt_get_result($check_stmt);

        if (
            $check_result &&
            mysqli_num_rows($check_result) > 0
        ) {
            $error =
                "This enrollment number already exists.";
        }
    }


    // ======================================
    // IMAGE UPLOAD
    // ======================================

    $profile_image = $student["profile_image"];

    if (
        $error === "" &&
        isset($_FILES["profile_image"]) &&
        $_FILES["profile_image"]["error"]
        === UPLOAD_ERR_OK
    ) {

        $allowed_types = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        $file_type =
            $_FILES["profile_image"]["type"];

        $file_size =
            $_FILES["profile_image"]["size"];

        if (!in_array($file_type, $allowed_types)) {

            $error =
                "Only JPG, PNG and WEBP images are allowed.";

        } elseif ($file_size > 2 * 1024 * 1024) {

            $error =
                "Image size must be less than 2MB.";

        } else {

            $extension =
                strtolower(
                    pathinfo(
                        $_FILES["profile_image"]["name"],
                        PATHINFO_EXTENSION
                    )
                );

            $new_name =
                "student_" .
                time() .
                "_" .
                uniqid() .
                "." .
                $extension;

            $upload_path =
                "../../assets/images/" .
                $new_name;


            if (
                move_uploaded_file(
                    $_FILES["profile_image"]["tmp_name"],
                    $upload_path
                )
            ) {

                // Delete old image

                if (
                    !empty($student["profile_image"])
                ) {

                    $old_image =
                        "../../assets/images/" .
                        $student["profile_image"];

                    if (
                        file_exists($old_image)
                    ) {
                        unlink($old_image);
                    }
                }

                $profile_image = $new_name;

            } else {

                $error =
                    "Failed to upload image.";
            }
        }
    }


    // ======================================
    // UPDATE DATABASE
    // ======================================

    if ($error === "") {

        $update_sql = "
            UPDATE students
            SET
                enrollment_no = ?,
                first_name = ?,
                last_name = ?,
                gender = ?,
                dob = ?,
                email = ?,
                phone = ?,
                address = ?,
                course_id = ?,
                semester = ?,
                division = ?,
                admission_date = ?,
                profile_image = ?,
                status = ?
            WHERE id = ?
        ";

        $update_stmt = mysqli_prepare(
            $conn,
            $update_sql
        );

        mysqli_stmt_bind_param(
            $update_stmt,
            "ssssssssisssssi",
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
            $status,
            $student_id
        );


        if (
            mysqli_stmt_execute($update_stmt)
        ) {

            header(
                "Location: index.php?success=student_updated"
            );

            exit();

        } else {

            $error =
                "Failed to update student.";
        }
    }


    // Keep entered values if error occurs

    $student["enrollment_no"] = $enrollment_no;
    $student["first_name"] = $first_name;
    $student["last_name"] = $last_name;
    $student["gender"] = $gender;
    $student["dob"] = $dob;
    $student["email"] = $email;
    $student["phone"] = $phone;
    $student["address"] = $address;
    $student["course_id"] = $course_id;
    $student["semester"] = $semester;
    $student["division"] = $division;
    $student["admission_date"] = $admission_date;
    $student["status"] = $status;
}


// ==========================================
// GET COURSES
// ==========================================

$courses_sql = "
    SELECT id, course_name, course_code
    FROM courses
    ORDER BY course_name ASC
";

$courses_result =
    mysqli_query($conn, $courses_sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Student</title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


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


    <div class="topbar">

        <h4>
            Edit Student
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


    <div class="dashboard-content">


        <div class="dashboard-table">


            <div class="d-flex
                        justify-content-between
                        align-items-center mb-4">

                <div>

                    <h3>
                        Edit Student
                    </h3>

                    <p class="text-muted">
                        Update student information
                    </p>

                </div>

                <a
                    href="index.php"
                    class="btn btn-secondary"
                >
                    ← Back
                </a>

            </div>


            <?php if ($error !== ""): ?>

                <div class="alert alert-danger">

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php endif; ?>


            <form
                method="POST"
                enctype="multipart/form-data"
            >


                <!-- =================================
                     PERSONAL INFORMATION
                ================================== -->

                <h5 class="mb-3">
                    Personal Information
                </h5>


                <div class="row g-3">


                    <div class="col-md-6">

                        <label class="form-label">
                            Enrollment Number *
                        </label>

                        <input
                            type="text"
                            name="enrollment_no"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $student["enrollment_no"]
                                );
                            ?>"
                            required
                        >

                    </div>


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

                            <option
                                value="Male"
                                <?php
                                if (
                                    $student["gender"]
                                    === "Male"
                                ) echo "selected";
                                ?>
                            >
                                Male
                            </option>

                            <option
                                value="Female"
                                <?php
                                if (
                                    $student["gender"]
                                    === "Female"
                                ) echo "selected";
                                ?>
                            >
                                Female
                            </option>

                            <option
                                value="Other"
                                <?php
                                if (
                                    $student["gender"]
                                    === "Other"
                                ) echo "selected";
                                ?>
                            >
                                Other
                            </option>

                        </select>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            First Name *
                        </label>

                        <input
                            type="text"
                            name="first_name"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $student["first_name"]
                                );
                            ?>"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Last Name *
                        </label>

                        <input
                            type="text"
                            name="last_name"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $student["last_name"]
                                );
                            ?>"
                            required
                        >

                    </div>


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
                                    $student["dob"]
                                );
                            ?>"
                        >

                    </div>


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
                                    $student["email"]
                                );
                            ?>"
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $student["phone"]
                                );
                            ?>"
                        >

                    </div>


                    <div class="col-md-6">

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
                                if (
                                    $student["status"]
                                    === "Active"
                                ) echo "selected";
                                ?>
                            >
                                Active
                            </option>

                            <option
                                value="Inactive"
                                <?php
                                if (
                                    $student["status"]
                                    === "Inactive"
                                ) echo "selected";
                                ?>
                            >
                                Inactive
                            </option>

                        </select>

                    </div>


                    <div class="col-12">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                        ><?php
                            echo htmlspecialchars(
                                $student["address"]
                            );
                        ?></textarea>

                    </div>

                </div>


                <hr class="my-4">


                <!-- =================================
                     ACADEMIC INFORMATION
                ================================== -->

                <h5 class="mb-3">
                    Academic Information
                </h5>


                <div class="row g-3">


                    <div class="col-md-4">

                        <label class="form-label">
                            Course
                        </label>

                        <select
                            name="course_id"
                            class="form-select"
                        >

                            <option value="">
                                Select Course
                            </option>


                            <?php

                            if ($courses_result) {

                                while (
                                    $course =
                                    mysqli_fetch_assoc(
                                        $courses_result
                                    )
                                ) {

                            ?>

                                <option
                                    value="<?php
                                        echo $course["id"];
                                    ?>"
                                    <?php
                                    if (
                                        (int)$student["course_id"]
                                        ===
                                        (int)$course["id"]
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

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            Semester
                        </label>

                        <select
                            name="semester"
                            class="form-select"
                        >

                            <option value="">
                                Select Semester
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
                                        (int)$student["semester"]
                                        === $i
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


                    <div class="col-md-4">

                        <label class="form-label">
                            Division
                        </label>

                        <input
                            type="text"
                            name="division"
                            class="form-control"
                            value="<?php
                                echo htmlspecialchars(
                                    $student["division"]
                                );
                            ?>"
                        >

                    </div>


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
                                    $student["admission_date"]
                                );
                            ?>"
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Profile Photo
                        </label>

                        <input
                            type="file"
                            name="profile_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            JPG, PNG or WEBP. Maximum 2MB.
                        </small>

                    </div>


                </div>


                <!-- CURRENT IMAGE -->

                <?php

                if (
                    !empty(
                        $student["profile_image"]
                    )
                ) {

                ?>

                    <div class="mt-4">

                        <p class="mb-2">
                            Current Profile Photo
                        </p>

                        <img
                            src="<?php
                                echo
                                "../../assets/images/"
                                .
                                htmlspecialchars(
                                    $student[
                                        "profile_image"
                                    ]
                                );
                            ?>"
                            style="
                                width:120px;
                                height:120px;
                                object-fit:cover;
                                border-radius:10px;
                            "
                            alt="Current Photo"
                        >

                    </div>

                <?php

                }

                ?>


                <!-- BUTTONS -->

                <div class="mt-4">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        💾 Update Student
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