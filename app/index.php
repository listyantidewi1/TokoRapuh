<?php
require 'koneksi.php';
$judul = 'TokoRapuh';
$produk = $db->query('SELECT * FROM produk ORDER BY id')->fetchAll();
require 'kepala.php';
?>
<h1>Produk pilihan</h1>
<div class="kisi">
  <?php foreach ($produk as $p): ?>
    <div class="kartu">
      <a href="produk.php?id=<?= $p['id'] ?>">
        <h3><?= $p['nama'] ?></h3>
        <div class="harga"><?= rupiah($p['harga']) ?></div>
      </a>
    </div>
  <?php endforeach; ?>
</div>
<?php require 'kaki.php'; ?>
