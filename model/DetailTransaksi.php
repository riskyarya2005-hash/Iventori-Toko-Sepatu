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
    public function tambahItem(int $idTransaksi, int $idProduk, string $ukuran, string $kodeProduk, string $namaProduk, int $hargaSatuan, int $jumlah): bool
    {
        $subtotal = $hargaSatuan * $jumlah;
        $stmt = $this->conn->prepare(
            "INSERT INTO detail_transaksi
             (id_transaksi, id_produk, ukuran, kode_produk, nama_produk, harga_satuan, jumlah, subtotal)
             VALUES (:trx, :produk, :ukuran, :kode, :nama, :harga, :jumlah, :subtotal)"
        );
        return $stmt->execute([
            'trx'      => $idTransaksi,
            'produk'   => $idProduk,
            'ukuran'   => $ukuran,
            'kode'     => $kodeProduk,
            'nama'     => $namaProduk,
            'harga'    => $hargaSatuan,
            'jumlah'   => $jumlah,
            'subtotal' => $subtotal,
        ]);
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

    //Hapus 1 item dari keranjang (sebelum transaksi diselesaikan).
    //Juga mengembalikan stok yang sempat berkurang oleh trigger.
    public function hapusItem(int $idDetail): bool
    {
        // Ambil data dulu agar bisa kembalikan stok
        $item = $this->conn->prepare("SELECT id_produk, jumlah FROM detail_transaksi WHERE id_detail = :id");
        $item->execute(['id' => $idDetail]);
        $row = $item->fetch();
        if ($row) {
            // Kembalikan stok
            $this->conn->prepare("UPDATE stok SET jumlah_stok = jumlah_stok + :jml WHERE id_produk = :produk")
                ->execute(['jml' => $row['jumlah'], 'produk' => $row['id_produk']]);
        }
        $stmt = $this->conn->prepare("DELETE FROM detail_transaksi WHERE id_detail = :id");
        return $stmt->execute(['id' => $idDetail]);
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
