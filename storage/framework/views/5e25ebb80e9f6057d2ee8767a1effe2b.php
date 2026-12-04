
        <aside id="snSidebar" class="navbar navbar-vertical navbar-expand-lg sn-sidebar d-none d-lg-flex d-print-none"
            aria-label="Navigasi sidebar">
            <div class="d-flex flex-column h-100 w-100">
                <div class="sn-brand-header">
                    <a href="<?php echo e(route('crm.dashboard')); ?>"
                        class="text-decoration-none d-flex align-items-center gap-2 text-start min-w-0 flex-grow-1 overflow-hidden">
                        <span class="sn-brand-mark">DNW</span>
                        <span class="sn-sidebar-text min-w-0 flex-grow-1 overflow-hidden">
                            <span class="d-flex align-items-baseline gap-1">
                                
                                <span class="sn-brand-title">CRM</span>
                            </span>
                            <span class="d-block sn-brand-subtitle text-truncate">
                                Customer Relationship Management
                            </span>
                        </span>
                    </a>
                    
                </div>

                <div class="collapse navbar-collapse show flex-grow-1 overflow-y-auto px-2 py-2" id="sidebar-menu">
                    <nav aria-label="Navigasi utama" class="w-100">
                        <div class="sn-sidebar-heading">Menu Utama</div>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="<?php echo e(route('crm.dashboard')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.dashboard') ? 'active' : ''); ?>">
                                    <i class="ti ti-layout-dashboard"></i>
                                    <span class="sn-sidebar-text">Dashboard</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Manajemen Pelanggan</div>
                        <ul class="list-unstyled mb-0 d-grid gap-1">
                            <li>
                                <a href="<?php echo e(route('crm.customers.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.customers.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-users"></i>
                                    <span class="sn-sidebar-text">Pelanggan</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.leads.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.leads.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-user-plus"></i>
                                    <span class="sn-sidebar-text">Prospek</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.opportunities.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.opportunities.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-briefcase"></i>
                                    <span class="sn-sidebar-text">Peluang</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Aktivitas Pelanggan</div>
                        <ul class="list-unstyled mb-0 d-grid gap-1">
                            <li>
                                <a href="<?php echo e(route('crm.activities.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.activities.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-message-dots"></i>
                                    <span class="sn-sidebar-text">Aktivitas</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.follow-ups.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.follow-ups.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-calendar-check"></i>
                                    <span class="sn-sidebar-text">Tindak Lanjut</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('crm.complaints.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.complaints.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-alert-triangle"></i>
                                    <span class="sn-sidebar-text">Pengaduan</span>
                                </a>
                            </li>
                             <?php if(Route::has('crm.travel-orders.index')): ?>
                                <li>
                                    <a href="<?php echo e(route('crm.travel-orders.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.travel-orders.*') ? 'active' : ''); ?>">
                                        <i class="ti ti-truck-delivery"></i>
                                        <span class="sn-sidebar-text">Surat Jalan</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <div class="sn-sidebar-heading">Analitik</div>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="<?php echo e(route('crm.reports.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.reports.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-chart-bar"></i>
                                    <span class="sn-sidebar-text">Laporan</span>
                                </a>
                            </li>
                        </ul>

                        <div class="sn-sidebar-heading">Sistem</div>
                        <ul class="list-unstyled mb-0">
                            <?php if(Route::has('crm.users.index') && (auth()->user()?->canManageUsers() ?? true)): ?>
                                <li>
                                    <a href="<?php echo e(route('crm.users.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.users.*') ? 'active' : ''); ?>">
                                        <i class="ti ti-user-cog"></i>
                                        <span class="sn-sidebar-text">Pengguna</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a href="<?php echo e(route('crm.settings.index')); ?>"
                                    class="sn-nav-link <?php echo e(request()->routeIs('crm.settings.*') ? 'active' : ''); ?>">
                                    <i class="ti ti-settings"></i>
                                    <span class="sn-sidebar-text">Pengaturan</span>
                                </a>
                            </li>
                        </ul>

                    </nav>
                </div>

                <div class="sn-sidebar-footer sn-sidebar-text">
                    <div class="d-flex align-items-center gap-2">
                        <span class="sn-footer-icon">
                            <i class="ti ti-building"></i>
                        </span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fw-semibold text-dark small text-truncate">Kantor Notaris &amp; PPAT Desra Natasha WN, S.H, M.H, M.Kn.</div>
                            <div class="text-secondary text-truncate" style="font-size: 11px;">Tangerang Selatan · Portal
                                Admin</div>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-secondary w-100 sn-logout-btn">
                            <i class="ti ti-logout"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="snMobileNav"
            aria-labelledby="snMobileNavLabel" style="width: 260px;">
            <div class="offcanvas-header border-bottom">
                <div class="d-flex align-items-center gap-2" id="snMobileNavLabel">
                    <span class="sn-brand-mark">DWN</span>
                    <div>
                        <div class="sn-brand-title">CRM</div>
                        <div class="sn-brand-subtitle">Customer Relationship Management</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    aria-label="Tutup menu navigasi"></button>
            </div>
            <div class="offcanvas-body p-2 d-flex flex-column justify-content-between">
                <nav aria-label="Navigasi seluler">
                    <div class="sn-sidebar-heading mt-1">Menu Utama</div>
                    <a href="<?php echo e(route('crm.dashboard')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.dashboard') ? 'active' : ''); ?>"><i
                            class="ti ti-layout-dashboard"></i><span>Dashboard</span></a>
                    <div class="sn-sidebar-heading">Manajemen Pelanggan</div>
                    <a href="<?php echo e(route('crm.customers.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.customers.*') ? 'active' : ''); ?>"><i
                            class="ti ti-users"></i><span>Pelanggan</span></a>
                    <a href="<?php echo e(route('crm.leads.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.leads.*') ? 'active' : ''); ?>"><i
                            class="ti ti-user-plus"></i><span>Prospek</span></a>
                    <a href="<?php echo e(route('crm.opportunities.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.opportunities.*') ? 'active' : ''); ?>"><i
                            class="ti ti-briefcase"></i><span>Peluang</span></a>
                    <div class="sn-sidebar-heading">Aktivitas Pelanggan</div>
                    <a href="<?php echo e(route('crm.activities.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.activities.*') ? 'active' : ''); ?>"><i
                            class="ti ti-message-dots"></i><span>Aktivitas</span></a>
                    <a href="<?php echo e(route('crm.follow-ups.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.follow-ups.*') ? 'active' : ''); ?>"><i
                            class="ti ti-calendar-check"></i><span>Tindak Lanjut</span></a>
                    <a href="<?php echo e(route('crm.complaints.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.complaints.*') ? 'active' : ''); ?>"><i
                            class="ti ti-alert-triangle"></i><span>Pengaduan</span></a>
                            <?php if(Route::has('crm.travel-orders.index')): ?>
                        <a href="<?php echo e(route('crm.travel-orders.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.travel-orders.*') ? 'active' : ''); ?>"><i class="ti ti-truck-delivery"></i><span>Surat Jalan</span></a>
                    <?php endif; ?>
                    <div class="sn-sidebar-heading">Analitik</div>
                    <a href="<?php echo e(route('crm.reports.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.reports.*') ? 'active' : ''); ?>"><i
                            class="ti ti-chart-bar"></i><span>Laporan</span></a>
                    <div class="sn-sidebar-heading">Sistem</div>
                     <?php if(Route::has('crm.users.index') && (auth()->user()?->canManageUsers() ?? true)): ?>
                        <a href="<?php echo e(route('crm.users.index')); ?>" class="sn-nav-link <?php echo e(request()->routeIs('crm.users.*') ? 'active' : ''); ?>"><i class="ti ti-user-cog"></i><span>Pengguna</span></a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('crm.settings.index')); ?>"
                        class="sn-nav-link <?php echo e(request()->routeIs('crm.settings.*') ? 'active' : ''); ?>"><i
                            class="ti ti-settings"></i><span>Pengaturan</span></a>
                </nav>
                <div class="sn-sidebar-footer rounded">
                    <div class="d-flex align-items-center gap-2">
                        <span class="sn-footer-icon">
                            <i class="ti ti-building"></i>
                        </span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fw-semibold text-dark small text-truncate">Kantor Notaris &amp; PPAT Desra Natasha WN, S.H, M.H, M.Kn.</div>
                            <div class="text-secondary text-truncate" style="font-size: 11px;">Tangerang Selatan · Portal
                                Admin</div>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-secondary w-100 sn-logout-btn">
                            <i class="ti ti-logout"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/components/sidebar.blade.php ENDPATH**/ ?>