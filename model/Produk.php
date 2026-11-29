<?php
//Dapat diakses oleh sistem.
//Model data produk.

require_once __DIR__ . '/../config/database.php';

class Produk
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    //Mengambil semua produk aktif beserta informasi stoknya.
    //Bisa difilter berdasarkan kategori jika diinginkan.
    public function getAllActive(?string $category = null): array
    {
        $sql = "SELECT p.id_produk, p.kode_produk, p.nama_produk, p.kategori, p.deskripsi, p.foto, s.ukuran AS stok_ukuran, p.harga_jual, IFNULL(s.jumlah_stok, 0) AS jumlah_stok
                FROM produk p
                LEFT JOIN stok s ON p.id_produk = s.id_produk
                WHERE p.is_active = 1";
        
        $params = [];
        if ($category !== null && $category !== '' && strtolower($category) !== 'semua') {
            $sql .= " AND p.kategori = :category";
            $params['category'] = $category;
        }

        $sql .= " ORDER BY p.id_produk DESC, s.ukuran ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    //Mengambil semua produk aktif beserta stok (untuk dashboard/admin).
    public function getAllWithStok(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, s.ukuran AS stok_ukuran, IFNULL(s.jumlah_stok, 0) AS jumlah_stok
             FROM produk p
             LEFT JOIN stok s ON p.id_produk = s.id_produk
             WHERE p.is_active = 1
             ORDER BY p.nama_produk ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //Ambil 1 produk berdasarkan ID.
    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT p.*, IFNULL(s.jumlah_stok, 0) AS jumlah_stok
             FROM produk p
             LEFT JOIN stok s ON p.id_produk = s.id_produk
             WHERE p.id_produk = :id AND p.is_active = 1
             LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    //Mengambil semua kategori unik yang aktif untuk menu filter.
    public function getCategories(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT DISTINCT kategori 
             FROM produk 
             WHERE is_active = 1 AND kategori IS NOT NULL AND kategori != ''"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    //Tambah produk baru (trigger akan otomatis buat baris stok).
    public function tambah(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO produk (kode_produk, nama_produk, kategori, deskripsi, foto, ukuran,
                                  harga_beli, harga_jual, stok_minimum, tanggal_masuk)
             VALUES (:kode, :nama, :kategori, :deskripsi, :foto, :ukuran, :beli, :jual, :min, :masuk)"
        );
        try {
            return $stmt->execute([
                'kode'      => $data['kode_produk'],
                'nama'      => $data['nama_produk'],
                'kategori'  => $data['kategori'],
                'deskripsi' => $data['deskripsi'],
                'foto'      => $data['foto'] ?? null,
                'ukuran'    => $data['ukuran'],
                'beli'      => $data['harga_beli'],
                'jual'      => $data['harga_jual'],
                'min'       => $data['stok_minimum'],
                'masuk'     => $data['tanggal_masuk'],
            ]);
        } catch (\PDOException $e) {
            return false; // kode_produk duplikat
        }
    }

    //Update data produk (selain kode_produk yang tidak boleh diubah).
    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE produk
             SET nama_produk   = :nama,
                 kategori      = :kategori,
                 deskripsi     = :deskripsi,
                 foto          = :foto,
                 ukuran        = :ukuran,
                 harga_beli    = :beli,
                 harga_jual    = :jual,
                 stok_minimum  = :min,
                 tanggal_masuk = :masuk
             WHERE id_produk = :id AND is_active = 1"
        );
        return $stmt->execute([
            'nama'     => $data['nama_produk'],
            'kategori' => $data['kategori'],
            'deskripsi'=> $data['deskripsi'],
            'foto'     => $data['foto'] ?? null,
            'ukuran'   => $data['ukuran'],
            'beli'     => $data['harga_beli'],
            'jual'     => $data['harga_jual'],
            'min'      => $data['stok_minimum'],
            'masuk'    => $data['tanggal_masuk'],
            'id'       => $id,
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE produk SET is_active = 0 WHERE id_produk = :id"
        );
        return $stmt->execute(['id' => $id]);
    }
}
