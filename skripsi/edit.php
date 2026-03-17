<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM komentar WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Komentar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { min-height: 100vh; display: flex; flex-direction: column; }
    .wrapper { display: flex; flex: 1; }
    .sidebar { width: 250px; background-color: #0d6efd; padding: 20px 10px; min-height: calc(100vh - 56px); }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-radius: 5px; margin-bottom: 5px; }
    .sidebar a:hover, .sidebar a.active { background-color: #084298; }
    .content { flex: 1; padding: 30px; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Komentar Genshin</a>
    </div>
  </nav>

  <div class="wrapper">
    <div class="sidebar">
      <h4 class="text-white text-center mb-4">Menu</h4>
      <a href="index.php">📋 Data Komentar</a>
      <a href="tambah.php">➕ Tambah Komentar</a>
    </div>

    <div class="content">
      <h3>Edit Komentar</h3>
      <hr>

      <form method="POST">
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="username" class="form-control" value="<?= $data['username'] ?>" required>
        </div>
        <div class="mb-3">
          <label>Komentar</label>
          <textarea name="komentar" class="form-control" rows="4" required><?= $data['komentar'] ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </form>

      <?php
      if (isset($_POST['update'])) {
        $username = $conn->real_escape_string($_POST['username']);
        $komentar = $conn->real_escape_string($_POST['komentar']);
        $conn->query("UPDATE komentar SET username='$username', komentar='$komentar' WHERE id=$id");
        echo "<script>window.location='index.php';</script>";
      }
      ?>
    </div>
  </div>
</body>
</html>
