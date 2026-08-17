<?php

trait Perabot {

    public function getPerabotByKategori($id_kategori) {
        $conn = $this->db->getConnection();
        $sql = "SELECT p.*, k.nama as nama_kategori 
                FROM tbperabot p 
                JOIN kategori k ON p.id_kategori = k.id 
                WHERE p.id_kategori = ? 
                ORDER BY p.namabarang";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_kategori);
        $stmt->execute();
        $result = $stmt->get_result();
        $perabot = [];
        while ($row = $result->fetch_assoc()) {
            $perabot[] = $row;
        }
        return $perabot;
    }

    public function getPerabotById($id) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT * FROM tbperabot WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addPerabot($id_kategori, $namabarang, $jumlah, $harga = 0) {
        $conn = $this->db->getConnection();
        $check_sql = "SELECT id FROM tbperabot WHERE id_kategori = ? AND namabarang = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("is", $id_kategori, $namabarang);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) return "Barang sudah ada";
        
        $sql = "INSERT INTO tbperabot (id_kategori, namabarang, jumlah, harga) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issd", $id_kategori, $namabarang, $jumlah, $harga);
        
        if ($stmt->execute()) {
            $this->saveLog("INSERT", "tbperabot", "nama_barang", "Menambah barang baru: $namabarang ($jumlah)");
            return "success";
        }
        return "Error: " . $stmt->error;
    }

    public function updatePerabot($id, $namabarang, $jumlah, $harga = 0) {
        $conn = $this->db->getConnection();
        
        $old_data = $this->getPerabotById($id);
        $old_name = $old_data['namabarang'] ?? 'Unknown';
        
        $check_sql = "SELECT id FROM tbperabot WHERE namabarang = ? AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $namabarang, $id);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) return "Barang sudah ada";
        
        $sql = "UPDATE tbperabot SET namabarang = ?, jumlah = ?, harga = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdi", $namabarang, $jumlah, $harga, $id);
        
        if ($stmt->execute()) {
            $desc = "Mengupdate barang '$old_name'";
            if ($old_name != $namabarang) $desc .= " nama menjadi '$namabarang'";
            $desc .= " jumlah menjadi '$jumlah'";
            
            $this->saveLog("UPDATE", "tbperabot", "jumlah/nama", $desc);
            return "success";
        }
        return "Error: " . $stmt->error;
    }

    public function deletePerabot($id) {
        $conn = $this->db->getConnection();
        
        $data = $this->getPerabotById($id);
        $nama_barang = $data['namabarang'] ?? 'Unknown';

        $sql = "DELETE FROM tbperabot WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $this->saveLog("DELETE", "tbperabot", "nama_barang", "Menghapus barang '$nama_barang'");
            return "success";
        }
        return "Error: " . $stmt->error;
    }

    public function resetJumlah() {
        $conn = $this->db->getConnection();
        $result = $conn->query("UPDATE tbperabot SET jumlah = '0'");
        if ($result) {
            $this->saveLog("UPDATE", "tbperabot", "jumlah", "Reset semua jumlah barang ke 0");
            return true;
        }
        return false;
    }

    public function getTotalBarang() {
        $conn = $this->db->getConnection();
        $result = $conn->query("SELECT COUNT(*) as total FROM tbperabot");
        $row = $result->fetch_assoc();
        return $row['total'];
    }
}