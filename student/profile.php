<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

$user_id = $_SESSION['user_id'];
$sql = "SELECT u.*, c.course_name 
        FROM users u 
        LEFT JOIN courses c ON u.course_id = c.course_id 
        WHERE u.id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Password change logic
$success = $error = "";
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if (password_verify($current, $user['password'])) {
        if ($new === $confirm) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id='$user_id'");
            $success = "Password changed successfully!";
        } else {
            $error = "New passwords do not match!";
        }
    } else {
        $error = "Current password is incorrect!";
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <div class="dashboard-header">
        <h2>👩‍🎓 My Profile</h2>
        <p>Manage your personal details and account information 💖</p>
    </div>

    <div class="profile-card shadow">
        <img src="../<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Picture" class="profile-pic">
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Course:</strong> <?php echo htmlspecialchars($user['course_name'] ?? 'N/A'); ?></p>
        <p><strong>Year:</strong> <?php echo htmlspecialchars($user['year']); ?></p>
        <p><strong>Fee Balance:</strong> Ksh <?php echo number_format($user['fee_balance'], 2); ?></p>
    </div>

    <div class="unit-card mt-4 shadow">
        <h4>🔐 Change Password</h4>
        <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>
        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <button type="submit" name="change_password" class="btn">Update Password</button>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
