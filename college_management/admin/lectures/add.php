<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";
$conn = $GLOBALS["conn"] ?? null;

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject_id = intval($_POST["subject_id"] ?? 0);
    $teacher_id = !empty($_POST["teacher_id"]) ? intval($_POST["teacher_id"]) : null;
    $course_id = !empty($_POST["course_id"]) ? intval($_POST["course_id"]) : null;
    $semester = !empty($_POST["semester"]) ? intval($_POST["semester"]) : null;
    $division = trim($_POST["division"] ?? "");
    $lecture_date = $_POST["lecture_date"] ?? "";
    $start_time = $_POST["start_time"] ?? "";
    $end_time = $_POST["end_time"] ?? "";
    $room_no = trim($_POST["room_no"] ?? "");

    if ($subject_id <= 0) {
        $error = "Please select a subject.";
    } elseif (empty($lecture_date)) {
        $error = "Please select lecture date.";
    } elseif (empty($start_time)) {
        $error = "Please select start time.";
    } elseif (empty($end_time)) {
        $error = "Please select end time.";
    } else {

        $sql = "INSERT INTO lectures
                (subject_id, teacher_id, course_id, semester, division,
                 lecture_date, start_time, end_time, room_no)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiissssss",
            $subject_id,
            $teacher_id,
            $course_id,
            $semester,
            $division,
            $lecture_date,
            $start_time,
            $end_time,
            $room_no
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?success=lecture_added");
            exit();
        } else {
            $error = "Failed to add lecture. Please try again.";
        }
    }
}


/* Fetch Subjects */
$subjects = mysqli_query(
    $conn,
    "SELECT id, subject_name, subject_code
     FROM subjects
     ORDER BY subject_name ASC"
);


/* Fetch Teachers */
$teachers = mysqli_query(
    $conn,
    "SELECT id, teacher_name
     FROM teachers
     ORDER BY teacher_name ASC"
);


