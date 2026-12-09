<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn) || !$conn) {
    die("Database connection is not available.");
}

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

/* =========================
   FETCH EXAM
========================= */

$sql = "
    SELECT
        id,
        exam_name,
        semester,
        exam_date,
        created_at
    FROM exams
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$exam = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>View Exam - College Management</title>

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
            max-width: 800px;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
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

    <a href="index.php" class="active">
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

    <!-- ================= MAIN CONTENT ================= -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                <h3>View Exam</h3>
            </div>

            <div>
                Welcome,
                <strong>
                    <?php echo htmlspecialchars(
                        $_SESSION["admin_username"] ?? "Admin"
                    ); ?>
                </strong>
            </div>

        </div>


        <!-- PAGE CONTENT -->

        <div class="container-fluid mt-4">

            <div class="card shadow-sm details-card">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        Exam Details
                    </h5>

                    <span class="badge bg-primary">
                        Exam ID: <?php echo $exam["id"]; ?>
                    </span>

                </div>

                <div class="card-body">

                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Exam Name
                        </div>

                        <div class="col-md-8">
                            <?php echo htmlspecialchars($exam["exam_name"]); ?>
                        </div>

                    </div>


                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Semester
                        </div>

                        <div class="col-md-8">

                            <?php

                            if ($exam["semester"] !== null) {
                                echo "Semester " .
                                    htmlspecialchars($exam["semester"]);
                            } else {
                                echo "-";
                            }

                            ?>

                        </div>

                    </div>


                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Exam Date
                        </div>

                        <div class="col-md-8">

                            <?php

                            if (!empty($exam["exam_date"])) {

                                echo date(
                                    "d-m-Y",
                                    strtotime($exam["exam_date"])
                                );

                            } else {

                                echo "-";

                            }

                            ?>

                        </div>

                    </div>


                    <div class="row mb-3">

                        <div class="col-md-4 detail-label">
                            Created At
                        </div>

                        <div class="col-md-8">

                            <?php

                            if (!empty($exam["created_at"])) {

                                echo date(
                                    "d-m-Y h:i A",
                                    strtotime($exam["created_at"])
                                );

                            } else {

                                echo "-";

                            }

                            ?>

                        </div>

                    </div>


                    <div class="mt-4">

                        <a
                            href="edit.php?id=<?php echo $exam["id"]; ?>"
                            class="btn btn-warning"
                        >
                            Edit Exam
                        </a>

                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >
                            Back to Exams
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>