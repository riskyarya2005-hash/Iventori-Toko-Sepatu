<?php
//Dapat diakses oleh sistem.
//Model item detail transaksi.

require_once __DIR__ . '/../config/database.php';

class DetailTransaksi
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    //Tambahkan 1 item ke detail transaksi.
    //Trigger database otomatis mengurangi stok.
    //Return false jika stok tidak cukup / gagal.
    public function tambahItem(int $idTransaksi, int $idProduk, string $ukuran, string $kodeProduk, string $namaProduk, int $hargaSatuan, int $jumlah): bool
    {
        try {
            $this->conn->beginTransaction();

            // Kunci baris stok supaya tidak diserobot kasir lain di waktu yang sama
            $cek = $this->conn->prepare(
                "SELECT jumlah_stok FROM stok
                 WHERE id_produk = :produk AND ukuran = :ukuran
                 FOR UPDATE"
            );
            $cek->execute(['produk' => $idProduk, 'ukuran' => $ukuran]);
            $stok = $cek->fetchColumn();

            if ($stok === false || (int)$stok < $jumlah) {
                $this->conn->rollBack();
                return false;
            }

            $subtotal = $hargaSatuan * $jumlah;
            $stmt = $this->conn->prepare(
                "INSERT INTO detail_transaksi
                 (id_transaksi, id_produk, ukuran, kode_produk, nama_produk, harga_satuan, jumlah, subtotal)
                 VALUES (:trx, :produk, :ukuran, :kode, :nama, :harga, :jumlah, :subtotal)"
            );
            $stmt->execute([
                'trx'      => $idTransaksi,
                'produk'   => $idProduk,
                'ukuran'   => $ukuran,
                'kode'     => $kodeProduk,
                'nama'     => $namaProduk,
                'harga'    => $hargaSatuan,
                'jumlah'   => $jumlah,
                'subtotal' => $subtotal,
            ]);

            $this->conn->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    //Ambil semua item dari satu transaksi.
    public function getByTransaksi(int $idTransaksi): array
    {
        $stmt = $this->conn->prepare(
            "SELECT dt.*, p.kategori, p.foto FROM detail_transaksi dt 
             JOIN produk p ON dt.id_produk = p.id_produk 
             WHERE dt.id_transaksi = :id 
             ORDER BY dt.id_detail ASC"
        );
        $stmt->execute(['id' => $idTransaksi]);
        return $stmt->fetchAll();
    }

    //Hapus 1 item dari keranjang (hanya transaksi pending).
    //Stok dikembalikan HANYA untuk produk + ukuran item tersebut.
    public function hapusItem(int $idDetail, int $idTransaksi): bool
    {
        try {
            $this->conn->beginTransaction();

            $item = $this->conn->prepare(
                "SELECT dt.id_produk, dt.ukuran, dt.jumlah
                 FROM detail_transaksi dt
                 JOIN transaksi t ON t.id_transaksi = dt.id_transaksi
                 WHERE dt.id_detail = :id
                   AND dt.id_transaksi = :trx
                   AND t.status_transaksi = 'pending'
                 FOR UPDATE"
            );
            $item->execute(['id' => $idDetail, 'trx' => $idTransaksi]);
            $row = $item->fetch();

            if (!$row) {
                $this->conn->rollBack();
                return false;
            }

            $this->conn->prepare(
                "UPDATE stok SET jumlah_stok = jumlah_stok + :jml
                 WHERE id_produk = :produk AND ukuran = :ukuran"
            )->execute([
                'jml'    => $row['jumlah'],
                'produk' => $row['id_produk'],
                'ukuran' => $row['ukuran'],
            ]);

            $this->conn->prepare("DELETE FROM detail_transaksi WHERE id_detail = :id")
                ->execute(['id' => $idDetail]);

            $this->conn->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    //Hitung total harga dari semua item dalam satu transaksi.
    public function hitungTotal(int $idTransaksi): int
    {
        $stmt = $this->conn->prepare(
            "SELECT IFNULL(SUM(subtotal), 0) AS total FROM detail_transaksi WHERE id_transaksi = :id"
        );
        $stmt->execute(['id' => $idTransaksi]);
        return (int) $stmt->fetchColumn();
    }
}