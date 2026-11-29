<?php
//Dapat diakses oleh sistem.
//Model data stok produk.

require_once __DIR__ . '/../config/database.php';

class Stok
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    //Ambil semua data stok beserta info produknya (JOIN).
    public function getAllWithProduk(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT s.id_stok, s.id_produk, s.jumlah_stok, s.lokasi_gudang, s.tanggal_update,
                    p.kode_produk, p.nama_produk, p.kategori, s.ukuran, p.stok_minimum, p.foto
             FROM stok s
             JOIN produk p ON p.id_produk = s.id_produk
             WHERE p.is_active = 1
             ORDER BY p.nama_produk ASC, s.ukuran ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Ambil semua baris stok berdasarkan ID produk (semua ukuran).
    public function getByProdukId(int $idProduk): array
    {
        $stmt = $this->conn->prepare(
            "SELECT s.*, p.nama_produk, p.kode_produk, p.stok_minimum, p.foto
             FROM stok s
             JOIN produk p ON p.id_produk = s.id_produk
             WHERE s.id_produk = :id
             ORDER BY s.ukuran ASC"
        );
        $stmt->execute(['id' => $idProduk]);
        return $stmt->fetchAll();
    }

    //Mendapatkan jumlah stok spesifik untuk produk & ukuran tertentu.
    public function getJumlahStok(int $idProduk, string $ukuran): int
    {
        $stmt = $this->conn->prepare(
            "SELECT jumlah_stok FROM stok WHERE id_produk = :id AND ukuran = :ukuran LIMIT 1"
        );
        $stmt->execute(['id' => $idProduk, 'ukuran' => $ukuran]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (int)$val : 0;
    }

    //Hapus baris stok untuk ukuran tertentu (tanpa menghapus produknya).
    public function hapusUkuran(int $idProduk, string $ukuran): bool
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM stok WHERE id_produk = :id AND ukuran = :ukuran"
        );
        return $stmt->execute(['id' => $idProduk, 'ukuran' => $ukuran]);
    }

    //Cek apakah ukuran tertentu sudah ada untuk produk ini.
    public function sizeExists(int $idProduk, string $ukuran): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM stok WHERE id_produk = :id AND ukuran = :ukuran"
        );
        $stmt->execute(['id' => $idProduk, 'ukuran' => $ukuran]);
        return (int)$stmt->fetchColumn() > 0;
    }

    //Tambah baris stok baru untuk ukuran yang belum ada.
    public function tambahUkuran(int $idProduk, string $ukuran, int $jumlahStok = 0): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO stok (id_produk, ukuran, jumlah_stok, tanggal_update)
             VALUES (:id, :ukuran, :stok, NOW())"
        );
        try {
            return $stmt->execute([
                'id'     => $idProduk,
                'ukuran' => $ukuran,
                'stok'   => $jumlahStok,
            ]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    //Update jumlah stok (tambah/kurangi) untuk produk & ukuran tertentu.
    public function updateStok(int $idProduk, string $ukuran, int $selisih, string $lokasi = ''): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE stok
             SET jumlah_stok   = jumlah_stok + :selisih,
                 lokasi_gudang = COALESCE(NULLIF(:lokasi, ''), lokasi_gudang),
                 tanggal_update = NOW()
             WHERE id_produk = :id_produk AND ukuran = :ukuran"
        );
        return $stmt->execute([
            'selisih'    => $selisih,
            'lokasi'     => $lokasi,
            'id_produk'  => $idProduk,
            'ukuran'     => $ukuran,
        ]);
    }

    //Ambil daftar produk yang stoknya <= stok_minimum.
    public function getStokMenipis(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT p.id_produk, p.kode_produk, p.nama_produk, p.kategori, s.ukuran, p.foto,
                    s.jumlah_stok, p.stok_minimum
             FROM produk p
             JOIN stok s ON s.id_produk = p.id_produk
             WHERE s.jumlah_stok <= p.stok_minimum AND p.is_active = 1
             ORDER BY s.jumlah_stok ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
