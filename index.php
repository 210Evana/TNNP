<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            if (isset($_POST['remember'])) {
                setcookie("email", $email, time() + (86400 * 30), "/");
            }

            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No user found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>TNNP | Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/CSS/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
  <div class="register-wrapper">
    <div class="register-card">
      <h2 class="text-center mb-4 text-gradient">Student Login</h2>
      <?php if (!empty($error)) echo "<p class='text-danger text-center'>$error</p>"; ?>

      <form method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">School Email</label>
          <input type="email" id="email" name="email" class="form-control" required 
                 placeholder="example@tnnp.ac.ke"
                 value="<?php echo isset($_COOKIE['email']) ? $_COOKIE['email'] : ''; ?>">
        </div>

        <div class="mb-3 password-wrapper">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password">
          <i class="bi bi-eye-slash toggle-password" id="togglePassword"></i>
        </div>

        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
          <label class="form-check-label" for="rememberMe">Remember me</label>
          <a href="forgot_password.php" class="float-end forgot-link">Forgot password?</a>
        </div>

        <button type="submit" name="login" class="btn btn-pink">Login</button>

        <p>Don’t have an account? 
          <a href="register.php" class="text-pink">Register here</a>
        </p>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/JS/script.js"></script>
</body>
</html>
