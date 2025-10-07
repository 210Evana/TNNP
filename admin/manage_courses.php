<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

// Add new course
if (isset($_POST['add'])) {
    $name = $_POST['course_name'];
    mysqli_query($conn, "INSERT INTO courses (course_name) VALUES ('$name')");
}

// Fetch courses
$courses = mysqli_query($conn, "SELECT * FROM courses");
?>
<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>Manage Courses</h2>
    <form method="POST">
        <input type="text" name="course_name" placeholder="Course Name" required>
        <button type="submit" name="add">Add Course</button>
    </form>
    <br>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Name</th></tr>
        <?php while ($row = mysqli_fetch_assoc($courses)) { ?>
        <tr>
            <td><?php echo $row['course_id']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>
