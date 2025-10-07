<?php
include "db.php";

// Using PDO to fetch courses
$pdo = new PDO("mysql:host=localhost;dbname=tnnp", "root", "");

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $course_name = $_POST['course'];
    $year = $_POST['year'];

    // Password restrictions: at least 8 chars, 1 uppercase, 1 number
    if (!preg_match("/^(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $error = "Password must be at least 8 characters long, contain an uppercase letter and a number.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $role = "student";
        $profile_pic = ($gender == "male") ? "assets/images/male.png" : "assets/images/woman.png";

        if (!str_ends_with($email, '@tnnp.ac.ke')) {
            $error = 'Please use a valid TNNP school email (e.g. someone@tnnp.ac.ke)';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT course_id FROM courses WHERE course_name = ?");
                $stmt->execute([$course_name]);
                $course_id = $stmt->fetchColumn();

                if (!$course_id) {
                    $error = "Invalid course selected.";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, gender, role, course_id, year, profile_pic)
                                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$fullname, $email, $hashed_password, $gender, $role, $course_id, $year, $profile_pic]);
                    header("Location: index.php");
                    exit;
                }
            } catch (PDOException $e) {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TNNP | Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/CSS/style.css">
</head>

<body>
    <div class="register-wrapper">
        <div class="register-card">
            <h2 class="text-center mb-4 text-gradient">Student Registration</h2>
            <?php if (isset($error)) echo "<p class='text-danger text-center'>$error</p>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">School Email</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="example@tnnp.ac.ke">
                </div>

                <div class="mb-3 password-wrapper">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password">
                    <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
                    <small class="text-muted d-block mt-1">At least 8 chars, 1 uppercase, 1 number</small>
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select id="gender" name="gender" class="form-select" required>
                        <option value="">--Select Gender--</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="course" class="form-label">Course</label>
                    <select id="course" name="course" class="form-select" required>
                        <option value="">--Select Course--</option>
                        <?php
                        $stmt = $pdo->query("SELECT course_name FROM courses");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='{$row['course_name']}'>{$row['course_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="year" class="form-label">Year of Study</label>
                    <input type="number" id="year" name="year" class="form-control" min="1" max="4" placeholder="Enter year (1 - 4)" required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                    <a href="forgot_password.php" class="float-end forgot-link">Forgot password?</a>
                </div>

                <button type="submit" name="register" class="btn btn-pink">Register</button>
                <p>Already have an account? 
                    <a href="index.php" class="text-pink">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/JS/script.js"></script>
</body>
</html>
