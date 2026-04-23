<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Accecories Zone'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@700;800&family=Inter:wght@400;500;600;700;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="navbar-normal" id="navbarNormal">
        
        <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleMobileMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>

        
        <a href="<?php echo e(auth()->check() && auth()->user()->role === 'customer' ? route('customer.dashboard') : route('home')); ?>" class="nav-logo-svg">
            <svg viewBox="0 0 220 60" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:160px;height:44px;display:block;">
                <text x="100" y="38" text-anchor="middle" font-family="'Exo 2', sans-serif" font-size="35" font-weight="800" fill="#2D1B69" letter-spacing="-0.5">Accecories</text>
                <text x="100" y="56" text-anchor="middle" font-family="'Exo 2', sans-serif" font-size="13" font-weight="700" fill="#7C3AED" opacity="0.7" letter-spacing="6">ZONE</text>
            </svg>
        </a>

        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?php echo e(auth()->check() && auth()->user()->role === 'customer' ? route('customer.dashboard') : route('home')); ?>">Beranda</a>
            </li>
            <li class="nav-item" onclick="toggleDropdown(this)">
                <a href="<?php echo e(route('products.index')); ?>">Produk <span class="chevron">▾</span></a>
                <div class="dropdown">
                    <a href="<?php echo e(route('products.index')); ?>" class="dropdown-item">Semua Produk</a>
                    <a href="<?php echo e(route('products.index')); ?>?sort=latest" class="dropdown-item">Produk Terbaru</a>
                    <a href="<?php echo e(route('products.index')); ?>?sort=price_asc" class="dropdown-item">Harga Terendah</a>
                    <a href="<?php echo e(route('products.index')); ?>?sort=price_desc" class="dropdown-item">Harga Tertinggi</a>
                </div>
            </li>
            <li class="nav-item" onclick="toggleDropdown(this)">
                <a href="#">Kategori <span class="chevron">▾</span></a>
                <div class="dropdown">
                    <?php try { $navCats = \App\Models\Category::take(7)->get(); } catch(\Exception $e) { $navCats = collect(); } ?>
                    <?php $__currentLoopData = $navCats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('products.index')); ?>?category=<?php echo e($cat->category_id); ?>" class="dropdown-item"><?php echo e($cat->category_name); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($navCats->count() > 0): ?><div class="dropdown-divider"></div><?php endif; ?>
                    <a href="<?php echo e(route('products.index')); ?>" class="dropdown-item">Semua Kategori →</a>
                </div>
            </li>
            <li class="nav-item" onclick="toggleDropdown(this)">
                <a href="#">Bantuan <span class="chevron">▾</span></a>
                <div class="dropdown">
                    <a href="<?php echo e(route('pages.faq')); ?>" class="dropdown-item">❓ FAQ</a>
                    <a href="<?php echo e(route('pages.pengiriman')); ?>" class="dropdown-item">🚚 Informasi Pengiriman</a>
                    <a href="<?php echo e(route('pages.returns')); ?>" class="dropdown-item">🔄 Pengembalian Barang</a>
                    <a href="<?php echo e(route('pages.about')); ?>" class="dropdown-item">🏪 Tentang Kami</a>
                    <div class="dropdown-divider"></div>
                    <a href="https://wa.me/6285600373861" target="_blank" class="dropdown-item">💬 Hubungi Kami (WA)</a>
                </div>
            </li>
        </ul>

        
        <div class="nav-icons">
            <button class="nav-icon-btn" title="Cari" onclick="openSearch()">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>

            <?php if(auth()->guard()->check()): ?>
                <div class="user-dropdown-wrap" id="userDropdownWrap">
                    <button class="nav-avatar-btn" onclick="toggleUserDropdown(event)" title="<?php echo e(auth()->user()->name); ?>">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="user-dropdown-header" style="display:flex;align-items:center;gap:10px;">
                            <div style="width:36px;height:36px;border-radius:50%;background:var(--orange);color:#fff;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                            </div>
                            <div>
                                <p class="user-dropdown-name"><?php echo e(auth()->user()->name); ?></p>
                                <p style="font-size:12px;color:#94A3B8;"><?php echo e(auth()->user()->email); ?></p>
                            </div>
                        </div>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="user-dropdown-item">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                Admin Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="user-dropdown-item">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Akun Saya
                            </a>
                            <a href="<?php echo e(route('orders.index')); ?>" class="user-dropdown-item">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                Pesanan Saya
                            </a>
                            <a href="<?php echo e(route('cart.index')); ?>" class="user-dropdown-item">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                Keranjang
                            </a>
                        <?php endif; ?>
                        <div class="user-dropdown-divider"></div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="user-dropdown-item user-dropdown-logout">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="nav-icon-btn" title="Login">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
            <?php endif; ?>

            <div class="cart-wrapper">
                <a href="<?php echo e(route('cart.index')); ?>" class="nav-icon-btn" title="Keranjang">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <?php try { $cartCount = \App\Http\Controllers\CartController::count(); } catch(\Exception $e) { $cartCount = 0; } ?>
                    <?php if($cartCount > 0): ?><span class="cart-badge"><?php echo e($cartCount); ?></span><?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    
    <div class="navbar-search" id="navbarSearch">
        <div class="search-bar-wrap">
            <form action="<?php echo e(route('products.index')); ?>" method="GET" style="width:100%;display:flex;align-items:center;position:relative;">
                <input type="text" id="searchInput" name="q" class="search-input" placeholder="Cari produk aksesoris..." autocomplete="off">
                <button type="submit" class="search-submit-btn">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                </button>
                <button type="button" class="search-close-btn" onclick="closeSearch()">✕</button>
            </form>
        </div>
    </div>
