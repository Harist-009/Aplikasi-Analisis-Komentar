<?php include 'config.php'; ?>
<?php include 'sidebar.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buat Project Baru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { padding-top: 56px; background-color: #f8f9fa; }
    .content { margin-left: 240px; padding: 30px; }
    .form-card {
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="#">Buat Project Baru</a>
</nav>

<div class="content">
  <div class="form-card">
    <h4 class="mb-4">Formulir Project</h4>
    <form method="POST" action="project_save.php">
      <div class="form-group">
        <label>Nama Project</label>
        <input type="text" name="judul" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Initial</label>
        <input type="text" name="initial" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

</body>
</html>
