<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../../config/database.php";

$error = "";

$student_id = "";
$subject_id = "";
$exam_id = "";
$marks = "";
$grade = "";


/* =========================
   ADD RESULT
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = intval($_POST["student_id"] ?? 0);
    $subject_id = intval($_POST["subject_id"] ?? 0);
    $exam_id = intval($_POST["exam_id"] ?? 0);

    $marks = trim($_POST["marks"] ?? "");
    $grade = trim($_POST["grade"] ?? "");


    if ($student_id <= 0) {

        $error = "Please select a student.";

    } elseif ($subject_id <= 0) {

        $error = "Please select a subject.";

    } elseif ($exam_id <= 0) {

        $error = "Please select an exam.";

    } elseif ($marks === "" || !is_numeric($marks)) {

        $error = "Please enter valid marks.";

    } elseif ($marks < 0 || $marks > 100) {

        $error = "Marks must be between 0 and 100.";

    } elseif ($grade === "") {

        $error = "Please enter a grade.";

    } else {

        $marks_value = floatval($marks);

        /* =========================
           CHECK DUPLICATE RESULT
        ========================= */

        $check_sql = "
            SELECT id
            FROM results
            WHERE
                student_id = ?
                AND subject_id = ?
                AND exam_id = ?
        ";

        $check_stmt = mysqli_prepare(
            $conn,
            $check_sql
        );

        if (!$check_stmt) {

            $error = "SQL Prepare Error: " .
                     mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $check_stmt,
                "iii",
                $student_id,
                $subject_id,
                $exam_id
            );

            mysqli_stmt_execute($check_stmt);

            $check_result =
                mysqli_stmt_get_result($check_stmt);

            if (mysqli_num_rows($check_result) > 0) {

                $error =
                    "A result already exists for this student, subject and exam.";

            } else {

                /* =========================
                   INSERT RESULT
                ========================= */

                $sql = "
                    INSERT INTO results
                    (
                        student_id,
                        subject_id,
                        exam_id,
                        marks,
                        grade
                    )
                    VALUES (?, ?, ?, ?, ?)
                ";

                $stmt = mysqli_prepare(
                    $conn,
                    $sql
                );

                if (!$stmt) {

                    $error =
                        "SQL Prepare Error: " .
                        mysqli_error($conn);

                } else {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "iiids",
                        $student_id,
                        $subject_id,
                        $exam_id,
                        $marks_value,
                        $grade
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        header(
                            "Location: index.php?success=result_added"
                        );

                        exit();

                    } else {

                        $error =
                            "Failed to add result: " .
                            mysqli_stmt_error($stmt);
                    }

                    mysqli_stmt_close($stmt);
                }
            }

            mysqli_stmt_close($check_stmt);
        }
    }
}


/* =========================
   FETCH STUDENTS
========================= */

$students_sql = "
    SELECT
        id,
        enrollment_no,
        first_name,
        last_name
    FROM students
    ORDER BY first_name ASC, last_name ASC
";

$students_result = mysqli_query(
    $conn,
    $students_sql
);

if (!$students_result) {
    die("Student SQL Error: " . mysqli_error($conn));
}


/* =========================
   FETCH SUBJECTS
========================= */

$subjects_sql = "
    SELECT
        id,
        subject_name,
        subject_code
    FROM subjects
    ORDER BY subject_name ASC
";

$subjects_result = mysqli_query(
    $conn,
    $subjects_sql
);

if (!$subjects_result) {
    die("Subject SQL Error: " . mysqli_error($conn));
}


/* =========================
   FETCH EXAMS
========================= */

$exams_sql = "
    SELECT
        id,
        exam_name,
        semester,
        exam_date
    FROM exams
    ORDER BY exam_date DESC, exam_name ASC
";

$exams_result = mysqli_query(
    $conn,
    $exams_sql
);

