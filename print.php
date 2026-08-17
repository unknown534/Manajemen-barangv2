<?php
require_once 'function.php';

if (!isset($system)) {
    // $system = new System();
}

// ==== Pengaturan layout ====
$total_baris_per_kolom = 56;
$max_item_per_kolom = $total_baris_per_kolom - 1; // 1 baris dipakai untuk Judul Kategori
$kolom_per_halaman = 3;
$jumlah_kolom_kecil = 3; // jumlah kolom kecil kosong setelah kolom nama barang

// Batas jumlah karakter per baris sebelum nama barang dipecah ke baris bawah.
// Kalau di hasil print masih kepotong / masih kepanjangan, kecilkan angka ini.
// Kalau baris tambahan kebanyakan kosong, besarkan angka ini.
$panjang_maks_karakter = 24;

// Batas maksimal berapa baris satu nama barang boleh dipecah (jaga-jaga nama super panjang).
$maks_baris_pecah = 4;

/**
 * Pecah nama barang jadi beberapa baris (bisa 1, 2, 3, dst, sampai $maks_baris),
 * dipecah di spasi terdekat biar kata tidak terpotong di tengah (kalau memungkinkan).
 */
function pecahNamaBarang($nama, $maks, $maks_baris = 4) {
    $baris = [];
    $sisa = $nama;

    while (mb_strlen($sisa) > $maks && count($baris) < $maks_baris - 1) {
        $potong = mb_substr($sisa, 0, $maks + 1);
        $posisi_spasi = mb_strrpos($potong, ' ');

        if ($posisi_spasi === false || $posisi_spasi === 0) {
            $baris[] = mb_substr($sisa, 0, $maks);
            $sisa = mb_substr($sisa, $maks);
        } else {
            $baris[] = trim(mb_substr($sisa, 0, $posisi_spasi));
            $sisa = trim(mb_substr($sisa, $posisi_spasi));
        }
    }

    // Kalau sisa masih kepanjangan setelah batas maks_baris tercapai, potong paksa + "…"
    if (mb_strlen($sisa) > $maks) {
        $sisa = mb_substr($sisa, 0, $maks - 1) . '…';
    }

    $baris[] = $sisa;
    return $baris;
}

// 1. Ambil semua kategori
$kategori_mentah = $system->getKategoriByUrutan();
$kolom_siap_cetak = [];

// 2. Proses data: pecah nama panjang jadi 2 baris (induk + lanjutan),
//    lalu bagi ke kolom-kolom tanpa memutus pasangan induk/lanjutan.
foreach ($kategori_mentah as $kat) {
    $items = $system->getPerabotByKategori($kat['id']);

    if (empty($items)) {
        $kolom_siap_cetak[] = [
            'nama'  => $kat['nama'],
            'baris' => []
        ];
        continue;
    }

    // Ubah daftar item jadi "stream" baris. 1 item bisa jadi 1..N baris.
    // posisi: 'tunggal' (1 baris saja), 'awal', 'tengah', 'akhir'
    $baris_stream = [];
    foreach ($items as $it) {
        $lines = pecahNamaBarang($it['namabarang'], $panjang_maks_karakter, $maks_baris_pecah);
        $jumlah = count($lines);

        foreach ($lines as $idx => $teks) {
            if ($jumlah === 1) {
                $posisi = 'tunggal';
            } elseif ($idx === 0) {
                $posisi = 'awal';
            } elseif ($idx === $jumlah - 1) {
                $posisi = 'akhir';
            } else {
                $posisi = 'tengah';
            }

            $baris_stream[] = [
                'teks'         => $teks,
                'posisi'       => $posisi,
                'jumlah_baris' => $jumlah, // dipakai saat posisi awal/tunggal utk tau ukuran grup
            ];
        }
    }

    // Bagi stream jadi kolom-kolom, tanpa memutus satu grup nama barang (awal..akhir)
    $kolom_items = [];
    $chunk_sekarang = [];
    $n = count($baris_stream);
    $i = 0;

    while ($i < $n) {
        $baris = $baris_stream[$i];
        $ukuran_grup = $baris['jumlah_baris']; // 1 utk tunggal, N utk awal..akhir

        // Kalau sisa slot di kolom ini kurang dari kebutuhan grup, tutup kolom dulu
        if (count($chunk_sekarang) + $ukuran_grup > $max_item_per_kolom && !empty($chunk_sekarang)) {
            $kolom_items[] = $chunk_sekarang;
            $chunk_sekarang = [];
        }

        for ($g = 0; $g < $ukuran_grup; $g++) {
            $chunk_sekarang[] = $baris_stream[$i + $g];
        }
        $i += $ukuran_grup;
    }
    if (!empty($chunk_sekarang)) {
        $kolom_items[] = $chunk_sekarang;
    }

    foreach ($kolom_items as $chunk) {
        $kolom_siap_cetak[] = [
            'nama'  => $kat['nama'],
            'baris' => $chunk
        ];
    }
}

