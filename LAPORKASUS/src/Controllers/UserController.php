<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    private User $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function index(): void
    {
        $title = "Manajemen User";
        $userList = $this->model->all();
        require $this->resolveViewPath('index.php');
    }

    public function create(): void
    {
        $title = "Tambah User";
        require $this->resolveViewPath('create.php');
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
            $_SESSION['error'] = "Data user tidak valid.";
            header("Location: index.php?page=user&action=create");
            exit;
        }

        $this->model->create($_POST);
        $_SESSION['success'] = "User berhasil ditambahkan.";
        header("Location: index.php?page=user");
        exit;
    }

    public function edit(?int $id): void
    {
        if (!$id) {
            $_SESSION['error'] = "ID user tidak ditemukan.";
            header("Location: index.php?page=user");
            exit;
        }

        $title = "Edit User";
        $user = $this->model->find($id);
        require $this->resolveViewPath('edit.php');
    }

    public function update(?int $id): void
    {
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
            $_SESSION['error'] = "Gagal memperbarui data user.";
            header("Location: index.php?page=user");
            exit;
        }

        $this->model->update($id, $_POST);
        $_SESSION['success'] = "Data user berhasil diperbarui.";
        header("Location: index.php?page=user");
        exit;
    }

    public function show(?int $id): void
    {
        if (!$id) {
            $_SESSION['error'] = "ID user tidak ditemukan.";
            header("Location: index.php?page=user");
            exit;
        }

        $title = "Detail User";
        $user = $this->model->find($id);
        require $this->resolveViewPath('show.php');
    }

    public function delete(?int $id): void
    {
        if (!$id) {
            $_SESSION['error'] = "ID user tidak ditemukan.";
            header("Location: index.php?page=user");
            exit;
        }

        $this->model->delete($id);
        $_SESSION['success'] = "User berhasil dihapus.";
        header("Location: index.php?page=user");
        exit;
    }

    private function resolveViewPath(string $filename): string
    {
        $candidates = [
            __DIR__ . '/../../views/User/' . $filename,
            __DIR__ . '/../../views/user/' . $filename,
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return $candidates[1];
    }
}