<?php
//Dapat diakses oleh Owner.
//Tampilan daftar data produk.
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>



<?php if (!empty($flashError)):   ?><div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>
<?php if (!empty($flashSuccess)): ?><div class="flash flash-success"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Data Produk</h1>
        <p class="page-subtitle">Kelola seluruh produk yang dijual di toko.</p>
    </div>
    <a href="index.php?page=produk&action=tambah" class="btn btn-primary" id="btn-tambah-produk">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Produk
    </a>
</div>

<div class="card" style="overflow:visible;">
    <div class="card-body" style="padding:0;overflow:visible;">
        <?php if (empty($products)): ?>
            <div class="empty-state" style="margin:0;border:none;border-radius:0">
                <svg viewBox="0 0 24 24" class="empty-icon" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <h3>Belum Ada Produk</h3>
                <p>Tambahkan produk pertama untuk mulai berjualan.</p>
                <a href="index.php?page=produk&action=tambah" class="btn btn-primary">+ Tambah Produk</a>
            </div>
        <?php else: ?>
            <?php
            $grouped = [];
            foreach ($products as $row) {
                $id = $row['id_produk'];
                if (!isset($grouped[$id])) {
                    $grouped[$id] = $row;
                    $grouped[$id]['sizes'] = [];
                }
                if (!empty($row['stok_ukuran'])) {
                    $grouped[$id]['sizes'][$row['stok_ukuran']] = (int)$row['jumlah_stok'];
                }
            }
            ?>
            <table class="inv-table" id="inv-table">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th style="width: 280px;">Tingkat Stok</th>
                        <th>Harga Jual</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grouped as $row): ?>
                    <?php $min = (int)($row['stok_minimum'] ?? 5); ?>
                    <tr class="inv-row" data-id="<?= $row['id_produk'] ?>" data-limit="<?= $min ?>">
                        <!-- SKU -->
                        <td class="inv-sku"><?= htmlspecialchars($row['kode_produk']) ?></td>
                        
                        <!-- Name & Thumbnail -->
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <?= getShoeImageHtml($row['kategori'] ?? '', $row['nama_produk'], $row['foto'] ?? null) ?>
                                <div>
                                    <div class="text-bold" style="color: #000;"><?= htmlspecialchars($row['nama_produk']) ?></div>
                                    <?php if (!empty($row['deskripsi'])): ?>
                                        <div class="text-muted text-sm" style="margin-top: 2px;"><?= htmlspecialchars(mb_substr($row['deskripsi'], 0, 55)) . (mb_strlen($row['deskripsi']) > 55 ? '…' : '') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Category -->
                        <td class="inv-category"><?= htmlspecialchars($row['kategori'] ?? 'Lainnya') ?></td>
                        
                        <!-- Stock Level Progress Bar & Size Pills -->
                        <td>
                            <div class="stock-control-group">
                                <div class="size-selector">
                                    <?php 
                                    $first = true;
                                    foreach ($row['sizes'] as $sz => $qty): 
                                        $activeClass = $first ? 'active' : '';
                                        $first = false;
                                    ?>
                                        <button type="button" 
                                                class="size-pill-btn <?= $activeClass ?>" 
                                                data-size="<?= $sz ?>" 
                                                data-qty="<?= $qty ?>"
                                                onclick="selectRowSize(this, <?= $row['id_produk'] ?>)">
                                            <?= $sz ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <div class="stock-level-wrapper">
                                    <span class="stock-qty-text" id="qty-val-<?= $row['id_produk'] ?>">00</span>
                                    <div class="stock-progress-bg">
                                        <div class="stock-progress-fill" id="bar-val-<?= $row['id_produk'] ?>" style="width: 0%; background-color: #000;"></div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Price -->
                        <td class="text-bold" style="white-space: nowrap;"><?= formatRupiah((int)$row['harga_jual']) ?></td>
                        
                        <!-- Actions -->
                        <td>
                            <div class="action-group">
                                <a href="index.php?page=produk&action=edit&id=<?= $row['id_produk'] ?>" class="btn-tbl btn-tbl-primary" id="edit-<?= $row['id_produk'] ?>">Edit</a>
                                <div class="action-dropdown-wrap">
                                    <button type="button" class="btn-tbl btn-tbl-danger action-dropdown-trigger" id="hapus-<?= $row['id_produk'] ?>">
                                        Hapus <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="10" height="10" style="margin-left:3px"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                    <div class="action-dropdown-menu">
                                        <button type="button" class="action-dropdown-item"
                                                onclick="openHapusUkuranModal(<?= $row['id_produk'] ?>, <?= htmlspecialchars(json_encode($row['sizes']), ENT_QUOTES) ?>, '<?= htmlspecialchars($row['nama_produk']) ?>')">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                            Hapus Ukuran
                                        </button>
                                        <a href="index.php?page=produk&action=hapus&id=<?= $row['id_produk'] ?>" class="action-dropdown-item action-dropdown-item-danger">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                            Hapus Produk
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($showTambahModal)): ?>
<!-- Modal Overlay -->
<div class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h2 class="modal-title">Tambah Produk Baru</h2>
            <a href="index.php?page=produk" class="modal-close-btn">&times;</a>
        </div>
        <div class="modal-body">
            <form method="POST" action="index.php?page=produk&action=tambah" enctype="multipart/form-data" id="form-tambah-modal">
                <div class="modal-form-grid">
                    <!-- Row 1 -->
                    <div class="modal-form-group">
                        <label class="modal-label" for="kode_produk">Kode Produk</label>
                        <input type="text" id="kode_produk" name="kode_produk" class="modal-input" value="SPT-<?= rand(100, 999) ?>" required>
                    </div>
                    <div class="modal-form-group">
                        <label class="modal-label" for="nama_produk">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="modal-input" placeholder="Nama sepatu..." required>
                    </div>

                    <!-- Row 2 -->
                    <div class="modal-form-group full-width">
                        <label class="modal-label" for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="modal-select">
                            <option value="">Pilih Kategori</option>
                            <?php foreach (['Sneakers','Formal','Olahraga','Casual','Sandal','Boots','Lainnya'] as $kat): ?>
                                <option value="<?= $kat ?>"><?= $kat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Row 3 -->
                    <div class="modal-form-group full-width">
                        <label class="modal-label" for="ukuran">Ukuran Tersedia</label>
                        <input type="text" id="ukuran" name="ukuran" class="modal-input" value="" placeholder="Contoh: 38, 39, 40 atau 38-44" required>
                        <span style="font-size:0.72rem;color:#9ca3af;margin-top:5px;">Gunakan koma untuk pisah (38, 39, 40) atau tanda hubung untuk rentang (38-44)</span>
                    </div>

                    <!-- Row 4 -->
                    <div class="modal-form-group full-width">
                        <label class="modal-label" for="harga_jual">Harga Jual (Rp)</label>
                        <div class="currency-input-wrapper">
                            <span class="currency-prefix">Rp</span>
                            <input type="number" id="harga_jual" name="harga_jual" class="modal-input" placeholder="1.000.000" min="1" required>
                        </div>
                    </div>

                    <!-- Row 5: Dynamic size stocks -->
                    <div class="modal-form-group full-width">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                            <label class="modal-label" style="margin-bottom:0;">Stok Awal per Ukuran</label>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <input type="number" id="tambah-ukuran-input" class="modal-input" placeholder="Ukuran" min="1" max="99" style="width:80px;padding:6px 10px;font-size:0.8rem;">
                                <button type="button" id="btn-tambah-ukuran" onclick="tambahUkuranManual()" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;font-size:0.78rem;font-weight:700;border-radius:6px;border:1.5px solid #000;background:#fff;color:#000;cursor:pointer;font-family:inherit;transition:all 0.15s;white-space:nowrap;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                    Tambah Ukuran
                                </button>
                            </div>
                        </div>
                        <div id="stok-ukuran-container" style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                            <!-- Diisi otomatis via JavaScript -->
                        </div>
                        <p id="stok-ukuran-empty" style="font-size:0.8rem;color:#9ca3af;text-align:center;padding:14px 0;display:none;">Isi field "Ukuran Tersedia" di atas untuk menampilkan kolom stok.</p>
                    </div>

                    <!-- Hidden helper fields for ProdukController -->
                    <input type="hidden" name="harga_beli" value="0">
                    <input type="hidden" name="stok_minimum" value="5">
                    <input type="hidden" name="tanggal_masuk" value="<?= date('Y-m-d') ?>">

                    <!-- Row 5 -->
                    <div class="modal-form-group full-width">
                        <label class="modal-label" for="foto">Foto Produk</label>
                        <div class="modal-upload-zone" onclick="document.getElementById('foto').click()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            <span id="upload-zone-text">Upload foto produk (JPG, PNG)</span>
                            <input type="file" id="foto" name="foto" accept="image/*" style="display:none">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <a href="index.php?page=produk" class="modal-btn modal-btn-secondary">Batal</a>
                    <button type="submit" class="modal-btn modal-btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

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

    /* ── Table Styles ── */
    .inv-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        overflow: visible;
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
    .inv-category {
        color: #9ca3af;
        font-weight: 500;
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

    /* ── Modal Dialog Styles ── */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.4);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        z-index: 999;
        overflow-y: auto;
        padding: 40px 16px;
        animation: modalFadeIn 0.25s ease both;
    }
    .modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 620px;
        border-radius: 8px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        overflow: hidden;
        animation: modalSlideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        margin: auto;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px 32px 18px;
    }
    .modal-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #000000;
        letter-spacing: -0.3px;
    }
    .modal-close-btn {
        font-size: 1.8rem;
        color: #9ca3af;
        text-decoration: none;
        transition: color 0.18s;
        line-height: 1;
    }
    .modal-close-btn:hover {
        color: #000000;
    }
    .modal-body {
        padding: 0 32px 32px;
    }
    .modal-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }
    .modal-form-group {
        display: flex;
        flex-direction: column;
    }
    .modal-form-group.full-width {
        grid-column: 1 / -1;
    }
    .modal-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: #000000;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .modal-input, .modal-select {
        font-family: inherit;
        padding: 11px 14px;
        font-size: 0.875rem;
        border-radius: 6px;
        border: 1.5px solid #e5e7eb;
        background: #ffffff;
        color: #000000;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        width: 100%;
        appearance: none;
    }
    .modal-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px;
        padding-right: 40px;
    }
    .modal-input:focus, .modal-select:focus {
        border-color: #000000;
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }
    .modal-input::placeholder {
        color: #d1d5db;
    }
    
    .currency-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .currency-prefix {
        position: absolute;
        left: 14px;
        font-size: 0.875rem;
        color: #9ca3af;
        font-weight: 500;
        pointer-events: none;
    }
    .currency-input-wrapper .modal-input {
        padding-left: 36px;
    }

    .modal-upload-zone {
        border: 1.5px dashed #d1d5db;
        border-radius: 6px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #fafafa;
        transition: border-color 0.2s, background 0.2s;
    }
    .modal-upload-zone:hover {
        border-color: #000000;
        background: #ffffff;
    }
    .modal-upload-zone svg {
        color: #9ca3af;
    }
    .modal-upload-zone span {
        font-size: 0.8rem;
        color: #9ca3af;
        font-weight: 500;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
    }
    .modal-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 24px;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .modal-btn-secondary {
        background: #ffffff;
        color: #000000;
        border: 1.5px solid #d1d5db;
    }
    .modal-btn-secondary:hover {
        border-color: #000000;
        background: #fafafa;
    }
    .modal-btn-primary {
        background: #000000;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .modal-btn-primary:hover {
        background: #1f1f1f;
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        transform: translateY(-1px);
    }
    .modal-btn-primary:active {
        transform: translateY(0);
    }

    @keyframes modalFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes modalSlideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<script>
    // JS Logic for interactive size toggling and calculations per row
    function updateRowStockDisplay(rowId) {
        const row = document.querySelector(`.inv-row[data-id="${rowId}"]`);
        if (!row) return;
        const activeBtn = row.querySelector('.size-pill-btn.active');
        if (!activeBtn) return;

        const qty = parseInt(activeBtn.getAttribute('data-qty')) || 0;
        const limit = parseInt(row.getAttribute('data-limit')) || 5;

        // Update text
        const qtyText = document.getElementById('qty-val-' + rowId);
        if (qtyText) qtyText.innerText = String(qty).padStart(2, '0');

        // Update progress bar width
        const bar = document.getElementById('bar-val-' + rowId);
        if (bar) {
            const percentage = Math.min(100, (qty / 30) * 100);
            bar.style.width = percentage + '%';
            
            // Color mapping
            if (qty === 0) {
                bar.style.backgroundColor = '#e5e7eb';
            } else if (qty <= limit) {
                bar.style.backgroundColor = '#9ca3af';
            } else {
                bar.style.backgroundColor = '#000000';
            }
        }
    }

    function selectRowSize(btn, rowId) {
        const row = document.querySelector(`.inv-row[data-id="${rowId}"]`);
        if (!row) return;
        row.querySelectorAll('.size-pill-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        updateRowStockDisplay(rowId);
    }

    // Initialize all table rows
    document.querySelectorAll('.inv-row').forEach(row => {
        const id = row.getAttribute('data-id');
        updateRowStockDisplay(id);
    });
</script>

<?php if (!empty($showTambahModal)): ?>
<script>
    // ─── Dynamic Size Stock Fields ───────────────────────────────────────

    const ukuranInput   = document.getElementById('ukuran');
    const container     = document.getElementById('stok-ukuran-container');
    const emptyMsg      = document.getElementById('stok-ukuran-empty');
    let   currentSizes  = []; // list of sizes currently rendered

    /**
     * Parse the ukuran field value into a sorted array of unique size numbers.
     * Supports comma-separated lists and dash ranges, e.g. "38, 39" or "38-44".
     */
    function parseSizes(raw) {
        const result = new Set();
        const parts  = raw.split(',').map(s => s.trim()).filter(Boolean);
        parts.forEach(part => {
            if (part.includes('-')) {
                const [a, b] = part.split('-').map(Number);
                if (!isNaN(a) && !isNaN(b) && b >= a && (b - a) <= 30) {
                    for (let i = a; i <= b; i++) result.add(i);
                }
            } else {
                const n = Number(part);
                if (!isNaN(n) && n > 0) result.add(n);
            }
        });
        return [...result].sort((a, b) => a - b);
    }

    /** Render a single size card into the container */
    function renderSizeCard(size) {
        const card = document.createElement('div');
        card.className  = 'stok-size-card';
        card.dataset.size = size;
        card.innerHTML = `
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <label class="modal-label" style="font-size:0.65rem;color:#9ca3af;margin-bottom:0;">SIZE ${size}</label>
                <button type="button" title="Hapus ukuran ${size}"
                    onclick="hapusUkuranCard(${size})"
                    style="width:18px;height:18px;border-radius:50%;border:none;background:#f3f4f6;color:#9ca3af;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;padding:0;font-size:11px;line-height:1;transition:all 0.15s;"
                    onmouseover="this.style.background='#000';this.style.color='#fff';"
                    onmouseout="this.style.background='#f3f4f6';this.style.color='#9ca3af';"
                >&times;</button>
            </div>
            <input type="number" id="stok_size_${size}" name="stok_size[${size}]" class="modal-input"
                   placeholder="0" min="0" value="0" style="padding:8px 10px;">
        `;
        container.appendChild(card);
    }

    /** Rebuild the stok container to match the given sizes array */
    function rebuildStokContainer(sizes) {
        container.innerHTML = '';
        currentSizes = sizes;
        if (sizes.length === 0) {
            emptyMsg.style.display = 'block';
        } else {
            emptyMsg.style.display = 'none';
            sizes.forEach(sz => renderSizeCard(sz));
        }
    }

    /** Remove a single size card without re-parsing the text field */
    function hapusUkuranCard(size) {
        const card = container.querySelector(`.stok-size-card[data-size="${size}"]`);
        if (card) card.remove();
        currentSizes = currentSizes.filter(s => s !== size);

        // Sync the ukuran text field to match remaining cards
        syncUkuranField();

        if (container.children.length === 0) emptyMsg.style.display = 'block';
    }

    /** Add a size manually via the + Tambah Ukuran button */
    function tambahUkuranManual() {
        const manualInput = document.getElementById('tambah-ukuran-input');
        const size = parseInt(manualInput.value, 10);
        if (isNaN(size) || size < 1 || size > 99) {
            manualInput.style.borderColor = '#ef4444';
            setTimeout(() => manualInput.style.borderColor = '', 1500);
            return;
        }
        if (currentSizes.includes(size)) {
            manualInput.style.borderColor = '#f59e0b';
            setTimeout(() => manualInput.style.borderColor = '', 1500);
            manualInput.value = '';
            return;
        }
        currentSizes.push(size);
        currentSizes.sort((a, b) => a - b);
        manualInput.value = '';
        // Re-render all to keep order, preserving existing values
        const existingVals = {};
        container.querySelectorAll('.stok-size-card').forEach(card => {
            existingVals[card.dataset.size] = card.querySelector('input[type=number]').value;
        });
        container.innerHTML = '';
        emptyMsg.style.display = 'none';
        currentSizes.forEach(sz => {
            renderSizeCard(sz);
            if (existingVals[sz] !== undefined) {
                document.getElementById(`stok_size_${sz}`).value = existingVals[sz];
            }
        });
        syncUkuranField();
    }

    /** Update the ukuran text field to reflect the currently shown cards */
    function syncUkuranField() {
        ukuranInput.value = currentSizes.join(', ');
    }

    // ─── Initial render + live update ────────────────────────────────────
    rebuildStokContainer(parseSizes(ukuranInput.value));

    let debounceTimer;
    ukuranInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            // Preserve entered stok values before rebuilding
            const savedVals = {};
            container.querySelectorAll('.stok-size-card').forEach(card => {
                savedVals[card.dataset.size] = card.querySelector('input[type=number]').value;
            });
            const newSizes = parseSizes(ukuranInput.value);
            rebuildStokContainer(newSizes);
            // Restore values for sizes that survived
            newSizes.forEach(sz => {
                if (savedVals[sz] !== undefined) {
                    const inp = document.getElementById(`stok_size_${sz}`);
                    if (inp) inp.value = savedVals[sz];
                }
            });
        }, 400);
    });

    // Allow pressing Enter in the manual size input
    document.getElementById('tambah-ukuran-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); tambahUkuranManual(); }
    });

    // ─── Upload zone label ────────────────────────────────────────────────
    const fileInput = document.getElementById('foto');
    const uploadText = document.getElementById('upload-zone-text');
    if (fileInput && uploadText) {
        fileInput.addEventListener('change', function() {
            if (fileInput.files.length > 0) {
                uploadText.innerText = 'Foto terpilih: ' + fileInput.files[0].name;
                uploadText.style.color = '#000000';
            } else {
                uploadText.innerText = 'Upload foto produk (JPG, PNG)';
                uploadText.style.color = '#9ca3af';
            }
        });
    }

    // ─── Form submit guard ─────────────────────────────────────────────────
    document.getElementById('form-tambah-modal').addEventListener('submit', function(e) {
        if (currentSizes.length === 0) {
            e.preventDefault();
            const emptyEl = document.getElementById('stok-ukuran-empty');
            emptyEl.style.display = 'block';
            emptyEl.style.color = '#ef4444';
            emptyEl.textContent = '⚠ Tambahkan minimal satu ukuran sebelum menyimpan produk.';
            ukuranInput.style.borderColor = '#ef4444';
            ukuranInput.focus();
            setTimeout(() => {
                ukuranInput.style.borderColor = '';
                emptyEl.style.color = '#9ca3af';
                emptyEl.textContent = 'Isi field "Ukuran Tersedia" di atas untuk menampilkan kolom stok.';
            }, 3000);
            return;
        }
        // Sync ukuran field one last time before submit
        syncUkuranField();
    });
