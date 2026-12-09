<?php

require_once "config/database.php";

$username = "admin";
$password = "admin123";
$role = "admin";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check whether admin already exists
$check_sql = "SELECT id FROM users WHERE username = ?";
$check_stmt = mysqli_prepare($conn, $check_sql);

mysqli_stmt_bind_param($check_stmt, "s", $username);
mysqli_stmt_execute($check_stmt);

$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) > 0) {

    // Update existing admin password
    $update_sql = "UPDATE users 
                   SET password = ?, role = 'admin'
                   WHERE username = ?";

    $update_stmt = mysqli_prepare($conn, $update_sql);

    mysqli_stmt_bind_param(
        $update_stmt,
        "ss",
        $hashed_password,
        $username
    );

    if (mysqli_stmt_execute($update_stmt)) {
        echo "Admin account updated successfully!";
    } else {
        echo "Error updating admin: " . mysqli_error($conn);
    }

} else {

    // Create new admin
    $insert_sql = "INSERT INTO users 
                   (username, password, role)
                   VALUES (?, ?, ?)";

    $insert_stmt = mysqli_prepare($conn, $insert_sql);

    mysqli_stmt_bind_param(
        $insert_stmt,
        "sss",
        $username,
        $hashed_password,
        $role
    );

    if (mysqli_stmt_execute($insert_stmt)) {
        echo "Admin account created successfully!";
    } else {
        echo "Error creating admin: " . mysqli_error($conn);
    }
}

?>