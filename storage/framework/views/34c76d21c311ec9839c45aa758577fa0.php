

<?php $__env->startSection('title', 'Surat Jalan — Notaris CRM'); ?>

<?php $__env->startSection('breadcrumb'); ?>
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="<?php echo e(route('crm.dashboard')); ?>" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Surat Jalan</li>
</ol>
<?php $__env->stopSection(); ?>

<?php
    $defaultStaffUser = $staffUsers->firstWhere('id', auth()->id()) ?? $staffUsers->first();
    $defaultPosition = $defaultStaffUser->role ?? auth()->user()->role ?? 'Staf Notaris';
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Surat Jalan Operasional</h1>
        <p class="sn-page-subtitle">Buat, kelola, dan cetak PDF surat jalan pengantaran dokumen &amp; berkas akta kantor.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if(Route::has('crm.travel-orders.export')): ?>
            <a href="<?php echo e(route('crm.travel-orders.export', request()->query())); ?>" class="btn btn-outline-success">
                <i class="ti ti-file-spreadsheet me-1"></i> Export Excel
            </a>
        <?php endif; ?>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateTravelOrder">
            <i class="ti ti-plus me-1"></i> Buat Surat Jalan
        </button>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <div class="fw-semibold mb-1">Periksa kembali input surat jalan:</div>
        <ul class="mb-0 ps-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>


<div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Total Surat Jalan</div>
                <div class="h2 fw-bold mb-0 font-mono-code"><?php echo e($totalOrders); ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Dalam Perjalanan</div>
                <div class="h2 fw-bold mb-0 font-mono-code" style="color: #19365B;"><?php echo e($inTransitOrders); ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Selesai Diantar</div>
                <div class="h2 fw-bold mb-0 font-mono-code text-success"><?php echo e($completedOrders); ?></div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-secondary small fw-medium mb-1">Berkas Mendesak</div>
                <div class="h2 fw-bold mb-0 font-mono-code text-danger"><?php echo e($urgentOrders); ?></div>
            </div>
        </div>
    </div>
</div>


