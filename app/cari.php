<?php
require 'koneksi.php';
$judul = 'Cari produk';
$q = $_GET['q'] ?? '';

try {
    // Perintah SQL memakai placeholder (?), lalu ketikan pengunjung dikirim terpisah lewat execute.
    $cari = $db->prepare('SELECT * FROM produk WHERE nama LIKE ?');
    $cari->execute(['%' . $q . '%']);
    $hasil = $cari->fetchAll();
} catch (PDOException $e) {
    // Rincian error hanya dicatat di log server, pengunjung cukup melihat pesan umum.
    error_log($e->getMessage());
    $hasil = [];
    $galat = 'Terjadi kesalahan, silakan coba lagi.';
}

require 'kepala.php';
?>
<h1>Hasil pencarian: <?= $q ?></h1>
<?php if (isset($galat)): ?>
  <div class="pesan salah"><?= $galat ?></div>
<?php elseif (count($hasil) === 0): ?>
  <p>Produk tidak ditemukan.</p>
<?php else: ?>
  <div class="kisi">
    <?php foreach ($hasil as $p): ?>
      <div class="kartu">
        <a href="produk.php?id=<?= $p['id'] ?>">
          <h3><?= $p['nama'] ?></h3>
          <div class="harga"><?= rupiah($p['harga']) ?></div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require 'kaki.php'; ?>
