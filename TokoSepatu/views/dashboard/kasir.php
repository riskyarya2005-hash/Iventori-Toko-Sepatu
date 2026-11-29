<?php
//Dapat diakses oleh Kasir.
//Tampilan dashboard Kasir.
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';

// Group stocks by id_produk (same as laporan_stok)
$groupedStok = [];
foreach ($semuaStok as $r) {
    $id = $r['id_produk'];
    if (!isset($groupedStok[$id])) {
        $groupedStok[$id] = [
            'id_produk'    => $r['id_produk'],
            'kode_produk'  => $r['kode_produk'],
            'nama_produk'  => $r['nama_produk'],
            'kategori'     => $r['kategori'],
            'stok_minimum' => $r['stok_minimum'],
            'foto'         => $r['foto'],
            'sizes'        => []
        ];
    }
    $groupedStok[$id]['sizes'][$r['ukuran']] = (int)$r['jumlah_stok'];
}
$totalProduk = count($groupedStok);
?>

<?php $fe = getFlash('flash_error'); $fs = getFlash('flash_success'); ?>
<?php if ($fe): ?><div class="flash flash-error"><?= htmlspecialchars($fe) ?></div><?php endif; ?>
<?php if ($fs): ?><div class="flash flash-success"><?= htmlspecialchars($fs) ?></div><?php endif; ?>

<!-- ── Page Header ── -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Kasir</h1>
        <p class="page-subtitle">Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>. Siap melayani pelanggan hari ini.</p>
    </div>
    <a href="index.php?page=transaksi&action=baru" class="btn btn-primary" id="btn-transaksi-baru">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Transaksi Baru
    </a>
</div>

<!-- ── Stat Cards (gaya Owner) ── -->
<div class="ow-stat-row" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">

    <!-- Transaksi Hari Ini -->
    <div class="ow-stat-card ow-sc-rose">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="6" width="20" height="13" rx="2.5" opacity=".2" fill="currentColor" stroke="none"/>
                <rect x="2" y="6" width="20" height="13" rx="2.5"/>
                <path d="M2 10h20"/><path d="M6 14h.01M10 14h4"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Transaksi Hari Ini</span>
            <span class="ow-sc-value"><?= count($trxHariIni) ?></span>
        </div>
    </div>

    <!-- Pendapatan Hari Ini -->
    <div class="ow-stat-card ow-sc-emerald">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2z" opacity=".2" fill="currentColor" stroke="none"/>
                <line x1="12" y1="6" x2="12" y2="18"/>
                <path d="M15.5 9a3 3 0 0 0-3-2.5h-1A2.5 2.5 0 0 0 9 9c0 1.5 1 2.5 3 3s3 1.5 3 3a2.5 2.5 0 0 1-2.5 2.5h-1A3 3 0 0 1 8.5 15"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Pendapatan Hari Ini</span>
            <span class="ow-sc-value"><?= formatRupiah(array_sum(array_map(fn($t) => $t['status_transaksi'] === 'selesai' ? (int)$t['total_pembayaran'] : 0, $trxHariIni))) ?></span>
        </div>
    </div>

    <!-- Riwayat Transaksi (link) -->
    <a href="index.php?page=transaksi" class="ow-stat-card ow-sc-sky" style="text-decoration:none;">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" opacity=".2" fill="currentColor" stroke="none"/>
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Riwayat Transaksi</span>
            <span class="ow-sc-value" style="font-size:0.85rem;font-weight:600;color:#0284c7;">Lihat Semua →</span>
        </div>
    </a>

</div>


