<?php
/**
 * @var array $produkTersedia
 * @var array $transaksi
 * @var array $items
 * @var int   $total
 */
//views/transaksi/keranjang.php
//POS (Point of Sale) catat transaksi - kasir melayani transaksi dalam satu halaman.
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}

// Kelompokkan produk agar ukuran-ukuran berada di dalam satu kartu produk
$groupedProducts = [];
foreach ($produkTersedia as $p) {
    $id = $p['id_produk'];
    if (!isset($groupedProducts[$id])) {
        $groupedProducts[$id] = [
            'id_produk'   => $p['id_produk'],
            'kode_produk' => $p['kode_produk'],
            'nama_produk' => $p['nama_produk'],
            'kategori'    => $p['kategori'],
            'deskripsi'   => $p['deskripsi'],
            'foto'        => $p['foto'],
            'harga_jual'  => $p['harga_jual'],
            'stok_sizes'  => []
        ];
    }
    if (!empty($p['stok_ukuran'])) {
        $groupedProducts[$id]['stok_sizes'][$p['stok_ukuran']] = (int)$p['jumlah_stok'];
    }
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<?php if (!empty($flashError)):   ?><div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>
<?php if (!empty($flashSuccess)): ?><div class="flash flash-success"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Catat Transaksi</h1>
        <p class="page-subtitle">Buat transaksi penjualan baru untuk pelanggan.</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="index.php?page=transaksi&action=batal&id=<?= $transaksi['id_transaksi'] ?>&token=<?= csrfToken() ?>"
           class="btn btn-secondary"
           onclick="return confirm('Batalkan transaksi ini?')">Batalkan</a>
    </div>
</div>

<div class="pos-grid">
    <!-- Kiri: Pilih Produk -->
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
            <h3 class="card-title">Pilih Produk</h3>
            <div class="pos-search-wrapper">
                <span class="pos-search-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <input type="text" id="pos-search" class="pos-search-input" placeholder="Cari produk / kode...">
            </div>
        </div>
        <div class="card-body">
            <div class="pos-product-grid" id="pos-product-grid">
                <?php foreach ($groupedProducts as $p): ?>
                <div class="pos-product-card" 
                     data-id="<?= $p['id_produk'] ?>" 
                     data-name="<?= htmlspecialchars(strtolower($p['nama_produk'])) ?>" 
                     data-code="<?= htmlspecialchars(strtolower($p['kode_produk'])) ?>">
                    <div class="pos-product-image-container">
                        <?= getShoeImageHtml($p['kategori'] ?? '', $p['nama_produk'], $p['foto'] ?? null) ?>
                    </div>
                    <div class="pos-product-info">
                        <h4 class="pos-product-name"><?= htmlspecialchars($p['nama_produk']) ?></h4>
                        <div class="pos-product-meta"><?= htmlspecialchars($p['kode_produk']) ?></div>
                        
                        <!-- Pilihan Ukuran -->
                        <div style="margin-top:8px">
                            <label style="font-size:0.7rem;font-weight:700;color:var(--text-secondary);display:block;margin-bottom:4px">UKURAN & STOK:</label>
                            <select class="pos-size-select" style="width:100%;font-size:0.75rem;padding:4px 6px;border-radius:4px;border:1px solid var(--border-color);background:var(--bg-primary);color:var(--text-primary)" onclick="event.stopPropagation()">
                                <?php 
                                $totalStock = 0;
                                foreach ($p['stok_sizes'] as $sz => $qty): 
                                    $totalStock += $qty;
                                ?>
                                <option value="<?= $sz ?>" data-stock="<?= $qty ?>" <?= $qty === 0 ? 'disabled style="color:var(--text-muted)"' : '' ?>>
                                    Size <?= $sz ?> (Stok: <?= $qty ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div style="font-size:0.65rem;color:var(--text-secondary);margin-top:4px">
                                Total Stok: <strong style="color:var(--text-primary)"><?= $totalStock ?></strong>
                            </div>
                        </div>

                        <div class="pos-product-price" style="margin-top:8px"><?= formatRupiah((int)$p['harga_jual']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Hidden form to add product to cart -->
            <form id="hidden-add-form" method="POST" action="index.php?page=transaksi&action=keranjang&id=<?= $transaksi['id_transaksi'] ?>">
                <input type="hidden" id="hidden-product-id" name="id_produk" value="">
                <input type="hidden" id="hidden-ukuran" name="ukuran" value="">
                <input type="hidden" name="jumlah" value="1">
            </form>
        </div>
    </div>

    <!-- Kanan: Keranjang & Checkout -->
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 class="card-title">Keranjang</h3>
            <span class="text-muted text-sm" style="font-weight:600"><?= htmlspecialchars($transaksi['kode_transaksi']) ?></span>
        </div>
        <div class="card-body">
            <!-- List Item Keranjang -->
            <div class="pos-cart-list">
                <?php if (empty($items)): ?>
                    <div class="empty-state-small" style="padding:40px 0;text-align:center">Belum ada produk dipilih.</div>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                    <div class="pos-cart-item">
                        <div class="pos-cart-item-details">
                            <span class="pos-cart-item-name"><?= htmlspecialchars($item['nama_produk']) ?> <span style="font-size:0.8rem;color:var(--text-secondary)">(Size <?= htmlspecialchars($item['ukuran']) ?>)</span></span>
                            <span class="pos-cart-item-qty"><?= $item['jumlah'] ?> &times; <?= formatRupiah((int)$item['harga_satuan']) ?></span>
                        </div>
                        <div class="pos-cart-item-right">
                            <span class="pos-cart-item-price"><?= formatRupiah((int)$item['subtotal']) ?></span>
                            <a href="index.php?page=transaksi&action=hapus_item&item=<?= $item['id_detail'] ?>&id=<?= $transaksi['id_transaksi'] ?>&token=<?= csrfToken() ?>"
                               class="pos-cart-item-delete"
                               onclick="return confirm('Hapus item ini?')">&times;</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Total -->
            <div class="pos-total-box">
                <span class="pos-total-label">Total</span>
                <span class="pos-total-value"><?= formatRupiah($total) ?></span>
            </div>

            <!-- Payment Form -->
            <?php if (!empty($items)): ?>
            <form method="POST" action="index.php?page=transaksi&action=selesai&id=<?= $transaksi['id_transaksi'] ?>" class="pos-payment-section" id="form-bayar">
                <div class="form-group" style="margin:0">
                    <label for="metode_pembayaran">METODE PEMBAYARAN</label>
                    <select id="metode_pembayaran" name="metode_pembayaran" style="width:100%">
                        <option value="tunai">Tunai</option>
                        <option value="debit">Debit / Transfer</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div class="form-group" style="margin:0">
                    <label for="jumlah_bayar">JUMLAH BAYAR (RP)</label>
                    <input type="number" id="jumlah_bayar" name="jumlah_bayar" min="<?= $total ?>" value="<?= $total ?>" required style="width:100%">
                </div>
                <div class="pos-kembalian-box">
                    <span class="pos-kembalian-label">Kembalian</span>
                    <span class="pos-kembalian-value" id="kembalian-value">Rp 0</span>
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="padding:14px" id="btn-proses-bayar">Proses Pembayaran</button>
            </form>
            <?php else: ?>
            <div class="pos-payment-section">
                <div class="form-group" style="margin:0;opacity:0.5;pointer-events:none">
                    <label>METODE PEMBAYARAN</label>
                    <select disabled style="width:100%"><option>Tunai</option></select>
                </div>
                <div class="form-group" style="margin:0;opacity:0.5;pointer-events:none">
                    <label>JUMLAH BAYAR (RP)</label>
                    <input type="text" disabled value="Rp 0" style="width:100%">
                </div>
                <button disabled class="btn btn-secondary btn-block" style="padding:14px;cursor:not-allowed">Proses Pembayaran</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
(function () {
    // 1. Search filter
    var searchInput = document.getElementById('pos-search');
    var productCards = document.querySelectorAll('.pos-product-card');
    
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var val = this.value.toLowerCase().trim();
            productCards.forEach(function (card) {
                var name = card.dataset.name;
                var code = card.dataset.code;
                if (name.indexOf(val) > -1 || code.indexOf(val) > -1) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // 2. Click to add product
    var addForm = document.getElementById('hidden-add-form');
    var hiddenProductId = document.getElementById('hidden-product-id');
    
    productCards.forEach(function (card) {
        card.addEventListener('click', function () {
            var selectEl = this.querySelector('.pos-size-select');
            var selectedSize = selectEl ? selectEl.value : '';
            var selectedOption = selectEl ? selectEl.options[selectEl.selectedIndex] : null;
            var stock = selectedOption ? parseInt(selectedOption.dataset.stock) || 0 : 0;
            
            if (stock <= 0) {
                alert('Stok untuk ukuran ' + selectedSize + ' sedang habis!');
                return;
            }
            
            var productId = this.dataset.id;
            var hiddenUkuran = document.getElementById('hidden-ukuran');
            if (addForm && hiddenProductId && hiddenUkuran) {
                hiddenProductId.value = productId;
                hiddenUkuran.value = selectedSize;
                addForm.submit();
            }
        });
    });

    // 3. Dynamic change/kembalian calculation
    var total = <?= $total ?>;
    var bayarInput = document.getElementById('jumlah_bayar');
    var kembalianVal = document.getElementById('kembalian-value');
    
    if (bayarInput && kembalianVal) {
        function calcKembalian() {
            var bayar = parseInt(bayarInput.value) || 0;
            var kembalian = Math.max(0, bayar - total);
            kembalianVal.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
        }
        bayarInput.addEventListener('input', calcKembalian);
        calcKembalian();
    }
})();
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
