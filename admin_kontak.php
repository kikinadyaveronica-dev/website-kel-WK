<?php
$koneksi = new mysqli("localhost", "root", "", "db_kelurahan");

// Menyimpan tanggapan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['jawaban'])) {
    $id_kontak = (int)$_POST["id_kontak"];
    $jawaban = $koneksi->real_escape_string($_POST["jawaban"]);

    $koneksi->query("INSERT INTO tanggapan (id_kontak, jawaban) VALUES ('$id_kontak', '$jawaban')");
    echo "<script>alert('Tanggapan dikirim!'); window.location='admin_kontak.php';</script>";
}

// Ambil pesan dan tanggapan
$pesan = $koneksi->query("SELECT * FROM kontak ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin – Kontak Masuk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h3 class="mb-4">Pesan Masuk</h3>
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Email</th>
          <th>Pesan</th>
          <th>Tanggapan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $pesan->fetch_assoc()) : ?>
          <?php
            $id = $row['id'];
            $cek = $koneksi->query("SELECT * FROM tanggapan WHERE id_kontak = $id")->fetch_assoc();
          ?>
          <tr>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
            <td><?= $cek ? nl2br(htmlspecialchars($cek['jawaban'])) : "<em>Belum ditanggapi</em>" ?></td>
            <td>
              <?php if (!$cek): ?>
              <form method="POST">
                <input type="hidden" name="id_kontak" value="<?= $id ?>">
                <textarea name="jawaban" class="form-control mb-2" required placeholder="Tulis tanggapan..."></textarea>
                <button class="btn btn-sm btn-success">Kirim</button>
              </form>
              <?php else: ?>
              <span class="text-success">Sudah ditanggapi</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
