<?php
//Dapat diakses oleh Owner.
//Form edit data produk.
$isEdit = ($action === 'edit') && !empty($produk);
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<?php if (!empty($flashError)): ?>
    <div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div>
<?php endif; ?>

<!-- ── Page Header ── -->
<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
            <a href="index.php?page=produk" style="display:inline-flex;align-items:center;gap:5px;font-size:0.78rem;font-weight:600;color:var(--text-muted);text-decoration:none;transition:color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-muted)'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="13" height="13"><polyline points="15 18 9 12 15 6"/></svg>
                Produk
            </a>
            <span style="color:var(--border-color);font-size:0.75rem;">/</span>
            <span style="font-size:0.78rem;font-weight:600;color:var(--text-secondary);"><?= $isEdit ? htmlspecialchars($produk['nama_produk']) : 'Tambah Baru' ?></span>
        </div>
        <h1 class="page-title" style="font-size:1.35rem;"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
    </div>
</div>

<!-- ── Main Form Layout ── -->
<form method="POST" action="index.php?page=produk&action=<?= $isEdit ? 'edit&id=' . $produk['id_produk'] : 'tambah' ?>" enctype="multipart/form-data" id="form-produk">

    <div class="ep-layout">

        <!-- ══ LEFT: Photo Panel ══ -->
        <div class="ep-photo-panel">
            <div class="ep-section-label">Foto Produk</div>

            <div class="ep-photo-box" id="ep-photo-box" onclick="document.getElementById('foto').click()">
                <?php if (!empty($produk['foto'])): ?>
                    <img src="<?= htmlspecialchars($produk['foto']) ?>" alt="Foto Produk" id="ep-photo-preview" class="ep-photo-img">
                    <div class="ep-photo-hover-overlay">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <span>Ganti Foto</span>
                    </div>
                <?php else: ?>
                    <img src="" alt="" id="ep-photo-preview" class="ep-photo-img" style="display:none;">
                    <div class="ep-photo-placeholder" id="ep-photo-placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="36" height="36"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <span>Upload Foto</span>
                        <span style="font-size:0.72rem;">JPG, PNG — maks 5MB</span>
                    </div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto" accept="image/*" style="display:none;">
            </div>

            <!-- SKU badge -->
            <div class="ep-sku-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/></svg>
                <?= htmlspecialchars($produk['kode_produk'] ?? '—') ?>
            </div>

            <!-- Category tag -->
            <?php if (!empty($produk['kategori'])): ?>
            <div class="ep-cat-tag"><?= htmlspecialchars($produk['kategori']) ?></div>
            <?php endif; ?>

            <!-- Save button (desktop panel) -->
            <button type="submit" class="ep-save-btn" id="ep-save-desktop">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Perubahan
            </button>
            <a href="index.php?page=produk" class="ep-cancel-btn">Batal</a>
        </div>

        <!-- ══ RIGHT: Fields ══ -->
        <div class="ep-fields">

            <!-- ─ Section: Informasi Dasar ─ -->
            <div class="ep-section">
                <div class="ep-section-label">Informasi Dasar</div>
                <div class="ep-fields-grid">

                    <div class="ep-field">
                        <label class="ep-label" for="nama_produk">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="ep-input"
                               placeholder="Nama sepatu..."
                               value="<?= htmlspecialchars($produk['nama_produk'] ?? '') ?>" required>
                    </div>

                    <div class="ep-field">
                        <label class="ep-label" for="kategori">Kategori</label>
                        <div class="ep-select-wrap">
                            <select id="kategori" name="kategori" class="ep-select">
                                <option value="">Pilih Kategori</option>
                                <?php foreach (['Sneakers','Formal','Olahraga','Casual','Sandal','Boots','Lainnya'] as $kat): ?>
                                    <option value="<?= $kat ?>" <?= (($produk['kategori'] ?? '') === $kat) ? 'selected' : '' ?>><?= $kat ?></option>
                                <?php endforeach; ?>
                            </select>
                            <svg class="ep-select-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>

                    <div class="ep-field ep-full">
                        <label class="ep-label" for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="ep-input ep-textarea"
                                  placeholder="Deskripsi singkat produk..."><?= htmlspecialchars($produk['deskripsi'] ?? '') ?></textarea>
                    </div>

                </div>
            </div>

            <!-- ─ Section: Harga ─ -->
            <div class="ep-section">
                <div class="ep-section-label">Harga</div>
                <div class="ep-fields-grid">

                    <div class="ep-field">
                        <label class="ep-label" for="harga_jual">Harga Jual</label>
                        <div class="ep-currency-wrap">
                            <span class="ep-currency-prefix">Rp</span>
                            <input type="number" id="harga_jual" name="harga_jual" class="ep-input ep-currency-input"
                                   placeholder="0" value="<?= (int)($produk['harga_jual'] ?? 0) ?>" min="1" required>
                        </div>
                    </div>

                    <div class="ep-field">
                        <label class="ep-label" for="harga_beli">Harga Beli</label>
                        <div class="ep-currency-wrap">
                            <span class="ep-currency-prefix">Rp</span>
                            <input type="number" id="harga_beli" name="harga_beli" class="ep-input ep-currency-input"
                                   placeholder="0" value="<?= (int)($produk['harga_beli'] ?? 0) ?>" min="0">
                        </div>
                    </div>

                </div>
            </div>

            <!-- ─ Section: Stok & Ukuran ─ -->
            <div class="ep-section">
                <div class="ep-section-label">Stok & Ukuran</div>
                <div class="ep-fields-grid">

                    <div class="ep-field">
                        <label class="ep-label" for="stok_minimum">Stok Minimum</label>
                        <input type="number" id="stok_minimum" name="stok_minimum" class="ep-input"
                               placeholder="5" value="<?= (int)($produk['stok_minimum'] ?? 5) ?>" min="0">
                        <span class="ep-hint">Peringatan stok rendah muncul di bawah nilai ini.</span>
                    </div>

                    <div class="ep-field">
                        <label class="ep-label" for="tanggal_masuk">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="ep-input"
                               value="<?= htmlspecialchars($produk['tanggal_masuk'] ?? date('Y-m-d')) ?>">
                    </div>

                </div>

                <?php if ($isEdit): ?>
                <!-- ─ Ukuran Manager ─ -->
                <div class="ep-ukuran-manager">
                    <div class="ep-ukuran-header">
                        <span class="ep-ukuran-title">Ukuran & Stok</span>
                        <span class="ep-ukuran-count"><?= count($produkSizes ?? []) ?> ukuran</span>
                    </div>

                    <!-- List ukuran yang ada -->
                    <?php if (!empty($produkSizes)): ?>
                    <div class="ep-size-list">
                        <?php foreach ($produkSizes as $sz): ?>
                        <div class="ep-size-row">
                            <div class="ep-size-pill">
                                <span class="ep-size-num"><?= htmlspecialchars($sz['ukuran']) ?></span>
                                <span class="ep-size-stok"><?= (int)$sz['jumlah_stok'] ?> pcs</span>
                            </div>
                            <form method="POST" action="index.php?page=produk&action=hapus_ukuran"
                                  onsubmit="return confirm('Hapus ukuran <?= htmlspecialchars($sz['ukuran']) ?> dari produk ini?')"
                                  style="display:inline;">
                                <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
                                <input type="hidden" name="ukuran" value="<?= htmlspecialchars($sz['ukuran']) ?>">
                                <input type="hidden" name="return_edit" value="1">
                                <button type="submit" class="ep-size-del-btn" title="Hapus ukuran <?= htmlspecialchars($sz['ukuran']) ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="11" height="11"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="ep-hint" style="margin-top:8px;padding:10px 0;text-align:center;">Belum ada ukuran terdaftar.</p>
                    <?php endif; ?>

                    <!-- Tambah ukuran baru -->
                    <div class="ep-add-size-wrap">
                        <div class="ep-add-size-label">Tambah Ukuran Baru</div>
                        <form method="POST" action="index.php?page=produk&action=tambah_ukuran" class="ep-add-size-form">
                            <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
                            <div class="ep-add-size-inputs">
                                <div class="ep-add-size-field">
                                    <label class="ep-label">Ukuran</label>
                                    <input type="number" name="ukuran_baru" class="ep-input ep-add-sz-input"
                                           placeholder="mis. 45" min="1" max="99" required>
                                </div>
                                <div class="ep-add-size-field">
                                    <label class="ep-label">Stok Awal</label>
                                    <input type="number" name="stok_baru" class="ep-input ep-add-sz-input"
                                           placeholder="0" min="0" value="0">
                                </div>
                                <div class="ep-add-size-field ep-add-size-btn-field">
                                    <label class="ep-label" style="visibility:hidden;">-</label>
                                    <button type="submit" class="ep-add-size-btn">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="13" height="13"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

            </div>

        </div><!-- /.ep-fields -->
    </div><!-- /.ep-layout -->

    <!-- ── Sticky Bottom Bar (mobile / fallback) ── -->
    <div class="ep-sticky-bar">
        <a href="index.php?page=produk" class="ep-cancel-btn-bar">Batal</a>
        <button type="submit" class="ep-save-btn-bar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Simpan Perubahan
        </button>
    </div>

</form>

<style>
/* ── Edit Produk Layout ─────────────────────────────────────────────── */
.ep-layout {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 20px;
    align-items: start;
}

