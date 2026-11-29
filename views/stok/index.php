<?php
//views/stok/index.php — Kelola stok gudang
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

$totalProduk = count($groupedStok);
?>

<?php if (!empty($flashError)):   ?><div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>
<?php if (!empty($flashSuccess)): ?><div class="flash flash-success"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>

<div class="card" style="margin-top: 8px;">
    <div class="inv-header">
        <div>
            <h1 class="inv-title">Kelola Stok</h1>
            <p class="inv-subtitle">Perbarui jumlah stok setiap produk.</p>
        </div>
        <div class="inv-actions">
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
                <h3>Belum Ada Data Inventori</h3>
                <p>Tambahkan produk untuk melihat kelola stok.</p>
            </div>
        <?php else: ?>
            <table class="inv-table" id="inv-table">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th style="width: 280px;">Tingkat Stok</th>
                        <th>Batas</th>
                        <th style="text-align: right; padding-right: 24px;">Status</th>
                        <th style="text-align: right; padding-right: 32px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groupedStok as $id => $p): ?>
                    <?php $min = (int)$p['stok_minimum']; ?>
                    <tr class="inv-row" data-id="<?= $id ?>" data-limit="<?= $min ?>">
                        <!-- SKU -->
                        <td class="inv-sku"><?= htmlspecialchars($p['kode_produk']) ?></td>
                        
                        <!-- Product Name & Image -->
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <?= getShoeImageHtml($p['kategori'] ?? '', $p['nama_produk'], $p['foto'] ?? null) ?>
                                <div class="inv-product-name">
                                    <?= htmlspecialchars($p['nama_produk']) ?>
                                </div>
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
                        <td style="text-align: right; padding-right: 24px;">
                            <span class="status-badge" id="status-val-<?= $id ?>">AMAN</span>
                        </td>

                        <!-- Aksi (Update) -->
                        <td style="text-align: right; padding-right: 32px;">
                            <a href="index.php?page=stok&action=update&id=<?= $id ?>" class="inv-update-btn" id="update-stok-<?= $id ?>">Update</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Card Footer / Pagination -->
    <div class="inv-footer">
        <div class="inv-footer-info">
            Menampilkan <span id="displayed-count"><?= $totalProduk ?></span> dari <?= $totalProduk ?> entri data
        </div>
        <div class="inv-pagination">
            <button class="inv-pag-btn disabled" disabled>&lt;</button>
            <button class="inv-pag-btn active">1</button>
            <button class="inv-pag-btn">2</button>
            <button class="inv-pag-btn">&gt;</button>
        </div>
    </div>
</div>

