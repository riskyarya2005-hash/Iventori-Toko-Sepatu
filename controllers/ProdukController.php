<?php
//Dapat diakses oleh Owner.
//Kelola CRUD Data Produk.

require_once __DIR__ . '/../model/Produk.php';
require_once __DIR__ . '/../model/Stok.php';

$produkModel = new Produk();
$stokModel   = new Stok();
$action      = $_GET['action'] ?? 'index';
$flashError  = getFlash('flash_error');
$flashSuccess= getFlash('flash_success');

// ===== Tambah Produk =====
if ($action === 'tambah') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fotoPath = null;
        if (!empty($_FILES['foto']['name'])) {
            $targetDir = __DIR__ . '/../assets/images/uploads/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', basename($_FILES['foto']['name']));
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            $allowTypes = ['jpg','png','jpeg','gif','webp'];
            if (in_array(strtolower($fileType), $allowTypes)) {
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFilePath)) {
                    $fotoPath = 'assets/images/uploads/' . $fileName;
                }
            }
        }
        $data = [
            'kode_produk'   => trim($_POST['kode_produk'] ?? ''),
            'nama_produk'   => trim($_POST['nama_produk'] ?? ''),
            'kategori'      => trim($_POST['kategori'] ?? ''),
            'deskripsi'     => trim($_POST['deskripsi'] ?? ''),
            'foto'          => $fotoPath,
            'ukuran'        => trim($_POST['ukuran'] ?? ''),
            'harga_beli'    => (int)($_POST['harga_beli'] ?? 0),
            'harga_jual'    => (int)($_POST['harga_jual'] ?? 0),
            'stok_minimum'  => (int)($_POST['stok_minimum'] ?? 5),
            'tanggal_masuk' => $_POST['tanggal_masuk'] ?? date('Y-m-d'),
        ];
        if (empty($data['kode_produk']) || empty($data['nama_produk']) || $data['harga_jual'] <= 0) {
            $_SESSION['flash_error'] = 'Kode produk, nama produk, dan harga jual wajib diisi.';
            header('Location: index.php?page=produk&action=tambah');
            exit;
        }
        if ($produkModel->tambah($data)) {
            $stokAwal = $_POST['stok_size'] ?? [];
            $db       = Database::getConnection();
            $lastId   = (int)$db->lastInsertId();

            // Hapus SEMUA baris stok yang dibuat otomatis oleh trigger
            // (trigger lama hardcode 38-41; kita ganti dengan ukuran dari form)
            $db->prepare("DELETE FROM stok WHERE id_produk = :id")
               ->execute(['id' => $lastId]);

            // Insert ulang hanya ukuran yang ada di form, dengan nilai stok yang diisi
            foreach ($stokAwal as $sz => $val) {
                $sz  = trim((string)$sz);
                $val = max(0, (int)$val);
                if ($sz === '') continue;
                $ins = $db->prepare(
                    "INSERT IGNORE INTO stok (id_produk, ukuran, jumlah_stok)
                     VALUES (:id, :ukuran, :stok)"
                );
                $ins->execute(['id' => $lastId, 'ukuran' => $sz, 'stok' => $val]);
            }

            // Sync field ukuran di tabel produk agar mencerminkan ukuran yg benar
            $ukuranList = array_keys(array_filter(
                $stokAwal,
                fn($k) => trim((string)$k) !== '',
                ARRAY_FILTER_USE_KEY
            ));
            sort($ukuranList, SORT_NUMERIC);
            $db->prepare("UPDATE produk SET ukuran = :ukuran WHERE id_produk = :id")
               ->execute(['ukuran' => implode(', ', $ukuranList), 'id' => $lastId]);

            $_SESSION['flash_success'] = 'Produk berhasil ditambahkan!';
            header('Location: index.php?page=produk');
        } else {
            $_SESSION['flash_error'] = 'Gagal menambahkan produk. Kode produk mungkin sudah ada.';
            header('Location: index.php?page=produk&action=tambah');
        }
        exit;

    }
    $showTambahModal = true;
    $products = $produkModel->getAllWithStok();
    $pageTitle = 'Data Produk';
    require __DIR__ . '/../views/produk/index.php';

// ===== Edit Produk =====
} elseif ($action === 'edit') {
    $idProduk = (int)($_GET['id'] ?? 0);
    $produk   = $produkModel->getById($idProduk);
    if (!$produk) {
        $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
        header('Location: index.php?page=produk');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fotoPath = $produk['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $targetDir = __DIR__ . '/../assets/images/uploads/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', basename($_FILES['foto']['name']));
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            $allowTypes = ['jpg','png','jpeg','gif','webp'];
            if (in_array(strtolower($fileType), $allowTypes)) {
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFilePath)) {
                    if ($produk['foto'] && file_exists(__DIR__ . '/../' . $produk['foto'])) {
                        unlink(__DIR__ . '/../' . $produk['foto']);
                    }
                    $fotoPath = 'assets/images/uploads/' . $fileName;
                }
            }
        }
        $data = [
            'nama_produk'   => trim($_POST['nama_produk'] ?? ''),
            'kategori'      => trim($_POST['kategori'] ?? ''),
            'deskripsi'     => trim($_POST['deskripsi'] ?? ''),
            'foto'          => $fotoPath,
            'ukuran'        => trim($_POST['ukuran'] ?? ''),
            'harga_beli'    => (int)($_POST['harga_beli'] ?? 0),
            'harga_jual'    => (int)($_POST['harga_jual'] ?? 0),
            'stok_minimum'  => (int)($_POST['stok_minimum'] ?? 5),
            'tanggal_masuk' => $_POST['tanggal_masuk'] ?? date('Y-m-d'),
        ];
        if ($produkModel->update($idProduk, $data)) {
            $_SESSION['flash_success'] = 'Produk berhasil diperbarui!';
            header('Location: index.php?page=produk&action=edit&id=' . $idProduk);
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui produk.';
            header('Location: index.php?page=produk&action=edit&id=' . $idProduk);
        }
        exit;
    }
    // Load all size rows for this product
    $produkSizes = $stokModel->getByProdukId($idProduk); // array of rows: ukuran, jumlah_stok
    $pageTitle = 'Edit Produk';
    require __DIR__ . '/../views/produk/form.php';

