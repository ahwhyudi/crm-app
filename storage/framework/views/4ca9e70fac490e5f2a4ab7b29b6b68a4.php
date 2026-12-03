<?php $__env->startSection('title', 'Pengaturan CRM — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pengaturan CRM</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $tabs = [
        'customerCategories' => ['label' => 'Kategori Pelanggan', 'desc' => 'Klasifikasi segmen klien kantor Notaris & PPAT.', 'snake' => 'customer_categories'],
        'services' => ['label' => 'Layanan Notaris & PPAT', 'desc' => 'Daftar jenis akta dan jasa hukum yang ditawarkan.', 'snake' => 'services'],
        'leadSources' => ['label' => 'Sumber Prospek', 'desc' => 'Kanal masuk calon pelanggan potensial.', 'snake' => 'lead_sources'],
        'leadStatuses' => ['label' => 'Status Prospek', 'desc' => 'Tahapan corong kualifikasi prospek.', 'snake' => 'lead_statuses'],
        'opportunityStages' => ['label' => 'Tahapan Peluang', 'desc' => 'Pipeline progres transaksi peluang bisnis.', 'snake' => 'opportunity_stages'],
        'activityTypes' => ['label' => 'Jenis Aktivitas', 'desc' => 'Kategori saluran komunikasi dengan klien.', 'snake' => 'activity_types'],
        'followUpPriorities' => ['label' => 'Prioritas Tindak Lanjut', 'desc' => 'Tingkat urgensi jadwal follow up.', 'snake' => 'follow_up_priorities'],
        'complaintCategories' => ['label' => 'Kategori Pengaduan', 'desc' => 'Klasifikasi jenis keluhan layanan pelanggan.', 'snake' => 'complaint_categories'],
        'notifications' => ['label' => 'Preferensi Notifikasi', 'desc' => 'Pengaturan pengingat tindak lanjut dan pengaduan.', 'snake' => 'notifications'],
    ];

    $snakeToCamel = [
        'customer_categories' => 'customerCategories',
        'services' => 'services',
        'lead_sources' => 'leadSources',
        'lead_statuses' => 'leadStatuses',
        'opportunity_stages' => 'opportunityStages',
        'activity_types' => 'activityTypes',
        'follow_up_priorities' => 'followUpPriorities',
        'complaint_categories' => 'complaintCategories',
        'notifications' => 'notifications',
    ];

    $requestedGroup = request('group', 'customerCategories');
    $activeGroup = $snakeToCamel[$requestedGroup] ?? $requestedGroup;
    if (!array_key_exists($activeGroup, $tabs)) {
        $activeGroup = 'customerCategories';
    }
    $activeMeta = $tabs[$activeGroup];
    $activeSnake = $activeMeta['snake'];

    if ($activeGroup === 'notifications') {
        $savedNotif = $notificationSettings ?? null;
        if (!$savedNotif && class_exists(\App\Models\CrmSettingItem::class)) {
            $notifRow = \App\Models\CrmSettingItem::whereIn('group_key', ['notifications', 'notification_preferences'])
                ->latest('id')
                ->first();
            if ($notifRow && !empty($notifRow->description)) {
                $decoded = json_decode($notifRow->description, true);
                if (is_array($decoded)) {
                    $savedNotif = $decoded;
                }
            }
        }
        $notifPrefs = [
            'followUpReminderHours' => (int) ($savedNotif['followUpReminderHours'] ?? $savedNotif['follow_up_reminder_hours'] ?? 24),
            'overdueDigestEnabled' => (bool) ($savedNotif['overdueDigestEnabled'] ?? $savedNotif['overdue_digest_enabled'] ?? true),
            'complaintEscalationAlert' => (bool) ($savedNotif['complaintEscalationAlert'] ?? $savedNotif['complaint_escalation_alert'] ?? true),
            'dailySummaryEmail' => (bool) ($savedNotif['dailySummaryEmail'] ?? $savedNotif['daily_summary_email'] ?? false),
        ];
    } else {
        $items = collect($settings[$activeGroup] ?? $settings[$activeSnake] ?? []);
        if ($items->isEmpty() && class_exists(\App\Models\CrmSettingItem::class)) {
            $items = \App\Models\CrmSettingItem::whereIn('group_key', [$activeGroup, $activeSnake])
                ->orderBy('id')
                ->get();
        }
    }