<!-- ── Stock Inventory Table ── -->
<div class="card" style="margin-top: 0;">
    <!-- Card Header -->
    <div class="inv-header">
        <div>
            <h2 class="inv-title">Stok Sepatu</h2>
            <p class="inv-subtitle">Cek ketersediaan stok untuk membantu pelanggan</p>
        </div>
        <div class="inv-actions">
            <!-- Search -->
            <div class="inv-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" class="inv-search-icon">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="search-produk" class="inv-search-input" placeholder="Cari produk...">
            </div>
            <!-- Status Filter Dropdown -->
            <select id="filter-status" class="inv-select">
                <option value="semua">Semua Status</option>
                <option value="aman">Aman</option>
                <option value="menipis">Menipis</option>
                <option value="habis">Habis</option>
            </select>
        </div>
    </div>

    <!-- Table Content -->
    <div class="card-body" style="padding: 0; overflow-x: auto;">
        <?php if (empty($groupedStok)): ?>
            <div class="empty-state" style="margin:0;border:none;border-radius:0; padding: 60px 24px;">
                <h3>Belum Ada Data Stok</h3>
                <p>Hubungi staff gudang untuk memperbarui data stok.</p>
            </div>
        <?php else: ?>
            <table class="inv-table" id="inv-table">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th style="width: 280px;">Tingkat Stok</th>
                        <th>Batas Min.</th>
                        <th style="text-align: right; padding-right: 32px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groupedStok as $id => $p): ?>
                    <?php $min = (int)$p['stok_minimum']; ?>
                    <tr class="inv-row" data-id="<?= $id ?>" data-limit="<?= $min ?>" data-name="<?= strtolower(htmlspecialchars($p['nama_produk'])) ?>">
                        <!-- SKU -->
                        <td class="inv-sku"><?= htmlspecialchars($p['kode_produk']) ?></td>

                        <!-- Product Name & Image -->
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <?= getShoeImageHtml($p['kategori'] ?? '', $p['nama_produk'], $p['foto'] ?? null) ?>
                                <div class="inv-product-name"><?= htmlspecialchars($p['nama_produk']) ?></div>
                            </div>
                        </td>

                        <!-- Category -->
                        <td class="inv-category"><?= htmlspecialchars($p['kategori'] ?? 'Lainnya') ?></td>

                        <!-- Stock Level & Size Selector -->
                        <td>
                            <div class="stock-control-group">
                                <!-- Size Selector Pills -->
                                <div class="size-selector">
                                    <?php
                                    $first = true;
                                    foreach ($p['sizes'] as $sz => $qty):
                                        $activeClass = $first ? 'active' : '';
                                        $first = false;
                                    ?>
                                        <button type="button"
                                                class="size-pill-btn <?= $activeClass ?>"
                                                data-size="<?= $sz ?>"
                                                data-qty="<?= $qty ?>"
                                                onclick="selectRowSize(this, <?= $id ?>)">
                                            <?= $sz ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Dynamic progress & text -->
                                <div class="stock-level-wrapper">
                                    <span class="stock-qty-text" id="qty-val-<?= $id ?>">00</span>
                                    <div class="stock-progress-bg">
                                        <div class="stock-progress-fill" id="bar-val-<?= $id ?>" style="width: 0%; background-color: #000;"></div>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Limit (Batas) -->
                        <td class="inv-limit"><?= sprintf('%02d', $min) ?></td>

                        <!-- Status Badge -->
                        <td style="text-align: right; padding-right: 32px;">
                            <span class="status-badge" id="status-val-<?= $id ?>">AMAN</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Card Footer -->
    <div class="inv-footer">
        <div class="inv-footer-info">
            Menampilkan <span id="displayed-count"><?= $totalProduk ?></span> dari <?= $totalProduk ?> produk
        </div>
    </div>
</div>

