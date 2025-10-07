<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../assets/CSS/style.css">
</head>
<body>
<?php include "../includes/header.php"; ?>
<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="profile.php" class="active">Profile</a>
    <a href="register_units.php">Register Units</a>
    <a href="view_units.php">My Units</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <h2>My Profile</h2>
    <img src="../<?php echo $user['profile_pic']; ?>" width="120"><br>
    <p><strong>Full Name:</strong> <?php echo $user['fullname']; ?></p>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
    <p><strong>Course:</strong> <?php echo $user['course_id']; ?></p>
    <p><strong>Year:</strong> <?php echo $user['year']; ?></p>
    <p><strong>Fee Balance:</strong> <?php echo $user['fee_balance']; ?></p>
</div>
</body>
</html>
