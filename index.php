<?php
//Dapat diakses oleh semua role.
//Router utama aplikasi Toko Sepatu Rehan.

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// Menentukan rute berdasarkan parameter 'page'
$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        require __DIR__ . '/controllers/AuthController.php';
        break;

    case 'logout':
        require __DIR__ . '/logout.php';
        break;

    case 'dashboard':
        cekLogin();
        require __DIR__ . '/controllers/DashboardController.php';
        break;

    case 'produk':
        cekAkses('produk');
        require __DIR__ . '/controllers/ProdukController.php';
        break;

    case 'stok':
        cekAkses('stok');
        require __DIR__ . '/controllers/StokController.php';
        break;

    case 'transaksi':
        cekAkses('transaksi');
        require __DIR__ . '/controllers/transaksiController.php';
        break;

    case 'rekap':
        cekAkses('rekap');
        require __DIR__ . '/controllers/RekapController.php';
        break;

    case 'laporan_stok':
        cekAkses('laporan_stok');
        require __DIR__ . '/controllers/LaporanStokController.php';
        break;

    default:
        // Jika halaman tidak ditemukan, tampilkan error 404
        header("HTTP/1.0 404 Not Found");
        echo "<h1>Halaman Tidak Ditemukan (404)</h1>";
        echo "<p>Halaman yang Anda cari tidak tersedia. <a href='index.php'>Kembali ke Beranda</a></p>";
        break;
}
