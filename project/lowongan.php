<?php

require_once 'models/TabelLowongan.php';
require_once 'views/ViewLowongan.php';
require_once 'presenters/PresenterLowongan.php';

$model = new TabelLowongan();
$view = new ViewLowongan();
$presenter = new PresenterLowongan($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah') {
        $presenter->tambahLowongan(
            trim($_POST['judulPosisi'] ?? ''),
            trim($_POST['departemen'] ?? ''),
            trim($_POST['lokasi'] ?? ''),
            (int) ($_POST['kuota'] ?? 0),
            (int) ($_POST['gajiJuta'] ?? 0)
        );
    } elseif ($action === 'ubah') {
        $presenter->ubahLowongan(
            (int) ($_POST['id'] ?? 0),
            trim($_POST['judulPosisi'] ?? ''),
            trim($_POST['departemen'] ?? ''),
            trim($_POST['lokasi'] ?? ''),
            (int) ($_POST['kuota'] ?? 0),
            (int) ($_POST['gajiJuta'] ?? 0)
        );
    } elseif ($action === 'hapus') {
        $presenter->hapusLowongan((int) ($_POST['id'] ?? 0));
    }
}

$page = $_GET['page'] ?? 'list';

if ($page === 'form') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
    echo $presenter->tampilkanFormLowongan($id);
} else {
    echo $presenter->tampilkanLowongan();
}