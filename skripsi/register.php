<?php
include 'config.php';
$error = $success = "";
$_SESSION['last_activity'] = time();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $role     = $_POST['role'] ?? 'user';

  if ($username === '' || $password === '') {
    $error = "Semua field wajib diisi.";
  } else {
    // Cek apakah username sudah digunakan
    $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $cek->store_result();
    if ($cek->num_rows > 0) {
      $error = "Username sudah digunakan.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $username, $hash, $role);
      if ($stmt->execute()) {
        $success = "Akun berhasil dibuat. Silakan login.";
      } else {
        $error = "Gagal membuat akun: " . $stmt->error;
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi Akun</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .register-container {
      max-width: 420px;
      margin: 100px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }
    .form-tab {
      background: #e9ecef;
      color: #6c757d;
      text-align: center;
      padding: 10px;
      border-radius: 10px;
      font-weight: 600;
      margin-bottom: 24px;
    }
    .bottom-links {
      display: flex;
      justify-content: space-between;
      margin-top: 16px;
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

<div class="register-container">
  <div class="form-tab">Registrasi Akun</div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php elseif ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="username">Username</label>
      <input name="username" id="username" type="text" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input name="password" id="password" type="password" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="role">Role</label>
      <select name="role" id="role" class="form-control">
        <option value="admin">Admin</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success btn-block">Daftar</button>
  </form>

  <div class="bottom-links">
    <a href="login.php">Login Sekarang</a>
  </div>
</div>

</body>
</html>
