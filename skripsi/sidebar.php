<!-- sidebar.php -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  .sidebar {
    position: fixed;
    top: 56px;
    left: 0;
    bottom: 0;
    width: 240px;
    background-color: #2d324f;
    padding-top: 20px;
    z-index: 999;
  }
  .sidebar .nav-link {
    color: white;
    font-weight: 500;
    padding: 12px 20px;
    display: flex;
    align-items: center;
  }
  .sidebar .nav-link:hover,
  .sidebar .nav-link.active {
    background-color: #3a405f;
    border-radius: 6px;
  }

  .sidebar .collapse a {
    font-size: 0.95rem;
    padding: 8px 32px;
    display: block;
    color: #cfd2e6;
  }

  .sidebar .collapse a:hover {
    background-color: #3a405f;
    color: white;
    border-radius: 4px;
  }

  .sidebar .dropdown-toggle::after {
    margin-left: auto;
    color: #fff;
  }
</style>

<div class="sidebar">
  <ul class="nav flex-column">

    <!-- Header PROJECTS -->
    <li class="nav-item d-flex justify-content-between align-items-center px-3 mb-2">
      <span class="text-light font-weight-bold">PROJECTS</span>
      <a href="add.php" class="btn btn-success btn-sm rounded-circle"><strong>+</strong></a>
    </li>

    <!-- Dropdown Project "Genshin" -->
    <li class="nav-item">
      <a class="nav-link dropdown-toggle" data-toggle="collapse" href="#genshinDropdown" role="button" aria-expanded="false" aria-controls="genshinDropdown">
        <span><i class="fa-solid fa-cookie-bite mr-2 text-success"></i> Genshin</span>
      </a>
      <div class="collapse" id="genshinDropdown">
        <a href="index.php">📊 Dashboard</a>
        <a href="data.php">📋 Data Komentar</a>
        <a href="tambah.php">➕ Tambah Komentar</a>
        <a href="topic_analysis.php">☁️ Analisis Topik</a>
        <a href="sentimen.php">📈 Analisis Sentimen</a>
        <a href="insight.php">AI insight</a>
      </div>
    </li>
  </ul>
</div>

<!-- jQuery & Bootstrap Bundle for Collapse -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script untuk buka dropdown saat pindah halaman -->
<script>
  $(document).ready(function () {
    const current = window.location.pathname.split("/").pop();
    const openPages = ["index.php", "data.php", "tambah.php", "topic_analysis.php", "sentimen.php"];

    if (openPages.includes(current)) {
      $('#genshinDropdown').collapse('show');
    }
  });
</script>
