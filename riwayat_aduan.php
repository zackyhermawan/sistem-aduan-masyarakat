<?php
require 'konek.php';
$data_riwayat_aduan = mysqli_query($conn, "select * from aduan a, kategori k where k.id_kategori = a.id_kategori ORDER BY a.id DESC");
$i = 1
  ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Riwayat Aduan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
</head>

<body class="bg-gray-50">

  <!-- Modal detail -->
  <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white w-[90%] max-w-xl max-h-[90vh] overflow-y-auto rounded-lg p-6 relative">
      <button onclick="closeModal()"
        class="absolute top-3 right-3 text-gray-600 hover:text-black text-2xl">&times;</button>

      <h2 class="text-xl font-semibold mb-4">Detail Aduan</h2>

      <div class="space-y-3 text-left text-gray-700 text-sm">
        <p><strong>Kategori:</strong> <span id="modalKategori"></span></p>
        <p><strong>Deskripsi:</strong> <span id="modalDeskripsi"></span></p>
        <p><strong>Status:</strong> <span id="modalStatus"></span></p>
        <p><strong>Tanggapan:</strong> <span id="modalTanggapan"></span></p>
      </div>
    </div>
  </div>

  <!-- Modal Keluar Halaman -->
  <div id="logoutPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-80 text-center">
      <p class="mb-8">Apakah Anda yakin ingin keluar?</p>
      <div class="flex justify-center gap-4">
        <button onclick="closeLogoutPopup()"
          class="px-6 py-2 bg-[#61B3FF] text-white rounded hover:bg-blue-500">Batal</button>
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
            <li><a
                class="flex md:border-none border border-gray-100/10 font-medium md:text-[17px] text-sm px-4 py-2 md:py-3 rounded transition-all duration-200 hover:bg-gray-200 hover:text-slate-800"
                href="index.php">Beranda</a></li>
            <li><a
                class="flex md:border-none border border-gray-100/10 font-medium md:text-[17px] text-sm px-4 py-2 md:py-3 rounded transition-all duration-200 hover:bg-gray-200 hover:text-slate-800"
                href="aduan.php">Aduan</a></li>
            <li><a
                class="flex md:border-none border border-gray-100/10 font-medium md:text-[17px] text-sm px-4 py-2 md:py-3 rounded transition-all duration-200 bg-gray-200 text-slate-800"
                href="riwayat_aduan.php">Riwayat</a></li>
          </ul>
        </div>


        <div class="pb-8">
          <button href="" onclick="openLogoutPopup()" class="text-red-600 px-4 ">Keluar</button>
        </div>
      </nav>
    </div>

    <div class="flex-1 p-4 md:my-0 my-6 md:p-10 flex flex-col gap-6">

      <div class="w-full">
        <h2 class="text-xl md:text-4xl font-semibold  mb-4 text-left">Riwayat Aduan</h2>

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
          <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-[#D9D9D9] text-black">
              <tr>
                <th class="px-4 py-3 text-left font-medium uppercase tracking-wider">No</th>
                <th class="px-4 py-3 text-left font-medium uppercase tracking-wider">Kategori</th>
                <th class="px-4 flex py-3 text-left font-medium uppercase tracking-wider md:w-auto w-[500px]">Deskripsi
                </th>
                <th class="px-4 py-3 text-left font-medium uppercase tracking-wider">Tanggal</th>
                <th class="px-4 py-3 text-left font-medium uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left font-medium uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200  ">
              <?php
              while ($data = mysqli_fetch_array($data_riwayat_aduan)) {
                $nama_kategori = $data['nama_kategori'];
                $deskripsi = $data['deskripsi'];
                $tanggapan = $data['tanggapan'];
                $tanggal = $data['tanggal'];
                $status = $data['status'];
                ?>
                <tr>
                  <td class="px-4 py-4"><?= $i++; ?></td>
                  <td class="px-4 py-4"><?= $nama_kategori; ?></td>
                  <td class="px-4 py-4"><?= $deskripsi; ?></td>
                  <td class="px-4 py-4"><?= $tanggal; ?></td>
                  <td class="px-4 py-4">
                    <?php
                      $bgColor = '';

                      if ($status === 'Diproses') {
                          $bgColor = 'bg-yellow-400';
                      } elseif ($status === 'Diterima') {
                          $bgColor = 'bg-green-500';
                      } elseif ($status === 'Ditolak') {
                          $bgColor = 'bg-red-500';
                      } else {
                          $bgColor = 'bg-gray-300';
                      }
                    ?>
                    <span class="inline-block px-4 py-2 rounded text-white text-xs font-semibold <?= $bgColor; ?>">
                      <?= $status; ?>
                    </span>
                  </td>

                  <td class="px-4 py-4 space-x-1 flex flex-wrap">
                    <button class="text-sm inline-flex items-center justify-center text-white px-3 py-1 rounded bg-green-600 hover:bg-green-700"
                      onclick="openModal({
                          kategori: '<?= htmlspecialchars($nama_kategori); ?>',
                          deskripsi: '<?= htmlspecialchars($deskripsi); ?>',
                          status: '<?= htmlspecialchars($status); ?>',
                          tanggapan: '<?= htmlspecialchars($tanggapan ? : '-'); ?>'
                      })">Lihat</button>

                    <a href="edit.php?id=<?= $data['id']; ?>" 
                      class="text-sm inline-flex items-center justify-center text-white px-3 py-1 rounded bg-yellow-500 hover:bg-yellow-600">
                      Edit
                    </a>

                    <a href="hapus.php?id=<?= $data['id']; ?>" 
                      onclick="return confirm('Yakin ingin menghapus aduan ini?')" 
                      class="text-sm inline-flex items-center justify-center text-white px-3 py-1 rounded bg-red-600 hover:bg-red-700">
                      Hapus
                    </a>
                  </td>
                </tr>
                <?php
              }
              ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>


  <script src="script.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
</body>

</html>