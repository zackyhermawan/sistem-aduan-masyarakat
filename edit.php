<?php
require 'konek.php';

if (!isset($_GET['id'])) {
    header('Location: riwayat_aduan.php');
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM aduan WHERE id = '$id'");
$aduan = mysqli_fetch_assoc($data);

$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['update'])) {
    $id_kategori = $_POST['id_kategori'];
    $deskripsi = $_POST['deskripsi'];

    $update = mysqli_query($conn, "UPDATE aduan SET id_kategori='$id_kategori', deskripsi='$deskripsi' WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Aduan berhasil diperbarui.'); window.location='riwayat_aduan.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui aduan.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Edit Aduan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Edit Aduan</h2>
    <form method="post">
      <div class="mb-4">
        <label class="block mb-1 font-medium">Kategori</label>
        <select name="id_kategori" class="w-full p-2 border rounded" required>
          <?php while ($kategori = mysqli_fetch_assoc($kategori_query)) : ?>
            <option value="<?= $kategori['id_kategori']; ?>" <?= $kategori['id_kategori'] == $aduan['id_kategori'] ? 'selected' : ''; ?>>
              <?= htmlspecialchars($kategori['nama_kategori']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-medium">Deskripsi</label>
        <textarea name="deskripsi" class="w-full p-2 border rounded" rows="4" required><?= htmlspecialchars($aduan['deskripsi']); ?></textarea>
      </div>
      <div class="flex justify-end gap-2">
        <a href="riwayat_aduan.php" class="px-4 py-2 bg-gray-400 text-white rounded">Batal</a>
        <button type="submit" name="update" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
      </div>
    </form>
  </div>

</body>
</html>
