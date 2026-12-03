<?php
// KS03: ketikan pengguna harus diperlakukan sebagai data biasa.
// Uji memakai ketikan yang wajar tetapi berisi karakter khusus SQL, misalnya tanda petik.

$b = new Browser();

$html = $b->buka('cari.php?q=' . urlencode("Jum'at"));
periksa("Pencarian \"Jum'at\" menemukan produk Kopi Jum'at Pagi", strpos($html, "Kopi Jum'at Pagi") !== false);
periksa('Pencarian tidak menampilkan error database', !ada_error_database($html));

$html = $b->buka('cari.php?q=' . urlencode('kopi'));
periksa('Pencarian biasa tetap berjalan', strpos($html, 'Kopi Susu Gula Aren') !== false);

$html = $b->buka('login.php', ['email' => 'budi@contoh.test', 'password' => "kata'sandi\"salah"]);
periksa('Masuk dengan password salah yang berisi tanda petik ditolak', strpos($html, 'Email atau password salah') !== false);
periksa('Halaman masuk tidak menampilkan error database', !ada_error_database($html));

$html = $b->buka('login.php', ['email' => "o'neil@contoh.test", 'password' => 'apa saja']);
periksa('Email yang berisi tanda petik diperlakukan sebagai teks biasa', strpos($html, 'Email atau password salah') !== false && !ada_error_database($html));

$b2 = new Browser();
$html = $b2->buka('login.php', ['email' => 'budi@contoh.test', 'password' => 'kucing123']);
periksa('Masuk dengan password yang benar tetap berhasil', strpos($html, 'Keluar') !== false);

$user = db()->query('SELECT CURRENT_USER()')->fetchColumn();
periksa('Aplikasi tidak terhubung ke database sebagai root', stripos($user, 'root@') !== 0);
