<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

// Add unit
if (isset($_POST['add'])) {
    $code = $_POST['unit_code'];
    $name = $_POST['unit_name'];
    $course = $_POST['course_id'];
    $year = $_POST['year'];
    mysqli_query($conn, "INSERT INTO units (unit_code, unit_name, course_id, year) VALUES ('$code','$name','$course','$year')");
}

// Fetch units
$units = mysqli_query($conn, "SELECT u.unit_id, u.unit_code, u.unit_name, c.course_name, u.year
FROM units u JOIN courses c ON u.course_id = c.course_id");
$courses = mysqli_query($conn, "SELECT * FROM courses");
?>
<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>Manage Units</h2>
    <form method="POST">
        <input type="text" name="unit_code" placeholder="Unit Code" required>
        <input type="text" name="unit_name" placeholder="Unit Name" required>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php while ($row = mysqli_fetch_assoc($courses)) { ?>
            <option value="<?php echo $row['course_id']; ?>"><?php echo $row['course_name']; ?></option>
            <?php } ?>
        </select>
        <select name="year" required>
            <option value="1">Year 1</option>
            <option value="2">Year 2</option>
            <option value="3">Year 3</option>
            <option value="4">Year 4</option>
        </select>
        <button type="submit" name="add">Add Unit</button>
    </form>
    <br>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Code</th><th>Name</th><th>Course</th><th>Year</th></tr>
        <?php while ($row = mysqli_fetch_assoc($units)) { ?>
        <tr>
            <td><?php echo $row['unit_id']; ?></td>
            <td><?php echo $row['unit_code']; ?></td>
            <td><?php echo $row['unit_name']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
            <td><?php echo $row['year']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>
