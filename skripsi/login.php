<?php
session_start();
include 'config.php';

// Redirect ke start.php jika sudah login
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
  header("Location: start.php");
  exit;
}



$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
      $_SESSION['login'] = true;
      $_SESSION['username'] = $user['username'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['last_activity'] = time(); // Untuk sesi timeout opsional
      header("Location: start.php");

      if ($user['role'] === 'admin') {
        header("Location: start.php");
    } else {
        header("Location: index.php");
    }
    
      exit;
    } else {
      $error = "Password salah.";
    }
  } else {
    $error = "Akun tidak ditemukan.";
  }
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-container {
      max-width: 420px;
      margin: 100px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .form-tab {
      background: #e9e9ee;
      color: #999;
      text-align: center;
      padding: 10px 0;
      border-radius: 10px;
      margin-bottom: 25px;
      font-weight: 600;
    }
    .bottom-links {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
      font-size: 0.9rem;
    }
    .bottom-links a {
      color: #007bff;
      text-decoration: none;
    }
    .bottom-links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="form-tab">Login Akun</div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label>Username</label>
      <input name="username" type="text" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input name="password" type="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Login</button>
  </form>

  <div class="bottom-links">
    <a href="register.php">Daftar Sekarang</a>
  </div>
</div>

</body>
</html>
