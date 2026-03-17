<?php
include 'config.php';
include 'sidebar.php';

// Pagination settings
$limit = 10; // jumlah komentar per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;

// Hitung total komentar untuk pagination
$totalResult = $conn->query("SELECT COUNT(*) as total FROM komentar");
$totalKomentar = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalKomentar / $limit);

// Ambil data komentar dengan limit dan offset
$result = $conn->query("SELECT * FROM komentar ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Komentar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      padding-top: 56px;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .content {
      margin-left: 240px;
      padding: 30px;
    }
    table th, table td {
      vertical-align: middle;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
  <a class="navbar-brand" href="#">Komentar Genshin</a>
</nav>

<!-- Main Content -->
<div class="content">


  <h3>Data Komentar Lengkap</h3>

  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>No</th>
        <th>Username</th>
        <th>Komentar</th>
        <th>Tanggal</th>
        <th>Kategori</th>
        <th>Sentimen</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = $offset + 1;
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['username']); ?></td>
        <td><?= nl2br(htmlspecialchars($row['komentar'])); ?></td>
        <td><?= $row['tanggal']; ?></td>
        <td><?= $row['kategori']; ?></td>
        <td><?= $row['sentimen'] ? ucfirst($row['sentimen']) : 'Tidak Ada'; ?></td>

        <td>
          <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');" class="btn btn-sm btn-danger">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Pagination -->
  <nav>
    <ul class="pagination justify-content-center">
      <?php if ($page > 1): ?>
        <li class="page-item"><a class="page-link" href="?page=<?= $page - 1; ?>">&laquo;</a></li>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
          <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
        </li>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <li class="page-item"><a class="page-link" href="?page=<?= $page + 1; ?>">&raquo;</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</div>
</body>
</html>
