<?php
//Dapat diakses oleh sistem.
//Koneksi & konfigurasi database MySQL.
class Database
{
    private $host    = 'localhost';
    private $dbname  = 'toko_sepatu_rehan';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    private $port = '3306';
 
    private static ?PDO $instance = null;
 
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $db = new self();
 
            $dsn = "mysql:host={$db->host};port={$db->port};dbname={$db->dbname};charset={$db->charset}";
 
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, 
            ];
 
            try {
                self::$instance = new PDO($dsn, $db->username, $db->password, $options);
                
                $check = self::$instance->query("SHOW COLUMNS FROM transaksi LIKE 'diskon'");
                if (!$check->fetch()) {
                    self::$instance->exec("ALTER TABLE transaksi ADD COLUMN diskon INT UNSIGNED NOT NULL DEFAULT 0 AFTER total_pembayaran");
                    self::$instance->exec("ALTER TABLE transaksi ADD COLUMN pajak INT UNSIGNED NOT NULL DEFAULT 0 AFTER diskon");
                }
                
                $checkProduk = self::$instance->query("SHOW COLUMNS FROM produk LIKE 'foto'");
                if (!$checkProduk->fetch()) {
                    self::$instance->exec("ALTER TABLE produk ADD COLUMN foto VARCHAR(255) NULL AFTER deskripsi");
                }

                $checkStokUkuran = self::$instance->query("SHOW COLUMNS FROM stok LIKE 'ukuran'");
                if (!$checkStokUkuran->fetch()) {

                    $existingProducts = self::$instance->query("SELECT id_produk FROM produk")->fetchAll(PDO::FETCH_COLUMN);

                    // Drop table stok lama
                    self::$instance->exec("DROP TABLE IF EXISTS stok");

                    // Buat tabel stok baru
                    self::$instance->exec("
                        CREATE TABLE stok (
                            id_stok             INT AUTO_INCREMENT PRIMARY KEY,
                            id_produk           INT NOT NULL,
                            ukuran              VARCHAR(10) NOT NULL,
                            jumlah_stok         INT NOT NULL DEFAULT 0,
                            lokasi_gudang       VARCHAR(100) NULL DEFAULT 'Gudang Utama',
                            tanggal_update      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                            UNIQUE KEY uq_produk_ukuran (id_produk, ukuran),
                            CONSTRAINT fk_stok_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON UPDATE CASCADE ON DELETE CASCADE
                        ) ENGINE=InnoDB
                    ");

                    // Pulihkan stok untuk ukuran 38, 39, 40, 41 untuk semua produk yang ada
                    $stmtInsertStok = self::$instance->prepare("
                        INSERT INTO stok (id_produk, ukuran, jumlah_stok) 
                        VALUES (:id_produk, :ukuran, 0)
                    ");
                    foreach ($existingProducts as $idProd) {
                        foreach (['38', '39', '40', '41'] as $sz) {
                            $stmtInsertStok->execute(['id_produk' => $idProd, 'ukuran' => $sz]);
                        }
                    }

                    self::$instance->exec("DROP TRIGGER IF EXISTS trg_produk_after_insert");
                    self::$instance->exec("DROP TRIGGER IF EXISTS trg_detail_after_insert");

                    self::$instance->exec("
                        CREATE TRIGGER trg_produk_after_insert
                        AFTER INSERT ON produk
                        FOR EACH ROW
                        BEGIN
                            INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '38', 0);
                            INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '39', 0);
                            INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '40', 0);
                            INSERT INTO stok (id_produk, ukuran, jumlah_stok) VALUES (NEW.id_produk, '41', 0);
                        END
                    ");
                }

                $checkDetailUkuran = self::$instance->query("SHOW COLUMNS FROM detail_transaksi LIKE 'ukuran'");
                if (!$checkDetailUkuran->fetch()) {
                    self::$instance->exec("ALTER TABLE detail_transaksi ADD COLUMN ukuran VARCHAR(10) NOT NULL DEFAULT '39' AFTER id_produk");

                    self::$instance->exec("DROP TRIGGER IF EXISTS trg_detail_after_insert");
                    self::$instance->exec("
                        CREATE TRIGGER trg_detail_after_insert
                        AFTER INSERT ON detail_transaksi
                        FOR EACH ROW
                        BEGIN
                            UPDATE stok
                            SET jumlah_stok = jumlah_stok - NEW.jumlah
                            WHERE id_produk = NEW.id_produk AND ukuran = NEW.ukuran;
                        END
                    ");
                }
            } catch (PDOException $e) {
                die('Koneksi database gagal. Silakan hubungi administrator.');

            }
        }
 
        return self::$instance;
    }
}
 