<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('crm.travel-orders.index')); ?>" class="row g-2 align-items-end">
            <div class="col-12 col-lg-4">
                <label for="filterSjSearch" class="form-label small text-secondary mb-1">Pencarian</label>
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                    <input
                        type="search"
                        id="filterSjSearch"
                        name="q"
                        value="<?php echo e($search); ?>"
                        class="form-control"
                        placeholder="Cari nomor SJ, petugas, debitur, divisi, atau tujuan..."
                        aria-label="Cari surat jalan"
                    >
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filterSjStatus" class="form-label small text-secondary mb-1">Status</label>
                <select name="status" id="filterSjStatus" class="form-select" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = ['Dibuat', 'Dalam Perjalanan', 'Selesai', 'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($st); ?>" <?php if($statusFilter === $st): echo 'selected'; endif; ?>><?php echo e($st); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filterSjDateFrom" class="form-label small text-secondary mb-1">Dari Tanggal</label>
                <input type="date" id="filterSjDateFrom" name="date_from" value="<?php echo e($dateFrom ?? ''); ?>" class="form-control">
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filterSjDateTo" class="form-label small text-secondary mb-1">Sampai Tanggal</label>
                <input type="date" id="filterSjDateTo" name="date_to" value="<?php echo e($dateTo ?? ''); ?>" class="form-control">
            </div>
            <div class="col-6 col-md-3 col-lg-2 d-flex flex-column justify-content-end gap-2">
                <div class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" role="switch" id="filterUrgentOnly" name="urgent" value="1" <?php if($urgentOnly): echo 'checked'; endif; ?>>
                    <label class="form-check-label small fw-medium text-danger" for="filterUrgentOnly">Mendesak saja</label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                    <?php if($search !== '' || $statusFilter !== '' || $urgentOnly || ($dateFrom ?? '') !== '' || ($dateTo ?? '') !== ''): ?>
                        <a href="<?php echo e(route('crm.travel-orders.index')); ?>" class="btn btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h2 class="card-title mb-0">Daftar Surat Jalan</h2>
            <div class="card-subtitle">Seluruh riwayat pengantaran berkas kantor beserta petugas, debitur tujuan, divisi, dan tujuan per pelanggan.</div>
        </div>
        <span class="sn-badge sn-badge-neutral font-mono-code"><?php echo e($travelOrders->total()); ?> Surat Jalan</span>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Petugas &amp; Jabatan</th>
                    <th>Tanggal &amp; Keperluan</th>
                    <th>Debitur, Divisi &amp; Tujuan</th>
                    <th>Dibuat Oleh</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $travelOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $editData = [
                            'id' => $order->id,
                            'code' => $order->code,
                            'action' => route('crm.travel-orders.update', $order),
                            'staff_user_id' => $order->staff_user_id,
                            'staff_name' => $order->staff_name,
                            'position' => $order->position,
                            'travel_date' => $order->travel_date
                                ? \Carbon\Carbon::parse($order->travel_date)->format('Y-m-d')
                                : '',
                            'purpose' => $order->purpose,
                            'items' => $order->items
                                ->map(
                                    fn ($i) => [
                                        'customer_name' => $i->customer_name,
                                        'division' => $i->division ?: $order->division,
                                        'destination' => $i->destination ?: $order->destination,
                                        'info' => $i->info,
                                        'is_urgent' => (bool) $i->is_urgent,
                                    ],
                                )
                                ->values()
                                ->all(),
                        ];
                    ?>
                    <tr>
                        <td class="font-mono-code small fw-semibold" style="color: #19365B;"><?php echo e($order->code); ?></td>
                        <td>
                            <div class="fw-medium"><?php echo e($order->staffUser->name ?? $order->staff_name); ?></div>
                            <div class="text-secondary small"><?php echo e($order->position); ?></div>
                        </td>
                        <td>
                            <div class="font-mono-code small text-secondary text-nowrap">
                                <?php echo e($order->travel_date ? \Carbon\Carbon::parse($order->travel_date)->translatedFormat('d M Y') : '—'); ?>

                            </div>
                            <div class="small mt-1" style="max-width: 220px;"><?php echo e($order->purpose); ?></div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $itemDivision = $item->division ?: ($order->division ?: '—');
                                        $itemDestination = $item->destination ?: ($order->destination ?: '—');
                                    ?>
                                    <div class="small pb-1 <?php echo e(!$loop->last ? 'border-bottom' : ''); ?>">
                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                            <span class="fw-semibold <?php echo e($item->is_urgent ? 'text-danger' : 'text-dark'); ?>">
                                                <?php echo e($item->customer->name ?? $item->customer_name); ?>

                                            </span>
                                            <?php if($item->is_urgent): ?>
                                                <span class="sn-badge sn-badge-danger" style="font-size: 10px; padding: 1px 6px;">Mendesak</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-secondary" style="font-size: 11.5px;">
                                            <span class="fw-medium"><?php echo e($itemDivision); ?></span> &middot; <?php echo e($itemDestination); ?>

                                        </div>
                                        <?php if(!empty($item->info)): ?>
                                            <div class="text-muted mt-1" style="font-size: 11px;">
                                                <i class="ti ti-note me-1"></i><?php echo e($item->info); ?>

                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </td>
                        <td class="small"><?php echo e($order->creator->name ?? $order->created_by_name); ?></td>
                        <td>
                            <span class="sn-badge <?php echo e($order->status === 'Selesai' ? 'sn-badge-success' : ($order->status === 'Dibatalkan' ? 'sn-badge-danger' : 'sn-badge-info')); ?>">
                                <?php echo e($order->status); ?>

                            </span>
                            <?php if($hasProofsTable ?? false): ?>
                                <?php
                                    $itemTotal = $order->items->count();
                                    $proofTotal = $order->items->filter(fn ($it) => $it->latestDeliveryProof !== null)->count();
                                ?>
                                <div class="mt-1">
                                    <span class="sn-badge <?php echo e($proofTotal > 0 && $proofTotal === $itemTotal ? 'sn-badge-success' : 'sn-badge-neutral'); ?> font-mono-code" style="font-size: 10.5px;">
                                        <?php echo e($proofTotal); ?>/<?php echo e($itemTotal); ?> Bukti
                                    </span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <?php if(Route::has('crm.travel-orders.pdf')): ?>
                                <a href="<?php echo e(route('crm.travel-orders.pdf', $order)); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary me-1" title="Cetak PDF">
                                    <i class="ti ti-file-type-pdf me-1"></i> PDF
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('crm.travel-orders.show', $order)); ?>" class="btn btn-sm btn-outline-secondary" title="Lihat Detail">
                                <i class="ti ti-eye me-1"></i> Detail
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-primary ms-1 js-edit-sj"
                                data-bs-toggle="modal" data-bs-target="#modalEditTravelOrder"
                                data-order="<?php echo e(json_encode($editData)); ?>" title="Edit"
                                aria-label="Edit <?php echo e($order->code); ?>">
                                <i class="ti ti-pencil"></i>
                            </button>
                            <form action="<?php echo e(route('crm.travel-orders.destroy', $order)); ?>" method="POST" class="d-inline js-delete-sj-form" data-sj-code="<?php echo e($order->code); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" title="Hapus" aria-label="Hapus <?php echo e($order->code); ?>">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada surat jalan tercatat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($travelOrders->hasPages()): ?>
        <div class="card-footer d-flex justify-content-end">
            <?php echo e(view()->exists('pagination::bootstrap-5') ? $travelOrders->links('pagination::bootstrap-5') : $travelOrders->links()); ?>

        </div>
    <?php endif; ?>
