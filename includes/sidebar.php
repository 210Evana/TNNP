<div class="sidebar">
    <?php if ($_SESSION['role'] == 'student') { ?>
        <a href="../student/dashboard.php">Home</a>
        <a href="../student/profile.php">Profile</a>
        <a href="../student/register_units.php">Register Units</a>
        <a href="../student/view_units.php">My Units</a>
        <a href="../logout.php">Logout</a>
    <?php } elseif ($_SESSION['role'] == 'admin') { ?>
        <a href="../admin/dashboard.php">Admin Home</a>
        <a href="../admin/manage_students.php">Manage Students</a>
        <a href="../admin/manage_courses.php">Manage Courses</a>
        <a href="../admin/manage_units.php">Manage Units</a>
        <a href="../admin/fee_management.php">Fee Management</a>
        <a href="../logout.php">Logout</a>
    <?php } ?>
</div>
