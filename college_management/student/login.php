<?php

session_start();

if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit();
}

require_once "../config/database.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is unavailable.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $error = "Please enter username and password.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, username, password, role
             FROM users
             WHERE username = ?
             AND role = 'student'
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($student = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $student["password"])) {

                $_SESSION["student_id"] = $student["id"];
                $_SESSION["student_username"] = $student["username"];
                $_SESSION["student_role"] = $student["role"];

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Invalid username or password.";

            }

        } else {

            $error = "Invalid username or password.";

        }

        mysqli_stmt_close($stmt);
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

    <title>Student Login</title>

   
    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <div class="login-header">

            <div class="login-icon">
                🎓
            </div>

            <h2>Student Login</h2>

            <p>
                College Management System
            </p>

        </div>


        <?php if ($error !== ""): ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="">

            <div class="form-group">

                <label for="username">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    value="<?php echo htmlspecialchars($username ?? ""); ?>"
                    autocomplete="username"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="password-box">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                    >
                        👁
                    </button>

                </div>

            </div>


            <button
                type="submit"
                class="login-btn"
            >
                Login
            </button>

        </form>


       <div class="login-footer">

    <a href="../admin/students/create_account.php">
        📝 Register Student
    </a>

    <span class="footer-divider">|</span>

    <a href="../admin/login.php">
        🔐 Admin Login
    </a>

</div>

    </div>

</div>


<script>

function togglePassword() {

    const password = document.getElementById("password");

    const button = document.querySelector(".password-toggle");

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "🙈";

    } else {

        password.type = "password";
        button.textContent = "👁";

    }

}

</script>

</body>

</html>