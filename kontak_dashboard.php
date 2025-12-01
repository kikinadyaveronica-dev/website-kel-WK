<?php
$koneksi = new mysqli("localhost", "root", "", "db_kelurahanWK");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    $tanggapan = $koneksi->real_escape_string($_POST["tanggapan"]);

    // Ambil data email untuk dikirim balasan
    $result = $koneksi->query("SELECT email FROM kontak WHERE id = $id");
    $row = $result->fetch_assoc();
    $email = $row['email'];

    // Simpan tanggapan ke DB
    $koneksi->query("UPDATE kontak SET tanggapan = '$tanggapan', tanggal_tanggapan = NOW(), status = 'Sudah Ditanggapi' WHERE id = $id");

    // Kirim email
    mail($email, "Tanggapan dari Kelurahan Wirakarya", $tanggapan, "From: kelurahan@wirakarya.go.id");

    echo "<script>alert('Tanggapan dikirim!'); window.location='kontak_dashboard.php';</script>";
}

$data = $koneksi->query("SELECT * FROM kontak ORDER BY tanggal_kirim DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Pesan dari Masyarakat</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Email</th>
                <th>Pesan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
                <td><?= $row['tanggal_kirim'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <?php if ($row['status'] == 'Belum Ditanggapi'): ?>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <textarea name="tanggapan" class="form-control mb-2" rows="2" placeholder="Tanggapan..."></textarea>
                            <button type="submit" class="btn btn-primary btn-sm">Kirim Tanggapan</button>
                        </form>
                    <?php else: ?>
                        <strong>Ditunggapi:</strong><br><?= nl2br(htmlspecialchars($row['tanggapan'])) ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
