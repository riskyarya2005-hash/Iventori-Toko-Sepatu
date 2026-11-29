<?php
/**
 * views/stok/form.php — Form Update Stok (Minimalist & Modern Redesign)
 */
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';

$firstRow = $stok[0];
$min      = (int)$firstRow['stok_minimum'];
$idProduk = (int)$firstRow['id_produk'];

$sizesMap = [];
foreach ($stok as $item) {
    $sizesMap[$item['ukuran']] = (int)$item['jumlah_stok'];
}
ksort($sizesMap);

$totalStok = array_sum($sizesMap);
?>

<?php if (!empty($flashError)): ?>
    <div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div>
<?php endif; ?>
<?php if (!empty($flashSuccess)): ?>
    <div class="flash flash-success"><?= htmlspecialchars($flashSuccess) ?></div>
<?php endif; ?>

<!-- ── Page Header & Breadcrumb ── -->
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
            <a href="index.php?page=stok" style="display:inline-flex;align-items:center;gap:5px;font-size:0.78rem;font-weight:600;color:var(--text-muted);text-decoration:none;transition:color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-muted)'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="13" height="13"><polyline points="15 18 9 12 15 6"/></svg>
                Kelola Stok
            </a>
            <span style="color:var(--border-color);font-size:0.75rem;">/</span>
            <span style="font-size:0.78rem;font-weight:600;color:var(--text-secondary);"><?= htmlspecialchars($firstRow['nama_produk']) ?></span>
        </div>
        <h1 class="page-title" style="font-size:1.35rem;">Update Stok</h1>
    </div>
    <a href="index.php?page=stok" class="btn btn-secondary" style="font-size:0.82rem;padding:8px 16px;">← Kembali</a>
</div>

<!-- ── Product Hero Summary Card ── -->
<div class="st-hero-card">
    <div class="st-hero-main">
        <div class="st-hero-thumb">
            <?= getShoeImageHtml($firstRow['kategori'] ?? '', $firstRow['nama_produk'], $firstRow['foto'] ?? null) ?>
        </div>
        <div class="st-hero-details">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
                <h2 class="st-hero-title"><?= htmlspecialchars($firstRow['nama_produk']) ?></h2>
                <span class="st-sku-pill"><?= htmlspecialchars($firstRow['kode_produk']) ?></span>
            </div>
            <div class="st-hero-meta">
                <span class="st-cat-badge"><?= htmlspecialchars($firstRow['kategori'] ?? 'Lainnya') ?></span>
                <span class="st-meta-sep">•</span>
                <span style="font-size:0.78rem;color:var(--text-muted);">Batas Min. Stok: <strong><?= $min ?> pcs</strong>/ukuran</span>
            </div>
        </div>
    </div>

    <div class="st-hero-stats">
        <div class="st-stat-box">
            <span class="st-stat-number"><?= count($sizesMap) ?></span>
            <span class="st-stat-label">Ukuran</span>
        </div>
        <div class="st-stat-divider"></div>
        <div class="st-stat-box">
            <span class="st-stat-number"><?= $totalStok ?> <small style="font-size:0.75rem;font-weight:600;color:var(--text-muted);">pcs</small></span>
            <span class="st-stat-label">Total Stok</span>
        </div>
        <div class="st-stat-divider"></div>
        <div class="st-stat-box">
            <span class="st-stat-number" style="font-size:0.95rem;font-weight:700;"><?= htmlspecialchars($firstRow['lokasi_gudang'] ?? '—') ?></span>
            <span class="st-stat-label">Lokasi Gudang</span>
        </div>
    </div>
</div>

