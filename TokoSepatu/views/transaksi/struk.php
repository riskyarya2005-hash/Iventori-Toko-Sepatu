<?php
//views/transaksi/struk.php — Struk setelah pembayaran selesai
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Struk Pembayaran</h1>
        <p class="page-subtitle">Transaksi berhasil diselesaikan.</p>
    </div>
    <div style="display:flex;gap:10px">
        <button onclick="window.print()" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Cetak
        </button>
        <a href="index.php?page=transaksi&action=baru" class="btn btn-primary" id="btn-transaksi-baru">+ Transaksi Baru</a>
    </div>
</div>

<div class="struk-success" id="struk-success">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="52" height="52" style="color:var(--success);margin:0 auto;display:block">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
    </svg>
    <h2>Pembayaran Berhasil!</h2>
</div>

<div class="struk-card" id="struk-print">
    <div class="struk-header">
        <div class="struk-brand">REHAN SNEAKER<span>.</span></div>
        <p class="struk-store">Toko Sepatu Rehan</p>
        <p class="struk-address">Jl Melati</p>
    </div>
    <div class="struk-divider"></div>
    <div class="struk-meta">
        <div class="struk-meta-row"><span>No. Transaksi</span><span><?= htmlspecialchars($transaksi['kode_transaksi']) ?></span></div>
        <div class="struk-meta-row"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($transaksi['tanggal_transaksi'])) ?></span></div>
        <div class="struk-meta-row"><span>Kasir</span><span><?= htmlspecialchars($transaksi['nama_kasir'] ?? $_SESSION['nama_lengkap']) ?></span></div>
    </div>
    <div class="struk-divider"></div>
    <div class="struk-items">
        <?php foreach ($items as $item): ?>
        <div>
            <div class="struk-item-name"><?= htmlspecialchars($item['nama_produk']) ?> (Size <?= htmlspecialchars($item['ukuran']) ?>)</div>
            <div class="struk-item-detail">
                <span><?= $item['jumlah'] ?> × <?= formatRupiah((int)$item['harga_satuan']) ?></span>
                <span class="text-bold"><?= formatRupiah((int)$item['subtotal']) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="struk-divider"></div>
    <div class="struk-totals">
        <div class="struk-total-row"><span>Total</span><span><?= formatRupiah((int)$transaksi['total_pembayaran']) ?></span></div>
        <div class="struk-total-row"><span>Dibayar (<?= ucfirst($transaksi['metode_pembayaran']) ?>)</span><span><?= formatRupiah((int)$transaksi['jumlah_bayar']) ?></span></div>
        <div class="struk-total-row struk-kembalian"><span>Kembalian</span><span><?= formatRupiah((int)$transaksi['kembalian']) ?></span></div>
    </div>
    <div class="struk-divider"></div>
    <div class="struk-footer">
        <p>Terima kasih telah berbelanja! 🙏</p>
        <p style="font-size:0.72rem;margin-top:4px">Barang yang sudah dibeli tidak dapat dikembalikan.</p>
    </div>
</div>

<style>
@media print {
    .sidebar, .dashboard-wrapper .mobile-topbar, .page-header, .struk-success { display: none !important; }
    .dashboard-wrapper { margin-left: 0 !important; }
    .dashboard-main { padding: 0 !important; }
    body { background: white !important; }
    .struk-card { box-shadow: none !important; border: none !important; margin: 0 !important; }
}
</style>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
