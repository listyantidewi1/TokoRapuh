<?php
// Alat bantu kecil untuk uji otomatis TokoRapuh.
// Uji berjalan di dalam kotak "web", sehingga alamat aplikasinya http://localhost

const ALAMAT = 'http://localhost';
$GLOBALS['lulus'] = 0;
$GLOBALS['gagal'] = 0;

// Satu "browser" kecil yang menyimpan cookie-nya sendiri.
class Browser {
    private $cookie;
    public function __construct() { $this->cookie = tempnam(sys_get_temp_dir(), 'kue'); }
    public function buka($halaman, $data = null) {
        $c = curl_init(ALAMAT . '/' . $halaman);
        curl_setopt_array($c, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_COOKIEJAR => $this->cookie,
            CURLOPT_COOKIEFILE => $this->cookie,
        ]);
        if ($data !== null) {
            curl_setopt($c, CURLOPT_POST, true);
            curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($data));
        }
        $isi = curl_exec($c);
        curl_close($c);
        return $isi;
    }
}

function db() {
    static $db = null;
    if ($db === null) {
        $db = new PDO(
            'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
            getenv('DB_USER'), getenv('DB_PASS'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $db;
}

function periksa($keterangan, $benar) {
    if ($benar) {
        $GLOBALS['lulus']++;
        echo "\033[32m  ✔ " . $keterangan . "\033[0m\n";
    } else {
        $GLOBALS['gagal']++;
        echo "\033[31m  ✘ " . $keterangan . "\033[0m\n";
    }
}

function email_acak() {
    return 'uji-' . bin2hex(random_bytes(4)) . '@contoh.test';
}

function ada_error_database($html) {
    return stripos($html, 'SQLSTATE') !== false || stripos($html, 'syntax') !== false;
}
