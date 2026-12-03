<?php
require 'koneksi.php';
$judul = 'Keranjang';

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Menambah produk ke keranjang.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_produk'])) {
    $id_produk = (int) $_POST['id_produk'];
    $jumlah = max(1, (int) $_POST['jumlah']);

    // Harga selalu diambil dari database, bukan dari form.
    $ambil = $db->prepare('SELECT nama, harga FROM produk WHERE id = ?');
    $ambil->execute([$id_produk]);
    $produk = $ambil->fetch();

    if ($produk) {
        $_SESSION['keranjang'][] = [
            'id_produk' => $id_produk,
            'nama' => $produk['nama'],
            'harga' => (int) $produk['harga'],
            'jumlah' => $jumlah,
        ];
    }
    header('Location: keranjang.php');
    exit;
}

// Menghitung total belanja.
$total = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total += $item['harga'] * $item['jumlah'];
}

// Membuat pesanan.
if (isset($_POST['pesan'])) {
    if (!isset($_SESSION['pengguna'])) {
        header('Location: login.php');
        exit;
    }
    $simpan = $db->prepare('INSERT INTO pesanan (id_pengguna, total) VALUES (?, ?)');
    $simpan->execute([$_SESSION['pengguna']['id'], $total]);
    $_SESSION['keranjang'] = [];
    $berhasil = 'Pesanan dibuat dengan total ' . rupiah($total) . '.';
    $total = 0;
}

require 'kepala.php';
?>
<h1>Keranjang belanja</h1>
<?php if (isset($berhasil)): ?><div class="pesan benar"><?= $berhasil ?></div><?php endif; ?>
<?php if (count($_SESSION['keranjang']) === 0): ?>
  <p>Keranjangmu masih kosong.</p>
<?php else: ?>
  <table>
    <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php foreach ($_SESSION['keranjang'] as $item): ?>
      <tr>
        <td><?= $item['nama'] ?></td>
        <td><?= rupiah($item['harga']) ?></td>
        <td><?= $item['jumlah'] ?></td>
        <td><?= rupiah($item['harga'] * $item['jumlah']) ?></td>
      </tr>
    <?php endforeach; ?>
    <tr><th colspan="3">Total</th><th id="total"><?= rupiah($total) ?></th></tr>
  </table>
  <form method="post"><p><button name="pesan" value="1">Buat pesanan</button></p></form>
<?php endif; ?>
<?php require 'kaki.php'; ?>
