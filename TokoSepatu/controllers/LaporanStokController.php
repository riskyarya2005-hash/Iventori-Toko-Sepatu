<?php
//Dapat diakses oleh Owner.
//Laporan stok produk.
require_once __DIR__ . '/../model/Stok.php';

class LaporanStokController
{
    private Stok $stokModel;

    public function __construct()
    {
        $this->stokModel = new Stok();
    }

    //Mendapatkan data stok dari kelas Stok.
    public function RequestStockData(): array
    {
        return $this->stokModel->getAllWithProduk();
    }

 //Mengecek produk dengan stok di bawah minimum.
    public function CheckLowStock(): array
    {
        return $this->stokModel->getStokMenipis();
    }

    //Menghasilkan laporan stok.
    public function GenerateStockReport(): array
    {
        return $this->RequestStockData();
    }

    //Menghasilkan laporan stok menipis.
    public function GenerateLowStockReport(): array
    {
        return $this->CheckLowStock();
    }

    //Menghasilkan laporan stok habis.
    public function GenerateOutOfStockReport(): array
    {
        return array_filter($this->RequestStockData(), fn($s) => (int)$s['jumlah_stok'] === 0);
    }

    //Menyaring stok berdasarkan kategori.
    public function FilterStockByCategory(string $kategori): array
    {
        return array_filter($this->RequestStockData(), fn($s) => strtolower($s['kategori'] ?? '') === strtolower($kategori));
    }

    //Menampilkan halaman laporan stok ke layar.
    public function render(): void
    {
        $semuaStok   = $this->GenerateStockReport();
        $stokMenipis = $this->GenerateLowStockReport();
        $pageTitle   = 'Laporan Stok';
        require __DIR__ . '/../views/laporan_stok/index.php';
    }
}

// Eksekusi controller jika dipanggil melalui index.php router
$laporanController = new LaporanStokController();
$laporanController->render();
