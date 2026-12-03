<?php
require 'koneksi.php';
$judul = 'Masuk';

// Memeriksa password. Akun baru memakai password_hash, akun lama masih teks biasa atau MD5.
function password_cocok($password, $tersimpan) {
    if (password_get_info($tersimpan)['algo'] !== null) {
        return password_verify($password, $tersimpan);
    }
    return hash_equals($tersimpan, $password) || hash_equals($tersimpan, md5($password));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Ambil pengguna berdasarkan email saja. Password diperiksa di PHP.
        $cari = $db->prepare('SELECT *, (terkunci_sampai > NOW()) AS terkunci FROM pengguna WHERE email = ?');
        $cari->execute([$email]);
        $pengguna = $cari->fetch();

        if ($pengguna && $pengguna['terkunci']) {
            // Seperti kartu ATM yang diblokir sementara.
            $salah = 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.';
        } elseif ($pengguna && password_cocok($password, $pengguna['password'])) {
            // Berhasil masuk: hitungan gagal dikosongkan lagi.
            $db->prepare('UPDATE pengguna SET gagal_masuk = 0, terkunci_sampai = NULL WHERE id = ?')
               ->execute([$pengguna['id']]);

            // Akun lama (teks biasa atau MD5) langsung di-hash ulang dengan cara yang benar.
            if (password_needs_rehash($pengguna['password'], PASSWORD_DEFAULT)) {
                $hash_baru = password_hash($password, PASSWORD_DEFAULT);
                $db->prepare('UPDATE pengguna SET password = ? WHERE id = ?')
                   ->execute([$hash_baru, $pengguna['id']]);
            }

            $_SESSION['pengguna'] = [
                'id' => $pengguna['id'],
                'nama' => $pengguna['nama'],
                'peran' => $pengguna['peran'],
            ];
            header('Location: index.php');
            exit;
        } else {
            if ($pengguna) {
                // Gagal masuk: tambah hitungan. Setelah 5 kali, akun dikunci 5 menit.
                $db->prepare('UPDATE pengguna SET gagal_masuk = gagal_masuk + 1 WHERE id = ?')
                   ->execute([$pengguna['id']]);
                $db->prepare('UPDATE pengguna SET terkunci_sampai = NOW() + INTERVAL 5 MINUTE, gagal_masuk = 0 WHERE id = ? AND gagal_masuk >= 5')
                   ->execute([$pengguna['id']]);
            }
            $salah = 'Email atau password salah.';
        }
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
