<?php
    $name = auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.';
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');

    $colors = [
        ['bg' => '#FCE7F3', 'text' => '#BE185D'],
        ['bg' => '#DBEAFE', 'text' => '#1D4ED8'],
        ['bg' => '#D1FAE5', 'text' => '#047857'],
        ['bg' => '#FEF3C7', 'text' => '#B45309'],
        ['bg' => '#EDE9FE', 'text' => '#6D28D9'],
        ['bg' => '#FCE7D6', 'text' => '#C2410C'],
    ];

    $color = $colors[auth()->id() % count($colors)];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
     <title><?php echo $__env->yieldContent('title', 'DNW CRM | Sistem Manajemen Pelanggan Notaris & PPAT'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tabler/tabler.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tabler-icons/tabler-icons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/notaris-crm.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<?php
    $authUser = auth()->user();
    $isOpsUser = $authUser && method_exists($authUser, 'isOpsRole') && $authUser->isOpsRole() && Route::has('crm.ops.travel-orders.index');
    $useOpsShell = $isOpsUser || request()->routeIs('crm.ops.*');
    $homeRoute = $isOpsUser ? route('crm.ops.travel-orders.index') : route('crm.dashboard');
?>
<body class="<?php echo e($useOpsShell ? 'sn-ops-layout' : ''); ?>">
    <div class="page">
       <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <div class="page-wrapper sn-page-wrapper min-vh-100 d-flex flex-column">
            <header class="sn-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 gap-2 gap-sm-3 d-print-none">
                <?php if($useOpsShell): ?>
                    <a href="<?php echo e(route('crm.ops.travel-orders.index')); ?>" class="text-decoration-none d-flex align-items-center gap-2 min-w-0">
                        <span class="sn-brand-mark">DNW</span>
                        <span class="min-w-0">
                            <span class="d-block sn-brand-title text-truncate">Notaris CRM</span>
                            <span class="d-block sn-brand-subtitle text-truncate">Laporan Surat Jalan Ops</span>
                        </span>
                    </a>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <?php if(!$isOpsUser && Route::has('crm.travel-orders.index')): ?>
                            <a href="<?php echo e(route('crm.travel-orders.index')); ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Admin
                            </a>
                        <?php endif; ?>
                        <div class="text-end d-none d-sm-block lh-sm me-1">
                            <div class="fw-semibold text-dark" style="font-size: 12.5px;"><?php echo e($authUser->name ?? 'Petugas Ops'); ?></div>
                            <div class="text-secondary" style="font-size: 11px;"><?php echo e($authUser->role ?? 'Ops'); ?></div>
                        </div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1" aria-label="Keluar dari akun">
                                <i class="ti ti-logout fs-4"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none px-2 py-1" data-bs-toggle="offcanvas" data-bs-target="#snMobileNav" aria-label="Buka menu navigasi">
                            <i class="ti ti-menu-2 fs-3"></i>
                        </button>
                        <nav aria-label="Breadcrumb" class="min-w-0">
                            <?php echo $__env->yieldContent('breadcrumb'); ?>
                        </nav>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <form action="<?php echo e(route('crm.search')); ?>" method="GET" class="position-relative d-none d-md-block" style="width: 270px;" id="snGlobalSearchWrap">
                            <div class="input-icon">
                                <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                                <input type="search" name="q" id="snGlobalSearchInput" value="<?php echo e(request('q')); ?>" class="form-control form-control-sm sn-search-input" placeholder="Cari pelanggan, prospek, peluang..." aria-label="Pencarian global" autocomplete="off">
                            </div>
                            <div id="snGlobalSearchResults" class="dropdown-menu w-100 shadow-sm mt-1 p-0" style="max-height: 300px; overflow-y: auto;"></div>
                        </form>

                        <div class="dropdown">
                            <button type="button" class="btn btn-outline-secondary btn-sm position-relative px-2 py-1" data-bs-toggle="dropdown" aria-label="Notifikasi pengingat">
                                <i class="ti ti-bell fs-3"></i>
                                <?php if(($urgentNotificationsCount ?? 0) > 0): ?>
                                    <span class="badge bg-danger text-white position-absolute top-0 start-100 translate-middle px-1" style="font-size: 10px; border-radius: 4px;">
                                        <?php echo e($urgentNotificationsCount); ?>

                                    </span>
                                <?php endif; ?>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end shadow-sm p-0" style="width: 320px;">
                                <?php echo $__env->yieldContent('notifications'); ?>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button type="button"
                            class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 py-1 px-2"
                            data-bs-toggle="dropdown" aria-label="Profil Administrator">
                            <div class="sn-avatar-initials"
                                style="background-color: <?php echo e($color['bg']); ?>; color: <?php echo e($color['text']); ?>;">
                                <?php echo e($initials); ?>

                            </div>
                            <span class="d-none d-sm-block text-start lh-sm">
                                <span class="d-block fw-semibold text-dark"
                                    style="font-size: 12.5px;"><?php echo e(auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.'); ?></span>
                                <span class="d-block text-secondary" style="font-size: 11px;">Administrator CRM</span>
                            </span>
                            <i class="ti ti-chevron-down fs-5 text-secondary"></i>
                        </button>
                            <div class="dropdown-menu dropdown-menu-end shadow-sm" style="width: 230px;">
                                <?php if(Route::has('crm.users.index') && ($authUser?->canManageUsers() ?? true)): ?>
                                    <a href="<?php echo e(route('crm.users.index')); ?>" class="dropdown-item py-2"><i class="ti ti-user-cog me-2"></i> Manajemen Pengguna</a>
                                <?php endif; ?>
                                <a href="<?php echo e(route('crm.settings.index')); ?>" class="dropdown-item py-2"><i class="ti ti-settings me-2"></i> Pengaturan CRM</a>
                                <a href="<?php echo e(route('crm.reports.index')); ?>" class="dropdown-item py-2"><i class="ti ti-chart-bar me-2"></i> Ringkasan Kinerja</a>
                                <div class="dropdown-divider my-1"></div>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="ti ti-logout me-2"></i> Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </header>

            <main class="page-body flex-grow-1 <?php echo e($useOpsShell ? 'py-3 py-md-4' : 'py-4'); ?>">
                <?php if($useOpsShell): ?>
                    <div class="container-fluid px-3 px-sm-4">
                        <div class="sn-ops-container">
                            <?php echo $__env->yieldContent('content'); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="container-xl">
                        <?php echo $__env->yieldContent('content'); ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="<?php echo e(asset('assets/vendor/tabler/tabler.min.js')); ?>"></script>
    <script>
        document.getElementById('btnToggleSidebar')?.addEventListener('click', function () {
            const sidebar = document.getElementById('snSidebar');
            const collapsed = sidebar.classList.toggle('is-collapsed');
            document.body.classList.toggle('sidebar-collapsed', collapsed);
        });

        (function () {
            const wrap = document.getElementById('snGlobalSearchWrap');
            const input = document.getElementById('snGlobalSearchInput');
            const results = document.getElementById('snGlobalSearchResults');
            if (!wrap || !input || !results) return;

            const searchEndpoint = <?php echo json_encode(route('crm.search'), 15, 512) ?>;
            let debounceTimer = null;
            let activeController = null;

            function escapeHtmlText(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function renderDropdown(q, matches) {
                if (!matches.length) {
                    results.innerHTML = '<div class="px-3 py-3 text-center text-secondary small">Tidak ada hasil untuk "' + escapeHtmlText(q) + '"</div>';
                } else {
                    results.innerHTML = matches.slice(0, 7).map(function (m) {
                        const safeUrl = (m.url && /^(\/|https?:\/\/)/i.test(m.url)) ? m.url : '#';
                        return '<a href="' + escapeHtmlText(safeUrl) + '" class="dropdown-item py-2 border-bottom text-decoration-none">' +
                            '<div class="fw-medium small text-dark text-truncate">' + escapeHtmlText(m.title) + '</div>' +
                            '<div class="text-secondary text-truncate" style="font-size: 11px;">' + escapeHtmlText(m.sub) + '</div>' +
                            '</a>';
                    }).join('') +
                    '<a href="' + escapeHtmlText(searchEndpoint + '?q=' + encodeURIComponent(q)) + '" class="dropdown-item py-2 text-center small fw-semibold text-primary bg-light-subtle">' +
                        'Lihat semua hasil untuk "' + escapeHtmlText(q) + '"' +
                    '</a>';
                }
                results.classList.add('show');
            }

            input.addEventListener('input', function () {
                const q = input.value.trim();
                window.clearTimeout(debounceTimer);
                if (!q) {
                    results.classList.remove('show');
                    return;
                }
                debounceTimer = window.setTimeout(async function () {
                    if (activeController) activeController.abort();
                    activeController = new AbortController();
                    try {
                        const url = searchEndpoint + '?q=' + encodeURIComponent(q) + '&ajax=1';
                        const res = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            signal: activeController.signal
                        });
                        if (!res.ok) return;
                        const contentType = res.headers.get('content-type') || '';
                        if (contentType.includes('application/json')) {
                            const data = await res.json();
                            renderDropdown(q, Array.isArray(data.matches) ? data.matches : []);
                        } else {
                            const html = await res.text();
                            const doc = new DOMParser().parseFromString(html, 'text/html');
                            const parsed = [];
                            doc.querySelectorAll('#snSearchResultsGrid a.list-group-item').forEach(function (a) {
                                const titleEl = a.querySelector('.fw-semibold');
                                const subEl = a.querySelector('.text-secondary');
                                parsed.push({
                                    title: titleEl ? titleEl.textContent.trim() : a.textContent.trim(),
                                    sub: subEl ? subEl.textContent.trim() : '',
                                    url: a.getAttribute('href') || '#'
                                });
                            });
                            renderDropdown(q, parsed);
                        }
                    } catch (err) {
                        if (err && err.name !== 'AbortError') {
                            results.classList.remove('show');
                        }
                    }
                }, 200);
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    results.classList.remove('show');
                }
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) {
                    results.classList.remove('show');
                }
            });
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\Desktop\dnw crm\crm-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>