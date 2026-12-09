
<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

$conn = $conn ?? $connection ?? null;

if (!$conn) {
    die("Database connection is not available.");
}

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* =========================
   FETCH RESULT
========================= */

$sql = "
    SELECT
        results.id,
        results.marks,
        results.grade,

        students.enrollment_no,
        CONCAT(
            students.first_name,
            ' ',
            students.last_name
        ) AS student_name,

        subjects.subject_name,
        subjects.subject_code,

        exams.exam_name,
        exams.semester,
        exams.exam_date

    FROM results

    LEFT JOIN students
        ON results.student_id = students.id

    LEFT JOIN subjects
        ON results.subject_id = subjects.id

    LEFT JOIN exams
        ON results.exam_id = exams.id

    WHERE results.id = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>View Result - College Management</title>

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

        .details-card {
            max-width: 850px;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
        }

        .marks-box {
            font-size: 28px;
            font-weight: 700;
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
                <h3>View Result</h3>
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

            <div class="card shadow-sm details-card">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Result Details
                    </h5>

                    <span class="badge bg-primary">
                        Result ID:
                        <?php echo $row["id"]; ?>
                    </span>

                </div>

                <div class="card-body">

                    <!-- STUDENT -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Student
                        </div>

                        <div class="col-md-8">

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $row["student_name"]
                                );
                                ?>
                            </strong>

                        </div>

                    </div>


                    <!-- ENROLLMENT -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Enrollment No
                        </div>

                        <div class="col-md-8">

                            <?php
                            echo htmlspecialchars(
                                $row["enrollment_no"]
                            );
                            ?>

                        </div>

                    </div>


                    <!-- SUBJECT -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Subject
                        </div>

                        <div class="col-md-8">

                            <?php
                            echo htmlspecialchars(
                                $row["subject_name"]
                            );
                            ?>

                            <span class="text-muted">
                                (
                                <?php
                                echo htmlspecialchars(
                                    $row["subject_code"]
                                );
                                ?>
                                )
                            </span>

                        </div>

                    </div>


                    <!-- EXAM -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Exam
                        </div>

                        <div class="col-md-8">

                            <?php
                            echo htmlspecialchars(
                                $row["exam_name"]
                            );
                            ?>

                        </div>

                    </div>


                    <!-- SEMESTER -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Semester
                        </div>

                        <div class="col-md-8">

                            <?php

                            if ($row["semester"] !== null) {

                                echo "Semester " .
                                    htmlspecialchars(
                                        $row["semester"]
                                    );

                            } else {

                                echo "-";

                            }

                            ?>

                        </div>

                    </div>


                    <!-- EXAM DATE -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Exam Date
                        </div>

                        <div class="col-md-8">

                            <?php

                            if (!empty($row["exam_date"])) {

                                echo date(
                                    "d-m-Y",
                                    strtotime(
                                        $row["exam_date"]
                                    )
                                );

                            } else {

                                echo "-";

                            }

                            ?>

                        </div>

                    </div>


                    <hr>


                    <!-- MARKS -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Marks
                        </div>

                        <div class="col-md-8">

                            <span class="marks-box">
                                <?php
                                echo htmlspecialchars(
                                    $row["marks"]
                                );
                                ?>
                            </span>

                            <span class="text-muted">
                                / 100
                            </span>

                        </div>

                    </div>


                    <!-- GRADE -->

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Grade
                        </div>

                        <div class="col-md-8">

                            <?php if (!empty($row["grade"])): ?>

                                <span class="badge bg-success fs-6">
                                    <?php
                                    echo htmlspecialchars(
                                        $row["grade"]
                                    );
                                    ?>
                                </span>

                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- BUTTONS -->

                    <div class="mt-4">

                        <a
                            href="edit.php?id=<?php echo $row["id"]; ?>"
                            class="btn btn-warning"
                        >
                            Edit Result
                        </a>

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Back to Results
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>