<?php
//Dapat diakses oleh Owner, Kasir, dan Staff Gudang.
//Menampilkan dashboard sesuai role user.

require_once __DIR__ . '/../model/RiwayatTransaksi.php';
require_once __DIR__ . '/../model/Stok.php';
require_once __DIR__ . '/../model/Produk.php';

$role = $_SESSION['role'];
$riwayatModel = new RiwayatTransaksi();
$stokModel    = new Stok();
$produkModel  = new Produk();

// Data yang dipakai di semua view
$stokMenipis = $stokModel->getStokMenipis();

if ($role === 'owner') {
    require_once __DIR__ . '/../model/DetailTransaksi.php';
    $detailModel      = new DetailTransaksi();
    $statistik        = $riwayatModel->getStatistik();
    $transaksiTerbaru = array_slice($riwayatModel->getRiwayatLengkap(), 0, 5);
    foreach ($transaksiTerbaru as &$t) {
        $t['items'] = $detailModel->getByTransaksi($t['id_transaksi']);
    }
    unset($t);

    $pageTitle = 'Dashboard Owner';
    require __DIR__ . '/../views/dashboard/owner.php';

} elseif ($role === 'kasir') {
    require_once __DIR__ . '/../model/Transaksi.php';
    $trxModel     = new Transaksi();
    $semuaTrx     = $trxModel->getAll((int)$_SESSION['id_user']);
    $semuaStok    = $stokModel->getAllWithProduk();
    $trxHariIni   = array_values(array_filter($semuaTrx, fn($t) =>
        date('Y-m-d', strtotime($t['tanggal_transaksi'])) === date('Y-m-d')
    ));
    $pageTitle = 'Dashboard Kasir';
    require __DIR__ . '/../views/dashboard/kasir.php';

} elseif ($role === 'staff_gudang') {
    $semuaStok = $stokModel->getAllWithProduk();
    $pageTitle = 'Dashboard Staff Gudang';
    require __DIR__ . '/../views/dashboard/gudang.php';

} else {
    $_SESSION['flash_error'] = 'Role tidak dikenali.';
    header('Location: index.php?page=login');
    exit;
}
