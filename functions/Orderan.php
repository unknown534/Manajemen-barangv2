<?php
trait Orderan {
    public function getOrderanAktif() {
        $conn = $this->db->getConnection();
        $res = $conn->query("SELECT * FROM orderan ORDER BY id DESC LIMIT 1");
        return $res->fetch_assoc();
    }

    public function buatOrderan($batas_jumlah) {
        $conn = $this->db->getConnection();
        $batas = (int)$batas_jumlah;
        $tanggal = date('Y-m-d');
        $conn->query("DELETE FROM orderan"); // hapus orderan lama
        $conn->query("INSERT INTO orderan (batas_jumlah, tanggal) VALUES ('$batas', '$tanggal')");
        return $conn->insert_id;
    }

    public function hapusOrderan() {
        $conn = $this->db->getConnection();
        $conn->query("DELETE FROM orderan");
        return true;
    }

    public function getBarangOrderan($batas_jumlah, $page = 1, $limit = 3) {
    $conn = $this->db->getConnection();
    $batas = (int)$batas_jumlah;
    $offset = ($page - 1) * $limit;

    // Hitung total kategori
    $total_sql = "SELECT COUNT(DISTINCT k.id) as total
                  FROM tbperabot p
                  JOIN kategori k ON p.id_kategori = k.id
                  WHERE p.jumlah < $batas";
    $total = $conn->query($total_sql)->fetch_assoc()['total'];
    $total_pages = ceil($total / $limit);

    // Ambil kategori untuk halaman ini
    $cat_sql = "SELECT DISTINCT k.id, k.nama
                FROM tbperabot p
                JOIN kategori k ON p.id_kategori = k.id
                WHERE p.jumlah < $batas
                ORDER BY k.nama
                LIMIT $limit OFFSET $offset";
    $cat_res = $conn->query($cat_sql);
    $cat_ids = [];
    while ($row = $cat_res->fetch_assoc()) {
        $cat_ids[$row['id']] = $row['nama'];
    }

    if (empty($cat_ids)) {
        return ['items' => [], 'total_pages' => 0, 'current_page' => $page];
    }

    // Ambil barang dari kategori tersebut
    $placeholders = implode(',', array_keys($cat_ids));
    $item_sql = "SELECT p.namabarang, p.id_kategori, k.nama as nama_kategori
                 FROM tbperabot p
                 JOIN kategori k ON p.id_kategori = k.id
                 WHERE p.jumlah < $batas AND k.id IN ($placeholders)
                 ORDER BY k.nama, p.namabarang";
    $item_res = $conn->query($item_sql);
    $items = [];
    while ($row = $item_res->fetch_assoc()) {
        $items[] = $row;
    }

    return ['items' => $items, 'total_pages' => $total_pages, 'current_page' => $page];
}
}