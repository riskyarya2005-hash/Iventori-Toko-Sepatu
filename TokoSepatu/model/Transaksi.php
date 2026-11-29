<?php
//Dapat diakses oleh sistem.
//Model data transaksi.

require_once __DIR__ . '/../config/database.php';

class Transaksi
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    //Buat transaksi baru (status: pending) dan kembalikan ID-nya.
    public function buat(int $idKasir, string $metodePembayaran = 'tunai'): int
    {
        $kode = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $stmt = $this->conn->prepare(
            "INSERT INTO transaksi (kode_transaksi, id_kasir, metode_pembayaran, status_transaksi)
             VALUES (:kode, :kasir, :metode, 'pending')"
        );
        $stmt->execute([
            'kode'   => $kode,
            'kasir'  => $idKasir,
            'metode' => $metodePembayaran,
        ]);
        return (int) $this->conn->lastInsertId();
    }

    //Selesaikan transaksi: update total, bayar, kembalian, status.
    public function selesaikan(int $idTransaksi, int $total, int $diskon, int $pajak, int $jumlahBayar, string $metode): bool
    {
        $kembalian = max(0, $jumlahBayar - $total);
        $stmt = $this->conn->prepare(
            "UPDATE transaksi
             SET total_pembayaran  = :total,
                 diskon            = :diskon,
                 pajak             = :pajak,
                 jumlah_bayar      = :bayar,
                 kembalian         = :kembalian,
                 metode_pembayaran = :metode,
                 status_transaksi  = 'selesai'
             WHERE id_transaksi = :id"
        );
        return $stmt->execute([
            'total'     => $total,
            'diskon'    => $diskon,
            'pajak'     => $pajak,
            'bayar'     => $jumlahBayar,
            'kembalian' => $kembalian,
            'metode'    => $metode,
            'id'        => $idTransaksi,
        ]);
    }

    //Ambil 1 transaksi + detail berdasarkan ID.
    public function getById(int $idTransaksi): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.nama_lengkap AS nama_kasir
             FROM transaksi t
             JOIN users u ON u.id_user = t.id_kasir
             WHERE t.id_transaksi = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $idTransaksi]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    //Ambil semua transaksi (untuk kasir: hanya milik sendiri).
    //Hanya menampilkan transaksi yang sudah selesai (bukan batal / pending).
    public function getAll(?int $idKasir = null, ?string $tanggal = null, ?int $limit = null, ?int $offset = null): array
    {
        $sql = "SELECT t.*, u.nama_lengkap AS nama_kasir
                FROM transaksi t
                JOIN users u ON u.id_user = t.id_kasir
                WHERE t.status_transaksi = 'selesai'";
        $params = [];
        if ($idKasir !== null) {
            $sql .= " AND t.id_kasir = :kasir";
            $params['kasir'] = $idKasir;
        }
        if ($tanggal !== null && $tanggal !== '') {
            $sql .= " AND DATE(t.tanggal_transaksi) = :tanggal";
            $params['tanggal'] = $tanggal;
        }
        $sql .= " ORDER BY t.created_at DESC";
        
        if ($limit !== null) {
            $limit = (int)$limit;
            $sql .= " LIMIT $limit";
            if ($offset !== null) {
                $offset = (int)$offset;
                $sql .= " OFFSET $offset";
            }
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    //Batalkan transaksi pending + kembalikan stok semua itemnya.
    public function batalkan(int $idTransaksi, ?int $idKasir = null): bool
    {
        try {
            $this->conn->beginTransaction();

            $sql    = "SELECT status_transaksi FROM transaksi WHERE id_transaksi = :id";
            $params = ['id' => $idTransaksi];
            if ($idKasir !== null) {
                $sql .= " AND id_kasir = :kasir";
                $params['kasir'] = $idKasir;
            }
            $sql .= " FOR UPDATE";

            $cek = $this->conn->prepare($sql);
            $cek->execute($params);
            $status = $cek->fetchColumn();

            if ($status !== 'pending') {
                $this->conn->rollBack();
                return false;
            }

            // Kembalikan stok per produk + ukuran (dijumlahkan jika ada baris ganda)
            $this->conn->prepare(
                "UPDATE stok s
                 JOIN (SELECT id_produk, ukuran, SUM(jumlah) AS qty
                       FROM detail_transaksi
                       WHERE id_transaksi = :id
                       GROUP BY id_produk, ukuran) d
                   ON d.id_produk = s.id_produk AND d.ukuran = s.ukuran
                 SET s.jumlah_stok = s.jumlah_stok + d.qty"
            )->execute(['id' => $idTransaksi]);

            $this->conn->prepare(
                "UPDATE transaksi SET status_transaksi = 'batal' WHERE id_transaksi = :id"
            )->execute(['id' => $idTransaksi]);

            $this->conn->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    //Batalkan semua transaksi pending milik kasir (yang ditinggalkan),
    //supaya stoknya tidak "tertahan" selamanya.
    public function batalkanSemuaPending(int $idKasir): void
    {
        $stmt = $this->conn->prepare(
            "SELECT id_transaksi FROM transaksi
             WHERE id_kasir = :kasir AND status_transaksi = 'pending'"
        );
        $stmt->execute(['kasir' => $idKasir]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $id) {
            $this->batalkan((int)$id, $idKasir);
        }
    }
}