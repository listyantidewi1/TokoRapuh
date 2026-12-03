<?php
require 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
$p = $db->query('SELECT * FROM produk WHERE id = ' . $id)->fetch();
if (!$p) { http_response_code(404); exit('Produk tidak ditemukan.'); }

// Menyimpan ulasan baru.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $simpan = $db->prepare('INSERT INTO ulasan (id_produk, nama, isi) VALUES (?, ?, ?)');
    $simpan->execute([$id, $_POST['nama'], $_POST['isi']]);
    header('Location: produk.php?id=' . $id);
    exit;
}

$ulasan = $db->query('SELECT * FROM ulasan WHERE id_produk = ' . $id . ' ORDER BY id DESC')->fetchAll();
$judul = $p['nama'];
require 'kepala.php';
?>
<h1><?= $p['nama'] ?></h1>
<p><?= $p['deskripsi'] ?></p>
<p class="harga"><?= rupiah($p['harga']) ?></p>

<form action="keranjang.php" method="post">
  <input type="hidden" name="id_produk" value="<?= $p['id'] ?>">
  <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
  <label>Jumlah <input type="number" name="jumlah" value="1" min="1" style="width:70px"></label>
  <button>Tambah ke keranjang</button>
</form>

<h2>Ulasan pembeli</h2>
<?php foreach ($ulasan as $u): ?>
  <div class="ulasan"><strong><?= $u['nama'] ?></strong><br><?= $u['isi'] ?></div>
<?php endforeach; ?>

<form class="isian" method="post">
  <label>Nama</label>
  <input type="text" name="nama" required>
  <label>Ulasan</label>
  <textarea name="isi" rows="3" required></textarea>
  <p><button>Kirim ulasan</button></p>
</form>
<?php require 'kaki.php'; ?>
