@extends('layouts.app')

@section('title', 'DNW CRM | Surat Jalan')

@section('breadcrumb')
    <ol class="breadcrumb mb-0 small flex-nowrap">
        <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}"
                class="text-decoration-none text-secondary">Notaris CRM</a></li>
        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Surat Jalan</li>
    </ol>
@endsection

@php
    $defaultStaffUser = $staffUsers->firstWhere('id', auth()->id()) ?? $staffUsers->first();
    $defaultPosition = $defaultStaffUser->role ?? (auth()->user()->role ?? 'Staf Notaris');

@endphp


@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="sn-page-title">Surat Jalan Operasional</h1>
            <p class="sn-page-subtitle">Buat, kelola, dan cetak PDF surat jalan pengantaran dokumen &amp; berkas akta kantor.
            </p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateTravelOrder">
            <i class="ti ti-plus me-1"></i> Buat Surat Jalan
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali input surat jalan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Ringkasan KPI Surat Jalan --}}
    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Total Surat Jalan</div>
                    <div class="h2 fw-bold mb-0 font-mono-code">{{ $totalOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Dalam Perjalanan</div>
                    <div class="h2 fw-bold mb-0 font-mono-code" style="color: #19365B;">{{ $inTransitOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Selesai Diantar</div>
                    <div class="h2 fw-bold mb-0 font-mono-code text-success">{{ $completedOrders }}</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Berkas Mendesak</div>
                    <div class="h2 fw-bold mb-0 font-mono-code text-danger">{{ $urgentOrders }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('crm.travel-orders.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-icon">
                        <span class="input-icon-addon"><i class="ti ti-search fs-4"></i></span>
                        <input type="search" name="q" value="{{ $search }}" class="form-control"
                            placeholder="Cari nomor SJ, petugas, debitur, divisi, atau tujuan..."
                            aria-label="Cari surat jalan">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select" aria-label="Filter status">
                        <option value="">Semua Status</option>
                        @foreach (['Dibuat', 'Dalam Perjalanan', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected($statusFilter === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="filterUrgentOnly" name="urgent"
                            value="1" @checked($urgentOnly)>
                        <label class="form-check-label small fw-medium text-danger" for="filterUrgentOnly">Mendesak
                            saja</label>
                    </div>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                    @if ($search !== '' || $statusFilter !== '' || $urgentOnly)
                        <a href="{{ route('crm.travel-orders.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Surat Jalan --}}
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="card-title mb-0">Daftar Surat Jalan</h2>
                <div class="card-subtitle">Seluruh riwayat pengantaran berkas kantor beserta petugas, debitur tujuan,
                    divisi, dan tujuan per pelanggan.</div>
            </div>
            <span class="sn-badge sn-badge-neutral font-mono-code">{{ $travelOrders->total() }} Surat Jalan</span>
        </div>
        <div class="table-responsive">
            <table class="table sn-table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Petugas &amp; Jabatan</th>
                        <th>Tanggal &amp; Keperluan</th>
                        <th>Debitur, Divisi &amp; Tujuan</th>
                        <th>Jenis Berkas</th>
                        <th>Dibuat Oleh</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($travelOrders as $order)
                        <tr>
                            <td class="font-mono-code small fw-semibold" style="color: #19365B;">{{ $order->code }}</td>
                            <td>
                                <div class="fw-medium">{{ $order->staffUser->name ?? $order->staff_name }}</div>
                                <div class="text-secondary small">{{ $order->position }}</div>
                            </td>
                            <td>
                                <div class="font-mono-code small text-secondary text-nowrap">
                                    {{ $order->travel_date ? \Carbon\Carbon::parse($order->travel_date)->translatedFormat('d M Y') : '—' }}
                                </div>
                                <div class="small mt-1" style="max-width: 220px;">{{ $order->purpose }}</div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @foreach ($order->items as $item)
                                        @php
                                            $itemDivision = $item->division ?: ($order->division ?: '—');
                                            $itemDestination = $item->destination ?: ($order->destination ?: '—');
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
                                                        fn($i) => [
                                                            'customer_id' => $i->customer_id,
                                                            'division' => $i->division ?: $order->division,
                                                            'destination' => $i->destination ?: $order->destination,
                                                            'info' => $i->info,
                                                            'is_urgent' => (bool) $i->is_urgent,
                                                        ],
                                                    )
                                                    ->values()
                                                    ->all(),
                                            ];
                                        @endphp
                                        <div class="small pb-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                                <span
                                                    class="fw-semibold {{ $item->is_urgent ? 'text-danger' : 'text-dark' }}">
                                                    {{ $item->customer->name ?? $item->customer_name }}
                                                </span>
                                                @if ($item->is_urgent)
                                                    <span class="sn-badge sn-badge-danger"
                                                        style="font-size: 10px; padding: 1px 6px;">Mendesak</span>
                                                @endif
                                            </div>
                                            <div class="text-secondary" style="font-size: 11.5px;">
                                                <span class="fw-medium">{{ $itemDivision }}</span> &middot;
                                                {{ $itemDestination }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                {{-- {{ dd($order->items->pluck('info')) }} --}}
                            <td>
                                @foreach ($order->items as $item)
                                    <div class="small">{{ $item->info ?: '—' }}</div>
                                @endforeach
                            </td>
                            <td class="small">{{ $order->creator->name ?? $order->created_by_name }}</td>
                            <td>
                                <span
                                    class="sn-badge {{ $order->status === 'Selesai' ? 'sn-badge-success' : ($order->status === 'Dibatalkan' ? 'sn-badge-danger' : 'sn-badge-info') }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if (Route::has('crm.travel-orders.pdf'))
                                    <a href="{{ route('crm.travel-orders.pdf', $order) }}" target="_blank"
                                        rel="noopener noreferrer" class="btn btn-sm btn-primary me-1" title="Cetak PDF">
                                        <i class="ti ti-file-type-pdf me-1"></i> PDF
                                    </a>
                                @endif
                                <a href="{{ route('crm.travel-orders.show', $order) }}"
                                    class="btn btn-sm btn-outline-secondary" title="Lihat Detail">
                                    <i class="ti ti-eye me-1"></i> Detail
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-primary ms-1 js-edit-sj"
                                    data-bs-toggle="modal" data-bs-target="#modalEditTravelOrder"
                                    data-order="{{ json_encode($editData) }}" title="Edit"
                                    aria-label="Edit {{ $order->code }}">
                                    <i class="ti ti-pencil"></i>
                                </button>
                                <form action="{{ route('crm.travel-orders.destroy', $order) }}" method="POST"
                                    class="d-inline js-delete-sj-form" data-sj-code="{{ $order->code }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1"
                                        title="Hapus" aria-label="Hapus {{ $order->code }}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada surat jalan tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($travelOrders->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ view()->exists('pagination::bootstrap-5') ? $travelOrders->links('pagination::bootstrap-5') : $travelOrders->links() }}
            </div>
        @endif
    </div>

    {{-- Datalist Pilihan Divisi --}}
    <datalist id="sjDivisionList">
        <option value="Kenotariatan"></option>
        <option value="PPAT &amp; Pertanahan"></option>
        <option value="Korporasi &amp; Legal"></option>
        <option value="Perizinan &amp; Pajak"></option>
        <option value="Kurir &amp; Operasional"></option>
    </datalist>

    {{-- Popup Buat Surat Jalan (2 Card Terpisah dalam 1 Modal) --}}
    @include('crm.travel-orders.components.modal-surat-jalan')
    @include('crm.travel-orders.components.modal-edit-surat-jalan')



    @push('scripts')
        <script>
            (function() {
                const staffSelect = document.getElementById('sjStaffSelect');
                const positionInput = document.getElementById('sjPositionInput');
                if (staffSelect && positionInput) {
                    staffSelect.addEventListener('change', function() {
                        const opt = staffSelect.selectedOptions[0];
                        if (opt && opt.dataset.role) {
                            positionInput.value = opt.dataset.role;
                        }
                    });
                }

                document.querySelectorAll('.js-delete-sj-form').forEach(function(form) {
                    form.addEventListener('submit', function(e) {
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
                        rows.forEach(function(row) {
                            const removeBtn = row.querySelector('.js-remove-sj-row');
                            if (removeBtn) {
                                removeBtn.classList.toggle('d-none', rows.length <= 1);
                            }
                        });
                    }

                    addBtn.addEventListener('click', function() {
                        const idx = nextIndex++;
                        const fragment = tpl.content.cloneNode(true);
                        fragment.querySelectorAll('[name], [id], [for]').forEach(function(el) {
                            if (el.hasAttribute('name')) {
                                el.setAttribute('name', el.getAttribute('name').replace('__INDEX__', String(
                                    idx)));
                            }
                            if (el.hasAttribute('id')) {
                                el.setAttribute('id', el.getAttribute('id').replace('__INDEX__', String(
                                    idx)));
                            }
                            if (el.hasAttribute('for')) {
                                el.setAttribute('for', el.getAttribute('for').replace('__INDEX__', String(
                                    idx)));
                            }
                        });
                        rowsWrap.appendChild(fragment);
                        refreshRemoveButtons();
                    });

                    rowsWrap.addEventListener('click', function(e) {
                        const btn = e.target.closest('.js-remove-sj-row');
                        if (!btn) return;
                        const row = btn.closest('.js-sj-customer-row');
                        if (row && rowsWrap.querySelectorAll('.js-sj-customer-row').length > 1) {
                            row.remove();
                            refreshRemoveButtons();
                        }
                    });
                }

                @if ($errors->any())
                    const modalEl = document.getElementById('modalCreateTravelOrder');
                    if (modalEl && window.bootstrap) {
                        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    }
                @endif
            })();
        </script>
    @endpush
@endsection
