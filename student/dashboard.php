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

// Set a default for profile_pic if not set in DB
$profile_pic = empty($user['profile_pic']) ? 'assets/images/default-profile.png' : $user['profile_pic'];
?>

<?php include "../includes/header.php"; ?>

<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <div class="dashboard-header">
        <h2>Welcome, <span class="highlight"><?php echo htmlspecialchars($user['fullname']); ?></span> <i class="bi bi-stars"></i></h2>
        <p>Your student space looks bright and ready for action! 🚀</p>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="profile-card">
                <p class="mb-0"><strong><i class="bi bi-envelope-fill"></i> Email:</strong></p>
                <p class="h5"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="profile-card">
                <p class="mb-0"><strong><i class="bi bi-book-fill"></i> Course:</strong></p>
                <p class="h5"><?php echo htmlspecialchars($user['course_name'] ?? 'Not Assigned'); ?></p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="profile-card">
                <p class="mb-0"><strong><i class="bi bi-calendar-check-fill"></i> Year:</strong></p>
                <p class="h5"><?php echo htmlspecialchars($user['year']); ?></p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="profile-card">
                <p class="mb-0"><strong><i class="bi bi-cash-coin"></i> Fee Balance:</strong></p>
                <p class="h5 highlight">Ksh <?php echo number_format($user['fee_balance'], 2); ?></p>
            </div>
        </div>
    </div>
    
    <div class="profile-card shadow">
        <div class="d-flex align-items-center">
            <img src="../<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture" class="profile-pic me-4">
            <div>
                <p>Manage your details and track your progress through the links on the side. We're here to help you succeed! <i class="bi bi-emoji-heart-eyes-fill"></i></p>
                <a href="profile.php" class="btn btn-sm btn-primary mt-2" style="background-color: #FF5733; border-color: #FF5733;">View Full Profile</a>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>

<script src="../assets/JS/script.js"></script>