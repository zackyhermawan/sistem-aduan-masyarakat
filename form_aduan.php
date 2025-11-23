<?php
$koneksi = new mysqli("localhost", "root", "", "tugas_rpl");
session_start();

// Validasi koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data dari session user login
$id_user = $_SESSION['id_user']; // pastikan login berhasil simpan ini
 
// Ambil data dari form
$id_kategori = $_POST['judul'];
$judul_aduan = $_POST['judul_aduan'];
$deskripsi = $_POST['isi'];
$lampiran = $_FILES['gambar']['name'];
$target = "uploads/" . basename($lampiran);

// Upload file
move_uploaded_file($_FILES['gambar']['tmp_name'], $target);

// Simpan ke tabel aduan
$sql = "INSERT INTO aduan (id_user, id_kategori, judul_aduan, deskripsi, lampiran, status)
        VALUES ('$id_user', '$id_kategori', '$judul_aduan', '$deskripsi', '$lampiran', 'Diproses')";

if ($koneksi->query($sql) === TRUE) {
    $id_aduan = $koneksi->insert_id;

    // Kirim notifikasi
    $isi_notif = "Aduan '$judul_aduan' telah berhasil dikirim dan sedang diproses.";
    $koneksi->query("INSERT INTO notifikasi (id_user, isi_notifikasi) VALUES ('$id_user', '$isi_notif')");

    header("Location: riwayat_aduan.php");
} else {
    echo "Gagal kirim: " . $koneksi->error;
}
?>
