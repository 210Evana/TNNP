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

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>📘 My Registered Units</h2>
    <p>These are the units you have successfully registered this semester 🌼</p>

    <div class="unit-card shadow">
        <ul class="list-group">
        <?php if (mysqli_num_rows($result) > 0) { 
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <li class="list-group-item"><?php echo htmlspecialchars($row['unit_code'] . " - " . $row['unit_name']); ?></li>
        <?php } } else { ?>
                <li class="list-group-item text-muted">No units registered yet.</li>
        <?php } ?>
        </ul>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
