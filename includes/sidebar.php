<div class="sidebar">
    <h4 class="sidebar-title">TNNP Portal 💖</h4>
    <?php if ($_SESSION['role'] == 'student') { ?>
        <a href="../student/dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="bi bi-house-door-fill"></i> Home</a>
        <a href="../student/profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>"><i class="bi bi-person-circle"></i> Profile</a>
        <a href="../student/register_units.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'register_units.php' ? 'active' : ''; ?>"><i class="bi bi-journal-plus"></i> Register Units</a>
        <a href="../student/view_units.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view_units.php' ? 'active' : ''; ?>"><i class="bi bi-list-check"></i> My Units</a>
        <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        
    <?php } elseif ($_SESSION['role'] == 'admin') { ?>
        <a href="../admin/dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="bi bi-speedometer"></i> Admin Home</a>
        <a href="../admin/manage_students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_students.php' ? 'active' : ''; ?>"><i class="bi bi-people-fill"></i> Manage Students</a>
        <a href="../admin/manage_courses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_courses.php' ? 'active' : ''; ?>"><i class="bi bi-book-fill"></i> Manage Courses</a>
        <a href="../admin/manage_units.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_units.php' ? 'active' : ''; ?>"><i class="bi bi-tags-fill"></i> Manage Units</a>
        <a href="../admin/fee_management.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'fee_management.php' ? 'active' : ''; ?>"><i class="bi bi-cash-stack"></i> Fee Management</a>
        <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    <?php } ?>
</div>