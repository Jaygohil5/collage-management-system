<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";


// ==========================================
// SEARCH
// ==========================================

$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $sql = "
        SELECT *
        FROM courses
        WHERE course_name LIKE ?
           OR course_code LIKE ?
        ORDER BY id DESC
    ";

    $stmt = mysqli_prepare($GLOBALS["conn"], $sql);

    $search_value = "%" . $search . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $search_value,
        $search_value
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    $sql = "
        SELECT *
        FROM courses
        ORDER BY id DESC
    ";

    $result = mysqli_query($GLOBALS["conn"], $sql);
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Course Management</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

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
    <a href="../students/index.php">👨‍🎓 Students</a>
    <a href="../teachers/index.php">🧑‍🏫 Teachers</a>
    <a href="index.php" class="active">🎓 Courses</a>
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
            Course Management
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


    <!-- CONTENT -->

    <div class="dashboard-content">


        <div class="dashboard-table">


            <!-- HEADER -->

            <div class="d-flex
                        justify-content-between
                        align-items-center
                        mb-4">

                <div>

                    <h3>
                        Courses
                    </h3>

                    <p class="text-muted mb-0">
                        Manage college courses
                    </p>

                </div>


                <a
                    href="add.php"
                    class="btn btn-primary"
                >
                    + Add Course
                </a>

            </div>


            <!-- ==================================
                 SUCCESS / ERROR MESSAGES
            =================================== -->

            <?php

            if (
                isset($_GET["success"])
            ) {

                if (
                    $_GET["success"]
                    === "course_added"
                ) {

            ?>

                    <div class="alert alert-success">
                        ✅ Course added successfully!
                    </div>

            <?php

                }

                if (
                    $_GET["success"]
                    === "course_updated"
                ) {

            ?>

                    <div class="alert alert-success">
                        ✅ Course updated successfully!
                    </div>

            <?php

                }

                if (
                    $_GET["success"]
                    === "course_deleted"
                ) {

            ?>

                    <div class="alert alert-success">
                        ✅ Course deleted successfully!
                    </div>

            <?php

                }

            }


            if (
                isset($_GET["error"])
            ) {

                if (
                    $_GET["error"]
                    === "delete_failed"
                ) {

            ?>

                    <div class="alert alert-danger">
                        ❌ Failed to delete course.
                    </div>

            <?php

                }

            }

            ?>


            <!-- ==================================
                 SEARCH
            =================================== -->

            <form
                method="GET"
                class="row g-2 mb-4"
            >

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by course name or code..."
                        value="<?php
                            echo htmlspecialchars($search);
                        ?>"
                    >

                </div>


                <div class="col-md-2 d-grid">

                    <button
                        type="submit"
                        class="btn btn-dark"
                    >
                        🔍 Search
                    </button>

                </div>

            </form>


            <!-- ==================================
                 COURSE TABLE
            =================================== -->

            <div class="table-responsive">

                <table
                    class="table table-bordered
                           table-hover align-middle"
                >

                    <thead class="table-dark">

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Course Name
                            </th>

                            <th>
                                Course Code
                            </th>

                            <th>
                                Duration
                            </th>

                            <th>
                                Description
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    if (
                        $result &&
                        mysqli_num_rows($result) > 0
                    ) {

                        $count = 1;

                        while (
                            $course =
                            mysqli_fetch_assoc($result)
                        ) {

                    ?>

                        <tr>

                            <td>
                                <?php
                                echo $count++;
                                ?>
                            </td>


                            <td>

                                <strong>

                                    <?php

                                    echo htmlspecialchars(
                                        $course["course_name"]
                                    );

                                    ?>

                                </strong>

                            </td>


                            <td>

                                <span
                                    class="badge bg-primary"
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $course["course_code"]
                                    );

                                    ?>

                                </span>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $course["duration"]
                                    ?: "-"
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                $description =
                                    $course["description"]
                                    ?: "-";

                                echo htmlspecialchars(
                                    strlen($description) > 60
                                    ? substr(
                                        $description,
                                        0,
                                        60
                                    ) . "..."
                                    : $description
                                );

                                ?>

                            </td>


                            <td>

                                <a
                                    href="view.php?id=<?php
                                        echo $course["id"];
                                    ?>"
                                    class="btn btn-sm
                                           btn-info text-white"
                                >
                                    View
                                </a>


                                <a
                                    href="edit.php?id=<?php
                                        echo $course["id"];
                                    ?>"
                                    class="btn btn-sm
                                           btn-warning"
                                >
                                    Edit
                                </a>


                                <a
                                    href="delete.php?id=<?php
                                        echo $course["id"];
                                    ?>"
                                    class="btn btn-sm
                                           btn-danger"
                                    onclick="
                                        return confirm(
                                            'Are you sure you want to delete this course?'
                                        );
                                    "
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
                                colspan="6"
                                class="text-center text-muted py-4"
                            >

                                No courses found.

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