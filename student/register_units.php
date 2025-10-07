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
    $message = "<div class='alert alert-danger mt-3'>
        ❌ You cannot register units until you clear your balance: Ksh " . number_format($student['fee_balance'], 2) . "
    </div>";
} else {
    $course_id = $student['course_id'];
    $year = $student['year'];
    $module = $_POST['module'] ?? '1';

    $sql_units = "SELECT * FROM units WHERE course_id='$course_id' AND year='$year' AND module='$module'";
    $units = mysqli_query($conn, $sql_units);

    if (isset($_POST['register'])) {
        $selected_units = $_POST['units'] ?? [];
        foreach ($selected_units as $unit_id) {
            mysqli_query($conn, "INSERT INTO registrations (user_id, unit_id, semester, module)
                VALUES ('$user_id', '$unit_id', '$module', '$module')");
        }
        $message = "<div class='alert alert-success mt-3'>✅ Units registered successfully for Module $module!</div>";
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>🧾 Register Units</h2>
    <p>Select your current module below and tick your units 📚</p>

    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="module" class="form-label fw-bold">Select Module:</label>
            <select name="module" id="module" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
                <option value="1" <?php if(isset($module) && $module == '1') echo 'selected'; ?>>Module 1</option>
                <option value="2" <?php if(isset($module) && $module == '2') echo 'selected'; ?>>Module 2</option>
            </select>
        </div>

        <div class="unit-card shadow">
            <?php if (mysqli_num_rows($units) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($units)) { ?>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="units[]" value="<?php echo $row['unit_id']; ?>" class="form-check-input" id="unit<?php echo $row['unit_id']; ?>">
                        <label class="form-check-label" for="unit<?php echo $row['unit_id']; ?>">
                            <?php echo htmlspecialchars($row['unit_code'] . " - " . $row['unit_name']); ?>
                        </label>
                    </div>
                <?php } ?>
                <button type="submit" name="register" class="btn btn-pink mt-3">💾 Save Units</button>
            <?php else: ?>
                <p class="text-muted mt-3">No units available for this module yet.</p>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
