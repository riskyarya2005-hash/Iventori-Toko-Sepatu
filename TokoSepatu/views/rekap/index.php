<?php
/**
 * views/rekap/index.php — Rekap penjualan premium redesign
 */
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';

$totalPendapatan = array_sum(array_column($rekapData, 'total_pendapatan'));
$totalTrx        = array_sum(array_column($rekapData, 'jumlah_transaksi'));
$rataHarian      = count($rekapData) > 0 ? intdiv((int)$totalPendapatan, count($rekapData)) : 0;
$maxPendapatan   = count($rekapData) > 0 ? max(array_column($rekapData, 'total_pendapatan')) : 1;
?>

<!-- ── Page Header ── -->
<div class="page-header">
    <div>
        <h1 class="page-title">Rekap Penjualan</h1>
        <p class="page-subtitle">Laporan pendapatan dan transaksi berdasarkan periode yang dipilih.</p>
    </div>
</div>

<!-- ── Filter Bar ── -->
<div class="rk-filter-bar">
    <form method="GET" action="index.php" id="form-filter-rekap">
        <input type="hidden" name="page" value="rekap">
        <div class="rk-filter-fields">
            <div class="rk-filter-group">
                <label class="rk-filter-label" for="dari">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" class="rk-filter-input" value="<?= htmlspecialchars($dari) ?>">
            </div>
            <div class="rk-filter-divider">—</div>
            <div class="rk-filter-group">
                <label class="rk-filter-label" for="sampai">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" class="rk-filter-input" value="<?= htmlspecialchars($sampai) ?>">
            </div>
        </div>
        <div class="rk-filter-actions">
            <button type="submit" class="btn btn-primary" id="btn-filter">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                Tampilkan
            </button>
            <a href="index.php?page=rekap" class="rk-reset-btn">Reset</a>
        </div>
    </form>
</div>

<!-- ── Stat Cards (gaya Owner) ── -->
<div class="ow-stat-row" style="grid-template-columns: repeat(4,1fr); margin-bottom: 28px;">

    <div class="ow-stat-card ow-sc-emerald">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2z" opacity=".25" fill="currentColor" stroke="none"/>
                <line x1="12" y1="6" x2="12" y2="18"/>
                <path d="M15.5 9a3 3 0 0 0-3-2.5h-1A2.5 2.5 0 0 0 9 9c0 1.5 1 2.5 3 3s3 1.5 3 3a2.5 2.5 0 0 1-2.5 2.5h-1A3 3 0 0 1 8.5 15"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Total Pendapatan</span>
            <span class="ow-sc-value"><?= formatRupiah((int)$totalPendapatan) ?></span>
        </div>
    </div>

    <div class="ow-stat-card ow-sc-sky">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="6" width="20" height="13" rx="2.5" opacity=".2" fill="currentColor" stroke="none"/>
                <rect x="2" y="6" width="20" height="13" rx="2.5"/>
                <path d="M2 10h20"/><path d="M6 14h.01M10 14h4"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Total Transaksi</span>
            <span class="ow-sc-value"><?= $totalTrx ?></span>
        </div>
    </div>

    <div class="ow-stat-card ow-sc-violet">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 3 3 21 21 21" opacity=".2" fill="none"/>
                <polyline points="3 3 3 21 21 21"/>
                <polyline points="7 16 11 12 14 15 19 9"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Rata-Rata/Hari</span>
            <span class="ow-sc-value"><?= formatRupiah($rataHarian) ?></span>
        </div>
    </div>

    <div class="ow-stat-card ow-sc-amber">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2.5" opacity=".2" fill="currentColor" stroke="none"/>
                <rect x="3" y="4" width="18" height="18" rx="2.5"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Jumlah Hari</span>
            <span class="ow-sc-value"><?= count($rekapData) ?></span>
        </div>
    </div>

</div>

