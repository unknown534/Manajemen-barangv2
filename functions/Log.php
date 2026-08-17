<?php

trait Log {

    // --- LOGGING SYSTEM (UPDATED) ---
    // Visibility diubah dari private ke protected agar dapat diakses oleh trait lain
    // yang di-use dalam class yang sama (PerabotSystem).
    // Perilaku eksternal tidak berubah karena method ini tidak pernah dipanggil dari luar class.
    protected function saveLog($aksi, $tabel, $kolom, $keterangan) {
        $conn = $this->db->getConnection();
        $waktu = date('Y-m-d H:i:s');
        
        // Ambil username yang sedang login
        $username = $this->getCurrentUsername();

        // Query update: insert username juga
        $sql = "INSERT INTO tblog (waktu, username, aksi, tabel, kolom, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $waktu, $username, $aksi, $tabel, $kolom, $keterangan);
        $stmt->execute();
    }

    public function getLogs() {
        $conn = $this->db->getConnection();

        // Ambil kolom username juga
        $sql = "SELECT id,
            DATE_FORMAT(waktu, '%H:%i %d/%m/%Y') AS formatted_time,
            username, aksi, tabel, kolom, keterangan
        FROM tblog
        ORDER BY waktu DESC
        LIMIT 50";

        $result = $conn->query($sql);
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        return $logs;
    }

    public function getAllLogs() {
        $conn = $this->db->getConnection();

        $sql = "SELECT id,
            DATE_FORMAT(waktu, '%H:%i %d/%m/%Y') AS formatted_time,
            username, aksi, tabel, kolom, keterangan
        FROM tblog
        ORDER BY waktu DESC";

        return $conn->query($sql); // langsung stream
    }
    public function hapusLog() {
    $conn = $this->db->getConnection();
    $conn->query("TRUNCATE TABLE tblog");
    return true;
}
}
