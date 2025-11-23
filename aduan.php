<?php 
session_start();

if (!isset($_SESSION['email'])) {
  header('location: index.php');
  exit();
}

require 'konek.php';
$loggedIn = isset($_SESSION['email']);

if(isset($_POST['add_aduan'])) {
  // Ambil data dari form
  $nama_pengadu = mysqli_real_escape_string($conn, $_POST['nama_pengadu']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
  $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  // Inisialisasi lampiran kosong
  $lampiran = '';

  // Cek apakah file dikirim
  if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    $allowed_extension = ['png', 'jpg'];
    $nama = $_FILES['file']['name'];
    $dot = explode('.', $nama);
    $ekstensi = strtolower(end($dot));
    $ukuran = $_FILES['file']['size'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $image = md5(uniqid($nama, true) . time()) . '.' . $ekstensi;

    if (in_array($ekstensi, $allowed_extension)) {
      if ($ukuran < 15000000) {
        // Pastikan folder 'img/' ada
        if (!file_exists('img')) {
          mkdir('img', 0777, true);
        }
        move_uploaded_file($file_tmp, 'img/' . $image);
        $lampiran = $image;
      } else {
        echo "Ukuran file terlalu besar!";
        exit();
      }
    } else {
      echo "Ekstensi file tidak didukung!";
      exit();
    }
  }

  // Simpan ke tabel aduan
  $add = mysqli_query($conn, "INSERT INTO aduan(
    nama_pengadu, email, no_telepon, id_kategori, deskripsi, lampiran
  ) VALUES (
    '$nama_pengadu', '$email', '$no_telepon', '$kategori', '$deskripsi', '$lampiran'
  )");

  if ($add) {
          header('location:aduan.php');
  } else {
    echo "Gagal menyimpan aduan.";

  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Form Pengaduan</title>
  <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-white text-slate-800">

<!-- Modal Keluar Halaman -->
<div id="logoutPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-80 text-center">
    <p class="mb-8">Apakah Anda yakin ingin keluar?</p>
    <div class="flex justify-center gap-4">
      <button onclick="closeLogoutPopup()" class="px-6 py-2 bg-[#61B3FF] text-white rounded hover:bg-blue-500">Batal</button>
      <a href="keluar.php" class="px-9 py-2 bg-red-600 text-white rounded hover:bg-red-700">Ya</a>
    </div>
  </div>
</div>


  <section class="flex flex-col md:flex-row min-h-screen">
    <div class="bg-[#363636] w-full md:w-44 p-4">
      <nav class="flex flex-col justify-between w-full md:py-5 py-2 px-4 min-h-screen text-white">

      <div>
        <div class="flex mb-5 gap-3 justify-center items-center">
          <img src="assets/logo_Basdat.png" class="w-16 h-16">
        </div>
        <ul class="flex md:flex-col justify-center flex-row md:gap-4 gap-2">
          <li><a class="flex md:border-none border border-gray-100/10 font-medium md:text-[17px] text-sm px-4 py-2 md:py-3 rounded transition-all duration-200 hover:bg-gray-200 hover:text-slate-800" href="index.php">Beranda</a></li>
          <li><a class="flex md:border-none border border-gray-100/10 font-medium md:text-[17px] text-sm px-4 py-2 md:py-3 rounded transition-all duration-200 bg-gray-200 text-slate-800" href="aduan.php">Aduan</a></li>
          <li><a class="flex md:border-none border border-gray-100/10 font-medium md:text-[17px] text-sm px-4 py-2 md:py-3 rounded transition-all duration-200 hover:bg-gray-200 hover:text-slate-800" href="riwayat_aduan.php">Riwayat</a></li>
        </ul>
      </div>
        

      <div class="pb-8">
        <button onclick="openLogoutPopup()" class="text-red-600 px-4 ">Keluar</button>
      </div>
      </nav>
    </div>

    <div class="flex-1 p-4 md:my-0 my-6 md:p-10 flex flex-col gap-6">
      <div class="text-center flex flex-col gap-3">
        <h1 class="text-2xl md:text-3xl font-semibold text-[#333446]">ADUAN</h1>
      </div>

      <div class="max-w-4xl w-full mx-auto flex flex-col gap-4 px-2">
        <p class="text-gray-500 text-sm md:text-base text-center">
          Mohon masukan dan pertanyaan disampaikan secara bijak dengan kata-kata yang baik. Untuk komentar yang bersifat keluhan atau pertanyaan dan memerlukan jawaban, akan segera kami tanggapi, kecuali keluhan/pertanyaan yang memerlukan koordinasi dengan instansi yang berwenang.
        </p>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-6 mt-4">
          <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
              <label for="nama_pengadu" class="block text-sm font-medium text-gray-700">Nama Lengkap*</label>
              <input type="text" id="nama_pengadu" name="nama_pengadu" required class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm outline-none" placeholder="Masukkan nama Anda">
            </div>      
            <div class="flex-1">
              <label for="email" class="block text-sm font-medium text-gray-700">Email*</label>
              <input type="email" id="email" name="email" required class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm outline-none" placeholder="Masukan email Anda">
            </div>
          </div>
          
            <div class="flex flex-col md:flex-row gap-4">
              <div class="flex-1">
                <label for="no_telepon" class="block text-sm font-medium text-gray-700">Nomor Handphone*</label>
                <input type="tel" id="no_telepon" name="no_telepon" required class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm outline-none" placeholder="08xxxxxxxxxx">
              </div>

              <div class="flex-1">
              <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori*</label>
              <select id="kategori" name="kategori" required class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm outline-none">
                <option value="">--Pilih Kategori--</option>
                <?php

                $dataKategori = mysqli_query($conn, "SELECT * FROM kategori");
                while($fetcharray = mysqli_fetch_array($dataKategori)){
                  $nama_kategori = $fetcharray['nama_kategori'];
                  $id_kategori = $fetcharray['id_kategori'];
                  ?>
                  <option value="<?=$id_kategori;?>"><?=$nama_kategori;?></option>
                  <?php
                }

                ?>
              </select>
            </div>
          </div>

          <div>
            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi*</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm outline-none" placeholder="Tulis pengaduan Anda di sini..."></textarea>
          </div>

          <div>
            <label for="file" class="block text-sm font-medium text-gray-700">Lampiran (foto pendukung)</label>
            <input type="file" id="file" name="file" accept=".jpg, .jpeg, .png" class="mt-1 block w-full rounded-md border p-2 border-gray-300 shadow-sm outline-none">
          </div>

          <div class="text-center">
            <button type="submit" name="add_aduan" class="bg-[#61B3FF] text-white px-10 py-2 rounded-md hover:bg-[#4d9ce6] transition">Kirim</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <script src="script.js"></script>
</body>
</html>
