<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $judul ?? 'TokoRapuh' ?></title>
  <link rel="stylesheet" href="gaya.css">
</head>
<body>
<div class="pita">Aplikasi latihan. Sengaja dibuat rapuh. Jangan dipasang di internet.</div>
<header>
  <a class="logo" href="index.php">Toko<span>Rapuh</span></a>
  <form class="cari" action="cari.php" method="get">
    <input type="text" name="q" placeholder="Cari produk..." value="<?= $_GET['q'] ?? '' ?>">
    <button>Cari</button>
  </form>
  <nav>
    <a href="keranjang.php">Keranjang (<?= count($_SESSION['keranjang'] ?? []) ?>)</a>
    <?php if (isset($_SESSION['pengguna'])): ?>
      <a href="profil.php"><?= $_SESSION['pengguna']['nama'] ?></a>
      <?php if ($_SESSION['pengguna']['peran'] === 'admin'): ?><a href="admin.php">Admin</a><?php endif; ?>
      <a href="logout.php">Keluar</a>
    <?php else: ?>
      <a href="login.php">Masuk</a>
      <a href="daftar.php">Daftar</a>
    <?php endif; ?>
  </nav>
</header>
<main>