?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h1 class="sn-page-title">Pengaturan CRM</h1>
    <p class="sn-page-subtitle">Kelola daftar master referensi layanan, kategori, status pipeline, dan preferensi notifikasi.</p>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-12 col-lg-3">
        <div class="card">
            <div class="list-group list-group-flush" role="tablist" aria-label="Navigasi pengaturan">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a
                        href="<?php echo e(route('crm.settings.index', ['group' => $key])); ?>"
                        class="list-group-item list-group-item-action py-2.5 px-3 small fw-medium <?php echo e($activeGroup === $key ? 'active' : ''); ?>"
                        <?php if($activeGroup === $key): ?> style="background-color: #19365B; border-color: #19365B; color: white; text-decoration: none;" <?php endif; ?>
                    >
                        <?php echo e($meta['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-9">
        <?php if($activeGroup === 'notifications'): ?>
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title"><?php echo e($activeMeta['label']); ?></h2>
                        <div class="card-subtitle"><?php echo e($activeMeta['desc']); ?></div>
                    </div>
                </div>
                <div class="card-body">
                    <form
                        method="POST"
                        action="<?php echo e(Route::has('crm.settings.notifications') ? route('crm.settings.notifications') : route('crm.settings.store')); ?>"
                        id="snNotifSettingsForm"
                        class="d-flex flex-column gap-3"
                        style="max-width: 520px;"
                    >
                        <?php echo csrf_field(); ?>
                        <?php if(!Route::has('crm.settings.notifications')): ?>
                            <input type="hidden" name="group" value="notifications">
                            <input type="hidden" name="group_key" value="notifications">
                            <input type="hidden" name="name" value="Preferensi Notifikasi">
                            <input type="hidden" name="active" value="1">
                            <input type="hidden" name="is_active" value="1">
                            <input type="hidden" name="description" id="notifPayloadDescription" value="">
                        <?php endif; ?>
                        <div>
                            <label for="notifHours" class="form-label small fw-semibold">Pengingat Tindak Lanjut Sebelum Jadwal (Jam)</label>
                            <input id="notifHours" name="follow_up_reminder_hours" type="number" min="1" max="168" class="form-control" value="<?php echo e($notifPrefs['followUpReminderHours']); ?>" required>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifOverdue" name="overdue_digest_enabled" value="1" <?php if($notifPrefs['overdueDigestEnabled']): echo 'checked'; endif; ?>>
                            <label class="form-check-label small" for="notifOverdue">Tampilkan peringatan tindak lanjut terlambat di topbar</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifComplaint" name="complaint_escalation_alert" value="1" <?php if($notifPrefs['complaintEscalationAlert']): echo 'checked'; endif; ?>>
                            <label class="form-check-label small" for="notifComplaint">Notifikasi eskalasi pengaduan prioritas tinggi</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifDaily" name="daily_summary_email" value="1" <?php if($notifPrefs['dailySummaryEmail']): echo 'checked'; endif; ?>>
                            <label class="form-check-label small" for="notifDaily">Kirim ringkasan agenda harian ke email administrator</label>
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Preferensi</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="card-title"><?php echo e($activeMeta['label']); ?></h2>
                        <div class="card-subtitle"><?php echo e($activeMeta['desc']); ?></div>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddSetting">
                        <i class="ti ti-plus me-1"></i> Tambah Item
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table sn-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $isActiveItem = (bool) ($item->is_active ?? $item->active ?? true);
                                ?>
                                <tr>
                                    <td class="fw-medium"><?php echo e($item->name); ?></td>
                                    <td class="text-secondary small"><?php echo e($item->description ?: '—'); ?></td>
                                    <td>
                                        <span class="sn-badge <?php echo e($isActiveItem ? 'sn-badge-success' : 'sn-badge-neutral'); ?>">
                                            <?php echo e($isActiveItem ? 'Aktif' : 'Non-Aktif'); ?>

                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?php if(Route::has('crm.settings.update')): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary px-2 py-1 js-edit-setting-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditSetting"
                                                data-action-url="<?php echo e(route('crm.settings.update', $item)); ?>"
                                                data-name="<?php echo e($item->name); ?>"
                                                data-description="<?php echo e($item->description); ?>"
                                                data-active="<?php echo e($isActiveItem ? '1' : '0'); ?>"
                                                aria-label="Ubah <?php echo e($item->name); ?>"
                                                title="Ubah"
                                            >
                                                <i class="ti ti-pencil"></i>
                                            </button>
                                        <?php endif; ?>
                                        <form action="<?php echo e(route('crm.settings.destroy', $item)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus item referensi ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" aria-label="Hapus <?php echo e($item->name); ?>" title="Hapus">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada item pada kategori ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if($activeGroup !== 'notifications'): ?>
    
    <div class="modal fade" id="modalAddSetting" tabindex="-1" aria-labelledby="modalAddSettingTitle" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <form method="POST" action="<?php echo e(route('crm.settings.store')); ?>" class="modal-content">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="group" value="<?php echo e($activeGroup); ?>">
                <input type="hidden" name="group_key" value="<?php echo e($activeGroup); ?>">
                <div class="modal-header">
                    <h2 class="modal-title h5 mb-0" id="modalAddSettingTitle">Tambah Item Referensi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Item <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <textarea name="description" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" id="chkAddSettingActive" name="is_active" value="1" checked onchange="document.getElementById('addSettingActiveHidden').value = this.checked ? '1' : '0';">
                        <input type="hidden" name="active" id="addSettingActiveHidden" value="1">
                        <label class="form-check-label small" for="chkAddSettingActive">Item Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if(Route::has('crm.settings.update')): ?>
        
        <div class="modal fade" id="modalEditSetting" tabindex="-1" aria-labelledby="modalEditSettingTitle" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <form method="POST" action="#" id="formEditSetting" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <input type="hidden" name="group" value="<?php echo e($activeGroup); ?>">
                    <input type="hidden" name="group_key" value="<?php echo e($activeGroup); ?>">
                    <div class="modal-header">
                        <h2 class="modal-title h5 mb-0" id="modalEditSettingTitle">Ubah Item Referensi</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Item <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editSettingName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Keterangan</label>
                            <textarea name="description" id="editSettingDescription" rows="2" class="form-control"></textarea>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" id="chkEditSettingActive" name="is_active" value="1" onchange="document.getElementById('editSettingActiveHidden').value = this.checked ? '1' : '0';">
                            <input type="hidden" name="active" id="editSettingActiveHidden" value="1">
                            <label class="form-check-label small" for="chkEditSettingActive">Item Aktif</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const notifForm = document.getElementById('snNotifSettingsForm');
        const payloadField = document.getElementById('notifPayloadDescription');
        if (notifForm && payloadField) {
            notifForm.addEventListener('submit', function () {
                payloadField.value = JSON.stringify({
                    followUpReminderHours: Number(document.getElementById('notifHours')?.value || 24),
                    overdueDigestEnabled: Boolean(document.getElementById('notifOverdue')?.checked),
                    complaintEscalationAlert: Boolean(document.getElementById('notifComplaint')?.checked),
                    dailySummaryEmail: Boolean(document.getElementById('notifDaily')?.checked),
                });
            });
        }

        document.querySelectorAll('.js-edit-setting-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const form = document.getElementById('formEditSetting');
                if (!form) return;
                form.action = btn.dataset.actionUrl || '#';
                document.getElementById('editSettingName').value = btn.dataset.name || '';
                document.getElementById('editSettingDescription').value = btn.dataset.description || '';
                const isActive = btn.dataset.active === '1';
                const chk = document.getElementById('chkEditSettingActive');
                const hiddenActive = document.getElementById('editSettingActiveHidden');
                if (chk) chk.checked = isActive;
                if (hiddenActive) hiddenActive.value = isActive ? '1' : '0';
            });
        });
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/settings/index.blade.php ENDPATH**/ ?>