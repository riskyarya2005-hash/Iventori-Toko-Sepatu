<?php
//views/stok/tambah_produk.php — Tambah produk baru oleh staff gudang
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<?php if (!empty($flashError)): ?>
    <div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div>
<?php endif; ?>

<!-- ── Page Header ── -->
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Produk Baru</h1>
        <p class="page-subtitle">Masukkan detail produk baru beserta stok awal per ukuran.</p>
    </div>
    <a href="index.php?page=stok" class="btn btn-secondary">← Kembali</a>
</div>

<!-- ── Form Card ── -->
<div class="su-card" style="max-width: 800px; margin: 0 auto;">
    <div class="su-card-head">
        <div class="su-card-title">Form Data Produk</div>
        <div class="su-card-sub">Isi seluruh kolom bertanda bintang (*) dengan lengkap.</div>
    </div>
    
    <form method="POST" action="index.php?page=stok&action=tambah_produk" enctype="multipart/form-data">
        <div class="su-form-grid">
            <!-- SKU -->
            <div class="su-field">
                <label class="su-lbl" for="kode_produk">Kode Produk / SKU *</label>
                <input type="text" id="kode_produk" name="kode_produk" class="su-input" 
                       value="SPT-<?= rand(100, 999) ?>" required>
            </div>

            <!-- Nama -->
            <div class="su-field">
                <label class="su-lbl" for="nama_produk">Nama Produk *</label>
                <input type="text" id="nama_produk" name="nama_produk" class="su-input" 
                       placeholder="Contoh: Brodo Active Run" required>
            </div>

            <!-- Kategori -->
            <div class="su-field">
                <label class="su-lbl" for="kategori">Kategori *</label>
                <select id="kategori" name="kategori" class="su-select" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach (['Sneakers','Formal','Olahraga','Casual','Sandal','Boots','Lainnya'] as $kat): ?>
                        <option value="<?= $kat ?>"><?= $kat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Harga Jual -->
            <div class="su-field">
                <label class="su-lbl" for="harga_jual">Harga Jual *</label>
                <div class="su-price-wrapper">
                    <span class="su-price-prefix">Rp</span>
                    <input type="number" id="harga_jual" name="harga_jual" class="su-input" 
                           placeholder="500000" min="1" required style="padding-left: 36px;">
                </div>
            </div>

            <!-- Ukuran Range / Deskripsi -->
            <div class="su-field" style="grid-column: 1 / -1;">
                <label class="su-lbl" for="ukuran_range">Ukuran Tersedia (Range Teks) *</label>
                <input type="text" id="ukuran_range" name="ukuran_range" class="su-input" 
                       value="38-42" placeholder="Contoh: 38-42 atau 39, 40, 41" required>
                <span class="su-field-hint">Range teks ini untuk ditampilkan di katalog/informasi produk.</span>
            </div>

            <!-- Deskripsi -->
            <div class="su-field" style="grid-column: 1 / -1;">
                <label class="su-lbl" for="deskripsi">Deskripsi Produk</label>
                <textarea id="deskripsi" name="deskripsi" class="su-input" rows="3" 
                          placeholder="Penjelasan detail mengenai produk..." style="resize: vertical;"></textarea>
            </div>

            <!-- Foto -->
            <div class="su-field" style="grid-column: 1 / -1;">
                <label class="su-lbl">Foto Produk</label>
                <div class="su-upload-zone" onclick="document.getElementById('foto').click()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <span id="upload-text">Klik di sini untuk upload foto (JPG, PNG)</span>
                    <input type="file" id="foto" name="foto" accept="image/*" style="display:none">
                </div>
            </div>

            <!-- Input Stok per Ukuran -->
            <div class="su-field" style="grid-column: 1 / -1; margin-top: 12px;">
                <label class="su-lbl">Stok Awal per Ukuran</label>
                <div class="su-size-input-grid">
                    <?php for ($sz = 38; $sz <= 43; $sz++): ?>
                    <div class="su-size-input-card">
                        <span class="su-size-input-label">Size <?= $sz ?></span>
                        <input type="number" name="stok_size[<?= $sz ?>]" class="su-input" 
                               value="0" min="0" style="text-align: center; font-weight: bold; font-size: 1.1rem;">
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Default / hidden fields -->
            <input type="hidden" name="stok_minimum" value="5">
        </div>

        <div class="su-form-footer" style="margin-top: 24px;">
            <a href="index.php?page=stok" class="su-btn su-btn-ghost">Batal</a>
            <button type="submit" class="su-btn su-btn-black">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                </svg>
                Simpan Produk & Stok
            </button>
        </div>
    </form>
</div>

<style>
    /* Grid system matching form layout */
    .su-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }
    .su-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .su-select {
        font-family: inherit; font-size: 0.87rem; color: #111;
        background: #fff; border: 1.5px solid #e5e7eb; border-radius: 7px;
        padding: 10px 14px; outline: none; transition: border-color 0.2s;
        width: 100%; box-sizing: border-box;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px;
        padding-right: 40px;
    }
    .su-select:focus { border-color: #000; }
    
    .su-price-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .su-price-prefix {
        position: absolute;
        left: 14px;
        font-size: 0.875rem;
        color: #9ca3af;
        font-weight: 500;
        pointer-events: none;
    }

    .su-field-hint {
        font-size: 0.72rem;
        color: #9ca3af;
        margin-top: 2px;
    }

    /* Upload Zone */
    .su-upload-zone {
        border: 1.5px dashed #d1d5db;
        border-radius: 8px;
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
    .su-upload-zone:hover {
        border-color: #000;
        background: #fff;
    }
    .su-upload-zone svg {
        color: #9ca3af;
    }
    .su-upload-zone span {
        font-size: 0.8rem;
        color: #9ca3af;
        font-weight: 500;
    }

    /* Size Input Grid */
    .su-size-input-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 12px;
    }
    .su-size-input-card {
        background: #fafafa;
        border: 1.5px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        text-align: center;
    }
    .su-size-input-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #6b7280;
        text-transform: uppercase;
    }
</style>

<script>
    // Update upload text display when a file is selected
    const fileInput = document.getElementById('foto');
    const uploadText = document.getElementById('upload-text');
    if (fileInput && uploadText) {
        fileInput.addEventListener('change', function() {
            if (fileInput.files.length > 0) {
                uploadText.innerText = 'Foto terpilih: ' + fileInput.files[0].name;
                uploadText.style.color = '#000';
                uploadText.style.fontWeight = 'bold';
            } else {
                uploadText.innerText = 'Klik di sini untuk upload foto (JPG, PNG)';
                uploadText.style.color = '#9ca3af';
                uploadText.style.fontWeight = 'normal';
            }
        });
    }
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
