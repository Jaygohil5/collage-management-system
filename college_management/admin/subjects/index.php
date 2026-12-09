<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

$conn = $conn ?? $mysqli ?? $connection ?? $con ?? null;

if (!$conn instanceof mysqli) {
    throw new RuntimeException("Database connection is not available.");
}

$search = trim($_GET["search"] ?? "");

/* Search Subjects */

if ($search !== "") {

    $sql = "
        SELECT
            subjects.*,
            courses.course_name,
            teachers.teacher_name
        FROM subjects
        LEFT JOIN courses
            ON subjects.course_id = courses.id
        LEFT JOIN teachers
            ON subjects.teacher_id = teachers.id
        WHERE subjects.subject_name LIKE ?
           OR subjects.subject_code LIKE ?
           OR courses.course_name LIKE ?
           OR teachers.teacher_name LIKE ?
        ORDER BY subjects.id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    $search_value = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $search_value,
        $search_value,
        $search_value,
        $search_value
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "
        SELECT
            subjects.*,
            courses.course_name,
            teachers.teacher_name
        FROM subjects
        LEFT JOIN courses
            ON subjects.course_id = courses.id
        LEFT JOIN teachers
            ON subjects.teacher_id = teachers.id
        ORDER BY subjects.id DESC
    ";

    $result = mysqli_query($conn, $sql);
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

    <title>Subject Management</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css"
    >

</head>

<body>

<!-- Sidebar -->


<div class="sidebar">

    <div class="sidebar-header">
        <h4>College Management</h4>
    </div>

    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="../students/index.php">👨‍🎓 Students</a>
    <a href="../teachers/index.php">🧑‍🏫 Teachers</a>
    <a href="../courses/index.php">🎓 Courses</a>
    <a href="index.php" class="active">📚 Subjects</a>
    <a href="../lectures/index.php">🗓️ Lectures</a>
    <a href="../attendance/index.php">📋 Attendance</a>
    <a href="../exams/index.php">📝 Exams</a>
    <a href="../results/index.php">📊 Results</a>
    <a href="../notices/index.php">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>


<!-- Main Content -->

<div class="main-content">

    <div class="topbar">

        <h4>
            Subject Management
        </h4>

        <span>

            Welcome,

            <strong>
                <?php
                echo htmlspecialchars(
                    $_SESSION["admin_username"]
                );
                ?>
            </strong>

        </span>

    </div>


    <div class="dashboard-content">


        <!-- Messages -->

        <?php if (isset($_GET["success"])): ?>

            <?php if ($_GET["success"] === "subject_added"): ?>

                <div class="alert alert-success">
                    Subject added successfully.
                </div>

            <?php elseif ($_GET["success"] === "subject_updated"): ?>

                <div class="alert alert-success">
                    Subject updated successfully.
                </div>

            <?php elseif ($_GET["success"] === "subject_deleted"): ?>

                <div class="alert alert-success">
                    Subject deleted successfully.
                </div>

            <?php endif; ?>

        <?php endif; ?>


        <?php if (
            isset($_GET["error"]) &&
            $_GET["error"] === "delete_failed"
        ): ?>

            <div class="alert alert-danger">
                Failed to delete subject.
            </div>

        <?php endif; ?>


        <!-- Search and Add -->

        <div class="card mb-4">

            <div class="card-body">

                <div class="row align-items-center">

                    <div class="col-md-8">

                        <form method="GET">

                            <div class="input-group">

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search subject, code, course or teacher..."
                                    value="<?php
                                    echo htmlspecialchars($search);
                                    ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                >
                                    Search
                                </button>

                                <?php if ($search !== ""): ?>

                                    <a
                                        href="index.php"
                                        class="btn btn-secondary"
                                    >
                                        Clear
                                    </a>

                                <?php endif; ?>

                            </div>

                        </form>

                    </div>


                    <div class="col-md-4 text-end">

                        <a
                            href="add.php"
                            class="btn btn-success"
                        >
                            + Add Subject
                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- Subject Table -->

        <div class="card">

            <div class="card-body">

                <h5 class="mb-3">
                    Subject List
                </h5>

                <div class="table-responsive">

                    <table
                        class="table table-bordered table-hover align-middle"
                    >

                        <thead class="table-dark">

                            <tr>

                                <th>#</th>

                                <th>Subject Name</th>

                                <th>Subject Code</th>

                                <th>Course</th>

                                <th>Semester</th>

                                <th>Teacher</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        if (
                            $result &&
                            mysqli_num_rows($result) > 0
                        ):

                            $count = 1;

                            while (
                                $subject =
                                mysqli_fetch_assoc($result)
                            ):

                        ?>

                            <tr>

                                <td>
                                    <?php echo $count++; ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $subject["subject_name"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $subject["subject_code"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo !empty(
                                        $subject["course_name"]
                                    )
                                        ? htmlspecialchars(
                                            $subject["course_name"]
                                        )
                                        : "-";
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo !empty(
                                        $subject["semester"]
                                    )
                                        ? htmlspecialchars(
                                            $subject["semester"]
                                        )
                                        : "-";
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo !empty(
                                        $subject["teacher_name"]
                                    )
                                        ? htmlspecialchars(
                                            $subject["teacher_name"]
                                        )
                                        : "-";
                                    ?>
                                </td>

                                <td>

                                    <a
                                        href="view.php?id=<?php
                                        echo $subject["id"];
                                        ?>"
                                        class="btn btn-sm btn-info text-white"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="edit.php?id=<?php
                                        echo $subject["id"];
                                        ?>"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="delete.php?id=<?php
                                        echo $subject["id"];
                                        ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm(
                                            'Are you sure you want to delete this subject?'
                                        );"
                                    >
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php

                            endwhile;

                        else:

                        ?>

                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center text-muted"
                                >
                                    No subjects found.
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


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>