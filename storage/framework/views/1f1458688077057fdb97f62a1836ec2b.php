<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> – Accecories Zone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="admin-body">

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="admin-wrapper">

    
    <aside class="admin-sidebar" id="adminSidebar">

        
        <div class="sidebar-logo">
            <svg viewBox="0 0 180 56" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%; max-width:180px; display:block; margin:0 auto;">
                <text x="90" y="36"
                      text-anchor="middle"
                      font-family="'Exo 2', sans-serif"
                      font-size="28"
                      font-weight="800"
                      fill="white"
                      letter-spacing="-0.5">Accecories</text>
                <text x="90" y="52"
                      text-anchor="middle"
                      font-family="'Exo 2', sans-serif"
                      font-size="11"
                      font-weight="700"
                      fill="white"
                      opacity="0.6"
                      letter-spacing="6">ZONE</text>
            </svg>
        </div>

        <nav class="sidebar-nav">

            
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="sidebar-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="1"  y="1"  width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="11" y="1"  width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="1"  y="11" width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="11" y="11" width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                </svg>
                Dashboard
            </a>

            
            <a href="<?php echo e(route('admin.categories.index')); ?>"
               class="sidebar-item <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 9 L5 2 L9 9 Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <circle cx="15" cy="5.5" r="3.5" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="1" y="12" width="17" height="7" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                </svg>
                Kategori
            </a>

            
            <a href="<?php echo e(route('admin.products.index')); ?>"
               class="sidebar-item <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="1" y="1" width="18" height="5" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M2 6 L2 17 Q2 19 4 19 L16 19 Q18 19 18 17 L18 6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <line x1="7" y1="11" x2="13" y2="11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Produk
            </a>

            
            <a href="<?php echo e(route('admin.orders.index')); ?>"
               class="sidebar-item <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 2 L2.5 5.5 L2.5 17 Q2.5 18.5 4 18.5 L16 18.5 Q17.5 18.5 17.5 17 L17.5 5.5 L15 2 Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <line x1="2.5" y1="5.5" x2="17.5" y2="5.5" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M13 8.5 Q13 11.5 10 11.5 Q7 11.5 7 8.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Pesanan
                <?php $pendingCount = \App\Models\Order::where('payment_status','pending')->count(); ?>
                <?php if($pendingCount > 0): ?>
                    <span class="sidebar-badge"><?php echo e($pendingCount); ?></span>
                <?php endif; ?>
            </a>

            
            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="sidebar-item <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.5 18 L13.5 16.5 Q13.5 13.5 10 13.5 L4 13.5 Q0.5 13.5 0.5 16.5 L0.5 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <circle cx="7" cy="7" r="3.5" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M19.5 18 L19.5 16.5 Q19.5 14 17 13.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 3.5 Q16.5 4 16.5 7 Q16.5 10 14 10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Users
            </a>

            <a href="<?php echo e(route('admin.banners.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.banners.*') ? 'active' : ''); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" 
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <path d="M2 10h20"/>
                    <circle cx="16" cy="15" r="1" fill="currentColor"/>
                </svg>
                Banner Slider
            </a>
            <a href="<?php echo e(route('admin.vouchers.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.vouchers.*') ? 'active' : ''); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" 
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                    <path d="M12 7v10"/>
                    <circle cx="12" cy="12" r="1" fill="currentColor"/>
                </svg>
                Voucher
            </a>

        </nav>

        <div class="sidebar-footer">
            <a href="<?php echo e(route('profile.edit')); ?>" class="sidebar-settings-link">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
                Profil Settings
            </a>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="sidebar-logout">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    
    <div class="admin-main">

        <header class="admin-header">

            <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Buka menu">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            <div class="admin-search-wrap" id="adminSearchWrap">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="text" name="q" id="adminSearchInput"
                       placeholder="Cari produk, kategori, pesanan..."
                       class="admin-search-input" autocomplete="off">
                <div class="admin-search-dropdown" id="adminSearchDropdown"></div>
            </div>

            <div class="admin-header-right">

                <div class="admin-notif-wrap" id="adminNotifWrap">
                    <button class="admin-notif-btn" onclick="toggleNotif(event)">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <?php if($pendingCount > 0): ?><span class="notif-dot"></span><?php endif; ?>
                    </button>
                    <div class="admin-notif-dropdown" id="adminNotifDropdown">
                        <div class="notif-header">
                            <h4>Notifikasi</h4>
                            <?php if($pendingCount > 0): ?><span class="notif-count"><?php echo e($pendingCount); ?> baru</span><?php endif; ?>
                        </div>
                        <div class="notif-body">
                            <?php if($pendingCount > 0): ?>
                                <a href="<?php echo e(route('admin.orders.index')); ?>" class="notif-item">
                                    <div class="notif-icon">📦</div>
                                    <div>
                                        <p class="notif-title"><?php echo e($pendingCount); ?> Pesanan Pending</p>
                                        <p class="notif-sub">Menunggu konfirmasi pembayaran</p>
                                    </div>
                                </a>
                            <?php else: ?>
                                <div class="notif-empty">Tidak ada notifikasi baru</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="admin-user-info">
                    <div class="admin-user-text">
                        <span class="admin-user-name"><?php echo e(auth()->user()->name); ?></span>
                        <span class="admin-user-role">Admin</span>
                    </div>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="admin-avatar" title="Profil Settings">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </a>
                </div>

            </div>
        </header>

        <?php if(session('success')): ?>
            <div class="alert-wrap"><div class="alert alert-success">✅ <?php echo e(session('success')); ?></div></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert-wrap"><div class="alert alert-error">❌ <?php echo e(session('error')); ?></div></div>
        <?php endif; ?>

        <div class="admin-content">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

    </div>
</div>


<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('active');
}
function closeSidebar() {
    document.getElementById('adminSidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('active');
}
function toggleNotif(e) {
    e.stopPropagation();
    document.getElementById('adminNotifDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('#adminNotifWrap')) {
        const d = document.getElementById('adminNotifDropdown');
        if (d) d.classList.remove('open');
    }
    if (!e.target.closest('#adminSearchWrap')) {
        const sd = document.getElementById('adminSearchDropdown');
        if (sd) sd.classList.remove('open');
    }
});

const searchInput    = document.getElementById('adminSearchInput');
const searchDropdown = document.getElementById('adminSearchDropdown');
let searchTimer;
if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        if (q.length < 2) { searchDropdown.classList.remove('open'); return; }
        searchTimer = setTimeout(() => {
            fetch(`/admin/search?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.length) {
                        searchDropdown.innerHTML = '<div class="search-no-result">Tidak ada hasil untuk "' + q + '"</div>';
                    } else {
                        searchDropdown.innerHTML = data.map(item =>
                            `<a href="${item.url}" class="search-result-item">
                                <span class="search-result-type">${item.type}</span>
                                <span>${item.label}</span>
                            </a>`
                        ).join('');
                    }
                    searchDropdown.classList.add('open');
                })
                .catch(() => searchDropdown.classList.remove('open'));
        }, 300);
    });
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const q = this.value.trim();
            if (q) window.location.href = `/admin/products?q=${encodeURIComponent(q)}`;
        }
    });
}
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
    });
</script>
</body>
</html><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/layouts/sidebar.blade.php ENDPATH**/ ?>