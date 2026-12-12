<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/koneksi.php';

use App\Koneksi;

$db = Koneksi::getConnection();
$nis = '0987654321';
$hash = password_hash('123', PASSWORD_BCRYPT);

$cek = $db->prepare("SELECT idsiswa FROM siswa WHERE nis = ?");
$cek->execute([$nis]);

if ($cek->fetch()) {
    $stmt = $db->prepare("UPDATE siswa SET password = ? WHERE nis = ?");
    $stmt->execute([$hash, $nis]);
    echo "Password untuk NIS $nis berhasil diupdate menjadi 123.";
} else {
    $stmt = $db->prepare("INSERT INTO siswa (nis, nama, kelas, jurusan, jeniskelamin, nohp, password, foto) VALUES (?, 'Siswa Uji Coba', 'XII RPL 1', 'RPL', 'P', '081200000000', ?, 'default.png')");
    $stmt->execute([$nis, $hash]);
    echo "NIS $nis belum ada, jadi akun baru dibuat dengan password 123.";
}