<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

// Support the connection variable names commonly used by database config files.
$conn = $conn ?? $connection ?? $con ?? null;
if (!($conn instanceof mysqli)) {
    exit("Database connection is unavailable.");
}

$search = $_GET["search"] ?? "";

$sql = "SELECT 
            lectures.id,
            lectures.division,
            lectures.lecture_date,
            lectures.start_time,
            lectures.end_time,
            lectures.room_no,
            lectures.semester,
            subjects.subject_name,
            subjects.subject_code,
            teachers.teacher_name,
            courses.course_name
        FROM lectures
        LEFT JOIN subjects ON lectures.subject_id = subjects.id
        LEFT JOIN teachers ON lectures.teacher_id = teachers.id
        LEFT JOIN courses ON lectures.course_id = courses.id";

if (!empty($search)) {
    $sql .= " WHERE 
                subjects.subject_name LIKE ? OR
                subjects.subject_code LIKE ? OR
                teachers.teacher_name LIKE ? OR
                courses.course_name LIKE ? OR
                lectures.division LIKE ? OR
                lectures.room_no LIKE ?";
}

$sql .= " ORDER BY lectures.lecture_date DESC, lectures.start_time ASC";

$stmt = mysqli_prepare($conn, $sql);

if (!empty($search)) {
    $searchTerm = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lecture Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/admin.css">

    <style>
        .lecture-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .table th {
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .badge-date {
            font-size: 13px;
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

    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="../students/index.php">👨‍🎓 Students</a>
    <a href="../teachers/index.php">🧑‍🏫 Teachers</a>
    <a href="../courses/index.php">🎓 Courses</a>
    <a href="../subjects/index.php">📚 Subjects</a>
    <a href="index.php" class="active">🗓️ Lectures</a>
    <a href="../attendance/index.php">📋 Attendance</a>
    <a href="../exams/index.php">📝 Exams</a>
    <a href="../results/index.php">📊 Results</a>
    <a href="../notices/index.php">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>

</div>
    <!-- Main Content -->
    <div class="main-content w-100">

        <!-- Topbar -->
        <div class="topbar">

            <div>
                <h5 class="mb-0">Lecture Management</h5>
            </div>

            <div>
                Welcome,
                <strong>
                    <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
                </strong>
            </div>

        </div>


        <!-- Page Content -->
        <div class="container-fluid p-4">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h3 class="mb-1">Lectures</h3>
                    <p class="text-muted mb-0">
                        Manage college lectures
                    </p>
                </div>

                <a href="add.php" class="btn btn-primary">
                    + Add Lecture
                </a>

            </div>


            <!-- Success Messages -->
            <?php if (isset($_GET["success"])): ?>

                <?php if ($_GET["success"] == "lecture_added"): ?>

                    <div class="alert alert-success alert-dismissible fade show">
                        Lecture added successfully.
                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>

                <?php elseif ($_GET["success"] == "lecture_updated"): ?>

                    <div class="alert alert-success alert-dismissible fade show">
                        Lecture updated successfully.
                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>

                <?php elseif ($_GET["success"] == "lecture_deleted"): ?>

                    <div class="alert alert-success alert-dismissible fade show">
                        Lecture deleted successfully.
                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <!-- Error Message -->
            <?php if (isset($_GET["error"]) && $_GET["error"] == "delete_failed"): ?>

                <div class="alert alert-danger alert-dismissible fade show">
                    Unable to delete lecture.
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>

            <?php endif; ?>


            <!-- Search -->
            <div class="card lecture-card mb-4">

                <div class="card-body">

                    <form method="GET" class="row g-3">

                        <div class="col-md-10">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search by subject, teacher, course, division or room..."
                                value="<?php echo htmlspecialchars($search); ?>"
                            >

                        </div>

                        <div class="col-md-2">

                            <button type="submit" class="btn btn-primary w-100">
                                Search
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            <!-- Lecture Table -->
            <div class="card lecture-card">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>#</th>

                                    <th>Subject</th>

                                    <th>Course</th>

                                    <th>Teacher</th>

                                    <th>Semester</th>

                                    <th>Division</th>

                                    <th>Date</th>

                                    <th>Time</th>

                                    <th>Room</th>

                                    <th>Actions</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php if (mysqli_num_rows($result) > 0): ?>

                                    <?php $count = 1; ?>

                                    <?php while ($lecture = mysqli_fetch_assoc($result)): ?>

                                        <tr>

                                            <td>
                                                <?php echo $count++; ?>
                                            </td>

                                            <td>

                                                <strong>
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $lecture["subject_name"] ?? "N/A"
                                                    );
                                                    ?>
                                                </strong>

                                                <br>

                                                <small class="text-muted">
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $lecture["subject_code"] ?? ""
                                                    );
                                                    ?>
                                                </small>

                                            </td>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $lecture["course_name"] ?? "N/A"
                                                );
                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $lecture["teacher_name"] ?? "N/A"
                                                );
                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                echo $lecture["semester"] !== null
                                                    ? "Semester " . htmlspecialchars($lecture["semester"])
                                                    : "N/A";
                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $lecture["division"] ?? "N/A"
                                                );
                                                ?>
                                            </td>

                                            <td>

                                                <?php
                                                if (!empty($lecture["lecture_date"])) {
                                                    echo date(
                                                        "d-m-Y",
                                                        strtotime($lecture["lecture_date"])
                                                    );
                                                } else {
                                                    echo "N/A";
                                                }
                                                ?>

                                            </td>

                                            <td>

                                                <?php
                                                if (!empty($lecture["start_time"]) &&
                                                    !empty($lecture["end_time"])) {

                                                    echo date(
                                                        "h:i A",
                                                        strtotime($lecture["start_time"])
                                                    );

                                                    echo " - ";

                                                    echo date(
                                                        "h:i A",
                                                        strtotime($lecture["end_time"])
                                                    );

                                                } else {
                                                    echo "N/A";
                                                }
                                                ?>

                                            </td>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $lecture["room_no"] ?? "N/A"
                                                );
                                                ?>
                                            </td>

                                            <td>

                                                <div class="d-flex gap-1">

                                                    <a
                                                        href="view.php?id=<?php echo $lecture["id"]; ?>"
                                                        class="btn btn-sm btn-info text-white"
                                                    >
                                                        View
                                                    </a>

                                                    <a
                                                        href="edit.php?id=<?php echo $lecture["id"]; ?>"
                                                        class="btn btn-sm btn-warning"
                                                    >
                                                        Edit
                                                    </a>

                                                    <a
                                                        href="delete.php?id=<?php echo $lecture["id"]; ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this lecture?');"
                                                    >
                                                        Delete
                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="10" class="text-center py-4">

                                            <div class="text-muted">

                                                No lectures found.

                                            </div>

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>