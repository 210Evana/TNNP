<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

// update fee balances
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $balance = $_POST['fee_balance'];
    mysqli_query($conn, "UPDATE users SET fee_balance='$balance' WHERE id='$id'");
}

$students = mysqli_query($conn, "SELECT id, fullname, email, fee_balance FROM users WHERE role='student'");
?>
<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>Fee Management</h2>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Fee Balance</th><th>Action</th></tr>
        <?php while ($row = mysqli_fetch_assoc($students)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['fullname']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['fee_balance']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="number" name="fee_balance" value="<?php echo $row['fee_balance']; ?>">
                    <button type="submit" name="update">Update</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>