<style>
    /* Size Selector Pills styling */
    .stock-control-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .size-selector {
        display: flex;
        gap: 6px;
    }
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
    .size-pill-btn:hover {
        border-color: #000000;
        color: #000000;
    }
    .size-pill-btn.active {
        background: #000000;
        border-color: #000000;
        color: #ffffff;
    }

    /* ── Header Styles ── */
    .inv-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 32px 32px 24px;
        border-bottom: 1px solid #f3f4f6;
    }
    .inv-title {
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #000000;
        margin-bottom: 4px;
    }
    .inv-subtitle {
        font-size: 0.8rem;
        color: #9ca3af;
        font-weight: 500;
    }
    .inv-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .inv-select {
        font-family: inherit;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        background-color: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px 36px 8px 16px;
        outline: none;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 14px;
        transition: border-color 0.2s;
    }
    .inv-select:focus {
        border-color: #000000;
    }
    .inv-filter-btn {
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 6px;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4b5563;
        cursor: pointer;
        transition: border-color 0.2s, color 0.2s;
    }
    .inv-filter-btn:hover {
        border-color: #000000;
        color: #000000;
    }

    /* ── Table Styles ── */
    .inv-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .inv-table th {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #9ca3af;
        padding: 18px 24px;
        border-bottom: 1px solid #f3f4f6;
        background-color: #fafafa;
    }
    .inv-table td {
        padding: 20px 24px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.88rem;
        vertical-align: middle;
    }
    .inv-table tbody tr {
        transition: background-color 0.15s;
    }
    .inv-table tbody tr:hover {
        background-color: #fcfcfb;
    }
    
    .inv-sku {
        color: #9ca3af;
        font-weight: 500;
    }
    .inv-product-name {
        color: #000000;
        font-weight: 700;
    }
    .inv-category {
        color: #9ca3af;
        font-weight: 500;
    }
    .inv-limit {
        color: #9ca3af;
        font-weight: 600;
    }

    /* Progress bar */
    .stock-level-wrapper {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .stock-qty-text {
        font-size: 0.88rem;
        font-weight: 700;
        color: #000000;
        min-width: 20px;
    }
    .stock-progress-bg {
        height: 6px;
        background-color: #f3f4f6;
        border-radius: 3px;
        flex: 1;
        max-width: 140px;
        overflow: hidden;
    }
    .stock-progress-fill {
        height: 100%;
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        padding: 5px 12px;
        border-radius: 4px;
        min-width: 80px;
        text-align: center;
    }
    .status-badge.status-aman {
        background-color: #f3f4f6;
        color: #9ca3af;
    }
    .status-badge.status-menipis {
        background-color: #ffffff;
        color: #000000;
        border: 1.5px solid #000000;
        padding: 3.5px 10.5px;
    }
    .status-badge.status-habis {
        background-color: #000000;
        color: #ffffff;
    }

    /* Update Action Button */
    .inv-update-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1.5px solid #e5e7eb;
        border-radius: 6px;
        padding: 6px 16px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #374151;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    .inv-update-btn:hover {
        border-color: #000000;
        color: #000000;
        background-color: #fafafa;
    }

    /* ── Footer / Pagination Styles ── */
    .inv-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px 32px;
        border-top: 1px solid #f3f4f6;
    }
    .inv-footer-info {
        font-size: 0.76rem;
        color: #9ca3af;
        font-weight: 500;
    }
    .inv-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .inv-pag-btn {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        font-size: 0.78rem;
        font-family: inherit;
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .inv-pag-btn:hover:not(.disabled):not(.active) {
        border-color: #000000;
        color: #000000;
    }
    .inv-pag-btn.active {
        background: #000000;
        color: #ffffff;
        border-color: #000000;
    }
    .inv-pag-btn.disabled {
        color: #d1d5db;
        border-color: #f3f4f6;
        cursor: not-allowed;
    }
</style>

<script>
    // JS Logic for interactive size toggling and calculations per row
    function updateRowStockDisplay(rowId) {
        const row = document.querySelector(`.inv-row[data-id="${rowId}"]`);
        const activeBtn = row.querySelector('.size-pill-btn.active');
        if (!activeBtn) return;

        const qty = parseInt(activeBtn.getAttribute('data-qty')) || 0;
        const limit = parseInt(row.getAttribute('data-limit')) || 5;

        // Update text
        const qtyText = document.getElementById('qty-val-' + rowId);
        qtyText.innerText = String(qty).padStart(2, '0');

        // Update progress bar width
        const bar = document.getElementById('bar-val-' + rowId);
        const percentage = Math.min(100, (qty / 30) * 100);
        bar.style.width = percentage + '%';

        // Update status badge
        const badge = document.getElementById('status-val-' + rowId);
        badge.className = 'status-badge'; // reset classes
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
        applyStatusFilter(); // Re-apply filter if status changed
    }

    // Initialize all table rows
    document.querySelectorAll('.inv-row').forEach(row => {
        const id = row.getAttribute('data-id');
        updateRowStockDisplay(id);
    });

    // Live filter logic
    const filterSelect = document.getElementById('filter-status');
    const tableRows = document.querySelectorAll('.inv-row');
    const displayedCount = document.getElementById('displayed-count');

    function applyStatusFilter() {
        const selectedValue = filterSelect.value;
        let visibleCount = 0;

        tableRows.forEach(row => {
            const currentStatus = row.getAttribute('data-current-status');
            if (selectedValue === 'semua' || currentStatus === selectedValue) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        displayedCount.innerText = visibleCount;
    }

    filterSelect.addEventListener('change', applyStatusFilter);
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
