<?php
//Dapat diakses oleh Staff Gudang.
//Tampilan dashboard Staff Gudang.
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';

// Group stocks by id_produk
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

// Summary stats
$totalProduk   = count($groupedStok);
$jumlahHabis   = 0;
$jumlahMenipis = 0;
$jumlahAman    = 0;

foreach ($groupedStok as $p) {
    $min        = (int)$p['stok_minimum'];
    $allHabis   = true;
    $anyMenipis = false;
    foreach ($p['sizes'] as $qty) {
        if ($qty > 0)            $allHabis   = false;
        if ($qty > 0 && $qty <= $min) $anyMenipis = true;
    }
    if ($allHabis)       $jumlahHabis++;
    elseif ($anyMenipis) $jumlahMenipis++;
    else                 $jumlahAman++;
}

// Helper: overall status per product (worst-case across sizes)
function produkStatus(array $sizes, int $min): string {
    $allHabis   = true;
    $anyMenipis = false;
    foreach ($sizes as $qty) {
        if ($qty > 0) $allHabis = false;
        if ($qty > 0 && $qty <= $min) $anyMenipis = true;
    }
    if ($allHabis)   return 'habis';
    if ($anyMenipis) return 'menipis';
    return 'aman';
}
?>

<?php $fe = getFlash('flash_error'); $fs = getFlash('flash_success'); ?>
<?php if ($fe): ?><div class="flash flash-error"><?= htmlspecialchars($fe) ?></div><?php endif; ?>
<?php if ($fs): ?><div class="flash flash-success"><?= htmlspecialchars($fs) ?></div><?php endif; ?>

<!-- ── Page Header ── -->
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Gudang</h1>
        <p class="page-subtitle">Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong>. Pantau &amp; kelola kondisi stok terkini.</p>
    </div>
    <a href="index.php?page=stok" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
            <line x1="12" y1="22.08" x2="12" y2="12"/>
        </svg>
        Kelola Stok
    </a>
</div>

<!-- ── Stat Cards (gaya Owner) ── -->
<div class="ow-stat-row" style="grid-template-columns: repeat(4, 1fr);">

    <!-- Total Produk -->
    <div class="ow-stat-card ow-sc-sky">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" opacity=".2" fill="currentColor" stroke="none"/>
                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Total Produk</span>
            <span class="ow-sc-value"><?= $totalProduk ?></span>
        </div>
    </div>

    <!-- Stok Aman -->
    <div class="ow-stat-card ow-sc-emerald">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" opacity=".2" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="12" r="9"/>
                <polyline points="9 12 11 14 15 10"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Stok Aman</span>
            <span class="ow-sc-value"><?= $jumlahAman ?></span>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="ow-stat-card ow-sc-amber">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" opacity=".2" fill="currentColor" stroke="none"/>
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Stok Menipis</span>
            <span class="ow-sc-value"><?= $jumlahMenipis ?></span>
        </div>
    </div>

    <!-- Stok Habis -->
    <div class="ow-stat-card ow-sc-rose">
        <div class="ow-sc-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9" opacity=".2" fill="currentColor" stroke="none"/>
                <circle cx="12" cy="12" r="9"/>
                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
            </svg>
        </div>
        <div class="ow-sc-body">
            <span class="ow-sc-label">Stok Habis</span>
            <span class="ow-sc-value"><?= $jumlahHabis ?></span>
        </div>
    </div>

</div>

<!-- ── Product Card Grid ── -->
<div class="gd-toolbar">
    <div class="gd-toolbar-left">
        <h2 class="gd-section-title">Ringkasan Stok Produk</h2>
        <span class="gd-count-badge"><?= $totalProduk ?> Produk</span>
    </div>
    <div class="gd-toolbar-right">
        <!-- Search -->
        <div class="gd-search-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" class="gd-search-icon">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="search-produk" class="gd-search-input" placeholder="Cari produk...">
        </div>
        <!-- Filter -->
        <select id="filter-status" class="gd-select">
            <option value="semua">Semua Status</option>
            <option value="aman">Aman</option>
            <option value="menipis">Menipis</option>
            <option value="habis">Habis</option>
        </select>
    </div>
</div>

<?php if (empty($groupedStok)): ?>
    <div class="empty-state">
        <h3>Belum Ada Data Stok</h3>
        <p>Tambahkan produk dan stok untuk mulai memantau inventori.</p>
    </div>
