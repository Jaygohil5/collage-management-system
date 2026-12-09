<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn)) {
    $conn = $GLOBALS["conn"] ?? null;
}

$search = trim($_GET["search"] ?? "");

/* Search Teachers */
if ($search !== "") {

    $sql = "
        SELECT *
        FROM teachers
        WHERE teacher_name LIKE ?
           OR email LIKE ?
           OR department LIKE ?
        ORDER BY id DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    $search_value = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $search_value,
        $search_value,
        $search_value
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "SELECT * FROM teachers ORDER BY id DESC";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Management</title>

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
    <a href="index.php" class="active">🧑‍🏫 Teachers</a>
    <a href="../courses/index.php">🎓 Courses</a>
    <a href="../subjects/index.php">📚 Subjects</a>
    <a href="../lectures/index.php">🗓️ Lectures</a>
    <a href="../attendance/index.php">📋 Attendance</a>
    <a href="../exams/index.php">📝 Exams</a>
    <a href="../results/index.php">📊 Results</a>
    <a href="../notices/index.php">📢 Notices</a>
    <a href="../logout.php">🚪 Logout</a>

</div>


<!-- Main Content -->

<div class="main-content">

    <!-- Topbar -->

    <div class="topbar">

        <h4>Teacher Management</h4>

        <span>
            Welcome,
            <strong>
                <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
            </strong>
        </span>

    </div>


    <!-- Page Content -->

    <div class="dashboard-content">

        <!-- Messages -->

        <?php if (isset($_GET["success"])): ?>

            <?php if ($_GET["success"] === "teacher_added"): ?>

                <div class="alert alert-success">
                    Teacher added successfully.
                </div>

            <?php elseif ($_GET["success"] === "teacher_updated"): ?>

                <div class="alert alert-success">
                    Teacher updated successfully.
                </div>

            <?php elseif ($_GET["success"] === "teacher_deleted"): ?>

                <div class="alert alert-success">
                    Teacher deleted successfully.
                </div>

            <?php endif; ?>

        <?php endif; ?>


        <?php if (isset($_GET["error"]) && $_GET["error"] === "delete_failed"): ?>

            <div class="alert alert-danger">
                Failed to delete teacher.
            </div>

        <?php endif; ?>


        <!-- Search + Add -->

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
                                    placeholder="Search by name, email or department..."
                                    value="<?php echo htmlspecialchars($search); ?>"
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
                            + Add Teacher
                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- Teacher Table -->

        <div class="card">

            <div class="card-body">

                <h5 class="mb-3">
                    Teacher List
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>#</th>

                                <th>Teacher Name</th>

                                <th>Email</th>

                                <th>Phone</th>

                                <th>Department</th>

                                <th>Joining Date</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        if ($result && mysqli_num_rows($result) > 0):

                            $count = 1;

                            while ($teacher = mysqli_fetch_assoc($result)):

                        ?>

                            <tr>

                                <td>
                                    <?php echo $count++; ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $teacher["teacher_name"]
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $teacher["email"] ?? "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $teacher["phone"] ?? "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $teacher["department"] ?? "-"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo !empty($teacher["joining_date"])
                                        ? date(
                                            "d-m-Y",
                                            strtotime($teacher["joining_date"])
                                        )
                                        : "-";
                                    ?>
                                </td>

                                <td>

                                    <?php if ($teacher["status"] === "Active"): ?>

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <a
                                        href="view.php?id=<?php echo $teacher["id"]; ?>"
                                        class="btn btn-sm btn-info text-white"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="edit.php?id=<?php echo $teacher["id"]; ?>"
                                        class="btn btn-sm btn-warning"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="delete.php?id=<?php echo $teacher["id"]; ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this teacher?');"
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
                                    colspan="8"
                                    class="text-center text-muted"
                                >
                                    No teachers found.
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