<?php

namespace App\Controllers;

use App\Models\Kategori;

class KategoriController
{
    private Kategori $model;

    public function __construct()
    {
        $this->model = new Kategori();
    }

    public function index(): void
    {
        $title = "Kategori Kasus";
        $kategoriList = $this->model->all();
        if (empty($kategoriList) && $this->model->getLastError() && empty($_SESSION['error'])) {
            $_SESSION['error'] = "Gagal memuat data kategori: " . $this->model->getLastError();
        }
        require __DIR__ . '/../../views/Kategori/index.php';
    }

    public function create(): void
    {
        $title = "Tambah Kategori Kasus";
        require __DIR__ . '/../../views/Kategori/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=kategori");
            exit;
        }

        if ($this->model->create($_POST)) {
            $_SESSION['success'] = "Kategori kasus berhasil ditambahkan.";
        } else {
            $detail = $this->model->getLastError();
            $_SESSION['error'] = $detail
                ? "Gagal menambahkan kategori kasus: " . $detail
                : "Gagal menambahkan kategori kasus.";
        }

        header("Location: index.php?page=kategori");
        exit;
    }

    public function edit(?int $id): void
    {
        $title = "Edit Kategori Kasus";
        $kategori = $this->model->find($id);

        if (!$kategori) {
            $_SESSION['error'] = "Data kategori kasus tidak ditemukan.";
            header("Location: index.php?page=kategori");
            exit;
        }

        require __DIR__ . '/../../views/Kategori/edit.php';
    }

    public function update(?int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=kategori");
            exit;
        }

        if ($this->model->update($id, $_POST)) {
            $_SESSION['success'] = "Kategori kasus berhasil diperbarui.";
        } else {
            $detail = $this->model->getLastError();
            $_SESSION['error'] = $detail
                ? "Gagal memperbarui kategori kasus: " . $detail
                : "Gagal memperbarui kategori kasus.";
        }

        header("Location: index.php?page=kategori");
        exit;
    }

    public function show(?int $id): void
    {
        $title = "Detail Kategori Kasus";
        $kategori = $this->model->find($id);

        if (!$kategori) {
            $_SESSION['error'] = "Data kategori kasus tidak ditemukan.";
            header("Location: index.php?page=kategori");
            exit;
        }

        require __DIR__ . '/../../views/Kategori/show.php';
    }

    public function delete(?int $id): void
    {
        if ($this->model->delete($id)) {
            $_SESSION['success'] = "Kategori kasus berhasil dihapus.";
        } else {
            $detail = $this->model->getLastError();
            $_SESSION['error'] = $detail
                ? "Gagal menghapus kategori kasus: " . $detail
                : "Gagal menghapus kategori kasus.";
        }

        header("Location: index.php?page=kategori");
        exit;
    }
}