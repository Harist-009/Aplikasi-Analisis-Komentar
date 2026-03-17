<?php 
include 'config.php'; 
?>

<?php
// Masukkan API key OpenAI kamu
$openai_api_key = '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'; // ← GANTI dengan API key Anda

// Fungsi untuk menganalisis komentar (kategori + sentimen)
function analisisKomentar($komentar) {
    global $openai_api_key;

    $prompt = "Analisis komentar berikut berdasarkan dua aspek:\n\n"
        . "1️⃣ Tentukan SENTIMEN: apakah komentar ini bersifat *positif*, *negatif*, atau *netral*.\n"
        . "2️⃣ Tentukan KATEGORI yang paling sesuai dari daftar berikut:\n"
        . "- Peradaban\n"
        . "- Pengembangan Diri\n"
        . "- Kesejahteraan Pribadi\n"
        . "- Katarsis\n"
        . "- Pendidikan\n"
        . "- Peningkatan Moral\n"
        . "- Instrumen Politik\n"
        . "- Bagian Signifikan dari Kehidupan\n"
        . "- Menghargai Desain Game\n"
        . "- Aksi Di Dunia Nyata\n"
        . "- Stratifikasi Sosial\n"
        . "- First Game\n"
        . "- OOT (Out of Topic)\n\n"
        . "Komentar: \"$komentar\"\n\n"
        . "Jawablah dalam format JSON seperti contoh berikut:\n"
        . "{ \"sentimen\": \"positif\", \"kategori\": \"Pendidikan\" }";

    $data = [
        "model" => "gpt-3.5-turbo",
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ],
        "temperature" => 0
    ];

    $ch = curl_init("https://api.openai.com/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer $openai_api_key"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        return ["sentimen" => "netral", "kategori" => "Tidak Diketahui"];
    }

    $result = json_decode($response, true);
    curl_close($ch);

    $content = trim($result['choices'][0]['message']['content'] ?? "");
    $decoded = json_decode($content, true);

    // Jika hasil tidak dapat di-decode atau tidak lengkap, isi default
    if (!is_array($decoded) || !isset($decoded['sentimen']) || !isset($decoded['kategori'])) {
        return ["sentimen" => "netral", "kategori" => "Tidak Diketahui"];
    }

    return $decoded;
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $komentar = $_POST['komentar'];
    $tanggal  = $_POST['tanggal'];

    // Analisis komentar
    $hasil = analisisKomentar($komentar);
    $sentimen = $hasil['sentimen'];
    $kategori = $hasil['kategori'];

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO komentar (username, komentar, tanggal, sentimen, kategori) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $komentar, $tanggal, $sentimen, $kategori);
    $stmt->execute();

    header('Location: data.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Komentar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h3>Tambah Komentar</h3>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Komentar</label>
        <textarea name="komentar" class="form-control" rows="4" required></textarea>
      </div>

      <div class="form-group">
        <label>Tanggal</label>
        <input type="datetime-local" name="tanggal" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-success">Simpan & Analisis</button>
      <a href="data.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>