// 3. Pecah daftar kolom menjadi per-Halaman (1 Halaman = 3 Kolom)
$halaman_data = array_chunk($kolom_siap_cetak, $kolom_per_halaman);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Perabot - Spill Over</title>
    <style>
        @page {
            size: 215mm 330mm portrait; /* Kertas Folio / F4 */
            margin: 10mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        @media print {
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            page-break-inside: avoid;
        }

        th, td {
            border: 1px solid #000;
            height: 19.5px;
            padding: 0 4px;
            vertical-align: middle;
            overflow: hidden;
            white-space: nowrap;
        }

        th {
            font-weight: normal;
            text-align: left;
            font-size: 10px;
        }

        .col-nama { width: 28%; }
        .col-kosong { width: 1.78%; }

        .judul-kategori {
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            background-color: #f0f0f0;
            -webkit-print-color-adjust: exact;
        }

        /* Baris pertama dari nama barang panjang: hilangkan garis bawah */
        .baris-awal {
            border-bottom: none;
        }

        /* Baris tengah (kalau nama pecah jadi 3 baris atau lebih): hilangkan garis atas & bawah */
        .baris-tengah {
            border-top: none;
            border-bottom: none;
            vertical-align: top;
        }

        /* Baris terakhir dari nama barang panjang: hilangkan garis atas */
        .baris-akhir {
            border-top: none;
            vertical-align: top;
        }

        .btn-print {
            display: block;
            width: 150px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background-color: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body onload="window.print()">

    <a href="#" class="no-print btn-print" onclick="window.print()">🖨️ Cetak Sekarang</a>

    <?php foreach ($halaman_data as $index_halaman => $kolom_di_halaman_ini): ?>

        <div class="<?= ($index_halaman > 0) ? 'page-break' : '' ?>">
            <table>
                <thead>
                    <tr>
                        <?php for ($c = 0; $c < $kolom_per_halaman; $c++): ?>
                            <th class="col-nama">NAMA BARANG</th>
                            <?php for ($k = 0; $k < $jumlah_kolom_kecil; $k++): ?>
                                <th class="col-kosong"></th>
                            <?php endfor; ?>
                        <?php endfor; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    // Counter per kolom_index: berapa baris kosong (checkbox) ke depan
                    // yang sudah "diserap" rowspan dari baris nama barang panjang di atasnya.
                    $sisa_lewati_kolom = array_fill(0, $kolom_per_halaman, 0);
                    ?>
                    <?php for ($baris = 0; $baris < $total_baris_per_kolom; $baris++): ?>
                        <tr>
                            <?php for ($kolom_index = 0; $kolom_index < $kolom_per_halaman; $kolom_index++): ?>
                                <?php
                                $harus_lewat = $sisa_lewati_kolom[$kolom_index] > 0;
                                if ($harus_lewat) {
                                    $sisa_lewati_kolom[$kolom_index]--;
                                }

                                if (isset($kolom_di_halaman_ini[$kolom_index])) {
                                    $data_kolom_aktif = $kolom_di_halaman_ini[$kolom_index];

                                    if ($baris == 0) {
                                        echo "<td class='col-nama judul-kategori'>" . htmlspecialchars($data_kolom_aktif['nama']) . "</td>";
                                        for ($k = 0; $k < $jumlah_kolom_kecil; $k++) {
                                            echo "<td class='col-kosong judul-kategori'></td>";
                                        }
                                    } else {
                                        $index_item = $baris - 1;

                                        if (isset($data_kolom_aktif['baris'][$index_item])) {
                                            $entry = $data_kolom_aktif['baris'][$index_item];
                                            $nama_barang = htmlspecialchars($entry['teks']);

                                            $kelas = 'col-nama';
                                            if ($entry['posisi'] === 'awal')   $kelas .= ' baris-awal';
                                            if ($entry['posisi'] === 'tengah') $kelas .= ' baris-tengah';
                                            if ($entry['posisi'] === 'akhir')  $kelas .= ' baris-akhir';

                                            echo "<td class='{$kelas}'>{$nama_barang}</td>";

                                            if ($harus_lewat) {
                                                // Kotak centangnya sudah dicetak (rowspan) di baris paling atas grup ini
                                            } elseif ($entry['jumlah_baris'] > 1) {
                                                // Ini baris 'awal': rowspan sepanjang jumlah baris grup ini
                                                for ($k = 0; $k < $jumlah_kolom_kecil; $k++) {
                                                    echo "<td class='col-kosong' rowspan='{$entry['jumlah_baris']}'></td>";
                                                }
                                                $sisa_lewati_kolom[$kolom_index] = $entry['jumlah_baris'] - 1;
                                            } else {
                                                for ($k = 0; $k < $jumlah_kolom_kecil; $k++) {
                                                    echo "<td class='col-kosong'></td>";
                                                }
                                            }
                                        } else {
                                            echo "<td class='col-nama'></td>";
                                            for ($k = 0; $k < $jumlah_kolom_kecil; $k++) {
                                                echo "<td class='col-kosong'></td>";
                                            }
                                        }
                                    }
                                } else {
                                    echo "<td class='col-nama'></td>";
                                    for ($k = 0; $k < $jumlah_kolom_kecil; $k++) {
                                        echo "<td class='col-kosong'></td>";
                                    }
                                }
                                ?>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

    <?php endforeach; ?>

</body>
</html>
