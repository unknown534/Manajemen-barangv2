<?php

trait Kategori {

    // --- EXISTING FUNCTIONS (TIDAK BERUBAH) ---

    public function getKategori($page = 1, $per_page = 3, $sort = 'urutan') {
        $offset = ($page - 1) * $per_page;
        $conn = $this->db->getConnection();

        $order_by = "urutan ASC";
        switch ($sort) {
            case 'az':      $order_by = "nama ASC"; break;
            case 'za':      $order_by = "nama DESC"; break;
            case 'terbaru': $order_by = "id DESC"; break;
            case 'terlama': $order_by = "id ASC"; break;
        }

        $sql = "SELECT * FROM kategori ORDER BY $order_by LIMIT ?, ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $offset, $per_page);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $kategori = [];
        while ($row = $result->fetch_assoc()) {
            $kategori[] = $row;
        }
        
        $total_sql = "SELECT COUNT(*) as total FROM kategori";
        $total_result = $conn->query($total_sql);
        $total_row = $total_result->fetch_assoc();
        $total_pages = ceil($total_row['total'] / $per_page);
        
        return [
            'kategori' => $kategori,
            'total_pages' => $total_pages,
            'current_page' => $page
        ];
    }

    public function getAllKategori() {
        $conn = $this->db->getConnection();
        $result = $conn->query("SELECT * FROM kategori ORDER BY nama");
        $kategori = [];
        while ($row = $result->fetch_assoc()) {
            $kategori[] = $row;
        }
        return $kategori;
    }

    public function getKategoriByUrutan() {
        $conn = $this->db->getConnection();
        $result = $conn->query("SELECT * FROM kategori ORDER BY urutan ASC, nama ASC");
        $kategori = [];
        while ($row = $result->fetch_assoc()) {
            $kategori[] = $row;
        }
        return $kategori;
    }

    public function getKategoriById($id) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addKategori($nama) {
        $conn = $this->db->getConnection();
        $check_sql = "SELECT id FROM kategori WHERE nama = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $nama);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) return "Kategori sudah ada";
        
        $sql = "INSERT INTO kategori (nama) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nama);
        
        if ($stmt->execute()) {
            $this->saveLog("INSERT", "kategori", "nama", "Menambah kategori baru: " . $nama);
            return "success";
        }
        return "Error: " . $stmt->error;
    }

    public function updateKategori($id, $nama) {
        $conn = $this->db->getConnection();
        
        $old_data = $this->getKategoriById($id);
        $old_name = $old_data['nama'] ?? 'Unknown';

        $check_sql = "SELECT id FROM kategori WHERE nama = ? AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $nama, $id);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) return "Kategori sudah ada";
        
        $sql = "UPDATE kategori SET nama = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $nama, $id);
        
        if ($stmt->execute()) {
            $this->saveLog("UPDATE", "kategori", "nama", "Mengubah nama kategori dari '$old_name' menjadi '$nama'");
            return "success";
        }
        return "Error: " . $stmt->error;
    }

    public function deleteKategori($id) {
        $conn = $this->db->getConnection();
        
        $data = $this->getKategoriById($id);
        $nama_kategori = $data['nama'] ?? 'Unknown';

        $conn->begin_transaction();
        try {
            $stmt1 = $conn->prepare("DELETE FROM tbperabot WHERE id_kategori = ?");
            $stmt1->bind_param("i", $id);
            $stmt1->execute();
            
            $stmt2 = $conn->prepare("DELETE FROM kategori WHERE id = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            
            $conn->commit();
            
            $this->saveLog("DELETE", "kategori", "nama", "Menghapus kategori '$nama_kategori' beserta isinya");
            return "success";
        } catch (Exception $e) {
            $conn->rollback();
            return "Error: " . $e->getMessage();
        }
    }

    public function updateUrutanKategori($urutan_array) {
        $conn = $this->db->getConnection();
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("UPDATE kategori SET urutan = ? WHERE id = ?");
            foreach ($urutan_array as $posisi => $id) {
                $posisi_baru = $posisi + 1;
                $id_int = (int)$id;
                $stmt->bind_param("ii", $posisi_baru, $id_int);
                $stmt->execute();
            }
            $conn->commit();
            $this->saveLog("UPDATE", "kategori", "urutan", "Mengubah urutan kustom kategori");
            return "success";
        } catch (Exception $e) {
            $conn->rollback();
            return "Error: " . $e->getMessage();
        }
    }

    public function getTotalKategori() {
        $conn = $this->db->getConnection();
        $result = $conn->query("SELECT COUNT(*) as total FROM kategori");
        $row = $result->fetch_assoc();
        return $row['total'];
    }
}