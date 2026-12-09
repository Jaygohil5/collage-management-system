<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn)) {
    header("Location: index.php?error=database_connection_failed");
    exit();
}


// ==========================================
// GET STUDENT ID
// ==========================================

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$student_id = (int) $_GET["id"];


// ==========================================
// GET STUDENT IMAGE
// ==========================================

$sql = "
    SELECT profile_image
    FROM students
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


// Student not found

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}

$student = mysqli_fetch_assoc($result);


// ==========================================
// DELETE STUDENT
// ==========================================

$delete_sql = "
    DELETE FROM students
    WHERE id = ?
";

$delete_stmt = mysqli_prepare(
    $conn,
    $delete_sql
);

mysqli_stmt_bind_param(
    $delete_stmt,
    "i",
    $student_id
);


if (mysqli_stmt_execute($delete_stmt)) {

    // ======================================
    // DELETE PROFILE IMAGE
    // ======================================

    if (!empty($student["profile_image"])) {

        $image_path =
            "../../assets/images/"
            . $student["profile_image"];

        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    header(
        "Location: index.php?success=student_deleted"
    );

    exit();

} else {

    header(
        "Location: index.php?error=delete_failed"
    );

    exit();
}

?>