<!-- ── Two-Column Layout ── -->
<div class="rekap-grid">

    <!-- Left: Daily Summary -->
    <div class="rk-panel">
        <div class="rk-panel-header">
            <div>
                <h2 class="rk-panel-title">Ringkasan Harian</h2>
                <p class="rk-panel-sub"><?= htmlspecialchars($dari) ?> — <?= htmlspecialchars($sampai) ?></p>
            </div>
        </div>

        <?php if (empty($rekapData)): ?>
            <div class="rk-empty">Belum ada transaksi selesai dalam rentang tanggal ini.</div>
        <?php else: ?>
        <div class="rk-day-list">
            <?php foreach ($rekapData as $row):
                $pct = $maxPendapatan > 0 ? round((int)$row['total_pendapatan'] / $maxPendapatan * 100) : 0;
            ?>
            <div class="rk-day-row">
                <div class="rk-day-left">
                    <span class="rk-day-date"><?= date('d M Y', strtotime($row['tanggal'])) ?></span>
                    <div class="rk-day-bar-wrap">
                        <div class="rk-day-bar" style="width:<?= $pct ?>%"></div>
                    </div>
                </div>
                <div class="rk-day-right">
                    <span class="rk-day-trx"><?= $row['jumlah_transaksi'] ?> trx</span>
                    <span class="rk-day-amount"><?= formatRupiah((int)$row['total_pendapatan']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Total Row -->
            <div class="rk-day-total">
                <div class="rk-day-left">
                    <span class="rk-day-date" style="font-weight:800;color:#000;">Total</span>
                </div>
                <div class="rk-day-right">
                    <span class="rk-total-trx-badge"><?= $totalTrx ?> trx</span>
                    <span class="rk-day-amount" style="font-size:1rem;color:#111;"><?= formatRupiah((int)$totalPendapatan) ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right: Transaction Detail -->
    <div class="rk-panel">
        <div class="rk-panel-header">
            <div>
                <h2 class="rk-panel-title">Detail Transaksi</h2>
                <p class="rk-panel-sub"><?= count($transaksiList) ?> transaksi dalam periode ini</p>
            </div>
        </div>

        <div class="rk-trx-list">
            <?php if (empty($transaksiList)): ?>
                <div class="rk-empty">Belum ada transaksi.</div>
            <?php else: ?>
                <?php foreach ($transaksiList as $t): ?>
                <div class="rk-trx-row">
                    <div class="rk-trx-header">
                        <div class="rk-trx-left">
                            <span class="rk-trx-code"><?= htmlspecialchars($t['kode_transaksi']) ?></span>
                            <span class="rk-trx-meta"><?= date('d M Y · H:i', strtotime($t['tanggal_transaksi'])) ?> · <?= htmlspecialchars($t['nama_kasir']) ?></span>
                        </div>
                        <div class="rk-trx-right">
                            <span class="rk-trx-amount"><?= formatRupiah((int)$t['total_pembayaran']) ?></span>
                            <span class="rk-status rk-status-<?= $t['status_transaksi'] ?>"><?= ucfirst($t['status_transaksi']) ?></span>
                        </div>
                    </div>
                    <?php if (!empty($t['items'])): ?>
                    <div class="rk-trx-items">
                        <?php foreach ($t['items'] as $item): ?>
                        <div class="rk-item-chip" title="<?= htmlspecialchars($item['nama_produk']) ?> (Size <?= htmlspecialchars($item['ukuran']) ?>) × <?= $item['jumlah'] ?>">
                            <?= getShoeImageHtml($item['kategori'] ?? '', $item['nama_produk'], $item['foto'] ?? null) ?>
                            <?php if ((int)$item['jumlah'] > 1): ?>
                                <span class="rk-item-qty"><?= $item['jumlah'] ?></span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<style>
/* ── Stat Cards (identik dengan owner) ── */
.ow-stat-row { display: grid; gap: 14px; }
.ow-stat-card {
    background: #fff; border: 1px solid #f1f1f1; border-radius: 14px;
    padding: 18px 16px 16px; display: flex; align-items: center; gap: 14px;
    border-left-width: 3.5px; border-left-style: solid;
    transition: box-shadow .18s, transform .18s;
    box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.ow-stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.08); transform: translateY(-2px); }