</script>

<style>
    /* Grid kolom stok ukuran — responsif */
    #stok-ukuran-container {
        grid-template-columns: repeat(4, 1fr);
    }
    @media (max-width: 480px) {
        #stok-ukuran-container { grid-template-columns: repeat(2, 1fr); }
    }
    .stok-size-card {
        background: #fafafa;
        border: 1.5px solid #f3f4f6;
        border-radius: 8px;
        padding: 10px 10px 8px;
        transition: border-color 0.15s;
    }
    .stok-size-card:hover { border-color: #e5e7eb; }
    .stok-size-card .modal-input {
        border-color: #e5e7eb;
        background: #fff;
    }
    .stok-size-card .modal-input:focus {
        border-color: #000;
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }
    #btn-tambah-ukuran:hover {
        background: #000 !important;
        color: #fff !important;
    }
</style>
<?php endif; ?>

<!-- ── Modal: Hapus Ukuran ── -->
<div class="modal-overlay" id="modal-hapus-ukuran" style="display:none;">
    <div class="modal-card" style="max-width:480px;max-height:90vh;overflow-y:auto;">
        <div class="modal-header">
            <h2 class="modal-title">Hapus Ukuran</h2>
            <button type="button" class="modal-close-btn" onclick="closeHapusUkuranModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p id="hapus-ukuran-desc" style="font-size:0.85rem;color:#6b7280;margin-bottom:20px;"></p>
            <form method="POST" id="form-hapus-ukuran" action="index.php?page=produk&action=hapus_ukuran">
                <input type="hidden" name="id_produk" id="hapus-ukuran-id">
                <div style="margin-bottom:20px;">
                    <label class="modal-label" style="margin-bottom:10px;display:block;">Pilih Ukuran yang Ingin Dihapus</label>
                    <div id="hapus-ukuran-sizes" style="display:flex;flex-wrap:wrap;gap:10px;"></div>
                </div>
                <div class="modal-footer" style="margin-top:0;">
                    <button type="button" class="modal-btn modal-btn-secondary" onclick="closeHapusUkuranModal()">Batal</button>
                    <button type="submit" class="modal-btn" id="btn-hapus-ukuran-submit"
                            style="background:#000;color:#fff;opacity:0.4;cursor:not-allowed;"
                            disabled>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                        Hapus Ukuran Ini
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Action Dropdown */
    .action-dropdown-wrap { position: relative; display: inline-block; }
    .action-dropdown-menu {
        position: absolute; right: 0; top: calc(100% + 4px); z-index: 100;
        background: #fff; border: 1.5px solid #e5e7eb; border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.1); min-width: 170px;
        display: none; flex-direction: column; overflow: hidden;
    }
    .action-dropdown-wrap:hover .action-dropdown-menu,
    .action-dropdown-wrap.open .action-dropdown-menu { display: flex; }
    .action-dropdown-item {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 14px; font-size: 0.8rem; font-weight: 600;
        color: #374151; text-decoration: none; cursor: pointer;
        background: none; border: none; font-family: inherit;
        transition: background 0.12s;
        text-align: left; width: 100%;
    }
    .action-dropdown-item:hover { background: #f9fafb; }
    .action-dropdown-item-danger { color: #dc2626; }
    .action-dropdown-item-danger:hover { background: #fff1f1; }

    /* Size radio pills for modal */
    .sz-radio-label {
        display: inline-flex; align-items: center; justify-content: center;
        width: 48px; height: 36px; border-radius: 6px;
        border: 1.5px solid #e5e7eb; font-size: 0.82rem; font-weight: 700;
        color: #374151; cursor: pointer; transition: all 0.15s;
        user-select: none;
    }
    .sz-radio-label:hover { border-color: #000; color: #000; }
    .sz-radio-input:checked + .sz-radio-label { background: #000; color: #fff; border-color: #000; }
    .sz-radio-input { display: none; }
</style>

<script>
    // Dropdown toggle
    document.querySelectorAll('.action-dropdown-trigger').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            const wrap = btn.closest('.action-dropdown-wrap');
            const isOpen = wrap.classList.contains('open');
            document.querySelectorAll('.action-dropdown-wrap').forEach(w => w.classList.remove('open'));
            if (!isOpen) wrap.classList.add('open');
        });
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('.action-dropdown-wrap').forEach(w => w.classList.remove('open'));
    });

    function openHapusUkuranModal(idProduk, sizes, namaProduk) {
        document.getElementById('hapus-ukuran-id').value = idProduk;
        document.getElementById('hapus-ukuran-desc').textContent =
            `Pilih ukuran yang ingin dihapus dari "${namaProduk}". Ukuran yang dihapus tidak bisa dikembalikan.`;

        const container = document.getElementById('hapus-ukuran-sizes');
        container.innerHTML = '';
        Object.entries(sizes).forEach(([sz, qty]) => {
            const uid = `sz-${idProduk}-${sz}`;
            container.innerHTML += `
                <div>
                    <input type="radio" name="ukuran" id="${uid}" value="${sz}" class="sz-radio-input" onchange="onSzRadioChange()">
                    <label for="${uid}" class="sz-radio-label" title="Stok: ${qty}">${sz}</label>
                </div>`;
        });

        const submitBtn = document.getElementById('btn-hapus-ukuran-submit');
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.4';
        submitBtn.style.cursor = 'not-allowed';

        document.getElementById('modal-hapus-ukuran').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function onSzRadioChange() {
        const submitBtn = document.getElementById('btn-hapus-ukuran-submit');
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        submitBtn.style.cursor = 'pointer';
    }

    function closeHapusUkuranModal() {
        document.getElementById('modal-hapus-ukuran').style.display = 'none';
        document.body.style.overflow = '';
    }

    document.getElementById('modal-hapus-ukuran').addEventListener('click', e => {
        if (e.target === e.currentTarget) closeHapusUkuranModal();
    });

    document.getElementById('form-hapus-ukuran').addEventListener('submit', e => {
        const checked = document.querySelector('#hapus-ukuran-sizes input[type=radio]:checked');
        if (!checked) { e.preventDefault(); alert('Pilih ukuran terlebih dahulu.'); }
    });
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

