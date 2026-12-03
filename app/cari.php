<?php
require 'koneksi.php';
$judul = 'Cari produk';
$q = $_GET['q'] ?? '';

try {
    // Menyusun perintah SQL untuk mencari produk.
    $sql = "SELECT * FROM produk WHERE nama LIKE '%" . $q . "%'";
    $hasil = $db->query($sql)->fetchAll();
} catch (PDOException $e) {
    $hasil = [];
    $galat = $e->getMessage() . "\n\nPerintah: " . $sql;
}

require 'kepala.php';
?>
<h1>Hasil pencarian: <?= $q ?></h1>
<?php if (isset($galat)): ?>
  <div class="galat"><?= $galat ?></div>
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