<style>
    /* ── Shared Owner-style Stat Cards ── */
    .ow-stat-row {
        display: grid;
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
        color: inherit;
    }
    .ow-stat-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
        transform: translateY(-2px);
    }
    .ow-sc-icon {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .ow-sc-icon svg { width: 20px; height: 20px; display: block; }
    .ow-sc-body { display: flex; flex-direction: column; gap: 3px; min-width: 0; }
    .ow-sc-label {
        font-size: 0.64rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.6px; color: #9ca3af; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
    }
    .ow-sc-value {
        font-size: 1.15rem; font-weight: 800;
        letter-spacing: -0.5px; color: #111; white-space: nowrap; line-height: 1.2;
    }
    .ow-sc-emerald { border-left-color: #10b981; }
    .ow-sc-emerald .ow-sc-icon { background: #ecfdf5; color: #059669; }
    .ow-sc-sky     { border-left-color: #0ea5e9; }
    .ow-sc-sky     .ow-sc-icon { background: #e0f2fe; color: #0284c7; }
    .ow-sc-rose    { border-left-color: #f43f5e; }
    .ow-sc-rose    .ow-sc-icon { background: #fff1f2; color: #e11d48; }


    /* ── Search Input ── */
    .kasir-action-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        color: inherit;
    }
    .kasir-action-card:hover {
        border-color: #d1d5db;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transform: translateY(-1px);
    }
    .kasir-action-primary {
        background: #000000;
        border-color: #000000;
        color: #ffffff;
    }
    .kasir-action-primary:hover {
        background: #111111;
        border-color: #111111;
        color: #ffffff;
    }
    .kasir-action-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: rgba(255,255,255,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .kasir-action-icon svg { width: 20px; height: 20px; }
    .kasir-action-stat .kasir-action-icon { background: #f9fafb; }
    .kasir-icon-blue  { background: linear-gradient(135deg, #dbeafe, #bfdbfe) !important; color: #2563eb; }
    .kasir-icon-green { background: linear-gradient(135deg, #d1fae5, #a7f3d0) !important; color: #059669; }
    .kasir-icon-gray  { background: #f3f4f6 !important; color: #6b7280; }
    .kasir-action-body { flex: 1; min-width: 0; }
    .kasir-action-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        opacity: 0.7;
        margin-bottom: 4px;
    }
    .kasir-action-primary .kasir-action-label { opacity: 0.8; }
    .kasir-action-desc {
        font-size: 0.85rem;
        font-weight: 500;
        opacity: 0.8;
    }
    .kasir-stat-value {
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        line-height: 1.1;
        color: #000000;
    }
    .kasir-action-arrow {
        width: 18px;
        height: 18px;
        opacity: 0.5;
        flex-shrink: 0;
    }
    .kasir-action-primary .kasir-action-arrow { opacity: 0.6; }

    /* ── Search Input ── */
    .inv-search-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .inv-search-icon {
        position: absolute;
        left: 12px;
        color: #9ca3af;
        pointer-events: none;
    }
    .inv-search-input {
        font-family: inherit;
        font-size: 0.8rem;
        font-weight: 500;
        color: #374151;
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px 14px 8px 34px;
        outline: none;
        width: 200px;
        transition: border-color 0.2s;
    }
    .inv-search-input:focus { border-color: #000000; }
    .inv-search-input::placeholder { color: #d1d5db; }

    /* Size Selector Pills */
    .stock-control-group { display: flex; flex-direction: column; gap: 8px; }
    .size-selector { display: flex; gap: 6px; }
    .size-pill-btn {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        width: 32px;
        height: 24px;
        font-size: 0.72rem;
        font-family: inherit;
        font-weight: 700;
        cursor: pointer;
        color: #4b5563;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .size-pill-btn:hover { border-color: #000000; color: #000000; }
    .size-pill-btn.active { background: #000000; border-color: #000000; color: #ffffff; }

    /* Header Styles */
    .inv-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 28px 32px 20px;
        border-bottom: 1px solid #f3f4f6;
    }
    .inv-title { font-size: 1.1rem; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; color: #000000; margin-bottom: 4px; }
    .inv-subtitle { font-size: 0.8rem; color: #9ca3af; font-weight: 500; }
    .inv-actions { display: flex; align-items: center; gap: 12px; }
    .inv-select {
        font-family: inherit; font-size: 0.8rem; font-weight: 600; color: #374151;
        background-color: #ffffff; border: 1.5px solid #e5e7eb; border-radius: 6px;
        padding: 8px 36px 8px 16px; outline: none; cursor: pointer; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 12px center; background-size: 14px;
        transition: border-color 0.2s;
    }
    .inv-select:focus { border-color: #000000; }

    /* Table Styles */
    .inv-table { width: 100%; border-collapse: collapse; text-align: left; }
    .inv-table th { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9ca3af; padding: 18px 24px; border-bottom: 1px solid #f3f4f6; background-color: #fafafa; }
    .inv-table td { padding: 20px 24px; border-bottom: 1px solid #f3f4f6; font-size: 0.88rem; vertical-align: middle; }
    .inv-table tbody tr { transition: background-color 0.15s; }
    .inv-table tbody tr:hover { background-color: #fcfcfb; }
    .inv-sku { color: #9ca3af; font-weight: 500; }
    .inv-product-name { color: #000000; font-weight: 700; }
    .inv-category { color: #9ca3af; font-weight: 500; }
    .inv-limit { color: #9ca3af; font-weight: 600; }

    /* Progress bar */
    .stock-level-wrapper { display: flex; align-items: center; gap: 16px; }
    .stock-qty-text { font-size: 0.88rem; font-weight: 700; color: #000000; min-width: 20px; }
    .stock-progress-bg { height: 6px; background-color: #f3f4f6; border-radius: 3px; flex: 1; max-width: 140px; overflow: hidden; }
    .stock-progress-fill { height: 100%; border-radius: 3px; transition: width 0.3s ease; }

    /* Status Badges */
    .status-badge {
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.65rem; font-weight: 700; letter-spacing: 0.8px;
        padding: 5px 12px; border-radius: 4px; min-width: 80px; text-align: center;
    }
    .status-badge.status-aman { background-color: #f3f4f6; color: #9ca3af; }
    .status-badge.status-menipis { background-color: #ffffff; color: #000000; border: 1.5px solid #000000; padding: 3.5px 10.5px; }
    .status-badge.status-habis { background-color: #000000; color: #ffffff; }

    /* Footer */
    .inv-footer { display: flex; justify-content: space-between; align-items: center; padding: 20px 32px; border-top: 1px solid #f3f4f6; }
    .inv-footer-info { font-size: 0.76rem; color: #9ca3af; font-weight: 500; }
</style>

<script>
    function updateRowStockDisplay(rowId) {
        const row = document.querySelector(`.inv-row[data-id="${rowId}"]`);
        const activeBtn = row.querySelector('.size-pill-btn.active');
        if (!activeBtn) return;

        const qty = parseInt(activeBtn.getAttribute('data-qty')) || 0;
        const limit = parseInt(row.getAttribute('data-limit')) || 5;

        const qtyText = document.getElementById('qty-val-' + rowId);
        qtyText.innerText = String(qty).padStart(2, '0');

        const bar = document.getElementById('bar-val-' + rowId);
        const percentage = Math.min(100, (qty / 30) * 100);
        bar.style.width = percentage + '%';

        const badge = document.getElementById('status-val-' + rowId);
        badge.className = 'status-badge';
        if (qty === 0) {
            badge.innerText = 'HABIS';
            badge.classList.add('status-habis');
            bar.style.backgroundColor = '#e5e7eb';
            row.setAttribute('data-current-status', 'habis');
        } else if (qty <= limit) {
            badge.innerText = 'MENIPIS';
            badge.classList.add('status-menipis');
            bar.style.backgroundColor = '#9ca3af';
            row.setAttribute('data-current-status', 'menipis');
        } else {
            badge.innerText = 'AMAN';
            badge.classList.add('status-aman');
            bar.style.backgroundColor = '#000000';
            row.setAttribute('data-current-status', 'aman');
        }
    }

    function selectRowSize(btn, rowId) {
        const row = document.querySelector(`.inv-row[data-id="${rowId}"]`);
        row.querySelectorAll('.size-pill-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        updateRowStockDisplay(rowId);
        applyFilters();
    }

    document.querySelectorAll('.inv-row').forEach(row => {
        const id = row.getAttribute('data-id');
        updateRowStockDisplay(id);
    });

    const filterSelect = document.getElementById('filter-status');
    const searchInput  = document.getElementById('search-produk');
    const tableRows    = document.querySelectorAll('.inv-row');
    const displayedCount = document.getElementById('displayed-count');

    function applyFilters() {
        const statusVal = filterSelect.value;
        const searchVal = (searchInput.value || '').toLowerCase().trim();
        let visible = 0;

        tableRows.forEach(row => {
            const status = row.getAttribute('data-current-status');
            const name   = row.getAttribute('data-name') || '';
            const matchStatus = statusVal === 'semua' || status === statusVal;
            const matchSearch = searchVal === '' || name.includes(searchVal);
            if (matchStatus && matchSearch) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });
        displayedCount.innerText = visible;
    }

    filterSelect.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
