<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is not available.");
}

$id = intval($_GET["id"] ?? $_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* Get Existing Attendance */

$sql = "SELECT
            id,
            student_id,
            subject_id,
            lecture_id,
            attendance_date,
            status
        FROM attendance
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$attendance = mysqli_fetch_assoc($result);

if (!$attendance) {
    header("Location: index.php");
    exit();
}


/* Default Values */

$student_id = $attendance["student_id"];
$subject_id = $attendance["subject_id"];
$lecture_id = $attendance["lecture_id"];
$attendance_date = $attendance["attendance_date"];
$status = $attendance["status"];

$error = "";


/* Update Attendance */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = intval($_POST["student_id"] ?? 0);

    $subject_id = intval($_POST["subject_id"] ?? 0);

    $lecture_id = !empty($_POST["lecture_id"])
        ? intval($_POST["lecture_id"])
        : null;

    $attendance_date = $_POST["attendance_date"] ?? "";

    $status = $_POST["status"] ?? "";


    if (
        $student_id <= 0 ||
        $subject_id <= 0 ||
        empty($attendance_date) ||
        empty($status)
    ) {

        $error = "Please fill all required fields.";

    } elseif (!in_array($status, ["Present", "Absent"])) {

        $error = "Invalid attendance status.";

    } else {

        $update_sql = "UPDATE attendance
                       SET
                           student_id = ?,
                           subject_id = ?,
                           lecture_id = ?,
                           attendance_date = ?,
                           status = ?
                       WHERE id = ?";

        $conn = $conn ?? $mysqli ?? null;

        if (!$conn) {
            $error = "Database connection is unavailable.";
            $update_stmt = false;
        } else {
            $update_stmt = mysqli_prepare($conn, $update_sql);
        }

        if (!$update_stmt) {

            $error = "SQL Prepare Error: " . ($conn instanceof mysqli ? mysqli_error($conn) : "Database connection is unavailable.");

        } else {

            mysqli_stmt_bind_param(
                $update_stmt,
                "iiissi",
                $student_id,
                $subject_id,
                $lecture_id,
                $attendance_date,
                $status,
                $id
            );

            if (mysqli_stmt_execute($update_stmt)) {

                header(
                    "Location: index.php?success=attendance_updated"
                );

                exit();

            } else {

                $error = "Failed to update attendance.";
            }
        }
    }
}


/* Get Students */

$students_sql = "SELECT
                    id,
                    enrollment_no,
                    first_name,
                    last_name
                 FROM students
                 ORDER BY first_name ASC, last_name ASC";

$students_result = mysqli_query(
    $conn,
    $students_sql
);


/* Get Subjects */

$subjects_sql = "SELECT
                    id,
                    subject_name,
                    subject_code
                 FROM subjects
                 ORDER BY subject_name ASC";

$subjects_result = mysqli_query(
    $conn,
    $subjects_sql
);


/* Get Lectures */

$lectures_sql = "SELECT
                    lectures.id,
                    lectures.lecture_date,
                    lectures.start_time,
                    lectures.end_time,
                    lectures.division,

                    subjects.subject_name,
                    subjects.subject_code

                 FROM lectures

                 LEFT JOIN subjects
                    ON lectures.subject_id = subjects.id

                 ORDER BY
                    lectures.lecture_date DESC,
                    lectures.start_time ASC";

$lectures_result = mysqli_query(
    $conn,
    $lectures_sql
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

    <title>Edit Attendance</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css"
    >

    <style>

        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden !important;
        }

        .main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
        }

        .attendance-form {
            max-width: 850px;
        }

    </style>

</head>

<body>

