<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Support the connection variable names commonly used by database.php.
$conn = $conn ?? $connection ?? $con ?? $mysqli ?? null;
if (!$conn instanceof mysqli) {
    die("Database connection is unavailable.");
}

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT 
            lectures.*,
            subjects.subject_name,
            subjects.subject_code,
            teachers.teacher_name,
            courses.course_name
        FROM lectures
        LEFT JOIN subjects ON lectures.subject_id = subjects.id
        LEFT JOIN teachers ON lectures.teacher_id = teachers.id
        LEFT JOIN courses ON lectures.course_id = courses.id
        WHERE lectures.id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$lecture = mysqli_fetch_assoc($result);

if (!$lecture) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>View Lecture</title>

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
            min-width: 0;
            overflow-x: hidden;
        }

        .lecture-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .detail-label {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 500;
        }

        .detail-box {
            padding: 15px;
            border-radius: 8px;
            background: #f8f9fa;
            height: 100%;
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

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h3 class="mb-1">
                        View Lecture
                    </h3>

                    <p class="text-muted mb-0">
                        Lecture details
                    </p>

                </div>

                <div class="d-flex gap-2">

                    <a
                        href="edit.php?id=<?php echo $lecture["id"]; ?>"
                        class="btn btn-warning"
                    >
                        Edit
                    </a>

                    <a
                        href="index.php"
                        class="btn btn-secondary"
                    >
                        ← Back
                    </a>

                </div>

            </div>


            <!-- Lecture Details -->
            <div class="card lecture-card">

                <div class="card-body p-4">

                    <div class="row g-3">


                        <!-- Subject -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Subject
                                </div>

                                <div class="detail-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $lecture["subject_name"] ?? "N/A"
                                    );
                                    ?>

                                    <?php if (!empty($lecture["subject_code"])): ?>

                                        <small class="text-muted">
                                            (
                                            <?php
                                            echo htmlspecialchars(
                                                $lecture["subject_code"]
                                            );
                                            ?>
                                            )
                                        </small>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>


                        <!-- Course -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Course
                                </div>

                                <div class="detail-value">
                                    <?php
                                    echo htmlspecialchars(
                                        $lecture["course_name"] ?? "N/A"
                                    );
                                    ?>
                                </div>

                            </div>

                        </div>


                        <!-- Teacher -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Teacher
                                </div>

                                <div class="detail-value">
                                    <?php
                                    echo htmlspecialchars(
                                        $lecture["teacher_name"] ?? "N/A"
                                    );
                                    ?>
                                </div>

                            </div>

                        </div>


                        <!-- Semester -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Semester
                                </div>

                                <div class="detail-value">

                                    <?php
                                    if ($lecture["semester"] !== null) {
                                        echo "Semester " .
                                             htmlspecialchars(
                                                 $lecture["semester"]
                                             );
                                    } else {
                                        echo "N/A";
                                    }
                                    ?>

                                </div>

                            </div>

                        </div>


                        <!-- Division -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Division
                                </div>

                                <div class="detail-value">

                                    <?php
                                    echo !empty($lecture["division"])
                                        ? htmlspecialchars(
                                            $lecture["division"]
                                        )
                                        : "N/A";
                                    ?>

                                </div>

                            </div>

                        </div>


                        <!-- Lecture Date -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Lecture Date
                                </div>

                                <div class="detail-value">

                                    <?php
                                    if (!empty($lecture["lecture_date"])) {

                                        echo date(
                                            "d-m-Y",
                                            strtotime(
                                                $lecture["lecture_date"]
                                            )
                                        );

                                    } else {

                                        echo "N/A";

                                    }
                                    ?>

                                </div>

                            </div>

                        </div>


                        <!-- Start Time -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Start Time
                                </div>

                                <div class="detail-value">

                                    <?php
                                    if (!empty($lecture["start_time"])) {

                                        echo date(
                                            "h:i A",
                                            strtotime(
                                                $lecture["start_time"]
                                            )
                                        );

                                    } else {

                                        echo "N/A";

                                    }
                                    ?>

                                </div>

                            </div>

                        </div>


                        <!-- End Time -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    End Time
                                </div>

                                <div class="detail-value">

                                    <?php
                                    if (!empty($lecture["end_time"])) {

                                        echo date(
                                            "h:i A",
                                            strtotime(
                                                $lecture["end_time"]
                                            )
                                        );

                                    } else {

                                        echo "N/A";

                                    }
                                    ?>

                                </div>

                            </div>

                        </div>


                        <!-- Room -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Room No
                                </div>

                                <div class="detail-value">

                                    <?php
                                    echo !empty($lecture["room_no"])
                                        ? htmlspecialchars(
                                            $lecture["room_no"]
                                        )
                                        : "N/A";
                                    ?>

                                </div>

                            </div>

                        </div>


                        <!-- Lecture ID -->
                        <div class="col-md-6">

                            <div class="detail-box">

                                <div class="detail-label">
                                    Lecture ID
                                </div>

                                <div class="detail-value">

                                    <?php
                                    echo htmlspecialchars(
                                        $lecture["id"]
                                    );
                                    ?>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- Bottom Buttons -->
                    <div class="mt-4 d-flex gap-2">

                        <a
                            href="edit.php?id=<?php echo $lecture["id"]; ?>"
                            class="btn btn-warning"
                        >
                            Edit Lecture
                        </a>

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Back to Lectures
                        </a>

                    </div>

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