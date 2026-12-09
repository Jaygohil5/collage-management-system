<?php

session_start();

/* Clear student session */
unset($_SESSION["student_id"]);
unset($_SESSION["student_username"]);
unset($_SESSION["student_role"]);

/* Destroy session */
session_destroy();

/* Redirect to student login */
header("Location: login.php");
exit();

?>