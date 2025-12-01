<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kelurahanWK";

$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari form
$judul = $koneksi->real_escape_string($_POST['judul']);
$konten = $koneksi->real_escape_string($_POST['konten']);
$tanggal_posting = $koneksi->real_escape_string($_POST['tanggal_posting']);

// Upload file
$nama_file = $_FILES['gambar']['name'];
$tmp_file = $_FILES['gambar']['tmp_name'];
$folder_tujuan = "uploads/";
$path_file = $folder_tujuan . basename($nama_file);
$allowed_ext = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

// Ambil ekstensi file
$file_ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

// Validasi tipe file
if (!in_array($file_ext, $allowed_ext)) {
    echo "<script>alert('Jenis file tidak didukung. Hanya PDF/DOC/DOCX/XLS/PPT diperbolehkan.'); window.history.back();</script>";
    exit;
}

// Buat folder jika belum ada
if (!is_dir($folder_tujuan)) {
    mkdir($folder_tujuan, 0777, true);
}

// Pindahkan file ke folder
if (move_uploaded_file($tmp_file, $path_file)) {
    // Simpan ke database
    $sql = "INSERT INTO berita (judul, konten, gambar, tanggal_posting)
            VALUES ('$judul', '$konten', '$nama_file', '$tanggal_posting')";

    if ($koneksi->query($sql) === TRUE) {
        echo "<script>
            alert('Berita berhasil disimpan!');
            window.location.href = 'dashboard.php';
        </script>";
    } else {
        echo "Gagal menyimpan data: " . $koneksi->error;
    }
} else {
    echo "Gagal mengunggah file.";
}

$koneksi->close();
?>