/* ── Photo Panel ─────────────────────────────────────────────────────── */
.ep-photo-panel {
    display: flex;
    flex-direction: column;
    gap: 10px;
    position: sticky;
    top: 24px;
}

.ep-photo-box {
    width: 100%;
    aspect-ratio: 1 / 1;
    background: var(--bg-card);
    border: 1.5px solid var(--border-color);
    border-radius: 12px;
    cursor: pointer;
    overflow: hidden;
    position: relative;
    transition: border-color 0.2s, box-shadow 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ep-photo-box:hover {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-glow);
}

.ep-photo-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 12px;
    display: block;
}

.ep-photo-hover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: #fff;
    font-size: 0.8rem;
    font-weight: 600;
    opacity: 0;
    transition: opacity 0.2s;
    border-radius: 10px;
}
.ep-photo-box:hover .ep-photo-hover-overlay { opacity: 1; }

.ep-photo-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: var(--text-muted);
    font-size: 0.8rem;
    font-weight: 500;
    text-align: center;
    padding: 20px;
}

.ep-sku-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.3px;
    padding: 5px 10px;
    border-radius: 6px;
    font-family: 'Courier New', monospace;
    text-align: center;
    justify-content: center;
}

.ep-cat-tag {
    background: var(--accent);
    color: #fff;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 4px;
    text-align: center;
}

