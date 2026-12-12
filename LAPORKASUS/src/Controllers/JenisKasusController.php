<?php
namespace App\Controllers;

use App\Models\JenisKasus;
use App\Models\Kategori;

class JenisKasusController {
    private $model;
    public function __construct() { $this->model = new JenisKasus(); }

    public function index() {
        $title = "Jenis Pelanggaran";
        $jenisList = $this->model->all();
        require __DIR__ . '/../../views/JenisKasus/index.php';
    }
    public function create() {
        $title = "Tambah Jenis Kasus";
        $kategoriList = (new Kategori())->all();
        require __DIR__ . '/../../views/JenisKasus/create.php';
    }
    public function store() {
        $this->model->create($_POST);
        $_SESSION['success'] = "Jenis kasus berhasil ditambahkan.";
        header("Location: index.php?page=jeniskasus");
        exit;
    }
    public function edit($id) {
        $title = "Edit Jenis Kasus";
        $jenis = $this->model->find($id);
        $kategoriList = (new Kategori())->all();
        require __DIR__ . '/../../views/JenisKasus/edit.php';
    }
    public function update($id) {
        $this->model->update($id, $_POST);
        $_SESSION['success'] = "Jenis kasus berhasil diperbarui.";
        header("Location: index.php?page=jeniskasus");
        exit;
    }
    public function show($id) {
        $title = "Detail Jenis Kasus";
        $jenis = $this->model->find($id);
        require __DIR__ . '/../../views/JenisKasus/show.php';
    }
    public function delete($id) {
        $this->model->delete($id);
        $_SESSION['success'] = "Jenis kasus berhasil dihapus.";
        header("Location: index.php?page=jeniskasus");
        exit;
    }
}