.ow-sc-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.ow-sc-icon svg { width:20px; height:20px; display:block; }
.ow-sc-body { display:flex; flex-direction:column; gap:3px; min-width:0; }
.ow-sc-label { font-size:.64rem; font-weight:700; text-transform:uppercase; letter-spacing:.6px; color:#9ca3af; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.ow-sc-value { font-size:1.1rem; font-weight:800; letter-spacing:-.5px; color:#111; white-space:nowrap; line-height:1.2; }
.ow-sc-emerald { border-left-color:#10b981; } .ow-sc-emerald .ow-sc-icon { background:#ecfdf5; color:#059669; }
.ow-sc-sky     { border-left-color:#0ea5e9; } .ow-sc-sky     .ow-sc-icon { background:#e0f2fe; color:#0284c7; }
.ow-sc-violet  { border-left-color:#7c3aed; } .ow-sc-violet  .ow-sc-icon { background:#ede9fe; color:#6d28d9; }
.ow-sc-amber   { border-left-color:#f59e0b; } .ow-sc-amber   .ow-sc-icon { background:#fef3c7; color:#d97706; }

/* ── Filter Bar ── */
.rk-filter-bar {
    background: #fff; border: 1px solid #ebebeb; border-radius: 12px;
    padding: 18px 24px; margin-bottom: 24px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
}
.rk-filter-bar form { display: flex; align-items: center; gap: 16px; width: 100%; flex-wrap: wrap; }
.rk-filter-fields { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.rk-filter-group { display: flex; flex-direction: column; gap: 5px; }
.rk-filter-label { font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: #9ca3af; }
.rk-filter-input {
    font-family: inherit; font-size: .84rem; color: #374151;
    background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 8px;
    padding: 8px 12px; outline: none; transition: border-color .2s, background .2s;
}
.rk-filter-input:focus { border-color: var(--accent, #3b475c); background: #fff; }
.rk-filter-divider { color: #d1d5db; font-size: .9rem; margin-top: 16px; }
.rk-filter-actions { display: flex; align-items: center; gap: 10px; margin-left: auto; }
.rk-reset-btn {
    font-family: inherit; font-size: .82rem; font-weight: 500; color: #9ca3af;
    padding: 8px 16px; border-radius: 8px; border: 1.5px solid #e5e7eb;
    background: #fff; text-decoration: none; transition: all .18s;
}
.rk-reset-btn:hover { border-color: #d1d5db; color: #374151; }

/* ── Two-col grid ── */
.rekap-grid { display: grid; grid-template-columns: 1fr 1.15fr; gap: 20px; margin-bottom: 32px; }

/* ── Panel ── */
.rk-panel { background: #fff; border: 1px solid #ebebeb; border-radius: 14px; overflow: hidden; }
.rk-panel-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 20px 24px 16px; border-bottom: 1px solid #f3f4f6;
}
.rk-panel-title { font-size: .82rem; font-weight: 800; text-transform: uppercase; letter-spacing: .6px; color: #111; }
.rk-panel-sub   { font-size: .72rem; color: #9ca3af; margin-top: 3px; }
.rk-empty { padding: 40px 24px; text-align: center; color: #9ca3af; font-size: .84rem; }

/* ── Daily Bar Rows ── */
.rk-day-list { padding: 8px 0 4px; }
.rk-day-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 24px; gap: 16px;
    transition: background .12s;
}
.rk-day-row:hover { background: #fafaf9; }
.rk-day-left { display: flex; flex-direction: column; gap: 6px; flex: 1; min-width: 0; }
.rk-day-date { font-size: .82rem; font-weight: 600; color: #374151; white-space: nowrap; }
.rk-day-bar-wrap {
    height: 4px; background: #f1f1f1; border-radius: 99px; overflow: hidden;
    width: 100%; max-width: 180px;
}
.rk-day-bar {
    height: 100%; border-radius: 99px;
    background: linear-gradient(90deg, #3b475c 0%, #5b6b85 100%);
    min-width: 4px;
    transition: width .4s ease;
}
.rk-day-right { display: flex; align-items: center; gap: 16px; flex-shrink: 0; }
.rk-day-trx {
    font-size: .68rem; font-weight: 700; color: #9ca3af;
    background: #f3f4f6; border-radius: 99px; padding: 2px 8px;
    white-space: nowrap;
}
.rk-day-amount { font-size: .88rem; font-weight: 700; color: #111; white-space: nowrap; min-width: 110px; text-align: right; }

/* Total row */
.rk-day-total {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 24px; margin-top: 4px;
    border-top: 1px solid #f1f1f1;
    background: #f9fafb;
}
.rk-total-trx-badge {
    font-size: .68rem; font-weight: 800; color: #fff;
    background: #3b475c; border-radius: 99px; padding: 3px 10px;
    white-space: nowrap;
}

/* ── Transaction List ── */
.rk-trx-list { max-height: 540px; overflow-y: auto; }
.rk-trx-row {
    padding: 14px 24px; border-bottom: 1px solid #f3f4f6;
    transition: background .12s;
}
.rk-trx-row:last-child { border-bottom: none; }
.rk-trx-row:hover { background: #fafaf9; }
.rk-trx-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
.rk-trx-left { display: flex; flex-direction: column; gap: 3px; }
.rk-trx-right { display: flex; flex-direction: column; align-items: flex-end; gap: 5px; flex-shrink: 0; }
.rk-trx-code { font-size: .84rem; font-weight: 800; color: #111; letter-spacing: -.2px; }
.rk-trx-meta { font-size: .7rem; color: #9ca3af; }
.rk-trx-amount { font-size: .92rem; font-weight: 800; color: #111; }
.rk-status {
    font-size: .58rem; font-weight: 800; letter-spacing: .6px; text-transform: uppercase;
    padding: 2px 8px; border-radius: 4px;
}
.rk-status-selesai { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.rk-status-pending  { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.rk-status-batal    { background: #111; color: #fff; }

.rk-trx-items { display: flex; gap: 6px; flex-wrap: wrap; }
.rk-item-chip { position: relative; display: inline-block; }
.rk-item-chip .shoe-thumbnail { width: 34px !important; height: 34px !important; border-radius: 7px !important; margin-right: 0 !important; }
.rk-item-chip .shoe-thumbnail svg { width: 17px !important; height: 17px !important; }
.rk-item-qty {
    position: absolute; bottom: -3px; right: -3px;
    background: #3b475c; color: #fff; font-size: .52rem; font-weight: 800;
    border-radius: 50%; width: 13px; height: 13px;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1.5px solid #fff;
}
</style>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
