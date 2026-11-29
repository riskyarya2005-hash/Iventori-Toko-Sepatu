<?php
require_once __DIR__ . '/../model/DetailTransaksi.php';
require_once __DIR__ . '/../model/Transaksi.php';

class DetailTransaksiController
{
    private DetailTransaksi $detailModel;
    private Transaksi $transaksiModel;

    public function __construct()
    {
        $this->detailModel = new DetailTransaksi();
        $this->transaksiModel = new Transaksi();
    }

    //Mendapatkan daftar detail transaksi.
    public function RequestDetailList(int $idTransaksi): array
    {
        return $this->detailModel->getByTransaksi($idTransaksi);
    }

    //Mendapatkan detail transaksi berdasarkan ID transaksi.
    public function RequestDetailByTransaction(int $idTransaksi): ?array
    {
        return $this->transaksiModel->getById($idTransaksi);
    }

    public function SaveDetail(int $idTransaksi, int $idProduk, string $ukuran, string $kode, string $nama, int $harga, int $jumlah): bool
    {
        return $this->detailModel->tambahItem($idTransaksi, $idProduk, $ukuran, $kode, $nama, $harga, $jumlah);
    }

    //Menghapus detail transaksi.
    public function DeleteDetail(int $idDetail): bool
    {
        return $this->detailModel->hapusItem($idDetail);
    }

    //Memvalidasi data detail transaksi.
    public function ValidateDetail(int $jumlah, int $stokTersedia): bool
    {
        return $jumlah > 0 && $jumlah <= $stokTersedia;
    }

    //Menghitung subtotal per produk.
    public function CalculateSubTotal(int $harga, int $jumlah): int
    {
        return $harga * $jumlah;
    }

    //Menampilkan halaman detail transaksi.
    public function render(): void
    {
        $idTransaksi = (int)($_GET['id'] ?? 0);
        $transaksi   = $this->RequestDetailByTransaction($idTransaksi);
        if (!$transaksi) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $items     = $this->RequestDetailList($idTransaksi);
        $pageTitle = 'Detail Transaksi #' . $transaksi['kode_transaksi'];
        require __DIR__ . '/../views/transaksi/struk.php';
    }
}

// Eksekusi controller jika dipanggil melalui index.php router
$detailController = new DetailTransaksiController();
$detailController->render();
