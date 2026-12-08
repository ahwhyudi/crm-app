

<?php $__env->startSection('title', 'DNW CRM | Tugas Surat Jalan Ops'); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <div class="min-w-0">
            <h1 class="sn-page-title">Tugas Surat Jalan</h1>
            <div class="sn-page-subtitle text-truncate">
                Petugas: <strong class="text-dark"><?php echo e(auth()->user()->name); ?></strong>
            </div>
        </div>
        <span class="sn-badge sn-badge-primary flex-shrink-0">
            <i class="ti ti-user-check me-1"></i> <?php echo e(auth()->user()->role ?? 'Ops'); ?>

        </span>
    </div>

    <?php if(!$hasProofsTable): ?>
        <div class="alert alert-warning small mb-3" role="alert">
            <strong>Migrasi Diperlukan:</strong> Jalankan <code>php artisan migrate</code> agar fitur kirim bukti foto dapat
            digunakan.
        </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show small mb-3" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show small mb-3" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show small mb-3" role="alert">
            <div class="fw-semibold mb-1">Gagal mengirim bukti serah berkas:</div>
            <ul class="mb-0 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    
    <div class="card mb-3">
        <div class="card-body p-3">
            <form method="GET" action="<?php echo e(route('crm.ops.travel-orders.index')); ?>" class="d-grid gap-2">
                <div class="d-flex gap-2">
                    <div class="input-icon flex-grow-1">
                        <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                        <input type="search" name="q" value="<?php echo e($search); ?>" class="form-control"
                            style="min-height: 42px;" placeholder="Cari nomor SJ, debitur, tujuan..."
                            aria-label="Cari tugas surat jalan">
                    </div>
                    <button type="submit" class="btn btn-primary px-3" style="min-height: 42px;" aria-label="Cari">
                        <i class="ti ti-search d-sm-none fs-4"></i>
                        <span class="d-none d-sm-inline">Cari</span>
                    </button>
                    <?php if($search !== '' || $filter !== 'all'): ?>
                        <a href="<?php echo e(route('crm.ops.travel-orders.index')); ?>"
                            class="btn btn-outline-secondary d-inline-flex align-items-center px-3"
                            style="min-height: 42px;" title="Reset filter">
                            <i class="ti ti-x d-sm-none fs-4"></i>
                            <span class="d-none d-sm-inline">Reset</span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="sn-ops-filter-tabs" id="sn-ops-filter-tabs" role="tablist" aria-label="Filter status bukti">
                    <a href="<?php echo e(route('crm.ops.travel-orders.index', array_filter(['q' => $search, 'filter' => 'all']))); ?>"
                        class="sn-ops-filter-tab <?php echo e($filter === 'all' ? 'active' : ''); ?> " style="text-decoration: none">
                        <span>Semua SJ</span>
                        <span class="sn-ops-filter-count"><?php echo e($totalAssigned); ?></span>
                    </a>
                    <a href="<?php echo e(route('crm.ops.travel-orders.index', array_filter(['q' => $search, 'filter' => 'pending']))); ?>"
                        class="sn-ops-filter-tab <?php echo e($filter === 'pending' ? 'active' : ''); ?>">
                        <span>Perlu Bukti</span>
                        <span class="sn-ops-filter-count"><?php echo e($pendingItemsCount); ?></span>
                    </a>
                    <a href="<?php echo e(route('crm.ops.travel-orders.index', array_filter(['q' => $search, 'filter' => 'completed']))); ?>"
                        class="sn-ops-filter-tab <?php echo e($filter === 'completed' ? 'active' : ''); ?>">
                        <span>Terkirim</span>
                        <span class="sn-ops-filter-count"><?php echo e($submittedItemsCount); ?></span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    
    <div class="d-flex flex-column gap-3">
        <?php $__empty_1 = true; $__currentLoopData = $travelOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $totalRows = $order->items->count();
                $doneRows = $hasProofsTable
                    ? $order->items->filter(fn($it) => $it->latestDeliveryProof !== null)->count()
                    : 0;
                $progressPct = $totalRows > 0 ? (int) round(($doneRows / $totalRows) * 100) : 0;
            ?>
            <div class="card overflow-hidden">
                
                <div class="p-3 bg-white">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="font-mono-code fw-bold fs-4"
                                    style="color: #19365B;"><?php echo e($order->code); ?></span>
                                <span
                                    class="sn-badge <?php echo e($order->status === 'Selesai' ? 'sn-badge-success' : ($order->status === 'Dibatalkan' ? 'sn-badge-danger' : 'sn-badge-info')); ?>">
                                    <?php echo e($order->status); ?>

                                </span>
                            </div>
                            <div class="text-secondary small mt-1 d-flex align-items-center flex-wrap gap-2">
                                <span class="font-mono-code">
                                    <i
                                        class="ti ti-calendar me-1"></i><?php echo e($order->travel_date ? \Carbon\Carbon::parse($order->travel_date)->translatedFormat('d M Y') : '—'); ?>

                                </span>
                                <span>&middot;</span>
                                <span><?php echo e($order->position); ?></span>
                            </div>
                        </div>

                        <div class="text-end flex-shrink-0">
                            <span
                                class="sn-badge <?php echo e($doneRows === $totalRows && $totalRows > 0 ? 'sn-badge-success' : 'sn-badge-warning'); ?> font-mono-code">
                                <?php echo e($doneRows); ?>/<?php echo e($totalRows); ?> Bukti
                            </span>
                        </div>
                    </div>

                    <?php if($totalRows > 0): ?>
                        <div class="sn-ops-progress-track mt-2">
                            <div class="sn-ops-progress-fill" style="width: <?php echo e($progressPct); ?>%;"></div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-2 pt-2 border-top small">
                        <div class="text-dark">
                            <span class="text-secondary fw-semibold">Keperluan:</span> <?php echo e($order->purpose); ?>

                        </div>
                        <div class="text-secondary mt-1" style="font-size: 11.5px;">
                            Dibuat oleh <?php echo e($order->creator->name ?? $order->created_by_name); ?>

                        </div>
                    </div>
                </div>

                
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $customerLabel = $item->customer->name ?? $item->customer_name;
                        $customerCode = $item->customer->code ?? null;
                        $itemDivision = $item->division ?: ($order->division ?: '—');
                        $itemDestination = $item->destination ?: ($order->destination ?: '—');
                        $proof = $hasProofsTable ? $item->latestDeliveryProof : null;
                        $formId = 'opsProofForm_' . $order->id . '_' . $item->id;
                        $reuploadWrapId = 'opsReupload_' . $order->id . '_' . $item->id;
                    ?>
                    <div class="sn-ops-item <?php echo e($item->is_urgent ? 'is-urgent' : ''); ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center flex-wrap gap-1">
                                    <span class="sn-badge sn-badge-neutral font-mono-code"
                                        style="font-size: 11px;">#<?php echo e($idx + 1); ?></span>
                                    <span
                                        class="fw-bold fs-4 <?php echo e($item->is_urgent ? 'text-danger' : 'text-dark'); ?>"><?php echo e($customerLabel); ?></span>
                                    <?php if($item->is_urgent): ?>
                                        <span class="sn-badge sn-badge-danger">Mendesak</span>
                                    <?php endif; ?>
                                </div>
                                <?php if($customerCode): ?>
                                    <div class="font-mono-code text-secondary mt-1" style="font-size: 11.5px;">ID:
                                        <?php echo e($customerCode); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="flex-shrink-0">
                                <?php if($proof): ?>
                                    <span class="sn-badge sn-badge-success">
                                        <i class="ti ti-check me-1"></i> Terkirim
                                    </span>
                                <?php elseif($order->status === 'Dibatalkan'): ?>
                                    <span class="sn-badge sn-badge-danger">Dibatalkan</span>
                                <?php else: ?>
                                    <span class="sn-badge sn-badge-warning">Wajib Bukti</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-grid gap-1 small text-secondary mt-2">
                            <div class="d-flex align-items-start gap-2">
                                <i class="ti ti-building mt-1 flex-shrink-0"></i>
                                <span><strong class="text-dark">Divisi:</strong> <?php echo e($itemDivision); ?></span>
                            </div>
                            <div class="d-flex align-items-start gap-2">
                                <i class="ti ti-map-pin mt-1 flex-shrink-0"></i>
                                <span><strong class="text-dark">Tujuan:</strong> <?php echo e($itemDestination); ?></span>
                            </div>
                        </div>

                        <?php if($proof): ?>
                            <div
                                class="d-flex align-items-center justify-content-between gap-2 p-2 rounded border bg-light-subtle mt-3">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <a href="<?php echo e(route('crm.travel-orders.proof.image', $proof)); ?>" target="_blank"
                                        rel="noopener noreferrer"
                                        class="d-inline-block border rounded overflow-hidden flex-shrink-0"
                                        title="Buka bukti foto di tab baru">
                                        <img src="<?php echo e(route('crm.travel-orders.proof.image', $proof)); ?>"
                                            alt="Bukti kirim <?php echo e($customerLabel); ?>" class="sn-ops-proof-thumb">
                                    </a>
                                    <div class="min-w-0 small">
                                        <a href="<?php echo e(route('crm.travel-orders.proof.image', $proof)); ?>" target="_blank"
                                            rel="noopener noreferrer"
                                            class="fw-semibold text-dark text-decoration-none d-inline-flex align-items-center gap-1">
                                            <span>Bukti Foto Terkirim</span>
                                            <i class="ti ti-external-link text-primary"></i>
                                        </a>
                                        <div class="text-secondary font-mono-code" style="font-size: 11.5px;">
                                            <?php echo e($proof->submitted_at ? $proof->submitted_at->translatedFormat('d M Y, H:i') : '—'); ?>

                                        </div>
                                        <?php if($proof->notes): ?>
                                            <div class="text-secondary text-truncate mt-1">
                                                <?php echo e($proof->notes); ?>

                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if($order->status !== 'Dibatalkan'): ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary flex-shrink-0"
                                        data-bs-toggle="collapse" data-bs-target="#<?php echo e($reuploadWrapId); ?>"
                                        aria-expanded="false">
                                        <i class="ti ti-camera-rotate me-1"></i> Ganti
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if($order->status !== 'Dibatalkan'): ?>
                            <div class="<?php echo e($proof ? 'collapse mt-2' : 'mt-3'); ?>" id="<?php echo e($reuploadWrapId); ?>">
                                <form id="<?php echo e($formId); ?>" method="POST"
                                    action="<?php echo e(route('crm.ops.travel-orders.proof.store', [$order, $item])); ?>"
                                    enctype="multipart/form-data" class="sn-ops-upload-box js-ops-proof-form">
                                    <?php echo csrf_field(); ?>
                                    <input type="file" name="proof_image"
                                        accept="image/jpeg,image/png,image/webp,image/*" class="d-none js-ops-file-input">
                                    <input type="file" accept="image/*" capture="environment"
                                        class="d-none js-ops-capture-fallback" aria-hidden="true">

                                    <div class="d-grid gap-2">
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <button type="button"
                                                    class="btn btn-outline-primary w-100 sn-ops-touch-btn js-open-camera-btn"
                                                    data-form-id="<?php echo e($formId); ?>"
                                                    data-customer="<?php echo e($customerLabel); ?>">
                                                    <i class="ti ti-camera fs-4"></i>
                                                    <span>Kamera</span>
                                                </button>
                                            </div>
                                            <div class="col-6">
                                                <button type="button"
                                                    class="btn btn-outline-secondary w-100 sn-ops-touch-btn js-pick-file-btn">
                                                    <i class="ti ti-photo-up fs-4"></i>
                                                    <span>Galeri / File</span>
                                                </button>
                                            </div>
                                        </div>

                                        
                                        <div
                                            class="d-none align-items-center justify-content-between gap-2 p-2 bg-white border rounded js-ops-preview-wrap">
                                            <div
                                                class="d-flex align-items-center gap-2 min-w-0 flex-grow-1 overflow-hidden">
                                                <img src="" alt="Pratinjau foto"
                                                    class="rounded border js-ops-preview-img flex-shrink-0"
                                                    style="width: 56px; height: 56px; object-fit: cover;">
                                                <div class="small flex-grow-1 min-w-0" style="width: 0;">
                                                    <div class="text-success fw-semibold">Siap dikirim</div>
                                                    <div class="text-secondary text-truncate js-ops-preview-name"
                                                        style="font-size: 11.5px;">—</div>
                                                </div>
                                            </div>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger flex-shrink-0 js-clear-file-btn"
                                                title="Hapus foto">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>

                                        <div class="small text-danger d-none js-ops-form-error"></div>

                                        <input type="text" name="notes" maxlength="1000" class="form-control"
                                            placeholder="Catatan penerima (opsional, mis: Ibu Sari)"
                                            aria-label="Catatan penerima">

                                        <button type="submit"
                                            class="btn btn-primary w-100 sn-ops-touch-btn js-ops-submit-btn"
                                            <?php if(!$hasProofsTable): echo 'disabled'; endif; ?>>
                                            <i class="ti ti-send fs-4"></i>
                                            <span>Kirim Bukti Serah</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card">
                <div class="card-body text-center py-5 text-secondary">
                    <i class="ti ti-truck-delivery fs-1 d-block mb-2 opacity-50"></i>
                    <div class="fw-semibold text-dark">Belum ada tugas surat jalan</div>
                    <div class="small mt-1">Surat jalan yang ditugaskan kepada Anda akan tampil di sini.</div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if($travelOrders->hasPages()): ?>
        <div class="d-flex justify-content-center mt-3">
            <?php echo e(view()->exists('pagination::bootstrap-5') ? $travelOrders->links('pagination::bootstrap-5') : $travelOrders->links()); ?>

        </div>
    <?php endif; ?>

    
    <div class="modal fade" id="modalOpsCamera" tabindex="-1" aria-labelledby="modalOpsCameraTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h2 class="modal-title h5 mb-0" id="modalOpsCameraTitle">Ambil Foto Bukti Serah</h2>
                        <div class="text-secondary small" id="opsCameraCustomerLabel">—</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center bg-dark p-2 position-relative">
                    <video id="opsCameraVideo" autoplay playsinline muted class="w-100 rounded"
                        style="max-height: 360px; object-fit: cover;"></video>
                    <canvas id="opsCameraCanvas" class="d-none w-100 rounded"
                        style="max-height: 360px; object-fit: contain;"></canvas>
                    <div id="opsCameraErrorBox" class="alert alert-warning small m-2 d-none text-start"></div>
                </div>
                <div class="modal-footer flex-wrap justify-content-between gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnOpsCameraFallbackUpload">
                        <i class="ti ti-photo-up me-1"></i> Pilih File
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary d-none"
                            id="btnOpsCameraRetake">Ulangi</button>
                        <button type="button" class="btn btn-primary" id="btnOpsCameraSnap">
                            <i class="ti ti-camera me-1"></i> Jepret
                        </button>
                        <button type="button" class="btn btn-success d-none" id="btnOpsCameraUse">
                            <i class="ti ti-check me-1"></i> Gunakan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            (function() {
                let activeForm = null;
                let mediaStream = null;
                let capturedBlob = null;

                const cameraModalEl = document.getElementById('modalOpsCamera');
                const videoEl = document.getElementById('opsCameraVideo');
                const canvasEl = document.getElementById('opsCameraCanvas');
                const errorBox = document.getElementById('opsCameraErrorBox');
                const customerLabelEl = document.getElementById('opsCameraCustomerLabel');
                const btnSnap = document.getElementById('btnOpsCameraSnap');
                const btnRetake = document.getElementById('btnOpsCameraRetake');
                const btnUse = document.getElementById('btnOpsCameraUse');
                const btnFallback = document.getElementById('btnOpsCameraFallbackUpload');

                const isMobileDevice = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent || '') ||
                    (window.matchMedia && window.matchMedia('(pointer: coarse)').matches);

                function clearFormError(form) {
                    const errEl = form?.querySelector('.js-ops-form-error');
                    if (errEl) {
                        errEl.textContent = '';
                        errEl.classList.add('d-none');
                    }
                }

                function showFormError(form, message) {
                    const errEl = form?.querySelector('.js-ops-form-error');
                    if (errEl) {
                        errEl.textContent = message;
                        errEl.classList.remove('d-none');
                    }
                }

                function setFormPreview(form, file) {
                    if (!form || !file) return;
                    clearFormError(form);
                    form.classList.add('has-file');
                    const previewWrap = form.querySelector('.js-ops-preview-wrap');
                    const previewImg = form.querySelector('.js-ops-preview-img');
                    const previewName = form.querySelector('.js-ops-preview-name');
                    if (previewWrap && previewImg) {
                        if (previewImg.dataset.objectUrl) {
                            URL.revokeObjectURL(previewImg.dataset.objectUrl);
                        }
                        const objUrl = URL.createObjectURL(file);
                        previewImg.dataset.objectUrl = objUrl;
                        previewImg.src = objUrl;
                        previewWrap.classList.remove('d-none');
                        previewWrap.classList.add('d-flex');
                    }
                    if (previewName) {
                        previewName.textContent = file.name || 'Foto siap dikirim';
                    }
                }

                function clearFormFile(form) {
                    if (!form) return;
                    form.classList.remove('has-file');
                    const mainInput = form.querySelector('.js-ops-file-input');
                    const fallbackInput = form.querySelector('.js-ops-capture-fallback');
                    if (mainInput) mainInput.value = '';
                    if (fallbackInput) fallbackInput.value = '';
                    const previewWrap = form.querySelector('.js-ops-preview-wrap');
                    const previewImg = form.querySelector('.js-ops-preview-img');
                    if (previewImg && previewImg.dataset.objectUrl) {
                        URL.revokeObjectURL(previewImg.dataset.objectUrl);
                        delete previewImg.dataset.objectUrl;
                        previewImg.src = '';
                    }
                    if (previewWrap) {
                        previewWrap.classList.add('d-none');
                        previewWrap.classList.remove('d-flex');
                    }
                }

                function assignFileToForm(form, file) {
                    if (!form || !file) return;
                    const mainInput = form.querySelector('.js-ops-file-input');
                    if (!mainInput) return;
                    if (typeof DataTransfer !== 'undefined') {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        mainInput.files = dt.files;
                    }
                    setFormPreview(form, file);
                }

                document.querySelectorAll('.js-pick-file-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const form = btn.closest('.js-ops-proof-form');
                        const input = form?.querySelector('.js-ops-file-input');
                        if (input) input.click();
                    });
                });

                document.querySelectorAll('.js-clear-file-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        clearFormFile(btn.closest('.js-ops-proof-form'));
                    });
                });

                document.querySelectorAll('.js-ops-file-input').forEach(function(input) {
                    input.addEventListener('change', function() {
                        const form = input.closest('.js-ops-proof-form');
                        const file = input.files && input.files[0];
                        if (file) {
                            setFormPreview(form, file);
                        }
                    });
                });

                document.querySelectorAll('.js-ops-capture-fallback').forEach(function(fallbackInput) {
                    fallbackInput.addEventListener('change', function() {
                        const form = fallbackInput.closest('.js-ops-proof-form');
                        const file = fallbackInput.files && fallbackInput.files[0];
                        if (file) {
                            assignFileToForm(form, file);
                        }
                    });
                });

                document.querySelectorAll('.js-ops-proof-form').forEach(function(form) {
                    form.addEventListener('submit', function(e) {
                        const mainInput = form.querySelector('.js-ops-file-input');
                        if (!mainInput || !mainInput.files || mainInput.files.length === 0) {
                            e.preventDefault();
                            showFormError(form,
                                'Silakan ambil foto atau pilih gambar bukti terlebih dahulu.');
                            return;
                        }
                        clearFormError(form);
                        const submitBtn = form.querySelector('.js-ops-submit-btn');
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            const labelSpan = submitBtn.querySelector('span');
                            if (labelSpan) labelSpan.textContent = 'Mengirim Bukti...';
                        }
                    });
                });

                function stopCameraStream() {
                    if (mediaStream) {
                        mediaStream.getTracks().forEach(function(track) {
                            track.stop();
                        });
                        mediaStream = null;
                    }
                    if (videoEl) {
                        videoEl.srcObject = null;
                    }
                }

                function resetCameraUi() {
                    capturedBlob = null;
                    if (errorBox) {
                        errorBox.classList.add('d-none');
                        errorBox.textContent = '';
                    }
                    if (videoEl) videoEl.classList.remove('d-none');
                    if (canvasEl) canvasEl.classList.add('d-none');
                    if (btnSnap) btnSnap.classList.remove('d-none');
                    if (btnRetake) btnRetake.classList.add('d-none');
                    if (btnUse) btnUse.classList.add('d-none');
                }

                async function startCameraForForm(form, customerName) {
                    activeForm = form;
                    resetCameraUi();
                    if (customerLabelEl) {
                        customerLabelEl.textContent = 'Debitur: ' + (customerName || '—');
                    }

                    if (isMobileDevice || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        const fallback = form?.querySelector('.js-ops-capture-fallback');
                        if (fallback) {
                            fallback.click();
                            return;
                        }
                    }

                    if (cameraModalEl && window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(cameraModalEl).show();
                    }

                    try {
                        mediaStream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: {
                                    ideal: 'environment'
                                }
                            },
                            audio: false
                        });
                        if (videoEl) {
                            videoEl.srcObject = mediaStream;
                            await videoEl.play();
                        }
                    } catch (err) {
                        if (errorBox) {
                            errorBox.textContent =
                                'Kamera browser tidak dapat diakses atau izin ditolak. Gunakan tombol "Pilih File" di bawah.';
                            errorBox.classList.remove('d-none');
                        }
                        if (btnSnap) btnSnap.classList.add('d-none');
                    }
                }

                document.querySelectorAll('.js-open-camera-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const form = document.getElementById(btn.dataset.formId || '');
                        startCameraForForm(form, btn.dataset.customer || '');
                    });
                });

                btnSnap?.addEventListener('click', function() {
                    if (!videoEl || !canvasEl || !videoEl.videoWidth) return;
                    canvasEl.width = videoEl.videoWidth;
                    canvasEl.height = videoEl.videoHeight;
                    const ctx = canvasEl.getContext('2d');
                    if (!ctx) return;
                    ctx.drawImage(videoEl, 0, 0, canvasEl.width, canvasEl.height);
                    canvasEl.toBlob(function(blob) {
                        if (!blob) return;
                        capturedBlob = blob;
                        videoEl.classList.add('d-none');
                        canvasEl.classList.remove('d-none');
                        btnSnap?.classList.add('d-none');
                        btnRetake?.classList.remove('d-none');
                        btnUse?.classList.remove('d-none');
                    }, 'image/jpeg', 0.9);
                });

                btnRetake?.addEventListener('click', function() {
                    capturedBlob = null;
                    videoEl?.classList.remove('d-none');
                    canvasEl?.classList.add('d-none');
                    btnSnap?.classList.remove('d-none');
                    btnRetake?.classList.add('d-none');
                    btnUse?.classList.add('d-none');
                });

                btnUse?.addEventListener('click', function() {
                    if (!capturedBlob || !activeForm) return;
                    const stamp = new Date().toISOString().replace(/[:.]/g, '-');
                    const photoFile = new File([capturedBlob], 'bukti-serah-' + stamp + '.jpg', {
                        type: 'image/jpeg'
                    });
                    assignFileToForm(activeForm, photoFile);
                    if (cameraModalEl && window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(cameraModalEl).hide();
                    }
                });

                btnFallback?.addEventListener('click', function() {
                    const targetForm = activeForm;
                    if (cameraModalEl && window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(cameraModalEl).hide();
                    }
                    const fileInput = targetForm?.querySelector('.js-ops-file-input');
                    if (fileInput) fileInput.click();
                });

                cameraModalEl?.addEventListener('hidden.bs.modal', function() {
                    stopCameraStream();
                    resetCameraUi();
                });
            })();
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lenovo\Desktop\dnw crm\crm-app\resources\views/crm/ops/travel-orders/index.blade.php ENDPATH**/ ?>