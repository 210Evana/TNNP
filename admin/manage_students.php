<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

// Update fee balance
if (isset($_POST['update_fee'])) {
    $id = $_POST['id'];
    $balance = $_POST['fee_balance'];
    mysqli_query($conn, "UPDATE users SET fee_balance='$balance' WHERE id='$id'");
}

// Get students
$students = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
?>
<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>Manage Students</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Year</th><th>Fee Balance</th><th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($students)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['fullname']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['course_id']; ?></td>
            <td><?php echo $row['year']; ?></td>
            <td><?php echo $row['fee_balance']; ?></td>
            <td>
                <form method="POST" style="display:flex; gap:5px;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="number" name="fee_balance" value="<?php echo $row['fee_balance']; ?>">
                    <button type="submit" name="update_fee">Update</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>
