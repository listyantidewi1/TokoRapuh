<?php
// KS02: total belanja harus dihitung dari harga di database,
// apa pun harga yang dikirim oleh browser.

$harga_asli = (int) db()->query('SELECT harga FROM produk WHERE id = 1')->fetchColumn();

// Pesanan biasa: harga di form sama dengan harga di database.
$b = new Browser();
$b->buka('keranjang.php', ['id_produk' => 1, 'harga' => $harga_asli, 'jumlah' => 2]);
$html = $b->buka('keranjang.php');
periksa('Pesanan biasa: total = 2 x harga produk', strpos($html, rupiah_uji($harga_asli * 2)) !== false);

// Harga di form berbeda dengan database: total tetap memakai harga database.
$b = new Browser();
$b->buka('keranjang.php', ['id_produk' => 1, 'harga' => 1000, 'jumlah' => 2]);
$html = $b->buka('keranjang.php');
periksa('Harga dari form diabaikan: total tetap dari database', strpos($html, rupiah_uji($harga_asli * 2)) !== false);

function rupiah_uji($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}
