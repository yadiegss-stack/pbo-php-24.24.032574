<?php
declare(strict_types=1);

class SiswaController
{
    public function __construct(private Siswa $model) {}

    public function index(): void
    {
        $siswa = $this->model->semua();
        require __DIR__ . '/../Views/siswa/index.php';
    }

    public function create(): void
    {
        $judul = 'Tambah Siswa';
        $action = '/siswa/simpan';
        $data = ['nis' => '', 'nama' => '', 'kelas' => '', 'jurusan' => ''];
        require __DIR__ . '/../Views/siswa/form.php';
    }

    public function store(): void
    {
        $data = $this->ambilDataForm();
        $this->model->tambah($data);
        header('Location: /siswa');
        exit;
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $data = $id ? $this->model->cari($id) : false;

        if (!$data) {
            http_response_code(404);
            echo 'Data siswa tidak ditemukan';
            return;
        }

        $judul = 'Ubah Siswa';
        $action = '/siswa/update?id=' . (int) $id;
        require __DIR__ . '/../Views/siswa/form.php';
    }

    public function update(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || !$this->model->cari($id)) {
            http_response_code(404);
            echo 'Data siswa tidak ditemukan';
            return;
        }

        $this->model->ubah($id, $this->ambilDataForm());
        header('Location: /siswa');
        exit;
    }

    public function delete(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->model->hapus($id);
        }

        header('Location: /siswa');
        exit;
    }

    private function ambilDataForm(): array
    {
        return [
            'nis' => trim($_POST['nis'] ?? ''),
            'nama' => trim($_POST['nama'] ?? ''),
            'kelas' => trim($_POST['kelas'] ?? ''),
            'jurusan' => trim($_POST['jurusan'] ?? ''),
        ];
    }
}
