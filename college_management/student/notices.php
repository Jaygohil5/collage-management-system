<?php

session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

if (!isset($conn)) {
    exit("Database connection is unavailable.");
}

$notices = [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, title, description, notice_date, created_at
     FROM notices
     ORDER BY notice_date DESC, id DESC"
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $notices[] = $row;
}

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notices - Student Panel</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../assets/css/student.css">

    <style>

        .notice-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .notice-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .notice-title {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .notice-date {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 15px;
        }

        .notice-description {
            font-size: 15px;
            color: #475569;
            line-height: 1.7;
            white-space: pre-line;
        }

        .notice-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-right: 14px;
        }

        .notice-heading {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .notice-heading h2 {
            margin: 0;
            font-size: 25px;
            font-weight: 600;
        }

        .empty-notices {
            text-align: center;
            padding: 60px 20px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .empty-notices .icon {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .empty-notices h4 {
            color: #334155;
        }

        .empty-notices p {
            color: #64748b;
            margin-bottom: 0;
        }

    </style>

</head>
<link rel="stylesheet" href="../assets/css/student.css">
<body>

<div class="student-layout">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="sidebar-header">
            <h4>Student Panel</h4>
        </div>

        <a href="dashboard.php">🏠 Dashboard</a>

        <a href="profile.php">👤 Profile</a>

        <a href="subjects.php">📚 Subjects</a>

        <a href="attendance.php">📋 Attendance</a>

        <a href="results.php">📊 Results</a>

        <a href="notices.php" class="active">📢 Notices</a>

        <a href="logout.php">🚪 Logout</a>

    </div>


    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h3>Notices</h3>
                <p>College announcements and important updates</p>
            </div>

            <div>
                <span class="student-name">
                    👨‍🎓
                    <?php echo htmlspecialchars($_SESSION["student_username"]); ?>
                </span>
            </div>

        </div>


        <!-- CONTENT -->
        <div class="container-fluid py-4">

            <div class="notice-heading">

                <div class="notice-icon">
                    📢
                </div>

                <div>
                    <h2>College Notices</h2>
                    <p class="text-muted mb-0">
                        Stay updated with the latest college announcements.
                    </p>
                </div>

            </div>


            <?php if (count($notices) > 0): ?>

                <?php foreach ($notices as $notice): ?>

                    <div class="notice-card">

                        <div class="notice-title">

                            <?php echo htmlspecialchars($notice["title"]); ?>

                        </div>

                        <div class="notice-date">

                            📅
                            <?php
                            echo date(
                                "d M Y",
                                strtotime($notice["notice_date"])
                            );
                            ?>

                        </div>

                        <div class="notice-description">

                            <?php
                            echo htmlspecialchars($notice["description"]);
                            ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-notices">

                    <div class="icon">
                        📢
                    </div>

                    <h4>No Notices Available</h4>

                    <p>
                        There are currently no college notices available.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>