<div class="d-flex">


    <!-- Sidebar -->

    <div class="sidebar">

        <div class="sidebar-header">
            <h4>College Management</h4>
        </div>

        <a href="../dashboard.php">
            🏠 Dashboard
        </a>

        <a href="../students/index.php">
            👨‍🎓 Students
        </a>

        <a href="../teachers/index.php">
            🧑‍🏫 Teachers
        </a>

        <a href="../courses/index.php">
            🎓 Courses
        </a>

        <a href="../subjects/index.php">
            📚 Subjects
        </a>

        <a href="../lectures/index.php">
            🗓️ Lectures
        </a>

        <a href="index.php" class="active">
            📋 Attendance
        </a>

        <a href="../exams/index.php">
            📝 Exams
        </a>

        <a href="../results/index.php">
            📊 Results
        </a>

        <a href="../notices/index.php">
            📢 Notices
        </a>

        <a href="../logout.php">
            🚪 Logout
        </a>

    </div>


    <!-- Main Content -->

    <div class="main-content w-100">


        <!-- Topbar -->

        <div class="topbar">

            <h3>Edit Attendance</h3>

            <div>
                Welcome,
                <strong>
                    <?= htmlspecialchars(
                        $_SESSION["admin_username"] ?? "Admin"
                    ) ?>
                </strong>
            </div>

        </div>


        <div class="container-fluid p-4">

            <div class="attendance-form">

                <div class="card shadow-sm">

                    <div class="card-header">

                        <h5 class="mb-0">
                            Edit Attendance Record
                        </h5>

                    </div>


                    <div class="card-body">


                        <?php if (!empty($error)): ?>

                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>

                        <?php endif; ?>


                        <form method="POST">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= $id ?>"
                            >


                            <!-- Student -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Student
                                    <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="student_id"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Select Student
                                    </option>

                                    <?php while (
                                        $student =
                                        mysqli_fetch_assoc(
                                            $students_result
                                        )
                                    ): ?>

                                        <option
                                            value="<?= $student["id"] ?>"
                                            <?= (
                                                $student_id ==
                                                $student["id"]
                                            )
                                                ? "selected"
                                                : "" ?>
                                        >

                                            <?= htmlspecialchars(
                                                $student["enrollment_no"]
                                            ) ?>

                                            -

                                            <?= htmlspecialchars(
                                                $student["first_name"]
                                            ) ?>

                                            <?= htmlspecialchars(
                                                $student["last_name"]
                                            ) ?>

                                        </option>

                                    <?php endwhile; ?>

                                </select>

                            </div>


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

                                    <?php while (
                                        $subject =
                                        mysqli_fetch_assoc(
                                            $subjects_result
                                        )
                                    ): ?>

                                        <option
                                            value="<?= $subject["id"] ?>"
                                            <?= (
                                                $subject_id ==
                                                $subject["id"]
                                            )
                                                ? "selected"
                                                : "" ?>
                                        >

                                            <?= htmlspecialchars(
                                                $subject["subject_name"]
                                            ) ?>

                                            -

                                            <?= htmlspecialchars(
                                                $subject["subject_code"]
                                            ) ?>

                                        </option>

                                    <?php endwhile; ?>

                                </select>

                            </div>


                            <!-- Lecture -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Lecture
                                </label>

                                <select
                                    name="lecture_id"
                                    class="form-select"
                                >

                                    <option value="">
                                        Select Lecture (Optional)
                                    </option>

                                    <?php while (
                                        $lecture =
                                        mysqli_fetch_assoc(
                                            $lectures_result
                                        )
                                    ): ?>

                                        <option
                                            value="<?= $lecture["id"] ?>"
                                            <?= (
                                                $lecture_id ==
                                                $lecture["id"]
                                            )
                                                ? "selected"
                                                : "" ?>
                                        >

                                            <?= htmlspecialchars(
                                                $lecture["subject_name"]
                                                ?? "Unknown Subject"
                                            ) ?>

                                            -

                                            <?= htmlspecialchars(
                                                $lecture["lecture_date"]
                                            ) ?>

                                            <?php if (
                                                !empty(
                                                    $lecture["start_time"]
                                                )
                                            ): ?>

                                                |

                                                <?= date(
                                                    "h:i A",
                                                    strtotime(
                                                        $lecture[
                                                            "start_time"
                                                        ]
                                                    )
                                                ) ?>

                                            <?php endif; ?>

                                            <?php if (
                                                !empty(
                                                    $lecture["division"]
                                                )
                                            ): ?>

                                                |

                                                Division:

                                                <?= htmlspecialchars(
                                                    $lecture["division"]
                                                ) ?>

                                            <?php endif; ?>

                                        </option>

                                    <?php endwhile; ?>

                                </select>

                            </div>


                            <!-- Date -->

                            <div class="mb-3">

                                <label class="form-label">

                                    Attendance Date

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="date"
                                    name="attendance_date"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $attendance_date
                                    ) ?>"
                                    required
                                >

                            </div>


                            <!-- Status -->

                            <div class="mb-3">

                                <label class="form-label">

                                    Status

                                    <span class="text-danger">
                                        *
                                    </span>

                                </label>

                                <select
                                    name="status"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Select Status
                                    </option>

                                    <option
                                        value="Present"
                                        <?= (
                                            $status === "Present"
                                        )
                                            ? "selected"
                                            : "" ?>
                                    >
                                        Present
                                    </option>

                                    <option
                                        value="Absent"
                                        <?= (
                                            $status === "Absent"
                                        )
                                            ? "selected"
                                            : "" ?>
                                    >
                                        Absent
                                    </option>

                                </select>

                            </div>


                            <!-- Buttons -->

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    Update Attendance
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

</div>

</body>

</html>