<?php else: ?>
<div class="product-card-grid" id="product-card-grid">
    <?php foreach ($groupedStok as $id => $p): ?>
    <?php
        $min    = (int)$p['stok_minimum'];
        $status = produkStatus($p['sizes'], $min);
        $totalQty = array_sum($p['sizes']);
        $statusLabel = ['aman' => 'AMAN', 'menipis' => 'MENIPIS', 'habis' => 'HABIS'][$status];
    ?>
    <div class="prod-card" data-status="<?= $status ?>" data-name="<?= strtolower(htmlspecialchars($p['nama_produk'])) ?>">
        <!-- Card Top -->
        <div class="prod-card-top">
            <div class="prod-card-img">
                <?php if (!empty($p['foto'])): ?>
                    <img src="<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                <?php else: ?>
                    <?= getShoeImageHtml($p['kategori'] ?? '', $p['nama_produk'], null) ?>
                <?php endif; ?>
            </div>
            <span class="prod-status-dot prod-dot-<?= $status ?>"></span>
        </div>

        <!-- Card Info -->
        <div class="prod-card-body">
            <div class="prod-card-sku"><?= htmlspecialchars($p['kode_produk']) ?></div>
            <div class="prod-card-name"><?= htmlspecialchars($p['nama_produk']) ?></div>
            <div class="prod-card-cat"><?= htmlspecialchars($p['kategori'] ?? 'Lainnya') ?></div>
        </div>

        <!-- Size grid: each size with its qty -->
        <div class="prod-size-grid">
            <?php foreach ($p['sizes'] as $sz => $qty): ?>
            <?php
                $sizeStatus = $qty === 0 ? 'sz-habis' : ($qty <= $min ? 'sz-menipis' : 'sz-aman');
            ?>
            <div class="prod-size-cell <?= $sizeStatus ?>">
                <div class="prod-size-label"><?= $sz ?></div>
                <div class="prod-size-qty"><?= $qty ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Card Footer -->
        <div class="prod-card-footer">
            <div class="prod-total-info">
                <span class="prod-total-num"><?= $totalQty ?></span>
                <span class="prod-total-text">unit · min <?= $min ?></span>
            </div>
            <span class="prod-status-badge prod-badge-<?= $status ?>"><?= $statusLabel ?></span>
        </div>

        <!-- Update link overlay -->
        <a href="index.php?page=stok&action=update&id=<?= $id ?>" class="prod-card-update-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="13" height="13">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Update
        </a>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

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
    .ow-sc-amber   { border-left-color: #f59e0b; }
    .ow-sc-amber   .ow-sc-icon { background: #fef3c7; color: #d97706; }
    .ow-sc-rose    { border-left-color: #f43f5e; }
    .ow-sc-rose    .ow-sc-icon { background: #fff1f2; color: #e11d48; }

    /* ── Toolbar ── */
    .gd-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .gd-toolbar-left { display: flex; align-items: center; gap: 12px; }
    .gd-toolbar-right { display: flex; align-items: center; gap: 12px; }
    .gd-section-title { font-size: 1rem; font-weight: 800; color: #000; letter-spacing: -0.01em; }
    .gd-count-badge {
        font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;
        background: #f3f4f6; color: #6b7280; border-radius: 20px;
        padding: 3px 10px;
    }
    .gd-search-wrap { position: relative; display: flex; align-items: center; }
    .gd-search-icon { position: absolute; left: 12px; color: #9ca3af; pointer-events: none; }
    .gd-search-input {
        font-family: inherit; font-size: 0.8rem; color: #374151;
        background: #fff; border: 1.5px solid #e5e7eb; border-radius: 6px;
        padding: 8px 14px 8px 34px; outline: none; width: 200px; transition: border-color 0.2s;
    }
    .gd-search-input:focus { border-color: #000; }
    .gd-search-input::placeholder { color: #d1d5db; }
    .gd-select {
        font-family: inherit; font-size: 0.8rem; font-weight: 600; color: #374151;
        background: #fff; border: 1.5px solid #e5e7eb; border-radius: 6px;
        padding: 8px 36px 8px 14px; outline: none; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 10px center; background-size: 14px;
        cursor: pointer; transition: border-color 0.2s;
    }
    .gd-select:focus { border-color: #000; }

    /* ── Product Card Grid ── */
    .product-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }

    /* ── Product Card ── */
    .prod-card {
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
    }
    .prod-card:hover {
        border-color: #000;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }

    /* Card Top (icon area) */
    .prod-card-top {
        background: #f9fafb;
        padding: 24px 20px 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        min-height: 80px;
        border-bottom: 1px solid #f3f4f6;
    }
    .prod-card-img img {
        width: 52px; height: 52px; object-fit: cover; border-radius: 8px;
    }
    .prod-card-img .shoe-thumbnail {
        width: 52px !important; height: 52px !important; border-radius: 8px !important;
        margin-right: 0 !important;
    }
    .prod-card-img .shoe-thumbnail svg { width: 26px !important; height: 26px !important; }

    /* Status dot */
    .prod-status-dot {
        position: absolute; top: 12px; right: 12px;
        width: 9px; height: 9px; border-radius: 50%;
        border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,0.1);
    }
    .prod-dot-aman    { background: #10b981; }
    .prod-dot-menipis { background: #f59e0b; }
    .prod-dot-habis   { background: #000; }

    /* Card Body */
    .prod-card-body { padding: 14px 16px 10px; flex: 1; }
    .prod-card-sku  { font-size: 0.65rem; font-weight: 700; color: #9ca3af; letter-spacing: 0.8px; text-transform: uppercase; margin-bottom: 4px; }
    .prod-card-name { font-size: 0.9rem; font-weight: 800; color: #000; line-height: 1.3; margin-bottom: 4px; }
    .prod-card-cat  { font-size: 0.72rem; color: #9ca3af; font-weight: 500; }

    /* Size grid */
    .prod-size-grid {
        display: flex; flex-wrap: wrap; gap: 5px;
        padding: 0 16px 12px;
    }
    .prod-size-cell {
        border-radius: 5px;
        padding: 5px 7px;
        text-align: center;
        min-width: 36px;
        border: 1px solid;
        transition: all 0.1s;
    }
    .prod-size-cell.sz-aman    { background: #f0fdf4; border-color: #bbf7d0; }
    .prod-size-cell.sz-menipis { background: #fffbeb; border-color: #fde68a; }
    .prod-size-cell.sz-habis   { background: #f9fafb; border-color: #e5e7eb; }
    .prod-size-label {
        font-size: 0.62rem; font-weight: 700; letter-spacing: 0.3px;
        color: #6b7280; text-transform: uppercase; line-height: 1;
    }
    .prod-size-qty {
        font-size: 0.88rem; font-weight: 800; line-height: 1.4;
    }
    .prod-size-cell.sz-aman    .prod-size-qty { color: #059669; }
    .prod-size-cell.sz-menipis .prod-size-qty { color: #d97706; }
    .prod-size-cell.sz-habis   .prod-size-qty { color: #d1d5db; }

    /* Card Footer */
    .prod-card-footer {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 16px 14px;
        border-top: 1px solid #f3f4f6;
    }
    .prod-total-info { display: flex; align-items: baseline; gap: 5px; }
    .prod-total-num  { font-size: 1.1rem; font-weight: 800; color: #000; }
    .prod-total-text { font-size: 0.7rem; color: #9ca3af; }

    /* Status badge (footer) */
    .prod-status-badge {
        font-size: 0.6rem; font-weight: 800; letter-spacing: 0.7px;
        padding: 3px 8px; border-radius: 4px;
    }
    .prod-badge-aman    { background: #f3f4f6; color: #9ca3af; }
    .prod-badge-menipis { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .prod-badge-habis   { background: #000; color: #fff; }

    /* Hover Update Button */
    .prod-card-update-btn {
        position: absolute; inset: 0;
        background: rgba(0,0,0,0.75);
        color: #fff; text-decoration: none;
        display: flex; align-items: center; justify-content: center;
        gap: 8px; font-size: 0.82rem; font-weight: 700;
        opacity: 0; transition: opacity 0.2s;
        border-radius: 12px;
    }
    .prod-card:hover .prod-card-update-btn { opacity: 1; }
</style>

<script>
    const searchInput  = document.getElementById('search-produk');
    const filterSelect = document.getElementById('filter-status');
    const cards        = document.querySelectorAll('.prod-card');
    const countBadge   = document.querySelector('.gd-count-badge');

    function applyFilters() {
        const statusVal = filterSelect.value;
        const searchVal = (searchInput.value || '').toLowerCase().trim();
        let visible = 0;
        cards.forEach(card => {
            const matchStatus = statusVal === 'semua' || card.getAttribute('data-status') === statusVal;
            const matchSearch = searchVal === '' || (card.getAttribute('data-name') || '').includes(searchVal);
            if (matchStatus && matchSearch) { card.style.display = ''; visible++; }
            else card.style.display = 'none';
        });
        if (countBadge) countBadge.textContent = visible + ' Produk';
    }

    filterSelect.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
