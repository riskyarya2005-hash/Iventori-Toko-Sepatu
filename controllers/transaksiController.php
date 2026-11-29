<?php
//Dapat diakses oleh Kasir.
//Proses transaksi penjualan.

require_once __DIR__ . '/../model/Transaksi.php';
require_once __DIR__ . '/../model/DetailTransaksi.php';
require_once __DIR__ . '/../model/Produk.php';
require_once __DIR__ . '/../model/Stok.php';

$transaksiModel = new Transaksi();
$detailModel    = new DetailTransaksi();
$produkModel    = new Produk();
$stokModel      = new Stok();
$action         = $_GET['action'] ?? 'index';
$idKasir        = (int)$_SESSION['id_user'];
$flashError     = getFlash('flash_error');
$flashSuccess   = getFlash('flash_success');

// ===== Mulai Transaksi Baru =====
if ($action === 'baru') {
    $transaksiModel->batalkanSemuaPending($idKasir);   // <-- baris baru
    $idTransaksi = $transaksiModel->buat($idKasir);
    header('Location: index.php?page=transaksi&action=keranjang&id=' . $idTransaksi);
    exit;

// ===== Keranjang / Tambah Item =====
} elseif ($action === 'keranjang') {
    $idTransaksi = (int)($_GET['id'] ?? 0);
    $transaksi   = $transaksiModel->getById($idTransaksi);
    if (!$transaksi || $transaksi['id_kasir'] != $idKasir || $transaksi['status_transaksi'] !== 'pending') {
        $_SESSION['flash_error'] = 'Transaksi tidak valid.';
        header('Location: index.php?page=transaksi');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduk = (int)($_POST['id_produk'] ?? 0);
        $ukuran   = trim($_POST['ukuran'] ?? '39');
        $jumlah   = (int)($_POST['jumlah'] ?? 1);
        $produk   = $produkModel->getById($idProduk);
        
        $stokTersedia = $stokModel->getJumlahStok($idProduk, $ukuran);

        if (!$produk) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
        } elseif ($jumlah <= 0) {
            $_SESSION['flash_error'] = 'Jumlah harus lebih dari 0.';
        } elseif ($stokTersedia < $jumlah) {
            $_SESSION['flash_error'] = 'Stok tidak mencukupi. Stok tersedia untuk ukuran ' . $ukuran . ': ' . $stokTersedia;
        } else {
            $berhasil = $detailModel->tambahItem(
                $idTransaksi,
                $produk['id_produk'],
                $ukuran,
                $produk['kode_produk'],
                $produk['nama_produk'],
                $produk['harga_jual'],
                $jumlah
            );
            if ($berhasil) {
                $_SESSION['flash_success'] = 'Produk berhasil ditambahkan ke keranjang.';
            } else {
                $_SESSION['flash_error'] = 'Stok tidak mencukupi atau gagal menambahkan produk.';
            }
        }
        header('Location: index.php?page=transaksi&action=keranjang&id=' . $idTransaksi);
        exit;
    }

    require_once __DIR__ . '/TotalController.php';
    $totalController = new TotalController();
    
    $items          = $detailModel->getByTransaksi($idTransaksi);
    $calc           = $totalController->CalculateGrandTotal($idTransaksi);
    $subtotal       = $calc['subtotal'];
    $diskon         = $calc['diskon'];
    $pajak          = $calc['pajak'];
    $total          = $calc['grand_total'];
    
    $produkTersedia = $produkModel->getAllActive();
    $pageTitle      = 'Transaksi — Keranjang';
    require __DIR__ . '/../views/transaksi/keranjang.php';

