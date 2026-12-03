<?php
// KS04: password harus disimpan sebagai hash yang aman,
// dan halaman masuk harus membatasi percobaan yang gagal.

function daftar($email, $password) {
    $b = new Browser();
    $b->buka('daftar.php', ['nama' => 'Pengguna Uji', 'email' => $email, 'password' => $password]);
    $cari = db()->prepare('SELECT password FROM pengguna WHERE email = ?');
    $cari->execute([$email]);
    return (string) $cari->fetchColumn();
}

$password = 'Pisang-Goreng-' . random_int(100, 999);
$email1 = email_acak();
$email2 = email_acak();
$hash1 = daftar($email1, $password);
$hash2 = daftar($email2, $password);

periksa('Password baru tidak pernah tersimpan apa adanya',
    $hash1 !== '' && $hash1 !== $password && $hash1 !== md5($password) && password_verify($password, $hash1));

periksa('Dua pengguna dengan password sama memiliki hash yang berbeda',
    $hash1 !== '' && $hash1 !== $hash2);

// Gagal masuk berkali-kali, lalu coba dengan password yang benar.
$b = new Browser();
for ($i = 0; $i < 5; $i++) {
    $b->buka('login.php', ['email' => $email1, 'password' => 'tebakan-salah-' . $i]);
}
$html = $b->buka('login.php', ['email' => $email1, 'password' => $password]);
periksa('Setelah lima kali gagal masuk, percobaan berikutnya ditolak',
    strpos($html, 'Terlalu banyak percobaan') !== false && strpos($html, 'Keluar') === false);

db()->exec("DELETE FROM pengguna WHERE email LIKE 'uji-%@contoh.test'");
