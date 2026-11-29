<?php
//views/produk/hapus_konfirmasi.php — Konfirmasi hapus produk
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Konfirmasi Hapus</h1>
        <p class="page-subtitle">Kelola status keaktifan produk dalam katalog.</p>
    </div>
    <a href="index.php?page=produk" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card" style="max-width: 500px; margin: 40px auto; padding: 40px 32px 32px; text-align: center; border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);">
    <!-- Warning Icon -->
    <div class="confirm-warn-circle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="28" height="28">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            <line x1="12" y1="9" x2="12" y2="13"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
    </div>

    <!-- Title and Description -->
    <h2 class="confirm-card-title">Hapus produk ini?</h2>
    <p class="confirm-card-desc">Data historis tetap aman, namun produk tidak akan muncul di katalog dan transaksi baru.</p>

    <!-- Product Summary List -->
    <div class="confirm-summary-list">
        <div class="confirm-summary-item">
            <span class="confirm-summary-label">Kode SKU</span>
            <span class="confirm-summary-val" style="color: #9ca3af; font-weight: 500;"><?= htmlspecialchars($produk['kode_produk']) ?></span>
        </div>
        <div class="confirm-summary-item">
            <span class="confirm-summary-label">Nama Produk</span>
            <span class="confirm-summary-val" style="color: #000000; font-weight: 700;"><?= htmlspecialchars($produk['nama_produk']) ?></span>
        </div>
        <div class="confirm-summary-item">
            <span class="confirm-summary-label">Kategori</span>
            <span class="confirm-summary-val"><?= htmlspecialchars($produk['kategori'] ?? 'Lainnya') ?></span>
        </div>
        <div class="confirm-summary-item">
            <span class="confirm-summary-label">Harga Jual</span>
            <span class="confirm-summary-val" style="color: #000000; font-weight: 700;"><?= formatRupiah((int)$produk['harga_jual']) ?></span>
        </div>
        <div class="confirm-summary-item" style="border-bottom: none;">
            <span class="confirm-summary-label">Total Stok</span>
            <span class="confirm-summary-val"><?= (int)$produk['jumlah_stok'] ?> pcs</span>
        </div>
    </div>

    <!-- Actions Form -->
    <form method="POST" action="index.php?page=produk&action=hapus&id=<?= $produk['id_produk'] ?>">
        <div class="modal-footer" style="border: none; padding-top: 12px; margin-top: 12px; justify-content: center; gap: 12px;">
            <a href="index.php?page=produk" class="modal-btn modal-btn-secondary" style="padding: 11px 28px;">Batal</a>
            <button type="submit" class="modal-btn modal-btn-danger" id="confirm-hapus" style="padding: 11px 28px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </svg>
                Ya, Hapus
            </button>
        </div>
    </form>
</div>

<style>
    .confirm-warn-circle {
        width: 60px;
        height: 60px;
        background-color: rgba(239, 68, 68, 0.08);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        margin-bottom: 20px;
    }
    .confirm-card-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #000000;
        margin-bottom: 8px;
        letter-spacing: -0.3px;
    }
    .confirm-card-desc {
        font-size: 0.82rem;
        color: #9ca3af;
        line-height: 1.5;
        margin-bottom: 28px;
        padding: 0 12px;
    }
    .confirm-summary-list {
        background-color: #fafafa;
        border: 1px solid #f3f4f6;
        border-radius: 8px;
        padding: 8px 20px;
        margin-bottom: 28px;
        text-align: left;
    }
    .confirm-summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1.5px dashed #f3f4f6;
        font-size: 0.84rem;
    }
    .confirm-summary-label {
        font-size: 0.68rem;
        font-weight: 700;
        color: #9ca3af;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }
    .confirm-summary-val {
        color: #374151;
        font-weight: 600;
    }
    
    /* Premium red button styling */
    .modal-btn-danger {
        background: #ef4444;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15);
    }
    .modal-btn-danger:hover {
        background: #dc2626;
        box-shadow: 0 6px 16px rgba(239, 68, 68, 0.25);
        transform: translateY(-1px);
    }
    .modal-btn-danger:active {
        transform: translateY(0);
    }
</style>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