</nav>


<div class="mobile-overlay" id="mobileOverlay" onclick="closeMobileMenu()"></div>
<div class="mobile-drawer" id="mobileDrawer">
    <div class="mobile-drawer-header">
        <svg viewBox="0 0 220 60" fill="none" style="width:140px;height:38px;">
            <text x="100" y="38" text-anchor="middle" font-family="'Exo 2', sans-serif" font-size="35" font-weight="800" fill="white" letter-spacing="-0.5">Accecories</text>
            <text x="100" y="56" text-anchor="middle" font-family="'Exo 2', sans-serif" font-size="13" font-weight="700" fill="white" opacity="0.6" letter-spacing="6">ZONE</text>
        </svg>
        <button onclick="closeMobileMenu()" style="background:transparent;border:none;color:rgba(255,255,255,0.6);font-size:24px;cursor:pointer;padding:4px;line-height:1;">✕</button>
    </div>

    <?php if(auth()->guard()->check()): ?>
    <div class="mobile-user-info">
        <div class="mobile-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
        <div>
            <p class="mobile-user-name"><?php echo e(auth()->user()->name); ?></p>
            <p class="mobile-user-email"><?php echo e(auth()->user()->email); ?></p>
        </div>
    </div>
    <?php endif; ?>

    <nav class="mobile-nav">
        <a href="<?php echo e(auth()->check() && auth()->user()->role === 'customer' ? route('customer.dashboard') : route('home')); ?>" class="mobile-nav-item" onclick="closeMobileMenu()">🏠 Beranda</a>
        <details class="mobile-nav-group">
            <summary class="mobile-nav-item">
                <span>📦 Semua Produk</span>
                <svg class="nav-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
            </summary>
            <div>
                <a href="<?php echo e(route('products.index')); ?>" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">— Lihat Semua</a>
                <a href="<?php echo e(route('products.index')); ?>?sort=latest" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">— Produk Terbaru</a>
                <a href="<?php echo e(route('products.index')); ?>?sort=price_asc" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">— Harga Terendah</a>
            </div>
        </details>

        <div class="mobile-nav-divider"></div>
        
        <details class="mobile-nav-group">
            <summary class="mobile-nav-item">
                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,0.4);">Kategori</span>
                <svg class="nav-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
            </summary>
            <div>
                <?php try { $mobileCats = \App\Models\Category::take(6)->get(); } catch(\Exception $e) { $mobileCats = collect(); } ?>
                <?php $__currentLoopData = $mobileCats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('products.index')); ?>?category=<?php echo e($cat->category_id); ?>" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">— <?php echo e($cat->category_name); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </details>

        <div class="mobile-nav-divider"></div>

        <details class="mobile-nav-group">
            <summary class="mobile-nav-item">
                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,0.4);">Bantuan</span>
                <svg class="nav-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
            </summary>
            <div>
                <a href="<?php echo e(route('pages.faq')); ?>" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">❓ FAQ</a>
                <a href="<?php echo e(route('pages.pengiriman')); ?>" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">🚚 Pengiriman</a>
                <a href="<?php echo e(route('pages.returns')); ?>" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">🔄 Pengembalian</a>
                <a href="<?php echo e(route('pages.about')); ?>" class="mobile-nav-item mobile-nav-sub" onclick="closeMobileMenu()">🏪 Tentang Kami</a>
                <a href="https://wa.me/6285600373861" target="_blank" class="mobile-nav-item mobile-nav-sub">💬 Hubungi Kami</a>
            </div>
        </details>

        <?php if(auth()->guard()->check()): ?>
        <div class="mobile-nav-divider"></div>
        <p class="mobile-nav-section">Akun Saya</p>
        <?php if(auth()->user()->role === 'admin'): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="mobile-nav-item" onclick="closeMobileMenu()">⚙️ Admin Dashboard</a>
        <?php else: ?>
            <a href="<?php echo e(route('profile.edit')); ?>" class="mobile-nav-item" onclick="closeMobileMenu()">👤 Profil Saya</a>
            <a href="<?php echo e(route('orders.index')); ?>" class="mobile-nav-item" onclick="closeMobileMenu()">📋 Pesanan Saya</a>
            <a href="<?php echo e(route('cart.index')); ?>" class="mobile-nav-item" onclick="closeMobileMenu()">🛒 Keranjang</a>
        <?php endif; ?>
        <div class="mobile-nav-divider"></div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="mobile-nav-item mobile-nav-logout" style="width:100%;text-align:left;background:transparent;border:none;cursor:pointer;font-family:var(--font-main);">
                🚪 Log Out
            </button>
        </form>
        <?php else: ?>
        <div class="mobile-nav-divider"></div>
        <div style="padding:12px 16px;display:flex;gap:10px;">
            <a href="<?php echo e(route('login')); ?>" style="flex:1;text-align:center;padding:10px;background:transparent;border:1px solid rgba(255,255,255,0.3);border-radius:8px;color:#fff;font-size:14px;font-weight:600;text-decoration:none;">Masuk</a>
            <a href="<?php echo e(route('register')); ?>" style="flex:1;text-align:center;padding:10px;background:var(--orange);border:none;border-radius:8px;color:#fff;font-size:14px;font-weight:600;text-decoration:none;">Daftar</a>
        </div>
        <?php endif; ?>
    </nav>