<!-- ── Grid Content Layout ── -->
<div class="st-grid-layout">

    <!-- ══ MAIN COLUMN: Ubah Jumlah Stok ══ -->
    <div class="st-main-col">
        <div class="st-card">
            <div class="st-card-header">
                <div class="st-section-tag">Penyesuaian Stok</div>
                <h3 class="st-card-title">Ubah Jumlah Stok</h3>
                <p class="st-card-desc">Masukkan selisih (+/−) untuk memperbarui stok per ukuran.</p>
            </div>

            <form method="POST" action="index.php?page=stok&action=update&id=<?= $idProduk ?>">
                
                <div class="st-field-group" style="margin-bottom: 22px;">
                    <label class="st-label" for="lokasi_gudang">Lokasi Penyimpanan Gudang</label>
                    <div style="position:relative;">
                        <input type="text" id="lokasi_gudang" name="lokasi_gudang"
                               class="st-input"
                               value="<?= htmlspecialchars($firstRow['lokasi_gudang'] ?? '') ?>"
                               placeholder="Contoh: Rak A-1, Gudang Utama">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none;">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                </div>

                <!-- Table Penyesuaian Ukuran -->
                <div class="st-table-container">
                    <table class="st-table">
                        <thead>
                            <tr>
                                <th style="width:15%;">Ukuran</th>
                                <th style="width:28%;">Stok Saat Ini</th>
                                <th style="width:32%;">Perubahan (+ / −)</th>
                                <th style="width:25%;text-align:right;">Hasil Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sizesMap as $sz => $qty): ?>
                            <?php
                                $statusCls = $qty === 0 ? 'st-pill-zero' : ($qty <= $min ? 'st-pill-low' : 'st-pill-ok');
                            ?>
                            <tr>
                                <td>
                                    <span class="st-size-badge"><?= $sz ?></span>
                                </td>
                                <td>
                                    <span class="st-qty-pill <?= $statusCls ?>">
                                        <?= $qty ?> pcs
                                    </span>
                                </td>
                                <td>
                                    <div class="st-input-delta-wrap">
                                        <input type="number" id="selisih_<?= $sz ?>"
                                               name="selisih[<?= $sz ?>]" value="0"
                                               class="st-input-delta"
                                               onchange="updatePreview('<?= $sz ?>', <?= $qty ?>, <?= $min ?>)"
                                               oninput="updatePreview('<?= $sz ?>', <?= $qty ?>, <?= $min ?>)">
                                    </div>
                                </td>
                                <td style="text-align:right;">
                                    <span id="preview-<?= $sz ?>" class="st-preview-val st-preview-ok">
                                        <?= $qty ?> pcs
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="st-form-actions">
                    <a href="index.php?page=stok" class="st-btn-secondary">Batal</a>
                    <button type="submit" class="st-btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ══ SIDE COLUMN: Extra Actions ══ -->
    <div class="st-side-col">

        <!-- ─ Section: Tambah Ukuran Baru ─ -->
        <div class="st-card">
            <div class="st-card-header">
                <div class="st-section-tag">Variasi Baru</div>
                <h3 class="st-card-title">Tambah Ukuran</h3>
                <p class="st-card-desc">Tambahkan ukuran baru yang belum terdaftar untuk produk ini.</p>
            </div>

            <form method="POST" action="index.php?page=stok&action=tambah_ukuran&id=<?= $idProduk ?>" style="padding: 20px 22px;">
                <div style="display:flex;flex-direction:column;gap:14px;margin-bottom:18px;">
                    <div class="st-field-group">
                        <label class="st-label" for="new-ukuran">Nomor Ukuran</label>
                        <input type="text" id="new-ukuran" name="ukuran" class="st-input"
                               placeholder="mis. 42, 43, 44" required>
                    </div>

                    <div class="st-field-group">
                        <label class="st-label" for="new-qty">Stok Awal</label>
                        <input type="number" id="new-qty" name="jumlah_stok" class="st-input"
                               placeholder="0" min="0" value="0" required>
                    </div>
                </div>

                <button type="submit" class="st-btn-action" style="width:100%;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Tambah Ukuran Baru
                </button>
            </form>
        </div>

        <!-- ─ Section: Hapus Ukuran ─ -->
        <div class="st-card">
            <div class="st-card-header">
                <div class="st-section-tag" style="color:var(--danger);">Manajemen Ukuran</div>
                <h3 class="st-card-title">Hapus Ukuran</h3>
                <p class="st-card-desc">Pilih ukuran yang ingin dihapus secara permanen dari sistem.</p>
            </div>

            <form method="POST" action="index.php?page=stok&action=hapus_ukuran&id=<?= $idProduk ?>"
                  onsubmit="return confirm('Hapus ukuran ini? Tindakan ini tidak dapat dibatalkan.')"
                  style="padding: 20px 22px;">
                
                <div class="st-del-grid">
                    <?php foreach ($sizesMap as $sz => $qty): ?>
                    <label class="st-del-chip">
                        <input type="radio" name="ukuran" value="<?= $sz ?>" class="st-del-radio"
                               onchange="enableDeleteBtn()">
                        <span class="st-del-chip-body">
                            <span class="st-del-num"><?= $sz ?></span>
                            <span class="st-del-qty"><?= $qty ?> pcs</span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top: 18px;">
                    <button type="submit" id="btn-del" class="st-btn-danger" style="width:100%;" disabled>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14H6L5 6"/>
                        </svg>
                        Hapus Ukuran Terpilih
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<style>
/* ── Modern Design Tokens Integration ── */
.st-hero-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
    box-shadow: var(--shadow-xs);
}

