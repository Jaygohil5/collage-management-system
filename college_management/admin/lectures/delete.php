<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
    exit();
}

require_once "../../config/database.php";
global $conn;


$id = intval($_GET["id"] ?? 0);


if ($id <= 0) {
    header("Location: index.php");
    exit();
}


/* Delete Lecture */

$sql = "DELETE FROM lectures WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


if (mysqli_stmt_execute($stmt)) {

    header(
        "Location: index.php?success=lecture_deleted"
    );

    exit();

} else {

    header(
        "Location: index.php?error=delete_failed"
    );

    exit();

}

?>