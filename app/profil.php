<?php
require 'koneksi.php';
$judul = 'Profil';
if (!isset($_SESSION['pengguna'])) {
    header('Location: login.php');
    exit;
}
$id = $_SESSION['pengguna']['id'];

// Mengunggah foto profil.
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $nama_berkas = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], 'unggahan/' . $nama_berkas);
    $ubah = $db->prepare('UPDATE pengguna SET foto = ? WHERE id = ?');
    $ubah->execute([$nama_berkas, $id]);
}

$saya = $db->query('SELECT * FROM pengguna WHERE id = ' . (int) $id)->fetch();
$pesanan = $db->query('SELECT * FROM pesanan WHERE id_pengguna = ' . (int) $id . ' ORDER BY id DESC')->fetchAll();
require 'kepala.php';
?>
<h1>Profil <?= $saya['nama'] ?></h1>
<?php if ($saya['foto']): ?>
  <img class="foto" src="unggahan/<?= $saya['foto'] ?>" alt="Foto profil">
<?php else: ?>
  <div class="foto"></div>
<?php endif; ?>
<p>Email: <?= $saya['email'] ?></p>

<form class="isian" method="post" enctype="multipart/form-data">
  <label>Ganti foto profil</label>
  <input type="file" name="foto">
  <p><button>Unggah</button></p>
</form>

<h2>Pesananku</h2>
<table>
  <tr><th>No.</th><th>Total</th><th>Waktu</th></tr>
  <?php foreach ($pesanan as $ps): ?>
    <tr><td><?= $ps['id'] ?></td><td><?= rupiah($ps['total']) ?></td><td><?= $ps['dibuat'] ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require 'kaki.php'; ?>
