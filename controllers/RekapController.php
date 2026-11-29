<?php
//Dapat diakses oleh Owner.
//Rekap penjualan.

require_once __DIR__ . '/../model/RiwayatTransaksi.php';
require_once __DIR__ . '/../model/DetailTransaksi.php';

class RekapController
{
    private RiwayatTransaksi $riwayatModel;
    private DetailTransaksi  $detailModel;

    public function __construct()
    {
        $this->riwayatModel = new RiwayatTransaksi();
        $this->detailModel  = new DetailTransaksi();
    }

    public function RequestSalesData(?string $dari = null, ?string $sampai = null): array
    {
        return $this->riwayatModel->getRekapHarian($dari, $sampai);
    }

    public function GenerateDailyReport(?string $dari = null, ?string $sampai = null): array
    {
        return $this->RequestSalesData($dari, $sampai);
    }

    public function GenerateMonthlyReport(): array
    {
        $stat = $this->riwayatModel->getStatistik();
        return [$stat['pendapatan_bulan_ini'] ?? 0];
    }

    public function CalculateTotalSales(array $rekapData): int
    {
        return array_sum(array_column($rekapData, 'total_pendapatan'));
    }

    public function CalculateAverageSales(array $rekapData): int
    {
        $count = count($rekapData);
        return $count > 0 ? intdiv($this->CalculateTotalSales($rekapData), $count) : 0;
    }

    public function FilterSalesByDate(string $dari, string $sampai): array
    {
        return $this->RequestSalesData($dari, $sampai);
    }

    public function render(): void
    {
        $dari   = $_GET['dari']   ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');

        // Daily summary for stat cards + summary table
        $rekapData = $this->FilterSalesByDate($dari, $sampai);

        // Individual completed transactions with item details
        $transaksiList = $this->riwayatModel->getRiwayatLengkap($dari, $sampai);
        foreach ($transaksiList as &$t) {
            $t['items'] = $this->detailModel->getByTransaksi($t['id_transaksi']);
        }
        unset($t);

        $pageTitle = 'Rekap Penjualan';
        require __DIR__ . '/../views/rekap/index.php';
    }
}

// Eksekusi controller jika dipanggil melalui index.php router
$rekapController = new RekapController();
$rekapController->render();