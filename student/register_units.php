<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

$user_id = $_SESSION['user_id'];

// fetch student
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

// block if balance > 0
if ($student['fee_balance'] > 0) {
    echo "<h2>You cannot register units until you clear your balance: " . $student['fee_balance'] . "</h2>";
    exit;
}

// fetch units based on course & year
$course_id = $student['course_id'];
$year = $student['year'];

$sql_units = "SELECT * FROM units WHERE course_id='$course_id' AND year='$year'";
$units = mysqli_query($conn, $sql_units);

if (isset($_POST['register'])) {
    $selected_units = $_POST['units'] ?? [];
    foreach ($selected_units as $unit_id) {
        mysqli_query($conn, "INSERT INTO registrations (user_id, unit_id, semester) VALUES ('$user_id', '$unit_id', '1')");
    }
    echo "<p style='color:green'>Units registered successfully!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Units</title>
    <link rel="stylesheet" href="../assets/CSS/style.css">
</head>
<body>
<div class="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="profile.php">Profile</a>
    <a href="register_units.php" class="active">Register Units</a>
    <a href="view_units.php">My Units</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <h2>Register Units</h2>
    <form method="POST">
        <?php while ($row = mysqli_fetch_assoc($units)) { ?>
            <input type="checkbox" name="units[]" value="<?php echo $row['unit_id']; ?>"> 
            <?php echo $row['unit_code'] . " - " . $row['unit_name']; ?><br>
        <?php } ?>
        <button type="submit" name="register">Save Units</button>
    </form>
</div>
</body>
</html>
