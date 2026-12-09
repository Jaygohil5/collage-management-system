<?php

session_start();

require_once "../../config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    $enrollment_no = trim($_POST["enrollment_no"] ?? "");
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");

    require_once __DIR__ . "/../../config/database.php";

    if (
        $username === "" ||
        $password === "" ||
        $confirm_password === "" ||
        $enrollment_no === "" ||
        $first_name === "" ||
        $last_name === ""
    ) {

        $error = "Please fill all required fields.";

    } elseif ($password !== $confirm_password) {

        $error = "Passwords do not match.";

    } elseif (strlen($password) < 6) {

        $error = "Password must contain at least 6 characters.";

    } else {

        /* Check username */
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE username = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {

            $error = "Username already exists.";

        } else {

            mysqli_stmt_close($stmt);

            /* Check enrollment number */
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id FROM students WHERE enrollment_no = ? LIMIT 1"
            );

            mysqli_stmt_bind_param($stmt, "s", $enrollment_no);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {

                $error = "Enrollment number already exists.";

            } else {

                mysqli_stmt_close($stmt);

                /* Hash password */
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                mysqli_begin_transaction($conn);

                try {

                    /* Create user */
                    $stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO users
                        (username, password, role)
                        VALUES (?, ?, 'student')"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ss",
                        $username,
                        $hashed_password
                    );

                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Unable to create account.");
                    }

                    $user_id = mysqli_insert_id($conn);

                    mysqli_stmt_close($stmt);


                    /* Create student */
                    $stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO students
                        (
                            user_id,
                            enrollment_no,
                            first_name,
                            last_name,
                            status
                        )
                        VALUES (?, ?, ?, ?, 'Active')"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "isss",
                        $user_id,
                        $enrollment_no,
                        $first_name,
                        $last_name
                    );

                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Unable to create student profile.");
                    }

                    mysqli_stmt_close($stmt);

                    mysqli_commit($conn);

                    $success = "Registration successful! You can now login.";

                    $_POST = [];

                } catch (Exception $e) {

                    mysqli_rollback($conn);

                    $error = $e->getMessage();
                }
            }

            if (isset($stmt) && $stmt) {
                mysqli_stmt_close($stmt);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Student Registration</title>

    <link
        rel="stylesheet"
        href="../../assets/css/login.css"
    >

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <div class="login-header">

            <div class="login-icon">
                📝
            </div>

            <h2>Student Registration</h2>

            <p>
                College Management System
            </p>

        </div>


        <?php if ($error !== ""): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <?php if ($success !== ""): ?>

            <div class="success-message">
                <?php echo htmlspecialchars($success); ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="">

            <div class="form-group">

                <label>
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    placeholder="Create username"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Create password"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Enrollment Number
                </label>

                <input
                    type="text"
                    name="enrollment_no"
                    placeholder="Enter enrollment number"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    First Name
                </label>

                <input
                    type="text"
                    name="first_name"
                    placeholder="Enter first name"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Last Name
                </label>

                <input
                    type="text"
                    name="last_name"
                    placeholder="Enter last name"
                    required
                >

            </div>


            <button
                type="submit"
                class="login-btn"
            >
                Register
            </button>

        </form>


        <div class="login-footer">

            <a href="../../student/login.php">
                🔐 Already have an account? Login
            </a>

        </div>

    </div>

</div>

</body>

</html>