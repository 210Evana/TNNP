<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

$user_id = $_SESSION['user_id'];

// Fetch user + course name
$sql = "SELECT u.*, c.course_name 
        FROM users u 
        LEFT JOIN courses c ON u.course_id = c.course_id 
        WHERE u.id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard | TNNP</title>
    <link rel="stylesheet" href="../assets/CSS/style.css">
</head>
<body>
    <div class="student-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h4 class="sidebar-title">TNNP Portal 💖</h4>
            <a href="dashboard.php" class="active">🏠 Home</a>
            <a href="profile.php">👩‍🎓 Profile</a>
            <a href="register_units.php">🧾 Register Units</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="content">
            <div class="dashboard-header">
                <h2>Welcome, <span class="highlight"><?php echo htmlspecialchars($user['fullname']); ?></span> 🎀</h2>
                <p>Your student space looks bright today 🌸</p>
            </div>

            <div class="profile-card shadow">
                <img src="../<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Picture" class="profile-pic">
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Course:</strong> <?php echo htmlspecialchars($user['course_name'] ?? 'Not Assigned'); ?></p>
                <p><strong>Year of Study:</strong> <?php echo htmlspecialchars($user['year']); ?></p>
                <p><strong>Fee Balance:</strong> Ksh <?php echo number_format($user['fee_balance'], 2); ?></p>
            </div>
        </div>
    </div>
</body>
</html>
