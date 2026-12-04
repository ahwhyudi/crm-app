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
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tabler/tabler.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/vendor/tabler-icons/tabler-icons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/supernotaris.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
    <div class="page">

        <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        
        <div class="page-wrapper sn-page-wrapper min-vh-100 d-flex flex-column">
            <header class="sn-topbar d-flex align-items-center justify-content-between px-3 px-lg-4 gap-3 d-print-none">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none px-2 py-1"
                        data-bs-toggle="offcanvas" data-bs-target="#snMobileNav" aria-label="Buka menu navigasi">
                        <i class="ti ti-menu-2 fs-3"></i>
                    </button>
                    <nav aria-label="Breadcrumb" class="min-w-0">
                        <?php echo $__env->yieldContent('breadcrumb'); ?>
                    </nav>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <form action="<?php echo e(route('crm.search')); ?>" method="GET" class="d-none d-md-block"
                        style="width: 270px;">
                        <div class="input-icon">
                            <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                            <input type="search" name="q" class="form-control form-control-sm sn-search-input"
                                placeholder="Cari pelanggan, prospek, peluang..." aria-label="Pencarian global">
                        </div>
                    </form>

                    <div class="dropdown">
                        <button type="button" class="btn btn-outline-secondary btn-sm position-relative px-2 py-1"
                            data-bs-toggle="dropdown" aria-label="Notifikasi pengingat">
                            <i class="ti ti-bell fs-3"></i>
                            <?php if(($urgentNotificationsCount ?? 0) > 0): ?>
                                <span
                                    class="badge bg-danger text-white position-absolute top-0 start-100 translate-middle px-1"
                                    style="font-size: 10px; border-radius: 4px;">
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
                            <a href="<?php echo e(route('crm.settings.index')); ?>" class="dropdown-item py-2"><i
                                    class="ti ti-settings me-2"></i> Pengaturan CRM</a>
                            <a href="<?php echo e(route('crm.reports.index')); ?>" class="dropdown-item py-2"><i
                                    class="ti ti-chart-bar me-2"></i> Ringkasan Kinerja</a>
                            <div class="dropdown-divider my-1"></div>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item py-2 text-danger"><i
                                        class="ti ti-logout me-2"></i> Keluar</button>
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
        document.getElementById('btnToggleSidebar')?.addEventListener('click', function() {
            const sidebar = document.getElementById('snSidebar');
            const collapsed = sidebar.classList.toggle('is-collapsed');
            document.body.classList.toggle('sidebar-collapsed', collapsed);
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>