if (!$exams_result) {
    die("Exam SQL Error: " . mysqli_error($conn));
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

    <title>Add Result - College Management</title>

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

        .d-flex {
            min-width: 0;
        }

        .main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .container-fluid {
            max-width: 100%;
            overflow-x: hidden;
        }

        .form-card {
            max-width: 850px;
        }

    </style>

</head>

<body>

<div class="d-flex">

    <!-- ================= SIDEBAR ================= -->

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

        <a href="../attendance/index.php">
            📋 Attendance
        </a>

        <a href="../exams/index.php">
            📝 Exams
        </a>

        <a href="index.php" class="active">
            📊 Results
        </a>

        <a href="../notices/index.php">
            📢 Notices
        </a>

        <a href="../logout.php">
            🚪 Logout
        </a>

    </div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>Add Result</h3>
            </div>

            <div>
                Welcome,
                <strong>
                    <?php
                    echo htmlspecialchars(
                        $_SESSION["admin_username"] ?? "Admin"
                    );
                    ?>
                </strong>
            </div>

        </div>


        <!-- PAGE CONTENT -->

        <div class="container-fluid mt-4">

            <div class="card shadow-sm form-card">

                <div class="card-header">

                    <h5 class="mb-0">
                        Add New Result
                    </h5>

                </div>

                <div class="card-body">

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger">
                            <?php
                            echo htmlspecialchars($error);
                            ?>
                        </div>

                    <?php endif; ?>


                    <form method="POST">

                        <!-- STUDENT -->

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
                                    -- Select Student --
                                </option>

                                <?php while (
                                    $student =
                                    mysqli_fetch_assoc(
                                        $students_result
                                    )
                                ): ?>

                                    <option
                                        value="<?php
                                            echo $student["id"];
                                        ?>"
                                        <?php
                                        if (
                                            $student_id ==
                                            $student["id"]
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $student["enrollment_no"]
                                        );
                                        ?>

                                        -
                                        
                                        <?php
                                        echo htmlspecialchars(
                                            $student["first_name"] .
                                            " " .
                                            $student["last_name"]
                                        );
                                        ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- SUBJECT -->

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
                                    -- Select Subject --
                                </option>

                                <?php while (
                                    $subject =
                                    mysqli_fetch_assoc(
                                        $subjects_result
                                    )
                                ): ?>

                                    <option
                                        value="<?php
                                            echo $subject["id"];
                                        ?>"
                                        <?php
                                        if (
                                            $subject_id ==
                                            $subject["id"]
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $subject["subject_name"]
                                        );
                                        ?>

                                        -

                                        <?php
                                        echo htmlspecialchars(
                                            $subject["subject_code"]
                                        );
                                        ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- EXAM -->

                        <div class="mb-3">

                            <label class="form-label">
                                Exam
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="exam_id"
                                class="form-select"
                                required
                            >

                                <option value="">
                                    -- Select Exam --
                                </option>

                                <?php while (
                                    $exam =
                                    mysqli_fetch_assoc(
                                        $exams_result
                                    )
                                ): ?>

                                    <option
                                        value="<?php
                                            echo $exam["id"];
                                        ?>"
                                        <?php
                                        if (
                                            $exam_id ==
                                            $exam["id"]
                                        ) {
                                            echo "selected";
                                        }
                                        ?>
                                    >

                                        <?php
                                        echo htmlspecialchars(
                                            $exam["exam_name"]
                                        );
                                        ?>

                                        <?php if (
                                            $exam["semester"] !== null
                                        ): ?>

                                            - Semester
                                            <?php
                                            echo htmlspecialchars(
                                                $exam["semester"]
                                            );
                                            ?>

                                        <?php endif; ?>

                                        <?php if (
                                            !empty(
                                                $exam["exam_date"]
                                            )
                                        ): ?>

                                            -
                                            <?php
                                            echo date(
                                                "d-m-Y",
                                                strtotime(
                                                    $exam["exam_date"]
                                                )
                                            );
                                            ?>

                                        <?php endif; ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <div class="row">

                            <!-- MARKS -->

                            <div class="col-md-6">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Marks
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="marks"
                                        class="form-control"
                                        placeholder="Enter marks"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $marks
                                            );
                                        ?>"
                                        required
                                    >

                                </div>

                            </div>


                            <!-- GRADE -->

                            <div class="col-md-6">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Grade
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="grade"
                                        class="form-control"
                                        placeholder="Example: A+"
                                        maxlength="10"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $grade
                                            );
                                        ?>"
                                        required
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- BUTTONS -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Save Result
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

</body>

</html>