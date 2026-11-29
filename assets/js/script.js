/**
 * assets/js/script.js
 * Toko Sepatu Rehan — Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ----------------------------------------------------------------
       Sidebar: toggle open/close (mobile & desktop)
    ---------------------------------------------------------------- */
    const sidebar       = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');   // tombol X di dalam sidebar
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');    // hamburger di topbar mobile
    const overlay       = document.getElementById('sidebarOverlay');

    function openSidebar() {
        if (sidebar)  sidebar.classList.add('open');
        if (overlay)  overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (sidebar)  sidebar.classList.remove('open');
        if (overlay)  overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', openSidebar);
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', closeSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }


    document.querySelectorAll('.flash').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s ease, transform 0.4s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(function () { el.remove(); }, 500);
        }, 5000);
    });

    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

});
