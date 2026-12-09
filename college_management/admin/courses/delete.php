<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    header("Location: index.php?error=delete_failed");
    exit();
}


// ==========================================
// GET COURSE ID
// ==========================================

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$course_id = (int) $_GET["id"];


// ==========================================
// CHECK COURSE EXISTS
// ==========================================

$sql = "
    SELECT id
    FROM courses
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $course_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}


// ==========================================
// DELETE COURSE
// ==========================================

$delete_sql = "
    DELETE FROM courses
    WHERE id = ?
";

$delete_stmt = mysqli_prepare(
    $conn,
    $delete_sql
);

mysqli_stmt_bind_param(
    $delete_stmt,
    "i",
    $course_id
);


if (mysqli_stmt_execute($delete_stmt)) {

    header(
        "Location: index.php?success=course_deleted"
    );

    exit();

} else {

    header(
        "Location: index.php?error=delete_failed"
    );

    exit();
}

?>