<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Token keamanan tidak valid.');
}
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/repositories/SiswaRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID tidak valid.');
}

$repository = new SiswaRepository((new Database())->connect());
$repository->hapus($id);

header('Location: index.php?status=deleted');
exit;
