<?php

trait Auth {

    // --- LOGIN SYSTEM (UPDATED) ---
    public function login($username, $password) {
        $conn = $this->db->getConnection();
        
        // Cek username dan password (MENTAH/PLAIN TEXT sesuai request)
        $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Set Session
            $_SESSION['admin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username']; // Simpan username untuk navbar & logs
            
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        return true;
    }

    public function isAdmin() {
        return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
    }

    public function getCurrentUsername() {
        return isset($_SESSION['username']) ? $_SESSION['username'] : 'System';
    }
    public function gantiPassword($old_password, $new_password) {
    $conn = $this->db->getConnection();
    $user_id = $_SESSION['user_id'] ?? 0;

    // Cek password lama
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND password = ?");
    $stmt->bind_param("is", $user_id, $old_password);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        return "Password lama salah.";
    }

    // Update password baru
    $stmt2 = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt2->bind_param("si", $new_password, $user_id);
    if ($stmt2->execute()) {
        return "success";
    }
    return "Gagal menyimpan password.";
}
}