</div>

<?php echo $__env->yieldContent('content'); ?>

<footer class="footer">
    <div class="footer-grid">
        <div>
            <svg viewBox="0 0 220 60" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:180px;height:50px;display:block;margin-bottom:12px;">
                <text x="100" y="38" text-anchor="middle" font-family="'Exo 2', sans-serif" font-size="33" font-weight="800" fill="#2D1B69" letter-spacing="-0.5">Accecories</text>
                <text x="100" y="56" text-anchor="middle" font-family="'Exo 2', sans-serif" font-size="11" font-weight="700" fill="#7C3AED" opacity="0.7" letter-spacing="6">ZONE</text>
            </svg>
            <p class="footer-desc">Tempat untuk mencari aksesori terbaik, terpercaya dan termurah untuk kebutuhan smartphone anda.</p>
            <div class="footer-socials">
                <a href="https://instagram.com/acceszone" target="_blank" rel="noopener" class="social-btn" title="Instagram">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
                <a href="https://facebook.com/acceszone" target="_blank" rel="noopener" class="social-btn" title="Facebook">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                </a>
                <a href="https://tiktok.com/@acceszone" target="_blank" rel="noopener" class="social-btn" title="TikTok">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 0 0-6.13 6.3 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg>
                </a>
            </div>
        </div>
        <div>
            <p class="footer-col-title">Toko</p>
            <div class="footer-links">
                <a href="<?php echo e(route('products.index')); ?>">Semua Produk</a>
                <a href="<?php echo e(route('products.index')); ?>?sort=latest">Produk Terbaru</a>
                <a href="<?php echo e(route('products.index')); ?>?sort=popular">Produk Terlaris</a>
                <a href="<?php echo e(route('pages.about')); ?>">Tentang Kami</a>
            </div>
        </div>
        <div>
            <p class="footer-col-title">Bantuan & Panduan</p>
            <div class="footer-links">
                <a href="<?php echo e(route('pages.pengiriman')); ?>">Informasi Pengiriman</a>
                <a href="<?php echo e(route('pages.returns')); ?>">Pengembalian Barang</a>
                <a href="<?php echo e(route('pages.terms')); ?>">Kebijakan Privasi</a>
                <a href="<?php echo e(route('pages.privacy')); ?>">Syarat dan ketentuan</a>
            </div>
        </div>
        <div>
            <p class="footer-col-title">Kontak</p>
            <a href="mailto:support@acceszone.com" class="footer-contact-item" style="text-decoration:none;">
                <svg class="icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>support@acceszone.com</span>
            </a>
            <a href="https://wa.me/6285600373861" target="_blank" class="footer-contact-item" style="text-decoration:none;">
                <svg class="icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.83a16 16 0 0 0 6.29 6.29l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>+62 856 0037 3861</span>
            </a>
            <a href="https://maps.app.goo.gl/W3ff1cqK7pkVtXrr9" target="_blank" class="footer-contact-item" style="text-decoration:none;">
                <svg class="icon" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Bogosari,Kec. Pagerruyung, Kabupaten Kendal,</span>
            </a>
        </div>
    </div>
    <div class="footer-bottom">
        <p class="footer-copy">© 2026 ACCESSORIES ZONE. ALL RIGHTS RESERVED.</p>
        <div class="footer-legal">
            <span style="display:flex;align-items:center;gap:8px;font-size:12px;color:#374151;">
                <img src="https://midtrans.com/assets/favicon.ico" style="width:16px;height:16px;border-radius:3px;" onerror="this.style.display='none'">
                Pembayaran aman via <strong style="color:#2D1B69;">Midtrans</strong>
            </span>
        </div>
    </div>
