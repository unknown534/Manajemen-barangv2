<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
define('BASE_URL', '/perabot/');
// --- Loader: semua bagian dari PerabotSystem ---
require_once __DIR__ . '/functions/Database.php';
require_once __DIR__ . '/functions/Auth.php';
require_once __DIR__ . '/functions/Log.php';
require_once __DIR__ . '/functions/Kategori.php';
require_once __DIR__ . '/functions/Perabot.php';
require_once __DIR__ . '/functions/Search.php';
require_once __DIR__ . '/functions/Orderan.php';

// --- PerabotSystem: class utama, sama persis seperti sebelumnya ---
// Semua method tetap tersedia via trait. Nama class, signature method,
// return value, dan perilaku tidak berubah sama sekali.
class PerabotSystem {
    private $db;

    use Auth;
    use Log;
    use Kategori;
    use Perabot;
    use Search;
    use Orderan;

    public function __construct() {
        $this->db = new Database();
    }
    public function getConn() {
        return $this->db->getConnection();
    }
}

// Global instance — dipakai oleh index.php, ajax_handler.php, dan file lainnya.
// Baris ini tidak boleh dihapus atau dipindah.
$system = new PerabotSystem();
?>
