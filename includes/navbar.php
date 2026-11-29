<?php
//Dapat diakses oleh semua role.
//Navigasi sidebar dashboard.

// Pastikan auth.php (tempat getAllowedMenus() didefinisikan) sudah ter-load
if (!function_exists('getAllowedMenus')) {
    require_once __DIR__ . '/auth.php';
}

$currentPage  = $_GET['page']   ?? 'dashboard';
$role         = $_SESSION['role']         ?? '';
$namaLengkap  = $_SESSION['nama_lengkap'] ?? 'User';

$roleLabel = [
    'owner'        => 'Owner',
    'kasir'        => 'Kasir',
    'staff_gudang' => 'Staff Gudang',
][$role] ?? ucfirst(str_replace('_', ' ', $role));

$allowedMenus = getAllowedMenus();

$menuItems = [
    'dashboard' => [
        'label' => 'Dashboard',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
    ],
    'produk' => [
        'label' => 'Data Produk',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
    ],
    'stok' => [
        'label' => 'Kelola Stok',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
    ],
    'transaksi' => [
        'label' => 'Transaksi',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>',
    ],
    'rekap' => [
        'label' => 'Rekap Penjualan',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
    ],
    'laporan_stok' => [
        'label' => 'Laporan Stok',
        'icon'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
    ],
];
?>

<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">

    <!-- User Profile (Top — prominent) -->
    <?php
        $avatarRoleClass = match($role) {
            'kasir'        => 'role-kasir',
            'staff_gudang' => 'role-gudang',
            default        => ''
        };
        $badgeRoleClass = $avatarRoleClass;
    ?>
    <div class="sidebar-profile-top">
        <div class="profile-avatar-lg <?= $avatarRoleClass ?>">
            <?= strtoupper(substr($namaLengkap, 0, 1)) ?>
        </div>
        <div class="profile-info-top">
            <div class="profile-name-top"><?= htmlspecialchars($namaLengkap) ?></div>
            <span class="profile-role-badge <?= $badgeRoleClass ?>"><?= htmlspecialchars($roleLabel) ?></span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <ul class="nav-list">
            <?php foreach ($menuItems as $key => $item): ?>
                <?php if ($key === 'dashboard' || in_array($key, $allowedMenus)): ?>
                <li class="nav-item">
                    <a href="index.php?page=<?= $key ?>"
                       class="sidebar-nav-link<?= $currentPage === $key ? ' active' : '' ?>">
                        <span class="sidebar-nav-icon"><?= $item['icon'] ?></span>
                        <span><?= $item['label'] ?></span>
                    </a>
                </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <a href="index.php?page=logout" class="sidebar-nav-link sidebar-nav-link-logout">
            <span class="sidebar-nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </span>
            <span>Keluar</span>
        </a>
    </div>

</aside><!-- /sidebar -->

<!-- ===== WRAPPER KANAN ===== -->
<div class="dashboard-wrapper" id="dashboardWrapper">

    <!-- Mobile top bar (hanya tampil di layar kecil) -->
    <div class="mobile-topbar" id="mobileTopbar">
        <button class="mobile-menu-btn" id="mobileMenuBtn" title="Buka menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <span class="mobile-topbar-brand">REHAN<span>.</span></span>
    </div>

    <!-- Konten Utama -->
    <main class="dashboard-main" id="dashboardMain">
