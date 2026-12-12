<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/koneksi.php';

use App\Controllers\LandingController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;
use App\Controllers\SiswaController;
use App\Controllers\GuruController;
use App\Controllers\GuruBKController;
use App\Controllers\KategoriController;
use App\Controllers\JenisKasusController;
use App\Controllers\LaporanController;
use App\Controllers\TindakanController;
use App\Controllers\RekapController;

$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

function wajibLogin(array $roles = []): void
{
    if (empty($_SESSION['login'])) {
        header("Location: index.php?page=loginsiswa");
        exit;
    }

    $currentRole  = strtolower((string) ($_SESSION['role'] ?? ''));
    $allowedRoles = array_map('strtolower', $roles);

    if ($currentRole === '') {
        session_unset();
        session_destroy();
        header("Location: index.php?page=loginsiswa");
        exit;
    }

    if (!empty($allowedRoles) && !in_array($currentRole, $allowedRoles, true)) {
        echo "<script>alert('Akses ditolak!'); window.location='index.php?page=dashboard';</script>";
        exit;
    }
}

function dispatchCrud($controller, string $action, ?int $id): void
{
    switch ($action) {
        case 'create':
            $controller->create();
            break;
        case 'store':
            $controller->store();
            break;
        case 'edit':
            $controller->edit($id);
            break;
        case 'update':
            $controller->update($id);
            break;
        case 'show':
            $controller->show($id);
            break;
        case 'delete':
            $controller->delete($id);
            break;
        default:
            $controller->index();
            break;
    }
}

switch ($page) {
    // --- LANDING ---
    case 'home':
        (new LandingController())->home();
        break;
    case 'tatatertib':
        (new LandingController())->tatatertib();
        break;
    case 'kontak':
        (new LandingController())->kontak();
        break;
    case 'tentang':
        (new LandingController())->tentang();
        break;

    // --- AUTH ---
    case 'loginsiswa':
        $ctrl = new AuthController();
        $action === 'proses' ? $ctrl->prosesLoginSiswa() : $ctrl->loginSiswa();
        break;
    case 'loginuser':
        $ctrl = new AuthController();
        $action === 'proses' ? $ctrl->prosesLoginUser() : $ctrl->loginUser();
        break;
    case 'registersiswa':
        $ctrl = new AuthController();
        $action === 'proses' ? $ctrl->prosesRegisterSiswa() : $ctrl->registerSiswa();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;

    // --- DASHBOARD ---
    case 'dashboard':
        wajibLogin(['admin', 'gurubk', 'siswa']);
        (new DashboardController())->index();
        break;

    // --- CRUD MASTER & TRANSAKSI ---
    case 'user':
        wajibLogin(['admin']);
        dispatchCrud(new UserController(), $action, $id);
        break;
    case 'siswa':
        wajibLogin(['admin', 'gurubk']);
        dispatchCrud(new SiswaController(), $action, $id);
        break;
    case 'guru':
        wajibLogin(['admin', 'gurubk']);
        dispatchCrud(new GuruController(), $action, $id);
        break;
    case 'gurubk':
        wajibLogin(['admin']);
        dispatchCrud(new GuruBKController(), $action, $id);
        break;
    case 'kategori':
        wajibLogin(['admin', 'gurubk']);
        dispatchCrud(new KategoriController(), $action, $id);
        break;
    case 'jeniskasus':
        wajibLogin(['admin', 'gurubk']);
        dispatchCrud(new JenisKasusController(), $action, $id);
        break;
    case 'laporan':
    case 'lapor':
    case 'riwayat':
        wajibLogin(['admin', 'gurubk', 'siswa']);
        $role = strtolower((string) ($_SESSION['role'] ?? ''));
        if ($role === 'siswa' && in_array($action, ['edit', 'update', 'delete'], true)) {
            echo "<script>alert('Akses ditolak!'); window.location='index.php?page=laporan';</script>";
            exit;
        }
        dispatchCrud(new LaporanController(), $action, $id);
        break;
    case 'tindakan':
        wajibLogin(['admin', 'gurubk']);
        dispatchCrud(new TindakanController(), $action, $id);
        break;

    // --- REKAP & CETAK ---
    case 'rekap':
        wajibLogin(['admin', 'gurubk']);
        $ctrl = new RekapController();
        if ($action === 'cetakbulanan') {
            $ctrl->cetakBulanan();
        } elseif ($action === 'rekaptahunan') {
            $ctrl->rekapTahunan();
        } elseif ($action === 'cetaktahunan') {
            $ctrl->cetakTahunan();
        } else {
            $ctrl->rekapBulanan();
        }
        break;

    default:
        (new LandingController())->home();
        break;
}