.st-hero-main {
    display: flex;
    align-items: center;
    gap: 16px;
}

.st-hero-thumb .shoe-thumbnail {
    width: 56px !important;
    height: 56px !important;
    border-radius: 10px !important;
    margin-right: 0 !important;
    flex-shrink: 0;
}

.st-hero-title {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0;
    letter-spacing: -0.3px;
}

.st-sku-pill {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    font-family: 'Courier New', monospace;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 5px;
}

.st-hero-meta {
    display: flex;
    align-items: center;
    gap: 8px;
}

.st-cat-badge {
    background: var(--accent);
    color: #ffffff;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 3px 8px;
    border-radius: 4px;
}

.st-meta-sep {
    color: var(--border-color);
}

.st-hero-stats {
    display: flex;
    align-items: center;
    gap: 20px;
}

.st-stat-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.st-stat-number {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.2;
}

.st-stat-label {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--text-muted);
    margin-top: 3px;
}

.st-stat-divider {
    width: 1px;
    height: 32px;
    background: var(--border-color);
}

/* ── Grid Layout ── */
.st-grid-layout {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    align-items: start;
}

/* ── Cards ── */
.st-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    box-shadow: var(--shadow-xs);
    overflow: hidden;
    margin-bottom: 20px;
}

.st-card-header {
    padding: 20px 22px 16px;
    border-bottom: 1px solid var(--border-color);
}

.st-section-tag {
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-muted);
    margin-bottom: 4px;
}

.st-card-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0 0 4px 0;
    letter-spacing: -0.2px;
}

.st-card-desc {
    font-size: 0.78rem;
    color: var(--text-muted);
    margin: 0;
}

/* ── Forms & Inputs ── */
.st-card form {
    padding: 20px 22px;
}

.st-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.st-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--text-secondary);
}

.st-input {
    font-family: var(--font);
    font-size: 0.875rem;
    padding: 9px 12px;
    border: 1.5px solid var(--border-color);
    border-radius: 7px;
    background: var(--bg-secondary);
    color: var(--text-primary);
    outline: none;
    transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
    width: 100%;
}

.st-input:focus {
    border-color: var(--accent);
    background: var(--bg-card);
    box-shadow: 0 0 0 3px var(--accent-glow);
}

.st-input::placeholder {
    color: var(--text-muted);
}

/* ── Table Styling ── */
.st-table-container {
    border: 1px solid var(--border-color);
    border-radius: 9px;
    overflow: hidden;
    margin-bottom: 22px;
}

.st-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.st-table th {
    font-size: 0.66rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-muted);
    padding: 12px 16px;
    background: var(--bg-secondary);
    border-bottom: 1px solid var(--border-color);
}

.st-table td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--border-color);
    font-size: 0.85rem;
    vertical-align: middle;
}

.st-table tr:last-child td {
    border-bottom: none;
}

.st-table tbody tr {
    transition: background 0.15s;
}

.st-table tbody tr:hover {
    background: var(--bg-secondary);
}

.st-size-badge {
    font-size: 0.9rem;
    font-weight: 800;
    color: var(--text-primary);
}

/* Status Pills */
.st-qty-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 5px;
    font-size: 0.78rem;
    font-weight: 700;
}

.st-pill-ok {
    background: var(--success-bg);
    color: var(--success);
    border: 1px solid var(--success-border);
}

.st-pill-low {
    background: var(--warning-bg);
    color: var(--warning);
    border: 1px solid var(--warning-border);
}

