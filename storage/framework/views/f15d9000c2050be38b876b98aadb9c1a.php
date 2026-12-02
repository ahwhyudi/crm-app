<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Supernotaris CRM — Sistem Manajemen Pelanggan Notaris & PPAT'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tabler/tabler.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tabler-icons/tabler-icons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/supernotaris.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="page">
        
        <aside id="snSidebar" class="navbar navbar-vertical navbar-expand-lg sn-sidebar d-none d-lg-flex d-print-none" aria-label="Navigasi sidebar">
            <div class="d-flex flex-column h-100 w-100">
                <div class="sn-brand-header">
                    <a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none d-flex align-items-center gap-2 text-start min-w-0 flex-grow-1 overflow-hidden">
                        <span class="sn-brand-mark">SN</span>
                        <span class="sn-sidebar-text min-w-0 flex-grow-1 overflow-hidden">
                            <span class="d-flex align-items-baseline gap-1">
                                <span class="sn-brand-title">Supernotaris</span>
                                <span class="small fw-semibold text-secondary">CRM</span>
                            </span>
                            <span class="d-block sn-brand-subtitle text-truncate">
                                Customer Relationship Management
                            </span>
                        </span>
                    </a>
                    <button type="button" id="btnToggleSidebar" class="btn btn-sm btn-icon border-0 text-secondary d-none d-lg-inline-flex flex-shrink-0" aria-label="Ciutkan sidebar">
                        <i class="ti ti-layout-sidebar-left-collapse fs-3"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse show flex-grow-1 overflow-y-auto px-2 py-2" id="sidebar-menu">
                    <nav aria-label="Navigasi utama" class="w-100">
                        <div class="sn-sidebar-heading">Menu Utama</div>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="<?php echo e(route('crm.dashboard')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.dashboard') ? 'active' : ''); ?>">
                                    <i class="ti ti-layout-dashboard"></i>
                                    <span class="sn-sidebar-text">Dashboard</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Manajemen Pelanggan</div>
                        <ul class="list-unstyled mb-0 d-grid gap-1">
                            <li>
                                <a href="<?php echo e(route('crm.customers.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.customers.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-users"></i>
                                    <span class="sn-sidebar-text">Pelanggan</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.leads.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.leads.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-user-plus"></i>
                                    <span class="sn-sidebar-text">Prospek</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.opportunities.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.opportunities.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-briefcase"></i>
                                    <span class="sn-sidebar-text">Peluang</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Aktivitas Pelanggan</div>
                        <ul class="list-unstyled mb-0 d-grid gap-1">
                            <li>
                                <a href="<?php echo e(route('crm.activities.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.activities.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-message-dots"></i>
                                    <span class="sn-sidebar-text">Aktivitas</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.follow-ups.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.follow-ups.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-calendar-check"></i>
                                    <span class="sn-sidebar-text">Tindak Lanjut</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.complaints.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.complaints.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-alert-triangle"></i>
                                    <span class="sn-sidebar-text">Pengaduan</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Analitik</div>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="<?php echo e(route('crm.reports.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.reports.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-chart-bar"></i>
                                    <span class="sn-sidebar-text">Laporan</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Sistem</div>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="<?php echo e(route('crm.settings.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.settings.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-settings"></i>
                                    <span class="sn-sidebar-text">Pengaturan</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <div class="sn-sidebar-footer sn-sidebar-text">
                    <div class="fw-semibold text-dark small text-truncate">Kantor Notaris &amp; PPAT</div>
                    <div class="text-secondary text-truncate" style="font-size: 11px;">Jakarta Selatan · Portal Admin</div>
                </div>
            </div>
        </aside>

        
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="snMobileNav" aria-labelledby="snMobileNavLabel" style="width: 260px;">
            <div class="offcanvas-header border-bottom">
                <div class="d-flex align-items-center gap-2" id="snMobileNavLabel">
                    <span class="sn-brand-mark">SN</span>
                    <div>
                        <div class="sn-brand-title">Supernotaris CRM</div>
                        <div class="sn-brand-subtitle">Customer Relationship Management</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu navigasi"></button>
            </div>
            <div class="offcanvas-body p-2 d-flex flex-column justify-content-between">
                <nav aria-label="Navigasi seluler">
                    <div class="sn-sidebar-heading mt-1">Menu Utama</div>
                    <a href="<?php echo e(route('crm.dashboard')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.dashboard') ? 'active' : ''); ?>"><i class="ti ti-layout-dashboard"></i><span>Dashboard</span></a>
                    <div class="sn-sidebar-heading">Manajemen Pelanggan</div>
                    <a href="<?php echo e(route('crm.customers.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.customers.*') ? 'active' : ''); ?>"><i class="ti ti-users"></i><span>Pelanggan</span></a>
                    <a href="<?php echo e(route('crm.leads.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.leads.*') ? 'active' : ''); ?>"><i class="ti ti-user-plus"></i><span>Prospek</span></a>
                    <a href="<?php echo e(route('crm.opportunities.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.opportunities.*') ? 'active' : ''); ?>"><i class="ti ti-briefcase"></i><span>Peluang</span></a>
                    <div class="sn-sidebar-heading">Aktivitas Pelanggan</div>
                    <a href="<?php echo e(route('crm.activities.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.activities.*') ? 'active' : ''); ?>"><i class="ti ti-message-dots"></i><span>Aktivitas</span></a>
                    <a href="<?php echo e(route('crm.follow-ups.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.follow-ups.*') ? 'active' : ''); ?>"><i class="ti ti-calendar-check"></i><span>Tindak Lanjut</span></a>
                    <a href="<?php echo e(route('crm.complaints.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.complaints.*') ? 'active' : ''); ?>"><i class="ti ti-alert-triangle"></i><span>Pengaduan</span></a>
                    <div class="sn-sidebar-heading">Analitik</div>
                    <a href="<?php echo e(route('crm.reports.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.reports.*') ? 'active' : ''); ?>"><i class="ti ti-chart-bar"></i><span>Laporan</span></a>
                    <div class="sn-sidebar-heading">Sistem</div>
                    <a href="<?php echo e(route('crm.settings.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.settings.*') ? 'active' : ''); ?>"><i class="ti ti-settings"></i><span>Pengaturan</span></a>
                </nav>
                <div class="sn-sidebar-footer rounded">
                    <div class="fw-semibold text-dark small">Kantor Notaris &amp; PPAT</div>
                    <div class="text-secondary" style="font-size: 11px;">Jakarta Selatan · Portal Admin</div>
                </div>
            </div>
        </div>

        
        <div class="page-wrapper sn-page-wrapper min-vh-100 d-flex flex-column">
            <header class="sn-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 gap-3 d-print-none">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none px-2 py-1" data-bs-toggle="offcanvas" data-bs-target="#snMobileNav" aria-label="Buka menu navigasi">
                        <i class="ti ti-menu-2 fs-3"></i>
                    </button>
                    <nav aria-label="Breadcrumb" class="min-w-0">
                        <?php echo $__env->yieldContent('breadcrumb'); ?>
                    </nav>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <form action="<?php echo e(route('crm.search')); ?>" method="GET" class="d-none d-md-block" style="width: 270px;">
                        <div class="input-icon">
                            <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                            <input type="search" name="q" class="form-control form-control-sm sn-search-input" placeholder="Cari pelanggan, prospek, peluang..." aria-label="Pencarian global">
                        </div>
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
                        <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 py-1 px-2" data-bs-toggle="dropdown" aria-label="Profil Administrator">
                            <img src="<?php echo e(asset('assets/images/avatar_notary_admin.jpg')); ?>" alt="<?php echo e(auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.'); ?>" class="sn-avatar-img">
                            <span class="d-none d-sm-block text-start lh-sm">
                                <span class="d-block fw-semibold text-dark" style="font-size: 12.5px;"><?php echo e(auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.'); ?></span>
                                <span class="d-block text-secondary" style="font-size: 11px;">Administrator CRM</span>
                            </span>
                            <i class="ti ti-chevron-down fs-5 text-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm" style="width: 230px;">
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
            </header>

            <main class="page-body flex-grow-1 py-4">
                <div class="container-xl">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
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
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\laravel-temp\resources\views/layouts/app.blade.php ENDPATH**/ ?>