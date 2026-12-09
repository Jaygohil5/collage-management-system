<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

$conn = null;
require_once "../../config/database.php";


// ==========================================
// SEARCH
// ==========================================

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}


// ==========================================
// GET STUDENTS
// ==========================================

if (!isset($conn) || !($conn instanceof mysqli)) {
    require_once __DIR__ . "/../../includes/db.php";
}

if (!($conn instanceof mysqli)) {
    die("Database connection is unavailable.");
}

/** @var mysqli $conn */

if ($search !== "") {

    $sql = "SELECT
                s.id,
                s.enrollment_no,
                s.first_name,
                s.last_name,
                s.email,
                s.phone,
                s.semester,
                s.division,
                s.status,
                c.course_name
            FROM students s
            LEFT JOIN courses c
                ON s.course_id = c.id
            WHERE
                s.enrollment_no LIKE ?
                OR s.first_name LIKE ?
                OR s.last_name LIKE ?
                OR s.email LIKE ?
            ORDER BY s.id DESC";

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

    $students = mysqli_stmt_get_result($stmt);

} else {

    $sql = "SELECT
                s.id,
                s.enrollment_no,
                s.first_name,
                s.last_name,
                s.email,
                s.phone,
                s.semester,
                s.division,
                s.status,
                c.course_name
            FROM students s
            LEFT JOIN courses c
                ON s.course_id = c.id
            ORDER BY s.id DESC";

    $students = mysqli_query($conn, $sql);
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Management</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="../../assets/css/admin.css">

</head>

<body>


<!-- ==========================================
     SIDEBAR
========================================== -->

 <div class="sidebar">

        <div class="sidebar-header">
            <h4>College Management</h4>
        </div>

        <a href="../dashboard.php">🏠 Dashboard</a>

        <a href="index.php" class="active">👨‍🎓 Students</a>

        <a href="../teachers/index.php">🧑‍🏫 Teachers</a>

        <a href="../courses/index.php">🎓 Courses</a>

        <a href="../subjects/index.php">📚 Subjects</a>

        <a href="../lectures/index.php">🗓️ Lectures</a>

        <a href="../attendance/index.php">📋 Attendance</a>

        <a href="../exams/index.php">📝 Exams</a>

        <a href="../results/index.php">📊 Results</a>

        <a href="../notices/index.php">📢 Notices</a>

        <a href="../logout.php">🚪 Logout</a>

    </div>



<!-- ==========================================
     MAIN CONTENT
========================================== -->

<div class="main-content">


    <!-- TOP BAR -->

    <div class="topbar">

        <h4>
            Student Management
        </h4>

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


    <!-- PAGE CONTENT -->

    <div class="dashboard-content">


        <!-- PAGE HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3>
                    Students
                </h3>

                <p class="text-muted mb-0">
                    Manage college students
                </p>

            </div>


            <a
                href="add.php"
                class="btn btn-primary"
            >

                + Add Student

            </a>

        </div>


        <!-- ==========================================
             SEARCH
        ========================================== -->

        <div class="dashboard-table">

            <form
                method="GET"
                action="index.php"
                class="row g-2"
            >

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by enrollment, name or email..."
                        value="<?php
                            echo htmlspecialchars($search);
                        ?>"
                    >

                </div>


                <div class="col-md-2 d-grid">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        🔍 Search

                    </button>

                </div>

            </form>

        </div>


        <!-- ==========================================
             STUDENT TABLE
        ========================================== -->

        <div class="dashboard-table">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Enrollment</th>

                            <th>Name</th>

                            <th>Course</th>

                            <th>Semester</th>

                            <th>Division</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    if (
                        $students &&
                        mysqli_num_rows($students) > 0
                    ) {

                        $count = 1;

                        while (
                            $student =
                            mysqli_fetch_assoc($students)
                        ) {

                    ?>

                        <tr>

                            <td>
                                <?php echo $count++; ?>
                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $student["enrollment_no"]
                                );
                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student["first_name"]
                                    . " "
                                    . $student["last_name"]
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student["course_name"]
                                    ?? "N/A"
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student["semester"]
                                    ?? "N/A"
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $student["division"]
                                    ?? "N/A"
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                if (
                                    $student["status"]
                                    === "Active"
                                ) {

                                ?>

                                    <span class="badge bg-success">
                                        Active
                                    </span>

                                <?php

                                } else {

                                ?>

                                    <span class="badge bg-secondary">
                                        Inactive
                                    </span>

                                <?php

                                }

                                ?>

                            </td>


                            <td>

                                <a
                                    href="view.php?id=<?php
                                        echo $student["id"];
                                    ?>"
                                    class="btn btn-sm btn-info text-white"
                                >
                                    View
                                </a>


                                <a
                                    href="edit.php?id=<?php
                                        echo $student["id"];
                                    ?>"
                                    class="btn btn-sm btn-warning"
                                >
                                    Edit
                                </a>


                                <a
                                    href="delete.php?id=<?php
                                        echo $student["id"];
                                    ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm(
                                        'Are you sure you want to delete this student?'
                                    );"
                                >
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php

                        }

                    } else {

                    ?>

                        <tr>

                            <td
                                colspan="8"
                                class="text-center text-muted py-4"
                            >

                                No students found.

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>


    </div>

</div>

</body>

</html>