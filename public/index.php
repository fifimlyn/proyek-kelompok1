<?php
session_start();
$root = dirname(__DIR__);
require "$root/src/Contracts/Interfaces.php";
spl_autoload_register(function (string $class) use ($root) {
    foreach (['Core', 'Models', 'Repositories', 'Services'] as $folder) {
        if (is_file($file = "$root/src/$folder/$class.php")) require $file;
    }
});

$_SESSION['token'] ??= bin2hex(random_bytes(16));

try {
    $db = new Database();
} catch (PDOException $e) {
    exit('Database belum terhubung. Nyalakan MySQL dan import database.sql.');
}
$unitRepo = new UnitRepository($db->pdo());
$rentalRepo = new RentalRepository($db->pdo());
$service = new RentalService($db, $unitRepo, new PelangganRepository($db->pdo()), $rentalRepo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) throw new RuntimeException('Sesi habis, coba lagi.');
        if (($_POST['aksi'] ?? '') === 'sewa') {
            $total = $service->sewa((int) $_POST['unit_id'], $_POST['nama'], $_POST['no_hp'], (int) $_POST['jam']);
            $_SESSION['pesan'] = 'Sewa dicatat. Total ' . PlayStation::rupiah($total);
        } else {
            $service->kembalikan((int) $_POST['rental_id']);
            $_SESSION['pesan'] = 'Unit sudah dikembalikan.';
        }
    } catch (InvalidArgumentException | RuntimeException $e) {
        $_SESSION['pesan'] = $e instanceof PDOException ? 'Gagal menyimpan data.' : $e->getMessage();
    } finally {
        $_SESSION['token'] = bin2hex(random_bytes(16));
    }
    header('Location: index.php');
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
$units = $unitRepo->semua();
$aktif = $rentalRepo->aktif();
require "$root/views/dashboard.php";
