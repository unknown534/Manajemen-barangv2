<?php
require_once 'function.php';

if (!$system->isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit;
}

$result = $system->resetJumlah();
echo json_encode(['success' => $result]);