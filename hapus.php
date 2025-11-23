<?php
require 'konek.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $id = mysqli_real_escape_string($conn, $id);

    $hapus = mysqli_query($conn, "DELETE FROM aduan WHERE id = '$id'");

    if ($hapus) {
        echo "<script>alert('Aduan berhasil dihapus.'); window.location='riwayat_aduan.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus aduan.'); window.location='riwayat_aduan.php';</script>";
    }
} else {
    header("Location: riwayat_aduan.php");
}
?>
