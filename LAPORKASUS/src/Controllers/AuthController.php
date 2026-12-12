<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Siswa;

class AuthController {
    public function loginSiswa() {
        $title = "Login Siswa";
        require __DIR__ . '/../../views/component/auth/loginsiswa.php';
    }

    public function prosesLoginSiswa() {
        $nis = trim($_POST['nis'] ?? '');
        $password = $_POST['password'] ?? '';
        $siswa = (new Siswa())->findByNis($nis);

        if ($siswa && password_verify($password, $siswa['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['role']  = 'siswa';
            $_SESSION['id']    = $siswa['idsiswa'];
            $_SESSION['nama']  = $siswa['nama'];
            $_SESSION['nis']   = $siswa['nis'];
            $_SESSION['kelas'] = $siswa['kelas'];
            $_SESSION['foto']  = $siswa['foto'];
            header("Location: index.php?page=dashboard");
            exit;
        }
        $_SESSION['error'] = "NIS atau Password salah!";
        header("Location: index.php?page=loginsiswa");
        exit;
    }

    public function loginUser() {
        $title = "Login Guru BK & Admin";
        require __DIR__ . '/../../views/component/auth/loginuser.php';
    }

    public function prosesLoginUser() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = (new User())->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['role']  = $user['role'];
            $_SESSION['id']    = $user['iduser'];
            $_SESSION['nama']  = $user['nama'];
            $_SESSION['foto']  = $user['foto'];
            header("Location: index.php?page=dashboard");
            exit;
        }
        $_SESSION['error'] = "Username atau Password salah!";
        header("Location: index.php?page=loginuser");
        exit;
    }

    public function registerSiswa() {
        $title = "Registrasi Akun Siswa";
        require __DIR__ . '/../../views/component/auth/registersiswa.php';
    }

    public function prosesRegisterSiswa() {
        $model = new Siswa();
        if ($model->findByNis($_POST['nis'])) {
            $_SESSION['error'] = "NIS sudah terdaftar!";
            header("Location: index.php?page=registersiswa");
            exit;
        }
        $model->create([
            'nis'          => trim($_POST['nis']),
            'nama'         => trim($_POST['nama']),
            'kelas'        => trim($_POST['kelas']),
            'jurusan'      => trim($_POST['jurusan']),
            'jeniskelamin' => $_POST['jeniskelamin'],
            'nohp'         => trim($_POST['nohp']),
            'password'     => password_hash($_POST['password'], PASSWORD_BCRYPT),
            'foto'         => 'default.png'
        ]);
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        header("Location: index.php?page=loginsiswa");
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=home");
        exit;
    }
}