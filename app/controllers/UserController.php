<?php

require_once BASE_PATH  . '/app/config/database.php';
require_once BASE_PATH  . '/app/models/UserModel.php';

class UserController
{
    private $model;

    public function __construct()
    {
        global $pdo;
        $this->model = new UserModel($pdo);
    }

    public function index()
    {
        $data = $this->model->getAll();

        require BASE_PATH  . '/views/user/index.php';
    }

    public function table()
    {
        $data = $this->model->getAll();

        require BASE_PATH  . '/views/user/table.php';
    }

    public function form()
    {
        $id = $_GET['id'] ?? null;
        $row = null;

        if ($id) {
            $row = $this->model->getById($id);
        }

        require BASE_PATH  . '/views/user/form.php';
    }

    public function save()
    {
        header('Content-Type: application/json');

        $id = $_POST['id'] ?? '';
        $data = [
            'id'    => $id,
            'nama'  => $_POST['nama'] ?? '',
            'email' => $_POST['email'] ?? '',
            'no_hp' => $_POST['no_hp'] ?? ''
        ];

        if ($id == '') {
            $result = $this->model->insert($data);
            $message = 'Data berhasil ditambahkan';
        } else {
            $result = $this->model->update($data);
            $message = 'Data berhasil diperbarui';
        }

        echo json_encode([
            'status' => $result,
            'message' => $message
        ]);
    }

    public function delete()
    {
        header('Content-Type: application/json');

        $id = $_POST['id'] ?? null;

        if (!$id) {
            echo json_encode([
                'status' => false,
                'message' => 'ID tidak ditemukan'
            ]);
            return;
        }

        $result = $this->model->delete($id);

        echo json_encode([
            'status' => $result,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}