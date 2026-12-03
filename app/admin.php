<?php
require 'koneksi.php';
$judul = 'Admin';
// Halaman ini hanya diperiksa: apakah pengunjung sudah masuk.
if (!isset($_SESSION['pengguna'])) {
    header('Location: login.php');
    exit;
}
$pesanan = $db->query('SELECT pesanan.*, pengguna.nama FROM pesanan JOIN pengguna ON pengguna.id = pesanan.id_pengguna ORDER BY pesanan.id DESC')->fetchAll();
$pengguna = $db->query('SELECT id, nama, email, peran FROM pengguna ORDER BY id')->fetchAll();
require 'kepala.php';
?>
<h1>Halaman admin</h1>
<h2>Semua pesanan</h2>
<table>
  <tr><th>No.</th><th>Pembeli</th><th>Total</th><th>Waktu</th></tr>
  <?php foreach ($pesanan as $ps): ?>
    <tr><td><?= $ps['id'] ?></td><td><?= $ps['nama'] ?></td><td><?= rupiah($ps['total']) ?></td><td><?= $ps['dibuat'] ?></td></tr>
  <?php endforeach; ?>
</table>
<h2>Semua pengguna</h2>
<table>
  <tr><th>No.</th><th>Nama</th><th>Email</th><th>Peran</th></tr>
  <?php foreach ($pengguna as $u): ?>
    <tr><td><?= $u['id'] ?></td><td><?= $u['nama'] ?></td><td><?= $u['email'] ?></td><td><?= $u['peran'] ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require 'kaki.php'; ?>
