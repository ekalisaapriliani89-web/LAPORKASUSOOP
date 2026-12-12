<?php
namespace App\Controllers;

use App\Models\GuruBK;
use App\Models\User;

class GuruBKController {
    private $model;
    public function __construct() { $this->model = new GuruBK(); }

    public function index() {
        $title = "Data Guru BK";
        $guruList = $this->model->all();
        require __DIR__ . '/../../views/GuruBK/index.php';
    }
    public function create() {
        $title = "Tambah Profil Guru BK";
        $users = (new User())->all();
        require __DIR__ . '/../../views/GuruBK/create.php';
    }
    public function store() {
        $this->model->create($_POST);
        $_SESSION['success'] = "Profil Guru BK berhasil ditambahkan.";
        header("Location: index.php?page=gurubk");
        exit;
    }
    public function edit($id) {
        $title = "Edit Profil Guru BK";
        $guru = $this->model->find($id);
        $users = (new User())->all();
        require __DIR__ . '/../../views/GuruBK/edit.php';
    }
    public function update($id) {
        $this->model->update($id, $_POST);
        $_SESSION['success'] = "Profil Guru BK berhasil diperbarui.";
        header("Location: index.php?page=gurubk");
        exit;
    }
    public function show($id) {
        $title = "Detail Guru BK";
        $guru = $this->model->find($id);
        require __DIR__ . '/../../views/GuruBK/show.php';
    }
    public function delete($id) {
        $this->model->delete($id);
        $_SESSION['success'] = "Profil Guru BK berhasil dihapus.";
        header("Location: index.php?page=gurubk");
        exit;
    }
}