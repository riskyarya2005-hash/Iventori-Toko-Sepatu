<?php
//Dapat diakses oleh Staff Gudang.
//Kelola stok produk per ukuran.

require_once __DIR__ . '/../model/Stok.php';
require_once __DIR__ . '/../model/Produk.php';

$stokModel   = new Stok();
$produkModel = new Produk();
$action      = $_GET['action'] ?? 'index';
$flashError  = getFlash('flash_error');
$flashSuccess= getFlash('flash_success');

// ===== Form Update Stok (selisih per ukuran) =====
if ($action === 'update') {
    $idProduk = (int)($_GET['id'] ?? 0);
    $stok = $stokModel->getByProdukId($idProduk);
    if (empty($stok)) {
        $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
        header('Location: index.php?page=stok');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $selisih = $_POST['selisih'] ?? [];
        $lokasi  = trim($_POST['lokasi_gudang'] ?? '');

        foreach ($selisih as $sz => $val) {
            $val = (int)$val;
            if ($val !== 0) {
                $currentStok = $stokModel->getJumlahStok($idProduk, $sz);
                if (($currentStok + $val) < 0) {
                    $_SESSION['flash_error'] = "Stok untuk ukuran $sz tidak boleh negatif (Saat ini: $currentStok).";
                    header('Location: index.php?page=stok&action=update&id=' . $idProduk);
                    exit;
                }
            }
        }

        foreach ($selisih as $sz => $val) {
            $val = (int)$val;
            if ($val !== 0) {
                $stokModel->updateStok($idProduk, $sz, $val, $lokasi);
            } elseif (!empty($lokasi)) {
                $stokModel->updateStok($idProduk, $sz, 0, $lokasi);
            }
        }

        $_SESSION['flash_success'] = 'Stok berhasil diperbarui!';
        header('Location: index.php?page=stok');
        exit;
    }
    $pageTitle = 'Update Stok';
    require __DIR__ . '/../views/stok/form.php';

// ===== Tambah Ukuran Baru =====
} elseif ($action === 'tambah_ukuran') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduk   = (int)($_GET['id'] ?? 0);
        $ukuran     = trim($_POST['ukuran'] ?? '');
        $jumlahStok = max(0, (int)($_POST['jumlah_stok'] ?? 0));

        if (!$idProduk || $ukuran === '') {
            $_SESSION['flash_error'] = 'Ukuran tidak valid.';
            header('Location: index.php?page=stok&action=update&id=' . $idProduk);
            exit;
        }

        if ($stokModel->sizeExists($idProduk, $ukuran)) {
            $_SESSION['flash_error'] = "Ukuran $ukuran sudah ada untuk produk ini.";
            header('Location: index.php?page=stok&action=update&id=' . $idProduk);
            exit;
        }

        if ($stokModel->tambahUkuran($idProduk, $ukuran, $jumlahStok)) {
            $_SESSION['flash_success'] = "Ukuran $ukuran berhasil ditambahkan!";
        } else {
            $_SESSION['flash_error'] = 'Gagal menambahkan ukuran.';
        }
        header('Location: index.php?page=stok&action=update&id=' . $idProduk);
        exit;
    }
    header('Location: index.php?page=stok');
    exit;

// ===== Hapus Ukuran =====
} elseif ($action === 'hapus_ukuran') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduk = (int)($_GET['id'] ?? 0);
        $ukuran   = trim($_POST['ukuran'] ?? '');
        if ($idProduk && $ukuran) {
            if ($stokModel->hapusUkuran($idProduk, $ukuran)) {
                $_SESSION['flash_success'] = "Ukuran $ukuran berhasil dihapus.";
            } else {
                $_SESSION['flash_error'] = 'Gagal menghapus ukuran.';
            }
            header('Location: index.php?page=stok&action=update&id=' . $idProduk);
        } else {
            header('Location: index.php?page=stok');
        }
        exit;
    }
    header('Location: index.php?page=stok');
    exit;

// ===== Daftar Stok (index) =====
} else {
    $semuaStok   = $stokModel->getAllWithProduk();
    $stokMenipis = $stokModel->getStokMenipis();
    $pageTitle   = 'Kelola Stok';
    require __DIR__ . '/../views/stok/index.php';
}
