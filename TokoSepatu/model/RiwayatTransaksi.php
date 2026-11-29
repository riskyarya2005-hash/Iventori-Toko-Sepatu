<?php
//Dapat diakses oleh sistem.
//Model riwayat transaksi.

require_once __DIR__ . '/../config/database.php';

class RiwayatTransaksi
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    //Rekap penjualan harian.
    //Bisa difilter tanggal awal dan akhir.
    public function getRekapHarian(?string $dari = null, ?string $sampai = null): array
    {
        $sql = "SELECT DATE(t.tanggal_transaksi) AS tanggal,
                       COUNT(t.id_transaksi)      AS jumlah_transaksi,
                       SUM(t.total_pembayaran)    AS total_pendapatan
                FROM transaksi t
                WHERE t.status_transaksi = 'selesai'";
        $params = [];
        if ($dari) {
            $sql .= " AND DATE(t.tanggal_transaksi) >= :dari";
            $params['dari'] = $dari;
        }
        if ($sampai) {
            $sql .= " AND DATE(t.tanggal_transaksi) <= :sampai";
            $params['sampai'] = $sampai;
        }
        $sql .= " GROUP BY DATE(t.tanggal_transaksi) ORDER BY tanggal DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    //Ambil semua riwayat transaksi lengkap (joined ke tabel transaksi & users).
    public function getRiwayatLengkap(?string $dari = null, ?string $sampai = null): array
    {
        $sql = "SELECT t.id_transaksi, t.kode_transaksi, t.tanggal_transaksi,
                       t.total_pembayaran, t.jumlah_bayar, t.kembalian,
                       t.metode_pembayaran, t.status_transaksi,
                       u.nama_lengkap AS nama_kasir, r.tgl_simpan
                FROM riwayat_transaksi r
                JOIN transaksi t ON t.id_transaksi = r.id_transaksi
                JOIN users u ON u.id_user = t.id_kasir
                WHERE 1=1";
        $params = [];
        if ($dari) {
            $sql .= " AND DATE(t.tanggal_transaksi) >= :dari";
            $params['dari'] = $dari;
        }
        if ($sampai) {
            $sql .= " AND DATE(t.tanggal_transaksi) <= :sampai";
            $params['sampai'] = $sampai;
        }
        $sql .= " ORDER BY t.tanggal_transaksi DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    //Statistik ringkasan untuk dashboard owner (total hari ini, bulan ini, dsb.).
    public function getStatistik(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT
                IFNULL(SUM(CASE WHEN DATE(t.tanggal_transaksi) = CURDATE() THEN t.total_pembayaran END), 0) AS pendapatan_hari_ini,
                IFNULL(SUM(CASE WHEN MONTH(t.tanggal_transaksi) = MONTH(NOW()) AND YEAR(t.tanggal_transaksi) = YEAR(NOW()) THEN t.total_pembayaran END), 0) AS pendapatan_bulan_ini,
                COUNT(CASE WHEN DATE(t.tanggal_transaksi) = CURDATE() THEN 1 END) AS transaksi_hari_ini,
                COUNT(*) AS total_transaksi,
                IFNULL(SUM(t.total_pembayaran), 0) AS total_pendapatan
             FROM transaksi t
             WHERE t.status_transaksi = 'selesai'"
        );
        $stmt->execute();
        return $stmt->fetch() ?: [];
    }
}
