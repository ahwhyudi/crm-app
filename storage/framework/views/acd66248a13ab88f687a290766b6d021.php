<?php $__env->startSection('title', 'Dashboard CRM — Supernotaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Dashboard CRM</li>
</ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Dashboard CRM</h1>
        <p class="sn-page-subtitle">Ringkasan hubungan pelanggan, prospek, dan peluang bisnis kantor Notaris &amp; PPAT.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('crm.follow-ups.index', ['action' => 'create'])); ?>" class="btn btn-outline-secondary">
            <i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut
        </a>
        <a href="<?php echo e(route('crm.leads.index', ['action' => 'create'])); ?>" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </a>
    </div>
</div>


<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
    <?php $__currentLoopData = $kpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kpi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col">
            <a href="<?php echo e($kpi['url']); ?>" class="sn-kpi-card d-block text-decoration-none">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sn-kpi-label"><?php echo e($kpi['label']); ?></span>
                    <span class="sn-kpi-icon" style="background-color: <?php echo e($kpi['bg']); ?>; color: <?php echo e($kpi['color']); ?>;">
                        <i class="ti <?php echo e($kpi['icon']); ?>"></i>
                    </span>
                </div>
                <div class="sn-kpi-value"><?php echo e($kpi['value']); ?></div>
                <div class="sn-kpi-meta"><?php echo e($kpi['meta']); ?></div>
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Pertumbuhan Pelanggan (12 Bulan Terakhir)</h2>
                    <div class="card-subtitle">Akumulasi pertumbuhan pelanggan aktif Jan – Des <?php echo e(date('Y')); ?></div>
                </div>
                <a href="<?php echo e(route('crm.reports.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Lihat Laporan <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                <?php echo $__env->make('crm.dashboard.partials.growth-chart', ['points' => $monthlyGrowth], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Corong Konversi Prospek</h2>
                    <div class="card-subtitle">Distribusi prospek pada 7 tahap penawaran</div>
                </div>
                <a href="<?php echo e(route('crm.leads.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Kelola Prospek <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                <?php $__currentLoopData = $leadFunnel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <div class="d-flex align-items-center justify-content-between small mb-1">
                            <span class="fw-medium text-dark"><?php echo e($item['stage']); ?></span>
                            <span class="font-mono-code text-secondary">
                                <?php echo e($item['count']); ?> prospek <span class="text-muted">(Rp<?php echo e(number_format($item['value'], 0, ',', '.')); ?>)</span>
                            </span>
                        </div>
                        <div class="sn-bar-track">
                            <div class="sn-bar-fill" style="width: <?php echo e($item['percent']); ?>%; background-color: <?php echo e($item['color']); ?>;"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>


<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Pipeline Peluang Bisnis</h2>
                    <div class="card-subtitle">Jumlah peluang terbuka dan estimasi nilai transaksi per tahap</div>
                </div>
                <a href="<?php echo e(route('crm.opportunities.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Buka Pipeline <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead>
                        <tr>
                            <th>Tahap Pipeline</th>
                            <th class="text-end">Jumlah Peluang</th>
                            <th class="text-end">Estimasi Nilai Bisnis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $opportunityPipeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="fw-medium"><?php echo e($row['stage']); ?></td>
                                <td class="text-end font-mono-code"><?php echo e($row['count']); ?></td>
                                <td class="text-end font-mono-code fw-medium text-primary">Rp<?php echo e(number_format($row['value'], 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Layanan Paling Banyak Diminta</h2>
                    <div class="card-subtitle">Distribusi permintaan layanan Notaris &amp; PPAT</div>
                </div>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                <?php $__currentLoopData = $topServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <div class="d-flex align-items-center justify-content-between small mb-1">
                            <span class="fw-medium text-dark"><?php echo e($svc['name']); ?></span>
                            <span class="font-mono-code text-secondary"><?php echo e($svc['count']); ?> permintaan (<?php echo e($svc['percentage']); ?>%)</span>
                        </div>
                        <div class="sn-bar-track">
                            <div class="sn-bar-fill" style="width: <?php echo e($svc['percentage']); ?>%; background-color: #19365B;"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>


<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Tindak Lanjut Mendatang</h2>
                    <div class="card-subtitle">Jadwal komunikasi prioritas yang perlu segera diselesaikan</div>
                </div>
                <a href="<?php echo e(route('crm.follow-ups.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead>
                        <tr>
                            <th>Pelanggan / Prospek</th>
                            <th>Subjek</th>
                            <th>Waktu</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $upcomingFollowUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $followUp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($followUp->is_overdue ? 'sn-row-overdue' : ''); ?>">
                                <td class="fw-medium"><?php echo e($followUp->related_name); ?></td>
                                <td><?php echo e(Str::limit($followUp->subject, 42)); ?></td>
                                <td class="font-mono-code small text-secondary text-nowrap"><?php echo e($followUp->scheduled_at->translatedFormat('d F Y, H:i')); ?> WIB</td>
                                <td><span class="sn-badge sn-badge-warning"><?php echo e($followUp->priority); ?></span></td>
                                <td><span class="sn-badge <?php echo e($followUp->is_overdue ? 'sn-badge-danger' : 'sn-badge-warning'); ?>"><?php echo e($followUp->is_overdue ? 'Terlambat' : $followUp->status); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada jadwal tindak lanjut mendatang.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Aktivitas Terbaru</h2>
                    <div class="card-subtitle">Riwayat interaksi komunikasi terkini</div>
                </div>
                <a href="<?php echo e(route('crm.activities.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">Semua Aktivitas</a>
            </div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="list-group-item px-3 py-2.5">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="fw-medium text-dark small"><?php echo e($activity->related_name); ?></span>
                            <span class="sn-badge sn-badge-primary"><?php echo e($activity->type); ?></span>
                        </div>
                        <div class="text-secondary small mt-1"><?php echo e($activity->description); ?></div>
                        <div class="font-mono-code text-muted mt-1" style="font-size: 11px;"><?php echo e($activity->activity_date->translatedFormat('d F Y, H:i')); ?> WIB</div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas terbaru.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/dashboard/index.blade.php ENDPATH**/ ?>