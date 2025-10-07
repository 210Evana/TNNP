<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

$user_id = $_SESSION['user_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

$message = "";

if ($student['fee_balance'] > 0) {
    $message = "<div class='alert alert-danger mt-3'>You cannot register units until you clear your balance: Ksh " . number_format($student['fee_balance'], 2) . "</div>";
} else {
    $course_id = $student['course_id'];
    $year = $student['year'];
    $sql_units = "SELECT * FROM units WHERE course_id='$course_id' AND year='$year'";
    $units = mysqli_query($conn, $sql_units);

    if (isset($_POST['register'])) {
        $selected_units = $_POST['units'] ?? [];
        foreach ($selected_units as $unit_id) {
            mysqli_query($conn, "INSERT INTO registrations (user_id, unit_id, semester) VALUES ('$user_id', '$unit_id', '1')");
        }
        $message = "<div class='alert alert-success mt-3'>Units registered successfully!</div>";
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>🧾 Register Units</h2>
    <p>Select your current semester units below 📚</p>

    <?php echo $message; ?>

    <?php if (empty($message) || str_contains($message, 'success')) { ?>
    <div class="unit-card shadow">
        <form method="POST">
            <?php while ($row = mysqli_fetch_assoc($units)) { ?>
                <div class="form-check">
                    <input type="checkbox" name="units[]" value="<?php echo $row['unit_id']; ?>" class="form-check-input" id="unit<?php echo $row['unit_id']; ?>">
                    <label class="form-check-label" for="unit<?php echo $row['unit_id']; ?>">
                        <?php echo htmlspecialchars($row['unit_code'] . " - " . $row['unit_name']); ?>
                    </label>
                </div>
            <?php } ?>
            <button type="submit" name="register" class="btn mt-3">Save Units</button>
        </form>
    </div>
    <?php } ?>
</div>

<?php include "../includes/footer.php"; ?>
