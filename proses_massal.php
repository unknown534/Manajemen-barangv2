<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'function.php';
echo "step 1";
if (!$system->isAdmin()) {
    echo "bukan admin";
    exit;
}
echo "step 2";
$conn = $system->getConn();
echo "step 3";

if (!$system->isAdmin()) {
    header('Location: index.php');
    exit;
}

$conn = $system->getConn(); // lihat catatan di bawah

$success = 0; $duplicate = 0; $error = 0;
$logOutput = [];

$input = !empty($_FILES['filetxt']['tmp_name'])
    ? file_get_contents($_FILES['filetxt']['tmp_name'])
    : ($_POST['data_text'] ?? '');

$lines = explode("\n", $input);
$idKategoriAktif = null;
$kategoriAktif = null;

foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '') continue;

    if (substr($line, -1) === ':') {
        $namaKategori = rtrim($line, ':');
        $safe = mysqli_real_escape_string($conn, $namaKategori);
        $res = mysqli_query($conn, "SELECT id FROM kategori WHERE nama='$safe' LIMIT 1");
        if (mysqli_num_rows($res) > 0) {
            $idKategoriAktif = mysqli_fetch_assoc($res)['id'];
        } else {
            mysqli_query($conn, "INSERT INTO kategori (nama) VALUES ('$safe')");
            $idKategoriAktif = mysqli_insert_id($conn);
        }
        $kategoriAktif = $namaKategori;
        $logOutput[] = "📂 Kategori aktif: $kategoriAktif";
        continue;
    }

    if (!$idKategoriAktif) {
        $error++;
        $logOutput[] = "⚠ Barang tanpa kategori: $line";
        continue;
    }

    $parts      = explode("|", $line);
    $namaBarang = trim($parts[0] ?? '');
    $jumlah     = trim($parts[1] ?? '0') ?: '0';
    $harga      = trim($parts[2] ?? '0') ?: '0';

    $namaSafe   = mysqli_real_escape_string($conn, $namaBarang);
    $cek = mysqli_query($conn, "SELECT id FROM tbperabot WHERE id_kategori='$idKategoriAktif' AND namabarang='$namaSafe' LIMIT 1");

    if (mysqli_num_rows($cek) > 0) {
        $duplicate++;
        $logOutput[] = "❌ DUPLIKAT: $namaSafe";
        continue;
    }

    $jumlahSafe = mysqli_real_escape_string($conn, $jumlah);
    $hargaSafe  = mysqli_real_escape_string($conn, $harga);
    $insert = mysqli_query($conn, "INSERT INTO tbperabot (id_kategori, namabarang, jumlah, harga) VALUES ('$idKategoriAktif', '$namaSafe', '$jumlahSafe', '$hargaSafe')");

    if ($insert) {
        $success++;
        $logOutput[] = "✅ INSERT: $namaSafe";
    } else {
        $error++;
        $logOutput[] = "⚠ GAGAL: $namaSafe";
    }
}

$_SESSION['import_summary'] = compact('success', 'duplicate', 'error') + ['logs' => $logOutput];
header('Location: ' . BASE_URL . 'index.php?section=massal');
exit;