</footer>

<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
function openSearch() {
    document.getElementById('navbarNormal').style.display = 'none';
    document.getElementById('navbarSearch').style.display = 'flex';
    document.getElementById('searchInput').focus();
}
function closeSearch() {
    document.getElementById('navbarSearch').style.display = 'none';
    document.getElementById('navbarNormal').style.display = 'flex';
    document.getElementById('searchInput').value = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeSearch(); closeMobileMenu(); } });

function toggleDropdown(el) {
    const dropdown = el.querySelector('.dropdown');
    if (!dropdown) return;
    const isOpen = dropdown.classList.contains('open');
    document.querySelectorAll('.nav-item .dropdown.open').forEach(d => d.classList.remove('open'));
    if (!isOpen) dropdown.classList.add('open');
}
function toggleUserDropdown(e) {
    e.stopPropagation();
    document.getElementById('userDropdown')?.classList.toggle('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nav-item'))
        document.querySelectorAll('.nav-item .dropdown.open').forEach(d => d.classList.remove('open'));
    if (!e.target.closest('#userDropdownWrap'))
        document.getElementById('userDropdown')?.classList.remove('open');
});

function toggleMobileMenu() {
    const drawer  = document.getElementById('mobileDrawer');
    const overlay = document.getElementById('mobileOverlay');
    const btn     = document.getElementById('hamburgerBtn');
    const isOpen  = drawer.classList.contains('open');
    if (isOpen) { closeMobileMenu(); return; }
    drawer.classList.add('open');
    overlay.classList.add('open');
    btn.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeMobileMenu() {
    document.getElementById('mobileDrawer')?.classList.remove('open');
    document.getElementById('mobileOverlay')?.classList.remove('open');
    document.getElementById('hamburgerBtn')?.classList.remove('active');
    document.body.style.overflow = '';
}

window.addEventListener('scroll', () => {
    document.getElementById('navbar').style.boxShadow =
        window.scrollY > 20 ? '0 4px 24px rgba(0,0,0,0.2)' : 'none';
});

/* ═══ TOAST NOTIFICATION — Cart ═══ */
function showCartToast(data) {
    // Hapus toast lama
    document.querySelectorAll('.cart-toast').forEach(t => t.remove());

    const toast = document.createElement('div');
    toast.className = 'cart-toast';
    toast.innerHTML = `
        <button class="cart-toast-close" onclick="this.parentElement.classList.add('exit');setTimeout(()=>this.parentElement.remove(),350)">&times;</button>
        <div class="cart-toast-body">
            ${data.product.image
                ? `<img src="${data.product.image}" alt="" class="cart-toast-img">`
                : `<div class="cart-toast-img cart-toast-img-placeholder">📦</div>`}
            <div class="cart-toast-info">
                <p class="cart-toast-label">✅ Ditambahkan ke keranjang</p>
                <p class="cart-toast-name">${data.product.name}</p>
                ${data.product.color ? `<p class="cart-toast-color">Warna: <strong>${data.product.color}</strong></p>` : ''}
                <p class="cart-toast-price">${data.product.price}</p>
            </div>
        </div>
        <div class="cart-toast-progress"><div class="cart-toast-progress-bar"></div></div>
    `;
    document.body.appendChild(toast);

    // Auto-dismiss setelah 3.5 detik
    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.add('exit');
            setTimeout(() => toast.remove(), 350);
        }
    }, 3500);
}

function updateCartBadge(count) {
    let badge = document.querySelector('.cart-badge');
    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            document.querySelector('.cart-wrapper')?.appendChild(badge);
        }
        badge.textContent = count;
    } else if (badge) {
        badge.remove();
    }
}

/* ═══ AJAX INTERCEPTOR — semua form.add-cart-form ═══ */
document.addEventListener('submit', function(e) {
    const form = e.target.closest('.add-cart-form');
    if (!form) return;
    // Jangan intercept jika ada redirect_checkout
    if (form.querySelector('input[name="redirect_checkout"]')) return;

    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    if (btn) btn.disabled = true;

    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: formData,
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showCartToast(data);
            updateCartBadge(data.cart_count);
        } else {
            alert(data.message || 'Gagal menambahkan ke keranjang.');
        }
    })
    .catch(() => alert('Terjadi kesalahan. Coba lagi.'))
    .finally(() => { if (btn) btn.disabled = false; });
});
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
</html><?php /**PATH C:\E Commerce1\AccesZone\resources\views/layouts/app.blade.php ENDPATH**/ ?>