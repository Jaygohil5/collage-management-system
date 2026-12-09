<?php

session_start();

require_once "../config/database.php";

// Support the connection variable names used by the database configuration.
$conn = $conn ?? ($mysqli ?? ($connection ?? null));

if (!$conn instanceof mysqli) {
    header("Location: login.php?error=db");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    header("Location: login.php?error=empty");
    exit();
}

$sql = "SELECT id, username, password, role
        FROM users
        WHERE username = ? AND role = 'admin'
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {

    $admin = mysqli_fetch_assoc($result);

    if (password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];
        $_SESSION["admin_role"] = $admin["role"];

        header("Location: dashboard.php");
        exit();
    }
}

header("Location: login.php?error=invalid");
exit();
?>