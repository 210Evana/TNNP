<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

$user_id = $_SESSION['user_id'];

$sql = "SELECT u.unit_code, u.unit_name 
        FROM registrations r 
        JOIN units u ON r.unit_id = u.unit_id 
        WHERE r.user_id='$user_id'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Registered Units</title>
    <link rel="stylesheet" href="../assets/CSS/style.css">
</head>
<body>
<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="profile.php">Profile</a>
    <a href="register_units.php">Register Units</a>
    <a href="view_units.php" class="active">My Units</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <h2>My Registered Units</h2>
    <ul>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <li><?php echo $row['unit_code'] . " - " . $row['unit_name']; ?></li>
    <?php } ?>
    </ul>
</div>
</body>
</html>