</div>


<datalist id="sjDivisionList">
    <option value="Kenotariatan"></option>
    <option value="PPAT &amp; Pertanahan"></option>
    <option value="Korporasi &amp; Legal"></option>
    <option value="Perizinan &amp; Pajak"></option>
    <option value="Kurir &amp; Operasional"></option>
</datalist>


<?php echo $__env->make('crm.travel-orders.components.modal-surat-jalan', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('crm.travel-orders.components.modal-edit-surat-jalan', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<template id="sjCustomerRowTemplate">
    <div class="border rounded p-3 bg-white js-sj-customer-row">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-7">
                <label class="form-label small fw-semibold mb-1">Nama Pelanggan / Debitur <span class="text-danger">*</span></label>
                <select name="items[__INDEX__][customer_id]" class="form-select form-select-sm" required aria-label="Pilih pelanggan">
                    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $custOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($custOpt->id); ?>"><?php echo e($custOpt->name); ?> (<?php echo e($custOpt->code); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option value="" disabled selected>Belum ada data pelanggan</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-9 col-md-4 d-flex align-items-center pb-1">
                <div class="form-check form-switch mb-0">
                    <input type="hidden" name="items[__INDEX__][is_urgent]" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="sjUrgent___INDEX__" name="items[__INDEX__][is_urgent]" value="1">
                    <label class="form-check-label small fw-medium text-danger" for="sjUrgent___INDEX__">Mendesak</label>
                </div>
            </div>
            <div class="col-3 col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1 js-remove-sj-row" title="Hapus baris" aria-label="Hapus baris pelanggan">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold mb-1">Divisi <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="items[__INDEX__][division]"
                    list="sjDivisionList"
                    class="form-control form-control-sm"
                    required
                    placeholder="Contoh: Unit KPR / PPAT"
                >
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold mb-1">Tujuan <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="items[__INDEX__][destination]"
                    class="form-control form-control-sm"
                    required
                    placeholder="Contoh: BRI BSD / BPN Tangerang Selatan"
                >
            </div>
        </div>
    </div>
</template>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const staffSelect = document.getElementById('sjStaffSelect');
        const positionInput = document.getElementById('sjPositionInput');
        if (staffSelect && positionInput) {
            staffSelect.addEventListener('change', function () {
                const opt = staffSelect.selectedOptions[0];
                if (opt && opt.dataset.role) {
                    positionInput.value = opt.dataset.role;
                }
            });
        }

        document.querySelectorAll('.js-delete-sj-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                const code = form.dataset.sjCode || 'surat jalan ini';
                if (!window.confirm('Hapus surat jalan ' + code + '?')) {
                    e.preventDefault();
                }
            });
        });

        const rowsWrap = document.getElementById('sjCustomerRows');
        const addBtn = document.getElementById('btnAddSjCustomerRow');
        const tpl = document.getElementById('sjCustomerRowTemplate');
        if (rowsWrap && addBtn && tpl) {
            let nextIndex = rowsWrap.querySelectorAll('.js-sj-customer-row').length || 1;

            function refreshRemoveButtons() {
                const rows = rowsWrap.querySelectorAll('.js-sj-customer-row');
                rows.forEach(function (row) {
                    const removeBtn = row.querySelector('.js-remove-sj-row');
                    if (removeBtn) {
                        removeBtn.classList.toggle('d-none', rows.length <= 1);
                    }
                });
            }

            addBtn.addEventListener('click', function () {
                const idx = nextIndex++;
                const fragment = tpl.content.cloneNode(true);
                fragment.querySelectorAll('[name], [id], [for]').forEach(function (el) {
                    if (el.hasAttribute('name')) {
                        el.setAttribute('name', el.getAttribute('name').replace('__INDEX__', String(idx)));
                    }
                    if (el.hasAttribute('id')) {
                        el.setAttribute('id', el.getAttribute('id').replace('__INDEX__', String(idx)));
                    }
                    if (el.hasAttribute('for')) {
                        el.setAttribute('for', el.getAttribute('for').replace('__INDEX__', String(idx)));
                    }
                });
                rowsWrap.appendChild(fragment);
                refreshRemoveButtons();
            });

            rowsWrap.addEventListener('click', function (e) {
                const btn = e.target.closest('.js-remove-sj-row');
                if (!btn) return;
                const row = btn.closest('.js-sj-customer-row');
                if (row && rowsWrap.querySelectorAll('.js-sj-customer-row').length > 1) {
                    row.remove();
                    refreshRemoveButtons();
                }
            });
        }

        <?php if($errors->any()): ?>
            const modalEl = document.getElementById('modalCreateTravelOrder');
            if (modalEl && window.bootstrap) {
                window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        <?php endif; ?>
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\dnw crm\crm-app\resources\views/crm/travel-orders/index.blade.php ENDPATH**/ ?>