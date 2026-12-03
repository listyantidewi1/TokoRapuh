<?php
// Menjalankan uji otomatis untuk satu episode.
// Contoh: docker compose exec web php uji/jalankan.php ks03
require __DIR__ . '/alat.php';

$episode = strtolower($argv[1] ?? '');
$berkas = __DIR__ . '/uji_' . $episode . '.php';
if (!preg_match('/^ks\d\d$/', $episode) || !file_exists($berkas)) {
    echo "Tulis kode episodenya, misalnya: php uji/jalankan.php ks03\n";
    exit(1);
}

echo "\nUji " . strtoupper($episode) . "\n\n";
require $berkas;

echo "\n";
if ($GLOBALS['gagal'] === 0) {
    echo "\033[1;32mSemua uji lulus (" . $GLOBALS['lulus'] . " dari " . $GLOBALS['lulus'] . ").\033[0m\n\n";
    exit(0);
}
echo "\033[1;31m" . $GLOBALS['gagal'] . " uji belum lulus. Periksa lagi perbaikanmu.\033[0m\n\n";
exit(1);
