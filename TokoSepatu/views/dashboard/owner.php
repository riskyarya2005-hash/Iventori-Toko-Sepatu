<?php
//Dapat diakses oleh Owner.
//Tampilan dashboard Owner.
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';

// Day / date string
$today      = date('d F Y');
$dayName    = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu',
               'Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'][date('l')] ?? date('l');
?>

<?php $fe = getFlash('flash_error'); $fs = getFlash('flash_success'); ?>
<?php if ($fe): ?><div class="flash flash-error"><?= htmlspecialchars($fe) ?></div><?php endif; ?>
<?php if ($fs): ?><div class="flash flash-success"><?= htmlspecialchars($fs) ?></div><?php endif; ?>

<!-- ── Page Header ── -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Owner</h1>
        <p class="page-subtitle">Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>. Selamat datang kembali — <span style="color:#9ca3af;"><?= $dayName ?>, <?= $today ?></span></p>
    </div>
    <a href="index.php?page=rekap" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
            <line x1="18" y1="20" x2="18" y2="10"/>
            <line x1="12" y1="20" x2="12" y2="4"/>
            <line x1="6" y1="20" x2="6" y2="14"/>
        </svg>
        Rekap Penjualan
    </a>
</div>

<!-- ── Stat Cards (5 col) ── -->
<div class="ow-stat-row">

    <!-- Pendapatan Hari Ini -->
    <div class="ow-stat-card ow-sc-emerald">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2z" opacity=".25" fill="currentColor" stroke="none"/>
                <line x1="12" y1="6" x2="12" y2="18"/>
                <path d="M15.5 9a3 3 0 0 0-3-2.5h-1A2.5 2.5 0 0 0 9 9c0 1.5 1 2.5 3 3s3 1.5 3 3a2.5 2.5 0 0 1-2.5 2.5h-1A3 3 0 0 1 8.5 15"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Pendapatan Hari Ini</span>
            <span class="ow-sc-value"><?= formatRupiah((int)($statistik['pendapatan_hari_ini'] ?? 0)) ?></span>
        </div>
    </div>

    <!-- Pendapatan Bulan Ini -->
    <div class="ow-stat-card ow-sc-sky">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2.5" opacity=".2" fill="currentColor" stroke="none"/>
                <rect x="3" y="4" width="18" height="18" rx="2.5"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
                <circle cx="8" cy="15" r="1" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="15" r="1" fill="currentColor" stroke="none"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Pendapatan Bulan Ini</span>
            <span class="ow-sc-value"><?= formatRupiah((int)($statistik['pendapatan_bulan_ini'] ?? 0)) ?></span>
        </div>
    </div>

    <!-- Total Pendapatan -->
    <div class="ow-stat-card ow-sc-violet">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3h18v4H3z" opacity=".2" fill="currentColor" stroke="none"/>
                <polyline points="3 3 3 21 21 21"/>
                <polyline points="7 16 11 12 14 15 19 9"/>
                <polyline points="16 9 19 9 19 12" fill="none"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Total Pendapatan</span>
            <span class="ow-sc-value"><?= formatRupiah((int)($statistik['total_pendapatan'] ?? 0)) ?></span>
        </div>
    </div>

    <!-- Transaksi Hari Ini -->
    <div class="ow-stat-card ow-sc-rose">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="6" width="20" height="13" rx="2.5" opacity=".2" fill="currentColor" stroke="none"/>
                <rect x="2" y="6" width="20" height="13" rx="2.5"/>
                <path d="M2 10h20"/>
                <path d="M6 14h.01M10 14h4"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Transaksi Hari Ini</span>
            <span class="ow-sc-value"><?= (int)($statistik['transaksi_hari_ini'] ?? 0) ?></span>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="ow-stat-card ow-sc-amber">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" opacity=".2" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3.5 2"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Total Transaksi</span>
            <span class="ow-sc-value"><?= (int)($statistik['total_transaksi'] ?? 0) ?></span>
        </div>
    </div>

