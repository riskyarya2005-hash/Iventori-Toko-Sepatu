<?php
//Dapat diakses oleh Kasir.
//Kalkulasi total harga transaksi.
require_once __DIR__ . '/../model/DetailTransaksi.php';
require_once __DIR__ . '/../model/Stok.php';

class TotalController
{
    private DetailTransaksi $detailModel;
    private Stok $stokModel;

    public function __construct()
    {
        $this->detailModel = new DetailTransaksi();
        $this->stokModel = new Stok();
    }

    //Menghitung total subtotal berdasarkan ID transaksi.
    public function CalculateTotalByTransaction(int $idTransaksi): int
    {
        return $this->detailModel->hitungTotal($idTransaksi);
    }

    //Menerapkan diskon jika memenuhi syarat (dinonaktifkan).
    public function ApplyDiscount(int $subtotal): int
    {
        return 0;
    }

    //Menghitung pajak PPN 11% (dinonaktifkan).
    public function CalculateTax(int $subtotal, int $diskon): int
    {
        return 0;
    }

    //Menghitung grand total keseluruhan pembayaran.
    public function CalculateGrandTotal(int $idTransaksi): array
    {
        $subtotal = $this->CalculateTotalByTransaction($idTransaksi);
        $diskon = $this->ApplyDiscount($subtotal);
        $pajak = $this->CalculateTax($subtotal, $diskon);
        $grandTotal = $subtotal - $diskon + $pajak;

        return [
            'subtotal'    => $subtotal,
            'diskon'      => $diskon,
            'pajak'       => $pajak,
            'grand_total' => $grandTotal
        ];
    }

    //Memvalidasi stok sebelum transaksi (mengecek kecukupan stok).
    public function ValidateStockBeforeTransaction(int $idProduk, string $ukuran, int $jumlah): bool
    {
        $stok = $this->stokModel->getJumlahStok($idProduk, $ukuran);
        return $stok >= $jumlah;
    }

    //Mengurangi stok setelah transaksi berhasil.
    public function UpdateStockAfterTransaction(int $idProduk, string $ukuran, int $jumlah): bool
    {
        return $this->stokModel->updateStok($idProduk, $ukuran, -$jumlah);
    }
}

if (basename($_SERVER['SCRIPT_FILENAME']) === 'TotalController.php') {
    $controller = new TotalController();
    $idTransaksi = (int)($_GET['id'] ?? 0);
    $calc = $controller->CalculateGrandTotal($idTransaksi);
    
    header('Content-Type: application/json');
    echo json_encode([
        'subtotal' => $calc['subtotal'],
        'diskon' => $calc['diskon'],
        'pajak' => $calc['pajak'],
        'total' => $calc['grand_total'],
        'total_formatted' => 'Rp ' . number_format($calc['grand_total'], 0, ',', '.')
    ]);
    exit;
}
