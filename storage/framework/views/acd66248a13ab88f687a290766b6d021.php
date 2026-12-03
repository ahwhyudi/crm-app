<?php $__env->startSection('title', 'Dashboard CRM — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Dashboard CRM</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $compactIdr = function ($amount): string {
        $num = (float) ($amount ?? 0);
        if (abs($num) >= 1000000000) {
            $val = rtrim(rtrim(number_format($num / 1000000000, 1, ',', ''), '0'), ',');
            return 'Rp' . $val . ' M';
        }
        if (abs($num) >= 1000000) {
            return 'Rp' . round($num / 1000000) . ' Jt';
        }
        return 'Rp' . number_format($num, 0, ',', '.');
    };

    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect());
    $serviceOptions = $services ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'services')->where('is_active', true)->orderBy('id')->get()
        : collect(['Pembuatan Akta', 'Pendirian PT', 'Perubahan Anggaran Dasar', 'Jual Beli Properti', 'Balik Nama Sertifikat', 'Legalisasi', 'Waarmerking', 'Perjanjian']));
    if (is_countable($serviceOptions) && count($serviceOptions) === 0) {
        $serviceOptions = ['Pembuatan Akta', 'Pendirian PT', 'Perubahan Anggaran Dasar', 'Jual Beli Properti', 'Balik Nama Sertifikat', 'Legalisasi', 'Waarmerking', 'Perjanjian'];
    }
    $sourceOptions = $sources ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'leadSources')->where('is_active', true)->orderBy('id')->get()
        : collect(['Website', 'WhatsApp', 'Referral Klien', 'Telepon Kantor', 'Kunjungan Kantor']));
    if (is_countable($sourceOptions) && count($sourceOptions) === 0) {
        $sourceOptions = ['Website', 'WhatsApp', 'Referral Klien', 'Telepon Kantor', 'Kunjungan Kantor'];
    }
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
    $leadStages = ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];

    if (!isset($kpis)) {
        $totalCust = class_exists(\App\Models\Customer::class) ? \App\Models\Customer::count() : 0;
        $newLeadsCnt = class_exists(\App\Models\Lead::class) ? \App\Models\Lead::where('status', 'Baru')->count() : 0;
        $openOppsQ = class_exists(\App\Models\Opportunity::class) ? \App\Models\Opportunity::where('status', 'Terbuka') : null;
        $openOppCnt = $openOppsQ ? (clone $openOppsQ)->count() : 0;
        $openOppVal = $openOppsQ ? (float) (clone $openOppsQ)->sum('estimated_value') : 0;
        $todayFuCnt = class_exists(\App\Models\FollowUp::class) ? \App\Models\FollowUp::where('status', '!=', 'Selesai')->whereDate('scheduled_at', today())->count() : 0;
        $overdueFuCnt = class_exists(\App\Models\FollowUp::class) ? \App\Models\FollowUp::where('status', '!=', 'Selesai')->where('scheduled_at', '<', now())->count() : 0;
        $kpis = [
            ['label' => 'Total Pelanggan', 'value' => $totalCust, 'meta' => 'Data pelanggan aktif & terdaftar', 'icon' => 'ti-users', 'bg' => '#EBF0F7', 'color' => '#19365B', 'url' => route('crm.customers.index')],
            ['label' => 'Prospek Baru', 'value' => $newLeadsCnt, 'meta' => 'Siap ditindaklanjuti', 'icon' => 'ti-user-plus', 'bg' => '#EBF3FB', 'color' => '#3978B8', 'url' => route('crm.leads.index')],
            ['label' => 'Peluang Aktif', 'value' => $openOppCnt, 'meta' => 'Nilai ' . $compactIdr($openOppVal), 'icon' => 'ti-briefcase', 'bg' => '#EAF5EF', 'color' => '#25845B', 'url' => route('crm.opportunities.index')],
            ['label' => 'Tindak Lanjut Hari Ini', 'value' => $todayFuCnt, 'meta' => 'Jadwal ' . now()->translatedFormat('d F Y'), 'icon' => 'ti-calendar-event', 'bg' => '#FAF3E6', 'color' => '#C18A32', 'url' => route('crm.follow-ups.index')],
            ['label' => 'Tindak Lanjut Terlambat', 'value' => $overdueFuCnt, 'meta' => 'Perlu tindakan segera', 'icon' => 'ti-alert-circle', 'bg' => '#FBECEC', 'color' => '#C65353', 'url' => route('crm.follow-ups.index', ['status' => 'Terlambat'])],
        ];
    }

    if (!isset($leadFunnel)) {
        $funnelPalette = [
            'Baru' => '#3978B8', 'Dihubungi' => '#52677F', 'Terkualifikasi' => '#19365B',
            'Proposal' => '#C18A32', 'Negosiasi' => '#C18A32', 'Terkonversi' => '#25845B', 'Hilang' => '#C65353',
        ];
        $allLeads = class_exists(\App\Models\Lead::class) ? \App\Models\Lead::get(['status', 'estimated_value']) : collect();
        $maxLeadStageCnt = max(1, collect($leadStages)->map(fn ($st) => $allLeads->where('status', $st)->count())->max() ?? 1);
        $leadFunnel = collect($leadStages)->map(function ($st) use ($allLeads, $maxLeadStageCnt, $funnelPalette) {
            $items = $allLeads->where('status', $st);
            $cnt = $items->count();
            return [
                'stage' => $st,
                'count' => $cnt,
                'value' => (float) $items->sum('estimated_value'),
                'percent' => $cnt === 0 ? 0 : max(5, (int) round(($cnt / $maxLeadStageCnt) * 100)),
                'color' => $funnelPalette[$st] ?? '#19365B',
            ];
        })->all();
    }

    if (!isset($opportunityPipeline)) {
        $openOpps = class_exists(\App\Models\Opportunity::class) ? \App\Models\Opportunity::where('status', 'Terbuka')->get(['stage', 'estimated_value']) : collect();
        $opportunityPipeline = collect(['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'])->map(function ($st) use ($openOpps) {
            $items = $openOpps->where('stage', $st);
            return [
                'stage' => $st,
                'count' => $items->count(),
                'value' => (float) $items->sum('estimated_value'),
            ];
        })->all();
    }

    $pipelineTotalCount = collect($opportunityPipeline)->sum('count');
    $pipelineTotalValue = collect($opportunityPipeline)->sum('value');

    if (!isset($topServices)) {
        $svcCounts = [];
        if (class_exists(\App\Models\Lead::class)) {
            foreach (\App\Models\Lead::pluck('interested_service') as $s) {
                if ($s) $svcCounts[$s] = ($svcCounts[$s] ?? 0) + 1;
            }
        }
        if (class_exists(\App\Models\Opportunity::class)) {
            foreach (\App\Models\Opportunity::pluck('service') as $s) {
                if ($s) $svcCounts[$s] = ($svcCounts[$s] ?? 0) + 1;
            }
        }
        arsort($svcCounts);
        $svcTotal = max(1, array_sum($svcCounts));
        $topServices = collect(array_slice($svcCounts, 0, 6, true))->map(fn ($cnt, $name) => [
            'name' => $name,
            'count' => $cnt,
            'percentage' => (int) round(($cnt / $svcTotal) * 100),
        ])->values()->all();
    }
    $maxServiceCount = max(1, collect($topServices)->max('count') ?? 1);

    if (!isset($upcomingFollowUps)) {
        $upcomingFollowUps = class_exists(\App\Models\FollowUp::class)
            ? \App\Models\FollowUp::where('status', '!=', 'Selesai')->orderBy('scheduled_at')->limit(5)->get()
            : collect();
    }
    if (!isset($recentActivities)) {
        $recentActivities = class_exists(\App\Models\Activity::class)
            ? \App\Models\Activity::orderByDesc('activity_date')->limit(5)->get()
            : collect();
    }
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Dashboard CRM</h1>
        <p class="sn-page-subtitle">Ringkasan hubungan pelanggan, prospek, dan peluang bisnis kantor Notaris &amp; PPAT.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDashboardFollowUp">
            <i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut
        </button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDashboardLead">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </button>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>