.ep-save-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    padding: 11px 16px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-family: var(--font);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    margin-top: 4px;
    box-shadow: 0 2px 8px var(--accent-glow);
}
.ep-save-btn:hover {
    background: var(--accent-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-accent);
}
.ep-save-btn:active { transform: translateY(0); }

.ep-cancel-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 9px 16px;
    background: transparent;
    color: var(--text-muted);
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
}
.ep-cancel-btn:hover {
    color: var(--text-primary);
    border-color: var(--text-secondary);
    background: var(--bg-secondary);
}

/* ── Field Area ───────────────────────────────────────────────────────── */
.ep-fields {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.ep-section {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px 22px;
    box-shadow: var(--shadow-xs);
}

.ep-section-label {
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-muted);
    margin-bottom: 16px;
}

/* also use for photo panel */
.ep-photo-panel > .ep-section-label {
    margin-bottom: 0;
}

.ep-fields-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.ep-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.ep-full {
    grid-column: 1 / -1;
}

.ep-label {
    font-size: 0.7rem;
    font-weight: 700;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.ep-input {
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
.ep-input:focus {
    border-color: var(--accent);
    background: var(--bg-card);
    box-shadow: 0 0 0 3px var(--accent-glow);
}
.ep-input::placeholder { color: var(--text-muted); }

.ep-readonly {
    background: var(--bg-primary);
    color: var(--text-muted);
    cursor: not-allowed;
    border-style: dashed;
}
.ep-readonly:focus {
    border-color: var(--border-color);
    box-shadow: none;
    background: var(--bg-primary);
}

.ep-textarea {
    resize: vertical;
    min-height: 88px;
    height: auto;
    line-height: 1.6;
}

.ep-hint {
    font-size: 0.68rem;
    color: var(--text-muted);
    line-height: 1.4;
}

/* Currency wrapper */
.ep-currency-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.ep-currency-prefix {
    position: absolute;
    left: 12px;
    font-size: 0.82rem;
    color: var(--text-muted);
    font-weight: 600;
    pointer-events: none;
    z-index: 1;
}
.ep-currency-input { padding-left: 32px; }

/* Select wrapper */
.ep-select-wrap {
    position: relative;
}
.ep-select {
    font-family: var(--font);
    font-size: 0.875rem;
    padding: 9px 36px 9px 12px;
    border: 1.5px solid var(--border-color);
    border-radius: 7px;
    background: var(--bg-secondary);
    color: var(--text-primary);
    outline: none;
    width: 100%;
    appearance: none;
    cursor: pointer;
    transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
}
.ep-select:focus {
    border-color: var(--accent);
    background: var(--bg-card);
    box-shadow: 0 0 0 3px var(--accent-glow);
}
.ep-select-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: var(--text-muted);
}

/* ── Sticky Bottom Bar ────────────────────────────────────────────────── */
.ep-sticky-bar {
    display: none; /* hidden on desktop — panel buttons used instead */
}

/* ── Responsive ───────────────────────────────────────────────────────── */
@media (max-width: 820px) {
    .ep-layout {
        grid-template-columns: 1fr;
    }
    .ep-photo-panel {
        position: static;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 12px;
    }
    .ep-photo-box {
        width: 120px;
        aspect-ratio: 1/1;
        flex-shrink: 0;
    }
    .ep-save-btn, .ep-cancel-btn {
        display: none; /* use sticky bar on mobile */
    }
    .ep-sticky-bar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        position: fixed;
        bottom: 0; left: 0; right: 0;
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(12px);
        border-top: 1px solid var(--border-color);
        padding: 12px 20px;
        z-index: 200;
    }
    .ep-cancel-btn-bar {
        display: inline-flex;
        align-items: center;
        padding: 9px 18px;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--text-secondary);
        border: 1.5px solid var(--border-color);
        border-radius: 7px;
        text-decoration: none;
        background: transparent;
        transition: var(--transition);
    }
    .ep-cancel-btn-bar:hover { background: var(--bg-secondary); }
    .ep-save-btn-bar {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 22px;
        font-family: var(--font);
        font-size: 0.875rem;
        font-weight: 600;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 2px 8px var(--accent-glow);
    }
    .ep-save-btn-bar:hover { background: var(--accent-hover); }
}
@media (max-width: 480px) {
    .ep-fields-grid { grid-template-columns: 1fr; }
    .ep-full { grid-column: 1; }
    .ep-add-size-inputs { grid-template-columns: 1fr 1fr; }
}
</style>

