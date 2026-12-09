<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Support database configuration files that expose the connection as $connection.
$conn = $conn ?? ($connection ?? null);

$error = "";

$exam_name = "";
$semester = "";
$exam_date = "";

/* =========================
   ADD EXAM
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $exam_name = trim($_POST["exam_name"] ?? "");
    $semester = trim($_POST["semester"] ?? "");
    $exam_date = $_POST["exam_date"] ?? "";

    if ($exam_name === "") {
        $error = "Exam name is required.";

    } elseif ($semester !== "" && (!is_numeric($semester) || $semester < 1)) {
        $error = "Please enter a valid semester.";

    } elseif ($exam_date === "") {
        $error = "Exam date is required.";

    } else {

        $semester_value = ($semester === "") ? null : intval($semester);

        $sql = "
            INSERT INTO exams
            (
                exam_name,
                semester,
                exam_date
            )
            VALUES (?, ?, ?)
        ";

        if ($conn instanceof mysqli) {
            $stmt = mysqli_prepare($conn, $sql);
        } else {
            $stmt = false;
            $error = "Database connection is unavailable.";
        }

        if (!$conn instanceof mysqli) {
            // Connection error is already recorded above.
        } elseif (!$stmt) {

            $error = "SQL Prepare Error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "sis",
                $exam_name,
                $semester_value,
                $exam_date
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: index.php?success=exam_added");
                exit();

            } else {

                $error = "Failed to add exam: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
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

    <title>Add Exam - College Management</title>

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
            max-width: 800px;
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
                <h3>Add Exam</h3>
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

            <div class="card shadow-sm form-card">

                <div class="card-header">

                    <h5 class="mb-0">
                        Add New Exam
                    </h5>

                </div>

                <div class="card-body">

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>

                    <?php endif; ?>


                    <form method="POST">

                        <!-- EXAM NAME -->

                        <div class="mb-3">

                            <label class="form-label">
                                Exam Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="exam_name"
                                class="form-control"
                                placeholder="Example: Mid Semester Exam"
                                value="<?php echo htmlspecialchars($exam_name); ?>"
                                required
                            >

                        </div>


                        <!-- SEMESTER -->

                        <div class="mb-3">

                            <label class="form-label">
                                Semester
                            </label>

                            <input
                                type="number"
                                name="semester"
                                class="form-control"
                                placeholder="Example: 1"
                                min="1"
                                value="<?php echo htmlspecialchars($semester); ?>"
                            >

                        </div>


                        <!-- EXAM DATE -->

                        <div class="mb-3">

                            <label class="form-label">
                                Exam Date
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="exam_date"
                                class="form-control"
                                value="<?php echo htmlspecialchars($exam_date); ?>"
                                required
                            >

                        </div>


                        <!-- BUTTONS -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Save Exam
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