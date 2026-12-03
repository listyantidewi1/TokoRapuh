<?php
require 'koneksi.php';
unset($_SESSION['pengguna']);
header('Location: index.php');
