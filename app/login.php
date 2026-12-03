<?php
require 'koneksi.php';
$judul = 'Masuk';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Mencari pengguna dengan email dan password yang cocok.
        // Akun lama menyimpan password dalam bentuk MD5.
        $cari = $db->prepare('SELECT * FROM pengguna WHERE email = ? AND (password = ? OR password = MD5(?))');
        $cari->execute([$email, $password, $password]);
        $pengguna = $cari->fetch();

        if ($pengguna) {
            $_SESSION['pengguna'] = [
                'id' => $pengguna['id'],
                'nama' => $pengguna['nama'],
                'peran' => $pengguna['peran'],
            ];
            header('Location: index.php');
            exit;
        }
        $salah = 'Email atau password salah.';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $galat = 'Terjadi kesalahan, silakan coba lagi.';
    }
}

require 'kepala.php';
?>
<h1>Masuk</h1>
<?php if (isset($salah)): ?><div class="pesan salah"><?= $salah ?></div><?php endif; ?>
<?php if (isset($galat)): ?><div class="pesan salah"><?= $galat ?></div><?php endif; ?>
<form class="isian" method="post">
  <label>Email</label>
  <input type="text" name="email" required>
  <label>Password</label>
  <input type="password" name="password" required>
  <p><button>Masuk</button></p>
</form>
<?php require 'kaki.php'; ?>
