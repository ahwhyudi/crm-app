@extends('layouts.app')

@section('title', 'DNW CRM | Tugas Surat Jalan Ops')

@section('content')
    {{-- Identitas Petugas Ringkas (Mobile-First) --}}
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <div class="min-w-0">
            <h1 class="sn-page-title">Tugas Surat Jalan</h1>
            <div class="sn-page-subtitle text-truncate">
                Petugas: <strong class="text-dark">{{ auth()->user()->name }}</strong>
            </div>
        </div>
        <span class="sn-badge sn-badge-primary flex-shrink-0">
            <i class="ti ti-user-check me-1"></i> {{ auth()->user()->role ?? 'Ops' }}
        </span>
    </div>

    @if (!$hasProofsTable)
        <div class="alert alert-warning small mb-3" role="alert">
            <strong>Migrasi Diperlukan:</strong> Jalankan <code>php artisan migrate</code> agar fitur kirim bukti foto dapat
            digunakan.
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show small mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show small mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small mb-3" role="alert">
            <div class="fw-semibold mb-1">Gagal mengirim bukti serah berkas:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Pencarian & Filter Tab Segmented --}}
    <div class="card mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('crm.ops.travel-orders.index') }}" class="d-grid gap-2">
                <div class="d-flex gap-2">
                    <div class="input-icon flex-grow-1">
                        <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                        <input type="search" name="q" value="{{ $search }}" class="form-control"
                            style="min-height: 42px;" placeholder="Cari nomor SJ, debitur, tujuan..."
                            aria-label="Cari tugas surat jalan">
                    </div>
                    <button type="submit" class="btn btn-primary px-3" style="min-height: 42px;" aria-label="Cari">
                        <i class="ti ti-search d-sm-none fs-4"></i>
                        <span class="d-none d-sm-inline">Cari</span>
                    </button>
                    @if ($search !== '' || $filter !== 'all')
                        <a href="{{ route('crm.ops.travel-orders.index') }}"
                            class="btn btn-outline-secondary d-inline-flex align-items-center px-3"
                            style="min-height: 42px;" title="Reset filter">
                            <i class="ti ti-x d-sm-none fs-4"></i>
                            <span class="d-none d-sm-inline">Reset</span>
                        </a>
                    @endif
                </div>

                <div class="sn-ops-filter-tabs" id="sn-ops-filter-tabs" role="tablist" aria-label="Filter status bukti">
                    <a href="{{ route('crm.ops.travel-orders.index', array_filter(['q' => $search, 'filter' => 'all'])) }}"
                        class="sn-ops-filter-tab {{ $filter === 'all' ? 'active' : '' }} " style="text-decoration: none">
                        <span>Semua SJ</span>
                        <span class="sn-ops-filter-count">{{ $totalAssigned }}</span>
                    </a>
                    <a href="{{ route('crm.ops.travel-orders.index', array_filter(['q' => $search, 'filter' => 'pending'])) }}"
                        class="sn-ops-filter-tab {{ $filter === 'pending' ? 'active' : '' }}">
                        <span>Perlu Bukti</span>
                        <span class="sn-ops-filter-count">{{ $pendingItemsCount }}</span>
                    </a>
                    <a href="{{ route('crm.ops.travel-orders.index', array_filter(['q' => $search, 'filter' => 'completed'])) }}"
                        class="sn-ops-filter-tab {{ $filter === 'completed' ? 'active' : '' }}">
                        <span>Terkirim</span>
                        <span class="sn-ops-filter-count">{{ $submittedItemsCount }}</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar Surat Jalan Ditugaskan --}}
    <div class="d-flex flex-column gap-3">
        @forelse ($travelOrders as $order)
            @php
                $totalRows = $order->items->count();
                $doneRows = $hasProofsTable
                    ? $order->items->filter(fn($it) => $it->latestDeliveryProof !== null)->count()
                    : 0;
                $progressPct = $totalRows > 0 ? (int) round(($doneRows / $totalRows) * 100) : 0;
            @endphp
            <div class="card overflow-hidden">
                {{-- Header Kartu Surat Jalan --}}
                <div class="p-3 bg-white">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="font-mono-code fw-bold fs-4"
                                    style="color: #19365B;">{{ $order->code }}</span>
                                <span
                                    class="sn-badge {{ $order->status === 'Selesai' ? 'sn-badge-success' : ($order->status === 'Dibatalkan' ? 'sn-badge-danger' : 'sn-badge-info') }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <div class="text-secondary small mt-1 d-flex align-items-center flex-wrap gap-2">
                                <span class="font-mono-code">
                                    <i
                                        class="ti ti-calendar me-1"></i>{{ $order->travel_date ? \Carbon\Carbon::parse($order->travel_date)->translatedFormat('d M Y') : '—' }}
                                </span>
                                <span>&middot;</span>
                                <span>{{ $order->position }}</span>
                            </div>
                        </div>

                        <div class="text-end flex-shrink-0">
                            <span
                                class="sn-badge {{ $doneRows === $totalRows && $totalRows > 0 ? 'sn-badge-success' : 'sn-badge-warning' }} font-mono-code">
                                {{ $doneRows }}/{{ $totalRows }} Bukti
                            </span>
                        </div>
                    </div>

                    @if ($totalRows > 0)
                        <div class="sn-ops-progress-track mt-2">
                            <div class="sn-ops-progress-fill" style="width: {{ $progressPct }}%;"></div>
                        </div>
                    @endif

                    <div class="mt-2 pt-2 border-top small">
                        <div class="text-dark">
                            <span class="text-secondary fw-semibold">Keperluan:</span> {{ $order->purpose }}
                        </div>
                        <div class="text-secondary mt-1" style="font-size: 11.5px;">
                            Dibuat oleh {{ $order->creator->name ?? $order->created_by_name }}
                        </div>
                    </div>
                </div>

                {{-- Daftar Pelanggan / Debitur (Tanpa Nested Box Berlebihan) --}}
                @foreach ($order->items as $idx => $item)
                    @php
                        $customerLabel = $item->customer->name ?? $item->customer_name;
                        $customerCode = $item->customer->code ?? null;
                        $itemDivision = $item->division ?: ($order->division ?: '—');
                        $itemDestination = $item->destination ?: ($order->destination ?: '—');
                        $proof = $hasProofsTable ? $item->latestDeliveryProof : null;
                        $formId = 'opsProofForm_' . $order->id . '_' . $item->id;
                        $reuploadWrapId = 'opsReupload_' . $order->id . '_' . $item->id;
                    @endphp
                    <div class="sn-ops-item {{ $item->is_urgent ? 'is-urgent' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center flex-wrap gap-1">
                                    <span class="sn-badge sn-badge-neutral font-mono-code"
                                        style="font-size: 11px;">#{{ $idx + 1 }}</span>
                                    <span
                                        class="fw-bold fs-4 {{ $item->is_urgent ? 'text-danger' : 'text-dark' }}">{{ $customerLabel }}</span>
                                    @if ($item->is_urgent)
                                        <span class="sn-badge sn-badge-danger">Mendesak</span>
                                    @endif
                                </div>
                                @if ($customerCode)
                                    <div class="font-mono-code text-secondary mt-1" style="font-size: 11.5px;">ID:
                                        {{ $customerCode }}</div>
                                @endif
                            </div>

                            <div class="flex-shrink-0">
                                @if ($proof)
                                    <span class="sn-badge sn-badge-success">
                                        <i class="ti ti-check me-1"></i> Terkirim
                                    </span>
                                @elseif ($order->status === 'Dibatalkan')
                                    <span class="sn-badge sn-badge-danger">Dibatalkan</span>
                                @else
                                    <span class="sn-badge sn-badge-warning">Wajib Bukti</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-grid gap-1 small text-secondary mt-2">
                            <div class="d-flex align-items-start gap-2">
                                <i class="ti ti-building mt-1 flex-shrink-0"></i>
                                <span><strong class="text-dark">Divisi:</strong> {{ $itemDivision }}</span>
                            </div>
                            <div class="d-flex align-items-start gap-2">
                                <i class="ti ti-map-pin mt-1 flex-shrink-0"></i>
                                <span><strong class="text-dark">Tujuan:</strong> {{ $itemDestination }}</span>
                            </div>
                        </div>

                        @if ($proof)
                            <div
                                class="d-flex align-items-center justify-content-between gap-2 p-2 rounded border bg-light-subtle mt-3">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <a href="{{ route('crm.travel-orders.proof.image', $proof) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="d-inline-block border rounded overflow-hidden flex-shrink-0"
                                        title="Buka bukti foto di tab baru">
                                        <img src="{{ route('crm.travel-orders.proof.image', $proof) }}"
                                            alt="Bukti kirim {{ $customerLabel }}" class="sn-ops-proof-thumb">
                                    </a>
                                    <div class="min-w-0 small">
                                        <a href="{{ route('crm.travel-orders.proof.image', $proof) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="fw-semibold text-dark text-decoration-none d-inline-flex align-items-center gap-1">
                                            <span>Bukti Foto Terkirim</span>
                                            <i class="ti ti-external-link text-primary"></i>
                                        </a>
                                        <div class="text-secondary font-mono-code" style="font-size: 11.5px;">
                                            {{ $proof->submitted_at ? $proof->submitted_at->translatedFormat('d M Y, H:i') : '—' }}
                                        </div>
                                        @if ($proof->notes)
                                            <div class="text-secondary text-truncate mt-1">
                                                {{ $proof->notes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if ($order->status !== 'Dibatalkan')
                                    <button type="button" class="btn btn-sm btn-outline-secondary flex-shrink-0"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $reuploadWrapId }}"
                                        aria-expanded="false">
                                        <i class="ti ti-camera-rotate me-1"></i> Ganti
                                    </button>
                                @endif
                            </div>
                        @endif

                        @if ($order->status !== 'Dibatalkan')
                            <div class="{{ $proof ? 'collapse mt-2' : 'mt-3' }}" id="{{ $reuploadWrapId }}">
                                <form id="{{ $formId }}" method="POST"
                                    action="{{ route('crm.ops.travel-orders.proof.store', [$order, $item]) }}"
                                    enctype="multipart/form-data" class="sn-ops-upload-box js-ops-proof-form">
                                    @csrf
                                    <input type="file" name="proof_image"
                                        accept="image/jpeg,image/png,image/webp,image/*" class="d-none js-ops-file-input">
                                    <input type="file" accept="image/*" capture="environment"
                                        class="d-none js-ops-capture-fallback" aria-hidden="true">

                                    <div class="d-grid gap-2">
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <button type="button"
                                                    class="btn btn-outline-primary w-100 sn-ops-touch-btn js-open-camera-btn"
                                                    data-form-id="{{ $formId }}"
                                                    data-customer="{{ $customerLabel }}">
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

                                        {{-- Pratinjau Foto yang Dipilih/Dijepret --}}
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
                                            @disabled(!$hasProofsTable)>
                                            <i class="ti ti-send fs-4"></i>
                                            <span>Kirim Bukti Serah</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center py-5 text-secondary">
                    <i class="ti ti-truck-delivery fs-1 d-block mb-2 opacity-50"></i>
                    <div class="fw-semibold text-dark">Belum ada tugas surat jalan</div>
                    <div class="small mt-1">Surat jalan yang ditugaskan kepada Anda akan tampil di sini.</div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($travelOrders->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ view()->exists('pagination::bootstrap-5') ? $travelOrders->links('pagination::bootstrap-5') : $travelOrders->links() }}
        </div>
    @endif

    {{-- Modal Kamera Langsung (Untuk Browser Desktop / Fallback) --}}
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

    @push('scripts')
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
    @endpush
@endsection