<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4" aria-label="Indikator Kinerja Utama">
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
                <?php echo $__env->make('crm.dashboard.partials.growth-chart', ['points' => $monthlyGrowth ?? []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                    <?php
                        $pct = ($item['count'] ?? 0) === 0 ? 0 : max(5, (int) ($item['percent'] ?? 0));
                    ?>
                    <div>
                        <div class="d-flex align-items-center justify-content-between small mb-1">
                            <span class="fw-medium text-dark"><?php echo e($item['stage']); ?></span>
                            <span class="font-mono-code text-secondary">
                                <?php echo e($item['count']); ?> prospek <span class="text-muted">(<?php echo e($compactIdr($item['value'] ?? 0)); ?>)</span>
                            </span>
                        </div>
                        <div class="sn-bar-track">
                            <div class="sn-bar-fill" style="width: <?php echo e($pct); ?>%; background-color: <?php echo e($item['color'] ?? '#19365B'); ?>;"></div>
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
                                <td class="text-end font-mono-code fw-medium" style="color: #19365B;">Rp<?php echo e(number_format($row['value'], 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-light-subtle fw-semibold">
                            <td>Total Pipeline Aktif</td>
                            <td class="text-end font-mono-code"><?php echo e($pipelineTotalCount); ?></td>
                            <td class="text-end font-mono-code" style="color: #19365B;">Rp<?php echo e(number_format($pipelineTotalValue, 0, ',', '.')); ?></td>
                        </tr>
                    </tfoot>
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
                <?php $__empty_1 = true; $__currentLoopData = $topServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $svcBarWidth = max(5, (int) round((($svc['count'] ?? 0) / $maxServiceCount) * 100));
                    ?>
                    <div>
                        <div class="d-flex align-items-center justify-content-between small mb-1">
                            <span class="fw-medium text-dark text-truncate me-2"><?php echo e($svc['name']); ?></span>
                            <span class="font-mono-code text-secondary flex-shrink-0"><?php echo e($svc['count']); ?> permintaan (<?php echo e($svc['percentage']); ?>%)</span>
                        </div>
                        <div class="sn-bar-track">
                            <div class="sn-bar-fill" style="width: <?php echo e($svcBarWidth); ?>%; background-color: #19365B;"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-secondary py-4 small">Belum ada data permintaan layanan.</div>
                <?php endif; ?>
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
                <a href="<?php echo e(route('crm.follow-ups.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Lihat Semua <i class="ti ti-arrow-right ms-1"></i>
                </a>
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
                            <?php
                                $isFuOverdue = (bool) ($followUp->is_overdue ?? ($followUp->status !== 'Selesai' && $followUp->scheduled_at && \Carbon\Carbon::parse($followUp->scheduled_at)->isPast()));
                            ?>
                            <tr class="<?php echo e($isFuOverdue ? 'sn-row-overdue' : ''); ?>">
                                <td class="fw-medium"><?php echo e($followUp->related_name); ?></td>
                                <td><span class="d-inline-block text-truncate" style="max-width: 220px;"><?php echo e($followUp->subject); ?></span></td>
                                <td class="font-mono-code small text-secondary text-nowrap">
                                    <?php echo e($followUp->scheduled_at ? \Carbon\Carbon::parse($followUp->scheduled_at)->translatedFormat('d F Y, H:i') . ' WIB' : '—'); ?>

                                </td>
                                <td>
                                    <span class="sn-badge <?php echo e($followUp->priority === 'Tinggi' ? 'sn-badge-danger' : ($followUp->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral')); ?>">
                                        <?php echo e($followUp->priority); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="sn-badge <?php echo e($followUp->status === 'Selesai' ? 'sn-badge-success' : ($isFuOverdue ? 'sn-badge-danger' : 'sn-badge-warning')); ?>">
                                        <?php echo e($isFuOverdue ? 'Terlambat' : $followUp->status); ?>

                                    </span>
                                </td>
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
                <a href="<?php echo e(route('crm.activities.index')); ?>" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Semua Aktivitas <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="list-group-item px-3 py-2.5">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="fw-medium text-dark small text-truncate"><?php echo e($activity->related_name); ?></span>
                            <span class="sn-badge sn-badge-primary"><?php echo e($activity->type); ?></span>
                        </div>
                        <div class="text-secondary small mt-1"><?php echo e($activity->description); ?></div>
                        <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                            <?php echo e($activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d F Y, H:i') . ' WIB' : '—'); ?>

                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas terbaru.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalDashboardFollowUp" tabindex="-1" aria-labelledby="modalDashboardFollowUpTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.follow-ups.store')); ?>" id="formDashboardFollowUp" class="modal-content">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="type" value="WhatsApp">
            <input type="hidden" name="related_name" id="dashFuRelatedName" value="Klien Kantor">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalDashboardFollowUpTitle">Jadwalkan Tindak Lanjut</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Subjek Tindak Lanjut <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Konfirmasi jadwal tanda tangan akta">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan Terkait</label>
                        <select name="customer_id" id="dashFuCustomerId" class="form-select">
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php $__currentLoopData = $customerOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cust->id); ?>" data-name="<?php echo e($cust->name); ?>"><?php echo e($cust->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Atau Prospek Terkait</label>
                        <select name="lead_id" id="dashFuLeadId" class="form-select">
                            <option value="">-- Pilih Prospek --</option>
                            <?php $__currentLoopData = $leadOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ld): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ld->id); ?>" data-name="<?php echo e($ld->name); ?>"><?php echo e($ld->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tanggal &amp; Jam <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" value="<?php echo e(now()->addDay()->format('Y-m-d\T14:00')); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>" <?php if((auth()->user()->name ?? '') === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="modalDashboardLead" tabindex="-1" aria-labelledby="modalDashboardLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.leads.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalDashboardLeadTitle">Tambah Prospek Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Prospek <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Nama lengkap calon klien">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Perusahaan / Entitas</label>
                        <input type="text" name="company" class="form-control" placeholder="PT / CV / Pribadi">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required placeholder="+62 812-xxxx-xxxx">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan Diminati <span class="text-danger">*</span></label>
                        <select name="interested_service" class="form-select" required>
                            <?php $__currentLoopData = $serviceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $svcName = is_object($svc) ? $svc->name : $svc; ?>
                                <option value="<?php echo e($svcName); ?>"><?php echo e($svcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Sumber Prospek</label>
                        <select name="source" class="form-select" required>
                            <?php $__currentLoopData = $sourceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $srcName = is_object($src) ? $src->name : $src; ?>
                                <option value="<?php echo e($srcName); ?>"><?php echo e($srcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
                        <input type="number" name="estimated_value" class="form-control" value="15000000" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <?php $__currentLoopData = $leadStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>" <?php if((auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.') === $staffName): echo 'selected'; endif; ?>><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tindak Lanjut Berikutnya</label>
                        <input type="date" name="next_follow_up_at" class="form-control" value="<?php echo e(now()->format('Y-m-d')); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Ringkasan kebutuhan atau konteks awal calon klien"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Prospek</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const custSelect = document.getElementById('dashFuCustomerId');
        const leadSelect = document.getElementById('dashFuLeadId');
        const relatedInput = document.getElementById('dashFuRelatedName');
        function syncDashFuRelated() {
            const custOpt = custSelect && custSelect.selectedOptions[0];
            const leadOpt = leadSelect && leadSelect.selectedOptions[0];
            if (custOpt && custOpt.value) {
                relatedInput.value = custOpt.dataset.name || custOpt.textContent.trim();
            } else if (leadOpt && leadOpt.value) {
                relatedInput.value = leadOpt.dataset.name || leadOpt.textContent.trim();
            } else {
                relatedInput.value = 'Klien Kantor';
            }
        }
        custSelect?.addEventListener('change', syncDashFuRelated);
        leadSelect?.addEventListener('change', syncDashFuRelated);
        document.getElementById('formDashboardFollowUp')?.addEventListener('submit', syncDashFuRelated);
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/dashboard/index.blade.php ENDPATH**/ ?>