<?php
//Dapat diakses oleh sistem.
//Manajemen session, autentikasi, dan otorisasi hak akses.
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
// =====================================================================
// MATRIKS HAK AKSES (sesuai Definisi Aktor - Dokumen SKPL 1.3.1)
// key   = nama role di kolom users.role
// value = daftar nama "menu" yang boleh diakses role tsb
// =====================================================================
const MENU_ACCESS = [
    'owner'        => ['dashboard', 'produk', 'rekap', 'laporan_stok'],
    'kasir'        => ['dashboard', 'transaksi'],
    'staff_gudang' => ['dashboard', 'stok'],
];
 

//Memastikan user sudah login.
//Kalau belum, redirect ke halaman login dan hentikan eksekusi.
function cekLogin(): void
{
    if (empty($_SESSION['id_user']) || empty($_SESSION['role'])) {
        header('Location: index.php?page=login');
        exit;
    }
}
 
//Memastikan role user yang sedang login diizinkan mengakses $menu.
function cekAkses(string $menu): void
{
    cekLogin(); // pastikan sudah login dulu sebelum cek hak akses
 
    $role = $_SESSION['role'];
    $allowedMenus = MENU_ACCESS[$role] ?? [];
 
    if (!in_array($menu, $allowedMenus, true)) {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman tersebut.';
        header('Location: index.php?page=dashboard');
        exit;
    }
}
 
//Helper: cek apakah user yang login punya role tertentu.
//Berguna di dalam view untuk tampil/sembunyikan elemen (bukan pengganti cekAkses()).
function isRole(string $role): bool
{
    return ($_SESSION['role'] ?? null) === $role;
}
 

//Helper: ambil daftar menu yang boleh diakses role yang sedang login.
//Dipakai di includes/navbar.php untuk render menu secara dinamis.
function getAllowedMenus(): array
{
    $role = $_SESSION['role'] ?? null;
    return MENU_ACCESS[$role] ?? [];
}
 
//Helper: ambil & hapus pesan flash error/success dari session,
//supaya pesan hanya tampil sekali setelah redirect.
function getFlash(string $key): ?string
{
    if (!empty($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

//Helper: token CSRF untuk melindungi aksi yang mengubah data lewat link.
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return !empty($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

//Helper: Ambil HTML gambar sepatu (foto/SVG) berdasarkan kategori, nama produk, atau path foto.
function getShoeImageHtml(?string $kategori, string $nama = '', ?string $foto = null): string
{
    if ($foto !== null && $foto !== '') {
        return '<div class="shoe-thumbnail" style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;background:var(--bg-secondary);border:1px solid var(--border-color);margin-right:10px;vertical-align:middle;overflow:hidden"><img src="' . htmlspecialchars($foto) . '" alt="Foto" style="width:100%;height:100%;object-fit:cover"></div>';
    }
    
    $kategori = strtolower($kategori ?? '');
    $nama = strtolower($nama);
    
    // Tentukan tipe berdasarkan kategori atau kata kunci di nama
    $type = 'casual';
    if ($kategori === 'formal' || strpos($nama, 'formal') !== false || strpos($nama, 'pantofel') !== false || strpos($nama, 'kulit') !== false) {
        $type = 'formal';
    } elseif ($kategori === 'olahraga' || strpos($nama, 'olahraga') !== false || strpos($nama, 'running') !== false || strpos($nama, 'lari') !== false || strpos($nama, 'sport') !== false) {
        $type = 'olahraga';
    }
    
    $svg = '';
    if ($type === 'formal') {
        $svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20" style="color:var(--text-primary)"><path d="M2.5 17h19M3.5 16.5c1-3 3-5.5 7-5.5s4 1.5 5 2.5 3 2.5 5 2.5h1" /><path d="M10.5 11c1-2 2-3 4-3h1" /></svg>';
    } elseif ($type === 'olahraga') {
        $svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20" style="color:var(--text-primary)"><path d="M2 17.5h20M3 17a3 3 0 0 1-3-3v-3.5h4.5l3.5 5 5-3.5 4 3 3-2v4H3Z" /><path d="M12 9.5c.8-1.5 2-2.5 4.5-2.5v2" /><path d="M7.5 11.5l1.5-2 M9.5 13l1.5-2" stroke-width="1.5" /></svg>';
    } else {
        // Casual / Sneakers
        $svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="20" height="20" style="color:var(--text-primary)"><path d="M3 17h18M3.5 16.5c1-1.5 2.5-3 5-4.5s5-1 7.5-.5S20 14 20.5 16.5h.5" /><path d="M8.5 12c1.5-2 3-3.5 6-3.5h1.5" /><path d="M10.5 11l2-2.5 M12 12.5l2-2.5" stroke-width="1.5" /></svg>';
    }
    
    return '<div class="shoe-thumbnail" style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;background:var(--bg-secondary);border:1px solid var(--border-color);margin-right:10px;vertical-align:middle">' . $svg . '</div>';
}