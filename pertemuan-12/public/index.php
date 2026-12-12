<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Models/Siswa.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/SiswaController.php';

$db = Database::connection();
$siswaModel = new Siswa($db);

$homeController = new HomeController();
$siswaController = new SiswaController($siswaModel);

$router = new Router();

// Route GET: menampilkan halaman
$router->get('/', [$homeController, 'index']);
$router->get('/siswa', [$siswaController, 'index']);
$router->get('/siswa/tambah', [$siswaController, 'create']);
$router->get('/siswa/ubah', [$siswaController, 'edit']);

// Route POST: memproses form
$router->post('/siswa/simpan', [$siswaController, 'store']);
$router->post('/siswa/update', [$siswaController, 'update']);
$router->post('/siswa/hapus', [$siswaController, 'delete']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