/* Fetch Courses */
$courses = mysqli_query(
    $conn,
    "SELECT id, course_name
     FROM courses
     ORDER BY course_name ASC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Lecture</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css"
    >

    <style>

        .lecture-form-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .form-label {
            font-weight: 500;
        }

    </style>

</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    
    <!-- Sidebar -->
<div class="sidebar">

    <div class="sidebar-header">
        <h4>College Management</h4>
    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="../dashboard.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="../students/index.php">
                👨‍🎓 Students
            </a>
        </li>

        <li>
            <a href="../teachers/index.php">
                🧑‍🏫 Teachers
            </a>
        </li>

        <li>
            <a href="../courses/index.php">
                🎓 Courses
            </a>
        </li>

        <li>
            <a href="../subjects/index.php">
                📚 Subjects
            </a>
        </li>

        <li>
            <a href="index.php" class="active">
                🗓️ Lectures
            </a>
        </li>

        <li>
            <a href="../attendance/index.php">
                📋 Attendance
            </a>
        </li>

        <li>
            <a href="../exams/index.php">
                📝 Exams
            </a>
        </li>

        <li>
            <a href="../results/index.php">
                📊 Results
            </a>
        </li>

        <li>
            <a href="../notices/index.php">
                📢 Notices
            </a>
        </li>

        <li>
            <a href="../logout.php">
                🚪 Logout
            </a>
        </li>

    </ul>

</div>

    <!-- Main Content -->
    <div class="main-content w-100">

        <!-- Topbar -->
        <div class="topbar">

            <div>
                <h5 class="mb-0">
                    Lecture Management
                </h5>
            </div>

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


        <!-- Page Content -->
        <div class="container-fluid p-4">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h3 class="mb-1">
                        Add Lecture
                    </h3>

                    <p class="text-muted mb-0">
                        Add a new college lecture
                    </p>

                </div>

                <a
                    href="index.php"
                    class="btn btn-secondary"
                >
                    ← Back
                </a>

            </div>


            <!-- Error -->
            <?php if (!empty($error)): ?>

                <div
                    class="alert alert-danger alert-dismissible fade show"
                >

                    <?php echo htmlspecialchars($error); ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

            <?php endif; ?>


            <!-- Form Card -->
            <div class="card lecture-form-card">

                <div class="card-body p-4">

                    <form method="POST">


                        <!-- Subject -->
                        <div class="mb-3">

                            <label class="form-label">
                                Subject
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="subject_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    Select Subject
                                </option>

                                <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>

                                    <option
                                        value="<?php echo $subject["id"]; ?>"
                                        <?php
                                        if (
                                            isset($_POST["subject_id"]) &&
                                            $_POST["subject_id"] == $subject["id"]
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $subject["subject_name"]
                                        );

                                        if (!empty($subject["subject_code"])) {
                                            echo " (" .
                                                htmlspecialchars(
                                                    $subject["subject_code"]
                                                ) .
                                                ")";
                                        }
                                        ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- Teacher -->
                        <div class="mb-3">

                            <label class="form-label">
                                Teacher
                            </label>

                            <select
                                name="teacher_id"
                                class="form-select"
                            >

                                <option value="">
                                    Select Teacher
                                </option>

                                <?php while ($teacher = mysqli_fetch_assoc($teachers)): ?>

                                    <option
                                        value="<?php echo $teacher["id"]; ?>"
                                        <?php
                                        if (
                                            isset($_POST["teacher_id"]) &&
                                            $_POST["teacher_id"] == $teacher["id"]
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $teacher["teacher_name"]
                                        );
                                        ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- Course -->
                        <div class="mb-3">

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

                                <?php while ($course = mysqli_fetch_assoc($courses)): ?>

                                    <option
                                        value="<?php echo $course["id"]; ?>"
                                        <?php
                                        if (
                                            isset($_POST["course_id"]) &&
                                            $_POST["course_id"] == $course["id"]
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $course["course_name"]
                                        );
                                        ?>

                                    </option>

                                <?php endwhile; ?>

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
                            >

                                <option value="">
                                    Select Semester
                                </option>

                                <?php for ($i = 1; $i <= 8; $i++): ?>

                                    <option
                                        value="<?php echo $i; ?>"
                                        <?php
                                        if (
                                            isset($_POST["semester"]) &&
                                            $_POST["semester"] == $i
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >
                                        Semester <?php echo $i; ?>
                                    </option>

                                <?php endfor; ?>

                            </select>

                        </div>


                        <!-- Division -->
                        <div class="mb-3">

                            <label class="form-label">
                                Division
                            </label>

                            <input
                                type="text"
                                name="division"
                                class="form-control"
                                placeholder="Example: A"
                                maxlength="20"
                                value="<?php
                                echo htmlspecialchars(
                                    $_POST["division"] ?? ""
                                );
                                ?>"
                            >

                        </div>


                        <!-- Date -->
                        <div class="mb-3">

                            <label class="form-label">
                                Lecture Date
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="lecture_date"
                                class="form-control"
                                required
                                value="<?php
                                echo htmlspecialchars(
                                    $_POST["lecture_date"] ?? ""
                                );
                                ?>"
                            >

                        </div>


                        <!-- Time -->
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Start Time
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="time"
                                    name="start_time"
                                    class="form-control"
                                    required
                                    value="<?php
                                    echo htmlspecialchars(
                                        $_POST["start_time"] ?? ""
                                    );
                                    ?>"
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    End Time
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="time"
                                    name="end_time"
                                    class="form-control"
                                    required
                                    value="<?php
                                    echo htmlspecialchars(
                                        $_POST["end_time"] ?? ""
                                    );
                                    ?>"
                                >

                            </div>

                        </div>


                        <!-- Room -->
                        <div class="mb-4">

                            <label class="form-label">
                                Room No
                            </label>

                            <input
                                type="text"
                                name="room_no"
                                class="form-control"
                                placeholder="Example: Lab-101"
                                maxlength="50"
                                value="<?php
                                echo htmlspecialchars(
                                    $_POST["room_no"] ?? ""
                                );
                                ?>"
                            >

                        </div>


                        <!-- Buttons -->
                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Add Lecture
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

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>

</html>