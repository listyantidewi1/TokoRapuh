<?php
require 'koneksi.php';
$judul = 'Daftar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Password diolah dulu menjadi hash yang aman sebelum disimpan.
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $simpan = $db->prepare('INSERT INTO pengguna (nama, email, password) VALUES (?, ?, ?)');
        $simpan->execute([$nama, $email, $hash]);
        $berhasil = 'Akun berhasil dibuat. Silakan masuk.';
    } catch (PDOException $e) {
        $salah = 'Email itu sudah terdaftar.';
    }
}

require 'kepala.php';
?>
<h1>Daftar akun baru</h1>
<?php if (isset($berhasil)): ?><div class="pesan benar"><?= $berhasil ?></div><?php endif; ?>
<?php if (isset($salah)): ?><div class="pesan salah"><?= $salah ?></div><?php endif; ?>
<form class="isian" method="post">
  <label>Nama</label>
  <input type="text" name="nama" required>
  <label>Email</label>
  <input type="email" name="email" required>
  <label>Password</label>
  <input type="password" name="password" required>
  <p><button>Daftar</button></p>
</form>
<?php require 'kaki.php'; ?>
