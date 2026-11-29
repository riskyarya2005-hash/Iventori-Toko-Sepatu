<?php
//views/transaksi/index.php
//Daftar riwayat transaksi kasir + mode konfirmasi bayar.
if (!function_exists('formatRupiah')) {
    function formatRupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }
}
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';

$currentAction = $_GET['action'] ?? '';
?>

<?php if (!empty($flashError)):   ?><div class="flash flash-error"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>
<?php if (!empty($flashSuccess)): ?><div class="flash flash-success"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>

<?php if ($currentAction === 'selesai' && isset($transaksi)): ?>
    <!-- ======== MODE: Konfirmasi Pembayaran ======== -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Konfirmasi Pembayaran</h1>
            <p class="page-subtitle">No. Transaksi: <strong><?= htmlspecialchars($transaksi['kode_transaksi']) ?></strong></p>
        </div>
        <a href="index.php?page=transaksi&action=keranjang&id=<?= $transaksi['id_transaksi'] ?>" class="btn btn-secondary">← Kembali</a>
    </div>

    <div style="display:grid;grid-template-columns:1.3fr 0.7fr;gap:24px;align-items:start">
        <!-- Ringkasan belanja -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Ringkasan Belanja</h3></div>
            <div class="card-body" style="padding:0">
                <table class="data-table">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center">
                                    <?= getShoeImageHtml($item['kategori'] ?? '', $item['nama_produk'], $item['foto'] ?? null) ?>
                                    <span class="text-bold"><?= htmlspecialchars($item['nama_produk']) ?> <span class="text-muted" style="font-weight:normal;font-size:0.8rem">(Size <?= htmlspecialchars($item['ukuran']) ?>)</span></span>
                                </div>
                            </td>
                            <td><?= formatRupiah((int)$item['harga_satuan']) ?></td>
                            <td><?= $item['jumlah'] ?></td>
                            <td class="text-bold"><?= formatRupiah((int)$item['subtotal']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="font-weight:600;text-align:right">TOTAL</td>
                            <td style="font-size:1.1rem;font-weight:700"><?= formatRupiah($total) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Form bayar -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Pembayaran</h3></div>
            <div class="card-body">
                <div class="total-display">
                    <div class="total-label">Total Tagihan</div>
                    <div class="total-amount"><?= formatRupiah($total) ?></div>
                </div>
                <form method="POST" action="index.php?page=transaksi&action=selesai&id=<?= $transaksi['id_transaksi'] ?>" id="form-bayar" style="display:flex;flex-direction:column;gap:14px">
                    <div class="form-group">
                        <label for="metode_pembayaran">Metode Pembayaran</label>
                        <select id="metode_pembayaran" name="metode_pembayaran">
                            <option value="tunai">Tunai</option>
                            <option value="debit">Debit / Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah_bayar">Jumlah Bayar (Rp) <span class="required">*</span></label>
                        <input type="number" id="jumlah_bayar" name="jumlah_bayar"
                               min="<?= $total ?>" value="<?= $total ?>" required>
                    </div>
                    <div class="kembalian-box">
                        <span class="kembalian-label">Kembalian</span>
                        <span class="kembalian-value" id="kembalian-value">Rp 0</span>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block" id="btn-proses-bayar">Proses Pembayaran</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var total    = <?= $total ?>;
        var inputEl  = document.getElementById('jumlah_bayar');
        var kemEl    = document.getElementById('kembalian-value');
        function update() {
            var bayar    = parseInt(inputEl.value) || 0;
            var kembalian = Math.max(0, bayar - total);
            kemEl.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
        }
        inputEl.addEventListener('input', update);
        update();
    })();
    </script>

