<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";

if (!isset($conn)) {
    header("Location: index.php?error=delete_failed");
    exit();
}


/* Get Subject ID */

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* Delete Subject */

$sql = "
    DELETE FROM subjects
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


if (mysqli_stmt_execute($stmt)) {

    header(
        "Location: index.php?success=subject_deleted"
    );

    exit();

} else {

    header(
        "Location: index.php?error=delete_failed"
    );

    exit();
}

?>