// ===== Tambah Ukuran (dari halaman Edit) =====
} elseif ($action === 'tambah_ukuran') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduk  = (int)($_POST['id_produk'] ?? 0);
        $ukuranBaru = trim($_POST['ukuran_baru'] ?? '');
        $stokBaru   = (int)($_POST['stok_baru'] ?? 0);
        if ($idProduk && $ukuranBaru !== '') {
            if ($stokModel->sizeExists($idProduk, $ukuranBaru)) {
                $_SESSION['flash_error'] = "Ukuran {$ukuranBaru} sudah ada untuk produk ini.";
            } else {
                // Insert new size row
                if ($stokModel->tambahUkuran($idProduk, $ukuranBaru, $stokBaru)) {
                    // Sync the ukuran text field on produk table
                    $p = $produkModel->getById($idProduk);
                    if ($p) {
                        $existing = array_filter(array_map('trim', explode(',', $p['ukuran'])));
                        $existing[] = $ukuranBaru;
                        $existing = array_unique($existing);
                        // Sort numerically if all numeric
                        usort($existing, fn($a,$b) => (int)$a - (int)$b);
                        $db = Database::getConnection();
                        $stmt = $db->prepare("UPDATE produk SET ukuran = :ukuran WHERE id_produk = :id");
                        $stmt->execute(['ukuran' => implode(', ', $existing), 'id' => $idProduk]);
                    }
                    $_SESSION['flash_success'] = "Ukuran {$ukuranBaru} berhasil ditambahkan!";
                } else {
                    $_SESSION['flash_error'] = 'Gagal menambahkan ukuran.';
                }
            }
        } else {
            $_SESSION['flash_error'] = 'Data tidak valid.';
        }
    }
    $idProduk = (int)($_POST['id_produk'] ?? 0);
    header('Location: index.php?page=produk&action=edit&id=' . $idProduk);
    exit;

// ===== Hapus Ukuran (per-size delete) =====
} elseif ($action === 'hapus_ukuran') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduk  = (int)($_POST['id_produk'] ?? 0);
        $ukuran    = trim($_POST['ukuran'] ?? '');
        $returnEdit = (int)($_POST['return_edit'] ?? 0); // 1 = came from edit page
        if ($idProduk && $ukuran) {
            if ($stokModel->hapusUkuran($idProduk, $ukuran)) {
                // Also sync the ukuran text column on produk table
                $p = $produkModel->getById($idProduk);
                if ($p) {
                    $existing = array_filter(array_map('trim', explode(',', $p['ukuran'])));
                    $existing = array_values(array_filter($existing, fn($u) => trim($u) !== trim($ukuran)));
                    $db = Database::getConnection();
                    $stmt = $db->prepare("UPDATE produk SET ukuran = :ukuran WHERE id_produk = :id");
                    $stmt->execute(['ukuran' => implode(', ', $existing), 'id' => $idProduk]);
                }
                $_SESSION['flash_success'] = "Ukuran {$ukuran} berhasil dihapus dari produk.";
            } else {
                $_SESSION['flash_error'] = 'Gagal menghapus ukuran.';
            }
        } else {
            $_SESSION['flash_error'] = 'Data tidak valid.';
        }
    }
    if (!empty($returnEdit) && $idProduk) {
        header('Location: index.php?page=produk&action=edit&id=' . $idProduk);
    } else {
        header('Location: index.php?page=produk');
    }
    exit;

// ===== Hapus Produk =====
} elseif ($action === 'hapus') {
    $idProduk = (int)($_GET['id'] ?? 0);
    $produk   = $produkModel->getById($idProduk);
    if (!$produk) {
        $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
        header('Location: index.php?page=produk');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($produkModel->hapus($idProduk)) {
            $_SESSION['flash_success'] = 'Produk berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus produk.';
        }
        header('Location: index.php?page=produk');
        exit;
    }
    $pageTitle = 'Konfirmasi Hapus Produk';
    require __DIR__ . '/../views/produk/hapus_konfirmasi.php';

// ===== Daftar Produk (index) =====
} else {
    $products  = $produkModel->getAllWithStok();
    $pageTitle = 'Data Produk';
    require __DIR__ . '/../views/produk/index.php';
}
