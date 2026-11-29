<?php

require_once __DIR__ . '/../model/RiwayatTransaksi.php';
require_once __DIR__ . '/../model/DetailTransaksi.php';

class RiwayatController
{
    private RiwayatTransaksi $riwayatModel;
    private DetailTransaksi  $detailModel;

    public function __construct()
    {
        $this->riwayatModel = new RiwayatTransaksi();
        $this->detailModel  = new DetailTransaksi();
    }

    public function RequestHistoryData(?string $dari = null, ?string $sampai = null): array
    {
        return $this->riwayatModel->getRiwayatLengkap($dari, $sampai);
    }

    public function SaveHistory(int $idTransaksi): bool
    {
        return true;
    }

    public function GetHistoryByDate(string $dari, string $sampai): array
    {
        return $this->RequestHistoryData($dari, $sampai);
    }

    public function GetHistoryByTransaction(int $idTransaksi): array
    {
        return array_filter($this->RequestHistoryData(), fn($h) => (int)$h['id_transaksi'] === $idTransaksi);
    }

    public function ValidateHistory(array $history): bool
    {
        return !empty($history);
    }

    public function render(): void
    {
        $dari   = $_GET['dari']   ?? date('Y-m-01');
        $sampai = $_GET['sampai'] ?? date('Y-m-d');

        $rekapData = $this->riwayatModel->getRekapHarian($dari, $sampai);

        $transaksiList = $this->riwayatModel->getRiwayatLengkap($dari, $sampai);
        foreach ($transaksiList as &$t) {
            $t['items'] = $this->detailModel->getByTransaksi($t['id_transaksi']);
        }
        unset($t);

        $pageTitle = 'Rekap Penjualan';
        require __DIR__ . '/../views/rekap/index.php';
    }
}

// Eksekusi controller
$riwayatController = new RiwayatController();
$riwayatController->render();
