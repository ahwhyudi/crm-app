<?php $__env->startSection('title', 'Prospek — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Prospek</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $leadStages = $stages ?? ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];
    $serviceOptions = $services ?? [
        'Pembuatan Akta',
        'Pendirian PT',
        'Perubahan Anggaran Dasar',
        'Jual Beli Properti',
        'Balik Nama Sertifikat',
        'Legalisasi',
        'Waarmerking',
        'Perjanjian',
    ];
    $sourceOptions = $sources ?? [
        'Website',
        'WhatsApp',
        'Referral Klien',
        'Telepon Kantor',
        'Kunjungan Kantor',
    ];
    $staffOptions = $staffMembers ?? [
        'Rina Kusuma, S.H., M.Kn.',
        'Bagas Prakoso',
        'Dina Marlina',
    ];
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Prospek</h1>
        <p class="sn-page-subtitle">Kelola calon pelanggan potensial dan pantau progres konversi layanan kenotariatan.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan prospek">
            <a href="<?php echo e(route('crm.leads.index', array_merge(request()->query(), ['view' => 'table']))); ?>" class="btn-seg text-decoration-none <?php echo e(($viewMode ?? 'table') === 'table' ? 'active' : ''); ?>">
                <i class="ti ti-table me-1"></i> Tampilan Tabel
            </a>
            <a href="<?php echo e(route('crm.leads.index', array_merge(request()->query(), ['view' => 'kanban']))); ?>" class="btn-seg text-decoration-none <?php echo e(($viewMode ?? 'table') === 'kanban' ? 'active' : ''); ?>">
                <i class="ti ti-layout-kanban me-1"></i> Pipeline / Kanban
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddLead">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </button>
    </div>
</div>

<?php if(($viewMode ?? 'table') === 'kanban'): ?>
    <div class="sn-kanban-board">
        <?php $__currentLoopData = $leadStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sn-kanban-col">
                <div class="sn-kanban-col-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark small"><?php echo e($stage); ?></span>
                        <span class="font-mono-code small text-secondary"><?php echo e(isset($leadsByStage[$stage]) ? $leadsByStage[$stage]->count() : 0); ?></span>
                    </div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                    <?php $__empty_1 = true; $__currentLoopData = $leadsByStage[$stage] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="sn-kanban-card">
                            <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="fw-semibold text-decoration-none d-block" style="color: #19365B;"><?php echo e($lead->name); ?></a>
                            <div class="text-secondary small text-truncate"><?php echo e($lead->company ?: 'Pribadi'); ?></div>
                            <div class="small fw-medium mt-2"><?php echo e($lead->interested_service); ?></div>
                            <div class="font-mono-code small fw-semibold mt-1">Rp<?php echo e(number_format($lead->estimated_value, 0, ',', '.')); ?></div>
                            <div class="border-top mt-2 pt-2 text-muted" style="font-size: 11px;">
                                <div>Kontak terakhir: <?php echo e($lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d M Y') : '—'); ?></div>
                                <div>Tindak lanjut: <?php echo e($lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->translatedFormat('d M Y') : '—'); ?></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center text-secondary small py-4">Tidak ada prospek</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table sn-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Prospek</th>
                        <th>Perusahaan / Entitas</th>
                        <th>Layanan Diminati</th>
                        <th>Sumber</th>
                        <th class="text-end">Estimasi Nilai</th>
                        <th>Kontak Terakhir</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="font-mono-code small text-secondary"><?php echo e($lead->code); ?></td>
                            <td><a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="fw-semibold text-decoration-none" style="color: #19365B;"><?php echo e($lead->name); ?></a></td>
                            <td><?php echo e($lead->company ?: 'Pribadi'); ?></td>
                            <td><?php echo e($lead->interested_service); ?></td>
                            <td><?php echo e($lead->source); ?></td>
                            <td class="text-end font-mono-code">Rp<?php echo e(number_format($lead->estimated_value, 0, ',', '.')); ?></td>
                            <td class="small text-secondary"><?php echo e($lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d M Y') : '—'); ?></td>
                            <td><span class="sn-badge sn-badge-primary"><?php echo e($lead->status); ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Lihat detail prospek <?php echo e($lead->name); ?>">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1 js-edit-lead-btn"
                                    title="Ubah prospek <?php echo e($lead->name); ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditLead"
                                    data-action-url="<?php echo e(route('crm.leads.update', $lead)); ?>"
                                    data-name="<?php echo e($lead->name); ?>"
                                    data-company="<?php echo e($lead->company); ?>"
                                    data-phone="<?php echo e($lead->phone); ?>"
                                    data-email="<?php echo e($lead->email); ?>"
                                    data-service="<?php echo e($lead->interested_service); ?>"
                                    data-source="<?php echo e($lead->source); ?>"
                                    data-value="<?php echo e($lead->estimated_value); ?>"
                                    data-status="<?php echo e($lead->status); ?>"
                                    data-assigned="<?php echo e($lead->assigned_to); ?>"
                                    data-followup="<?php echo e($lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->format('Y-m-d') : ''); ?>"
                                    data-notes="<?php echo e($lead->notes); ?>"
                                >
                                    <i class="ti ti-pencil"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="9" class="text-center text-secondary py-5">Belum ada prospek terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(method_exists($leads, 'hasPages') && $leads->hasPages()): ?>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <?php echo e($leads->withQueryString()->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>


<div class="modal fade" id="modalAddLead" tabindex="-1" aria-labelledby="modalAddLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="<?php echo e(route('crm.leads.store')); ?>" class="modal-content">
            <?php echo csrf_field(); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddLeadTitle">Tambah Prospek Baru</h2>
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
                        <input type="email" name="email" class="form-control" placeholder="nama@perusahaan.co.id">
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


<div class="modal fade" id="modalEditLead" tabindex="-1" aria-labelledby="modalEditLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="#" id="formEditLead" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditLeadTitle">Ubah Prospek</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nama Prospek <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editLeadName" class="form-control" required placeholder="Nama lengkap calon klien">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Perusahaan / Entitas</label>
                        <input type="text" name="company" id="editLeadCompany" class="form-control" placeholder="PT / CV / Pribadi">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="editLeadPhone" class="form-control" required placeholder="+62 812-xxxx-xxxx">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" id="editLeadEmail" class="form-control">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan Diminati <span class="text-danger">*</span></label>
                        <select name="interested_service" id="editLeadService" class="form-select" required>
                            <?php $__currentLoopData = $serviceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $svcName = is_object($svc) ? $svc->name : $svc; ?>
                                <option value="<?php echo e($svcName); ?>"><?php echo e($svcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Sumber Prospek</label>
                        <select name="source" id="editLeadSource" class="form-select" required>
                            <?php $__currentLoopData = $sourceOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $srcName = is_object($src) ? $src->name : $src; ?>
                                <option value="<?php echo e($srcName); ?>"><?php echo e($srcName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
                        <input type="number" name="estimated_value" id="editLeadValue" class="form-control" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" id="editLeadStatus" class="form-select" required>
                            <?php $__currentLoopData = $leadStages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" id="editLeadAssigned" class="form-select" required>
                            <?php $__currentLoopData = $staffOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $staffName = is_object($staff) ? $staff->name : $staff; ?>
                                <option value="<?php echo e($staffName); ?>"><?php echo e($staffName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tindak Lanjut Berikutnya</label>
                        <input type="date" name="next_follow_up_at" id="editLeadFollowUp" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" id="editLeadNotes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('.js-edit-lead-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditLead').action = btn.dataset.actionUrl || '#';
            document.getElementById('editLeadName').value = btn.dataset.name || '';
            document.getElementById('editLeadCompany').value = btn.dataset.company || '';
            document.getElementById('editLeadPhone').value = btn.dataset.phone || '';
            document.getElementById('editLeadEmail').value = btn.dataset.email || '';
            document.getElementById('editLeadService').value = btn.dataset.service || '';
            document.getElementById('editLeadSource').value = btn.dataset.source || '';
            document.getElementById('editLeadValue').value = btn.dataset.value || '0';
            document.getElementById('editLeadStatus').value = btn.dataset.status || 'Baru';
            document.getElementById('editLeadAssigned').value = btn.dataset.assigned || '';
            document.getElementById('editLeadFollowUp').value = btn.dataset.followup || '';
            document.getElementById('editLeadNotes').value = btn.dataset.notes || '';
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/leads/index.blade.php ENDPATH**/ ?>