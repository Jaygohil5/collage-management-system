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

/* Check Teacher ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$teacher_id = (int) $_GET["id"];


/* Check Teacher Exists */

$sql = "
    SELECT id
    FROM teachers
    WHERE id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $teacher_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


/* Teacher Not Found */

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: index.php");
    exit();
}


/* Delete Teacher */

$delete_sql = "
    DELETE FROM teachers
    WHERE id = ?
";

$delete_stmt = mysqli_prepare(
    $conn,
    $delete_sql
);

mysqli_stmt_bind_param(
    $delete_stmt,
    "i",
    $teacher_id
);


if (mysqli_stmt_execute($delete_stmt)) {

    header(
        "Location: index.php?success=teacher_deleted"
    );

    exit();

} else {

    header(
        "Location: index.php?error=delete_failed"
    );

    exit();
}

?>