</div>

<!-- ── Main Content: Transactions (full width) ── -->
<div class="card" style="margin-bottom: 0;">
    <div class="ow-card-header">
        <div>
            <h2 class="ow-card-title">Transaksi Penjualan</h2>
            <p class="ow-card-sub">5 transaksi terbaru</p>
        </div>
        <a href="index.php?page=rekap" class="ow-see-all">Lihat Rekap Lengkap →</a>
    </div>
    <div class="card-body" style="padding:0;overflow-x:auto;">
        <?php if (empty($transaksiTerbaru)): ?>
            <div style="padding:48px 24px;text-align:center;color:#9ca3af;font-size:0.85rem;">
                Belum ada transaksi penjualan.
            </div>
        <?php else: ?>
        <table class="ow-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Produk Terjual</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th style="text-align:right;">Total</th>
                    <th style="text-align:center;">Metode</th>
                    <th style="text-align:center;padding-right:28px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaksiTerbaru as $t): ?>
                <tr>
                    <!-- Kode -->
                    <td class="ow-code"><?= htmlspecialchars($t['kode_transaksi']) ?></td>

                    <!-- Produk (Shoe Images) -->
                    <td>
                        <div style="display:flex;align-items:center;gap:4px;flex-wrap:wrap;">
                            <?php foreach ($t['items'] as $item): ?>
                            <div class="ow-shoe-wrap" title="<?= htmlspecialchars($item['nama_produk']) ?> · Size <?= htmlspecialchars($item['ukuran']) ?> · <?= $item['jumlah'] ?> pcs">
                                <?= getShoeImageHtml($item['kategori'] ?? '', $item['nama_produk'], $item['foto'] ?? null) ?>
                                <?php if ((int)$item['jumlah'] > 1): ?>
                                    <span class="ow-qty-badge"><?= $item['jumlah'] ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </td>

                    <!-- Tanggal -->
                    <td class="ow-muted"><?= date('d M Y', strtotime($t['tanggal_transaksi'])) ?><br><span style="font-size:0.72rem;"><?= date('H:i', strtotime($t['tanggal_transaksi'])) ?></span></td>

                    <!-- Kasir -->
                    <td class="ow-kasir"><?= htmlspecialchars($t['nama_kasir']) ?></td>

                    <!-- Total -->
                    <td style="text-align:right;font-weight:800;color:#000;white-space:nowrap;"><?= formatRupiah((int)$t['total_pembayaran']) ?></td>

                    <!-- Metode -->
                    <td style="text-align:center;">
                        <span class="ow-method-badge"><?= htmlspecialchars(ucfirst($t['metode_pembayaran'] ?? '—')) ?></span>
                    </td>

                    <!-- Status -->
                    <td style="text-align:center;padding-right:28px;">
                        <?php
                        $statusMap = [
                            'selesai' => ['label' => 'Selesai', 'cls' => 'ow-status-selesai'],
                            'pending' => ['label' => 'Pending', 'cls' => 'ow-status-pending'],
                            'batal'   => ['label' => 'Batal',   'cls' => 'ow-status-batal'],
                        ];
                        $sm = $statusMap[$t['status_transaksi']] ?? ['label' => ucfirst($t['status_transaksi']), 'cls' => ''];
                        ?>
                        <span class="ow-status <?= $sm['cls'] ?>"><?= $sm['label'] ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<style>
    /* ── Card header ── */
    .ow-card-header {
        display: flex; justify-content: space-between; align-items: center;
        padding: 24px 28px 16px; border-bottom: 1px solid #f3f4f6;
    }
    .ow-card-title { font-size: 1rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #000; margin-bottom: 2px; }
    .ow-card-sub   { font-size: 0.76rem; color: #9ca3af; }
    .ow-see-all    { font-size: 0.78rem; font-weight: 700; color: #9ca3af; text-decoration: none; transition: color 0.15s; }
    .ow-see-all:hover { color: #000; }

    /* ── Table ── */
    .ow-table { width: 100%; border-collapse: collapse; text-align: left; }
    .ow-table th {
        font-size: 0.67rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: 1px; color: #9ca3af; padding: 14px 20px;
        border-bottom: 1px solid #f3f4f6; background: #fafafa;
    }
    .ow-table td { padding: 16px 20px; border-bottom: 1px solid #f3f4f6; font-size: 0.85rem; vertical-align: middle; }
    .ow-table tbody tr { transition: background 0.12s; }
    .ow-table tbody tr:hover { background: #fcfcfb; }

    .ow-code   { font-weight: 800; color: #000; white-space: nowrap; }
    .ow-muted  { color: #9ca3af; font-size: 0.78rem; line-height: 1.5; }
    .ow-kasir  { color: #374151; font-weight: 600; }

    /* Shoe image wrapper */
    .ow-shoe-wrap { position: relative; display: inline-block; }
    .ow-shoe-wrap .shoe-thumbnail { width: 36px !important; height: 36px !important; border-radius: 7px !important; margin-right: 0 !important; }
    .ow-shoe-wrap .shoe-thumbnail svg { width: 18px !important; height: 18px !important; }
    .ow-qty-badge {
        position: absolute; bottom: -3px; right: -3px;
        background: #000; color: #fff; font-size: 0.55rem; font-weight: 800;
        border-radius: 50%; width: 13px; height: 13px;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1.5px solid #fff; z-index: 5;
    }

    /* Method badge */
    .ow-method-badge {
        background: #f3f4f6; color: #6b7280;
        font-size: 0.68rem; font-weight: 700; letter-spacing: 0.3px;
        padding: 3px 9px; border-radius: 4px;
    }

    /* Status badges */
    .ow-status {
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.63rem; font-weight: 800; letter-spacing: 0.6px;
        padding: 4px 10px; border-radius: 4px; min-width: 64px;
    }
    .ow-status-selesai { background: #f3f4f6; color: #9ca3af; }
    .ow-status-pending { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .ow-status-batal   { background: #000; color: #fff; }

    /* ── Stat Row (new minimalist) ── */
    .ow-stat-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 28px;
    }

    .ow-stat-card {
        background: #fff;
        border: 1px solid #f1f1f1;
        border-radius: 14px;
        padding: 18px 16px 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        border-left-width: 3.5px;
        border-left-style: solid;
        transition: box-shadow 0.18s, transform 0.18s;
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
    }
    .ow-stat-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
        transform: translateY(-2px);
    }

    /* Icon container */
    .ow-sc-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ow-sc-icon svg {
        width: 20px;
        height: 20px;
        display: block;
    }

    /* Body */
    .ow-sc-body {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }
    .ow-sc-label {
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #9ca3af;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ow-sc-value {
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #111;
        white-space: nowrap;
        line-height: 1.2;
    }

    /* Emerald — Pendapatan Hari Ini */
    .ow-sc-emerald { border-left-color: #10b981; }
    .ow-sc-emerald .ow-sc-icon { background: #ecfdf5; color: #059669; }

    /* Sky — Pendapatan Bulan Ini */
    .ow-sc-sky { border-left-color: #0ea5e9; }
    .ow-sc-sky .ow-sc-icon { background: #e0f2fe; color: #0284c7; }

    /* Violet — Total Pendapatan */
    .ow-sc-violet { border-left-color: #7c3aed; }
    .ow-sc-violet .ow-sc-icon { background: #ede9fe; color: #6d28d9; }

    /* Rose — Transaksi Hari Ini */
    .ow-sc-rose { border-left-color: #f43f5e; }
    .ow-sc-rose .ow-sc-icon { background: #fff1f2; color: #e11d48; }

    /* Amber — Total Transaksi */
    .ow-sc-amber { border-left-color: #f59e0b; }
    .ow-sc-amber .ow-sc-icon { background: #fef3c7; color: #d97706; }
</style>

<?php require __DIR__ . '/../../includes/footer.php'; ?>