<?php else: ?>
    <!-- ======== MODE: Daftar Transaksi ======== -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Riwayat Transaksi</h1>
            <p class="page-subtitle">Semua transaksi yang Anda proses.</p>
        </div>
        <a href="index.php?page=transaksi&action=baru" class="btn btn-primary" id="btn-transaksi-baru">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Transaksi Baru
        </a>
    </div>

    <!-- Date Picker Bar -->
    <div class="filter-card">
        <form method="GET" action="index.php" class="filter-form">
            <input type="hidden" name="page" value="transaksi">
            <div class="filter-group">
                <label for="tanggal" class="filter-label">Filter Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($tanggal ?? '') ?>" class="filter-input">
            </div>
            <button type="submit" class="btn btn-primary" id="btn-filter" style="padding: 11px 24px; font-size: 0.875rem; font-weight: 600;">Cari Transaksi</button>
            <?php if (!empty($tanggal)): ?>
                <a href="index.php?page=transaksi" class="btn btn-secondary" style="padding: 11px 24px; font-size: 0.875rem; font-weight: 600; text-decoration: none;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <div class="card-body" style="padding:0">
            <?php if (empty($transaksiList)): ?>
                <div class="empty-state" style="margin:0;border:none;border-radius:0; padding: 48px 24px;">
                    <h3>Belum Ada Transaksi</h3>
                    <p><?= !empty($tanggal) ? 'Tidak ditemukan transaksi pada tanggal tersebut.' : 'Klik "Transaksi Baru" untuk mulai melayani pelanggan.' ?></p>
                    <?php if (empty($tanggal)): ?>
                        <a href="index.php?page=transaksi&action=baru" class="btn btn-primary">+ Mulai Transaksi</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksiList as $trx): ?>
                        <?php
                        $scMap = ['selesai' => 'badge-green', 'pending' => 'badge-warning', 'batal' => 'badge-danger'];
                        $sc    = $scMap[$trx['status_transaksi']] ?? 'badge-blue';
                        ?>
                        <tr>
                            <td class="text-bold"><?= htmlspecialchars($trx['kode_transaksi']) ?></td>
                            <td class="text-muted"><?= date('d M Y H:i', strtotime($trx['tanggal_transaksi'])) ?></td>
                            <td><?= formatRupiah((int)$trx['total_pembayaran']) ?></td>
                            <td><span class="badge badge-blue"><?= ucfirst($trx['metode_pembayaran'] ?? '—') ?></span></td>
                            <td><span class="badge <?= $sc ?>"><?= ucfirst($trx['status_transaksi']) ?></span></td>
                            <td>
                                <div class="action-group">
                                    <?php if ($trx['status_transaksi'] === 'pending'): ?>
                                        <a href="index.php?page=transaksi&action=keranjang&id=<?= $trx['id_transaksi'] ?>" class="btn-tbl btn-tbl-primary">Lanjutkan</a>
                                        <a href="index.php?page=transaksi&action=batal&id=<?= $trx['id_transaksi'] ?>"
                                           class="btn-tbl btn-tbl-danger"
                                           onclick="return confirm('Batalkan transaksi ini?')">Batal</a>
                                    <?php else: ?>
                                        <a href="index.php?page=transaksi&action=struk&id=<?= $trx['id_transaksi'] ?>" class="btn-tbl btn-tbl-secondary">Struk</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Card Footer / Pagination -->
                <div class="inv-footer">
                    <div class="inv-footer-info">
                        Menampilkan <strong><?= count($transaksiList) ?></strong> dari <strong><?= $totalCount ?></strong> entri data
                    </div>
                    <div class="inv-pagination">
                        <!-- Previous Button -->
                        <?php if ($page_num > 1): ?>
                            <a href="index.php?page=transaksi&tanggal=<?= urlencode($tanggal) ?>&page_num=<?= $page_num - 1 ?>" class="inv-pag-btn">&lt; Prev</a>
                        <?php else: ?>
                            <span class="inv-pag-btn disabled">&lt; Prev</span>
                        <?php endif; ?>

                        <!-- Page Numbers -->
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == $page_num): ?>
                                <span class="inv-pag-btn active"><?= $i ?></span>
                            <?php else: ?>
                                <a href="index.php?page=transaksi&tanggal=<?= urlencode($tanggal) ?>&page_num=<?= $i ?>" class="inv-pag-btn"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Next Button -->
                        <?php if ($page_num < $totalPages): ?>
                            <a href="index.php?page=transaksi&tanggal=<?= urlencode($tanggal) ?>&page_num=<?= $page_num + 1 ?>" class="inv-pag-btn">Next &gt;</a>
                        <?php else: ?>
                            <span class="inv-pag-btn disabled">Next &gt;</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        /* Date picker bar styling */
        .filter-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        .filter-form {
            display: flex;
            gap: 16px;
            align-items: flex-end;
            flex-wrap: wrap;
            padding: 20px 24px;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 200px;
        }
        .filter-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #000000;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .filter-input {
            font-family: inherit;
            padding: 10px 14px;
            font-size: 0.875rem;
            border-radius: 6px;
            border: 1.5px solid #e5e7eb;
            background: #ffffff;
            color: #000000;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 100%;
        }
        .filter-input:focus {
            border-color: #000000;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }

        /* Pagination Styling matching the design theme */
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
            padding: 0 12px;
            font-size: 0.78rem;
            font-family: inherit;
            font-weight: 600;
            color: #374151;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
            text-decoration: none;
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
            pointer-events: none;
        }
    </style>
<?php endif; ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