// ===== Hapus Item dari Keranjang =====
} elseif ($action === 'hapus_item') {
    $idDetail    = (int)($_GET['item'] ?? 0);
    $idTransaksi = (int)($_GET['id'] ?? 0);
    $transaksi   = $transaksiModel->getById($idTransaksi);

    if (!verifyCsrf($_GET['token'] ?? null)
        || !$transaksi
        || $transaksi['id_kasir'] != $idKasir
        || $transaksi['status_transaksi'] !== 'pending') {
        $_SESSION['flash_error'] = 'Aksi tidak valid.';
        header('Location: index.php?page=transaksi');
        exit;
    }

    $detailModel->hapusItem($idDetail, $idTransaksi);
    header('Location: index.php?page=transaksi&action=keranjang&id=' . $idTransaksi);
    exit;

// ===== Selesaikan Transaksi =====
} elseif ($action === 'selesai') {
    $idTransaksi = (int)($_GET['id'] ?? 0);
    $transaksi   = $transaksiModel->getById($idTransaksi);

    if (!$transaksi || $transaksi['id_kasir'] != $idKasir || $transaksi['status_transaksi'] !== 'pending') {
        $_SESSION['flash_error'] = 'Transaksi tidak valid.';
        header('Location: index.php?page=transaksi');
        exit;
    }

    require_once __DIR__ . '/TotalController.php';
    $totalController = new TotalController();
    $calc            = $totalController->CalculateGrandTotal($idTransaksi);
    $subtotal        = $calc['subtotal'];
    $diskon          = $calc['diskon'];
    $pajak           = $calc['pajak'];
    $total           = $calc['grand_total'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $jumlahBayar = (int)($_POST['jumlah_bayar'] ?? 0);
        $metode     = $_POST['metode_pembayaran'] ?? 'tunai';

        if ($jumlahBayar < $total) {
            $_SESSION['flash_error'] = 'Jumlah bayar kurang dari total. Total: Rp ' . number_format($total, 0, ',', '.');
            header('Location: index.php?page=transaksi&action=selesai&id=' . $idTransaksi);
            exit;
        }
        $transaksiModel->selesaikan($idTransaksi, $total, $diskon, $pajak, $jumlahBayar, $metode);
        header('Location: index.php?page=transaksi&action=struk&id=' . $idTransaksi);
        exit;
    }

    $items  = $detailModel->getByTransaksi($idTransaksi);
    $pageTitle = 'Selesaikan Transaksi';
    require __DIR__ . '/../views/transaksi/index.php';

// ===== Struk / Receipt =====
} elseif ($action === 'struk') {
    $idTransaksi = (int)($_GET['id'] ?? 0);
    $transaksi   = $transaksiModel->getById($idTransaksi);
    if (!$transaksi) {
        header('Location: index.php?page=transaksi');
        exit;
    }
    $items = $detailModel->getByTransaksi($idTransaksi);
    $pageTitle = 'Struk Transaksi';
    require __DIR__ . '/../views/transaksi/struk.php';

// ===== Batalkan Transaksi =====
} elseif ($action === 'batal') {
    $idTransaksi = (int)($_GET['id'] ?? 0);

    if (!verifyCsrf($_GET['token'] ?? null)) {
        $_SESSION['flash_error'] = 'Aksi tidak valid.';
    } elseif ($transaksiModel->batalkan($idTransaksi, $idKasir)) {
        $_SESSION['flash_success'] = 'Transaksi dibatalkan.';
    } else {
        $_SESSION['flash_error'] = 'Transaksi tidak bisa dibatalkan.';
    }
    header('Location: index.php?page=transaksi');
    exit;

// ===== Daftar Transaksi (index) =====
} else {
    $tanggal = $_GET['tanggal'] ?? ''; // default empty to show all
    $limit = 5; // show 5 transactions per page to make testing and pagination visible
    $page_num = max(1, (int)($_GET['page_num'] ?? 1));
    $offset = ($page_num - 1) * $limit;

    $allMatches = $transaksiModel->getAll($idKasir, $tanggal);
    $totalCount = count($allMatches);
    $totalPages = ceil($totalCount / $limit);

    $transaksiList = $transaksiModel->getAll($idKasir, $tanggal, $limit, $offset);
    $pageTitle = 'Riwayat Transaksi';
    require __DIR__ . '/../views/transaksi/index.php';
}