.st-pill-zero {
    background: var(--bg-secondary);
    color: var(--text-muted);
    border: 1px solid var(--border-color);
}

.st-input-delta-wrap {
    display: flex;
    align-items: center;
}

.st-input-delta {
    width: 90px;
    font-family: var(--font);
    font-size: 0.9rem;
    font-weight: 700;
    text-align: center;
    padding: 7px 10px;
    border: 1.5px solid var(--border-color);
    border-radius: 7px;
    background: var(--bg-card);
    color: var(--text-primary);
    outline: none;
    transition: border-color 0.18s, box-shadow 0.18s;
}

.st-input-delta:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-glow);
}

.st-preview-val {
    font-size: 0.85rem;
    font-weight: 800;
}

.st-preview-ok { color: var(--success); }
.st-preview-low { color: var(--warning); }
.st-preview-zero { color: var(--text-muted); }
.st-preview-error { color: var(--danger); }

/* ── Buttons & Actions ── */
.st-form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid var(--border-color);
}

.st-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 20px;
    background: var(--accent);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-family: var(--font);
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: 0 2px 8px var(--accent-glow);
}

.st-btn-primary:hover {
    background: var(--accent-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-accent);
}

.st-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 18px;
    background: transparent;
    color: var(--text-secondary);
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    font-family: var(--font);
    font-size: 0.84rem;
    font-weight: 500;
    text-decoration: none;
    transition: var(--transition);
}

.st-btn-secondary:hover {
    background: var(--bg-secondary);
    color: var(--text-primary);
    border-color: var(--text-secondary);
}

.st-btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 18px;
    background: var(--accent);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-family: var(--font);
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.st-btn-action:hover {
    background: var(--accent-hover);
    transform: translateY(-1px);
}

/* ── Delete Size Chips ── */
.st-del-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(68px, 1fr));
    gap: 8px;
}

.st-del-radio {
    display: none;
}

.st-del-chip {
    cursor: pointer;
    user-select: none;
}

.st-del-chip-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 8px 6px;
    background: var(--bg-secondary);
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    transition: all 0.18s;
}

.st-del-chip:hover .st-del-chip-body {
    border-color: var(--danger);
    background: var(--danger-bg);
}

.st-del-radio:checked + .st-del-chip-body {
    background: var(--danger);
    border-color: var(--danger);
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.25);
}

.st-del-num {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.2;
}

.st-del-qty {
    font-size: 0.65rem;
    font-weight: 600;
    color: var(--text-muted);
}

.st-del-radio:checked + .st-del-chip-body .st-del-num,
.st-del-radio:checked + .st-del-chip-body .st-del-qty {
    color: #ffffff;
}

.st-btn-danger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 18px;
    background: var(--danger);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-family: var(--font);
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.st-btn-danger:disabled {
    opacity: 0.45;
    cursor: not-allowed;
    background: var(--border-color);
    color: var(--text-muted);
}

.st-btn-danger:not(:disabled):hover {
    background: #dc2626;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

/* ── Responsive ── */
@media (max-width: 900px) {
    .st-grid-layout {
        grid-template-columns: 1fr;
    }
    .st-hero-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .st-hero-stats {
        width: 100%;
        justify-content: space-around;
        padding-top: 14px;
        border-top: 1px solid var(--border-color);
    }
}
</style>

<script>
    function updatePreview(sz, current, minVal) {
        const deltaInput = document.getElementById('selisih_' + sz);
        if (!deltaInput) return;
        
        const delta  = parseInt(deltaInput.value) || 0;
        const newVal = current + delta;
        const el     = document.getElementById('preview-' + sz);
        if (!el) return;

        if (newVal < 0) {
            el.textContent = 'Tidak valid';
            el.className   = 'st-preview-val st-preview-error';
        } else {
            el.textContent = newVal + ' pcs';
            if (newVal === 0) {
                el.className = 'st-preview-val st-preview-zero';
            } else if (newVal <= minVal) {
                el.className = 'st-preview-val st-preview-low';
            } else {
                el.className = 'st-preview-val st-preview-ok';
            }
        }
    }

    function enableDeleteBtn() {
        const btn = document.getElementById('btn-del');
        if (btn) btn.disabled = false;
    }
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