<style>
/* ── Size Manager ─────────────────────────────────────────────────────── */
.ep-ukuran-manager {
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid var(--border-color);
}

.ep-ukuran-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}

.ep-ukuran-title {
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-secondary);
}

.ep-ukuran-count {
    font-size: 0.68rem;
    font-weight: 700;
    color: var(--text-muted);
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    padding: 2px 8px;
    border-radius: 99px;
}

.ep-size-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}

.ep-size-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 8px 10px 8px 12px;
    transition: border-color 0.15s;
}
.ep-size-row:hover {
    border-color: #d1d5db;
}

.ep-size-pill {
    display: flex;
    align-items: center;
    gap: 10px;
}

.ep-size-num {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--text-primary);
    min-width: 28px;
}

.ep-size-stok {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-muted);
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    padding: 2px 8px;
    border-radius: 4px;
}

.ep-size-del-btn {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    border: 1px solid var(--border-color);
    background: var(--bg-card);
    color: var(--text-muted);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    transition: all 0.15s;
    flex-shrink: 0;
}
.ep-size-del-btn:hover {
    background: var(--danger);
    border-color: var(--danger);
    color: #fff;
}

/* Tambah ukuran form */
.ep-add-size-wrap {
    background: var(--bg-primary);
    border: 1.5px dashed var(--border-color);
    border-radius: 10px;
    padding: 14px 14px 12px;
}

.ep-add-size-label {
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-muted);
    margin-bottom: 10px;
}

.ep-add-size-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 10px;
    align-items: end;
}

.ep-add-size-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.ep-add-sz-input {
    padding: 8px 10px !important;
    font-size: 0.85rem !important;
    background: var(--bg-card) !important;
}

.ep-add-size-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 16px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 7px;
    font-family: var(--font);
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    white-space: nowrap;
    height: 38px;
}
.ep-add-size-btn:hover {
    background: var(--accent-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-accent);
}
.ep-add-size-btn:active { transform: translateY(0); }
</style>

<script>
(function () {
    const fileInput  = document.getElementById('foto');
    const preview    = document.getElementById('ep-photo-preview');
    const placeholder = document.getElementById('ep-photo-placeholder');

    if (!fileInput) return;

    fileInput.addEventListener('change', function () {
        if (!fileInput.files.length) return;
        const file = fileInput.files[0];
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
})();
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
