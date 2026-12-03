@extends('layouts.app')

@section('title', 'Pengaduan — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pengaduan</li>
</ol>
@endsection

@php
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $complaintCategories = $categories ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'complaintCategories')->where('is_active', true)->orderBy('id')->get()
        : collect(['Keterlambatan Pemrosesan', 'Kesalahan Pengetikan Draf', 'Kejelasan Biaya & Pajak', 'Komunikasi & Respons']));
    if (is_countable($complaintCategories) && count($complaintCategories) === 0) {
        $complaintCategories = ['Keterlambatan Pemrosesan', 'Kesalahan Pengetikan Draf', 'Kejelasan Biaya & Pajak', 'Komunikasi & Respons'];
    }
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }

    if (class_exists(\App\Models\Complaint::class)) {
        $allCmp = \App\Models\Complaint::get(['id', 'status']);
    } else {
        $allCmp = collect($complaints instanceof \Illuminate\Pagination\AbstractPaginator ? $complaints->items() : $complaints);
    }
    $openCmpCount = $openCount ?? $allCmp->where('status', 'Terbuka')->count();
    $inProgressCmpCount = $inProgressCount ?? $allCmp->where('status', 'Dalam Proses')->count();
    $resolvedCmpCount = $resolvedCount ?? $allCmp->where('status', 'Selesai')->count();
    $closedCmpCount = $closedCount ?? $allCmp->where('status', 'Ditutup')->count();
@endphp

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Pengaduan</h1>
        <p class="sn-page-subtitle">Pantau dan selesaikan keluhan pelanggan terkait akta, draf, maupun layanan kantor.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddComplaint">
            <i class="ti ti-plus me-1"></i> Tambah Pengaduan
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Pengaduan Terbuka</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1">{{ $openCmpCount }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Dalam Proses</div><div class="fw-bold fs-3 tabular-nums text-warning mt-1">{{ $inProgressCmpCount }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Selesai</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">{{ $resolvedCmpCount }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Ditutup</div><div class="fw-bold fs-3 tabular-nums text-secondary mt-1">{{ $closedCmpCount }}</div></div></div></div>
</div>

<form method="GET" action="{{ route('crm.complaints.index') }}" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2">
            <div class="col-12 col-lg-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari kode, subjek, atau nama pelanggan..." aria-label="Cari pengaduan">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="category" class="form-select" aria-label="Filter kategori pengaduan" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($complaintCategories as $cat)
                        @php $catName = is_object($cat) ? $cat->name : $cat; @endphp
                        <option value="{{ $catName }}" @selected(request('category') === $catName)>{{ $catName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <select name="priority" class="form-select" aria-label="Filter prioritas pengaduan" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    @foreach (['Tinggi', 'Sedang', 'Rendah'] as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 col-lg-2">
                <select name="status" class="form-select" aria-label="Filter status pengaduan" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Kategori</th>
                    <th>Subjek</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($complaints as $complaint)
                    <tr>
                        <td class="font-mono-code small text-secondary">{{ $complaint->code }}</td>
                        <td class="fw-medium">{{ $complaint->customer->name ?? '—' }}</td>
                        <td class="small">{{ $complaint->category }}</td>
                        <td>
                            <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasComplaint{{ $complaint->id }}">
                                {{ $complaint->subject }}
                            </button>
                        </td>
                        <td><span class="sn-badge {{ $complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">{{ $complaint->priority }}</span></td>
                        <td><span class="sn-badge {{ $complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning') }}">{{ $complaint->status }}</span></td>
                        <td class="small">{{ $complaint->assigned_to }}</td>
                        <td class="small text-secondary text-nowrap">{{ $complaint->reported_at ? \Carbon\Carbon::parse($complaint->reported_at)->translatedFormat('d F Y') : '—' }}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="offcanvas" data-bs-target="#offcanvasComplaint{{ $complaint->id }}">
                                Tinjau Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-secondary py-5">Tidak ada pengaduan sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if (method_exists($complaints, 'hasPages') && $complaints->hasPages())
        <div class="card-footer d-flex align-items-center justify-content-between">
            {{ $complaints->withQueryString()->links() }}
        </div>
    @endif
</div>

{{-- Offcanvas Tinjau Detail & Pembaruan Pengaduan (sama persis dengan openComplaintDrawer) --}}
@foreach ($complaints as $complaint)
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasComplaint{{ $complaint->id }}" aria-labelledby="offcanvasComplaintTitle{{ $complaint->id }}" style="width: 460px; max-width: 100vw;">
        <div class="offcanvas-header border-bottom">
            <div>
                <div class="font-mono-code small text-secondary">{{ $complaint->code }}</div>
                <h2 class="offcanvas-title h5 mb-0" id="offcanvasComplaintTitle{{ $complaint->id }}">{{ $complaint->subject }}</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="sn-badge {{ $complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning') }}">{{ $complaint->status }}</span>
                <span class="sn-badge {{ $complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">{{ $complaint->priority }}</span>
                <span class="sn-badge sn-badge-neutral">{{ $complaint->category }}</span>
            </div>
            <div class="mb-3 small">
                <div class="text-secondary">Pelanggan</div>
                <div class="fw-semibold">{{ $complaint->customer->name ?? '—' }}</div>
            </div>
            <div class="mb-3 small">
                <div class="text-secondary">Kronologi Pengaduan</div>
                <div class="p-2.5 rounded border bg-light-subtle mt-1">{{ $complaint->description }}</div>
            </div>
            <form method="POST" action="{{ route('crm.complaints.update', $complaint) }}" class="border-top pt-3">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Penanganan</label>
                    <select name="status" class="form-select" required>
                        @foreach (['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'] as $st)
                            <option value="{{ $st }}" @selected($complaint->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Penanggung Jawab</label>
                    <select name="assigned_to" class="form-select" required>
                        @foreach ($staffOptions as $staff)
                            @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                            <option value="{{ $staffName }}" @selected($complaint->assigned_to === $staffName)>{{ $staffName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan Penyelesaian Internal</label>
                    <textarea name="resolution_note" rows="3" class="form-control">{{ $complaint->resolution_note }}</textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembaruan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Popup Catat Pengaduan Baru (sama persis dengan openComplaintModal) --}}
<div class="modal fade" id="modalAddComplaint" tabindex="-1" aria-labelledby="modalAddComplaintTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.complaints.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddComplaintTitle">Catat Pengaduan Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            @forelse ($customerOptions as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                            @empty
                                <option value="" disabled selected>Belum ada data pelanggan di database</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kategori Pengaduan</label>
                        <select name="category" class="form-select" required>
                            @foreach ($complaintCategories as $cat)
                                @php $catName = is_object($cat) ? $cat->name : $cat; @endphp
                                <option value="{{ $catName }}">{{ $catName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Subjek Keluhan <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Ringkasan keluhan pelanggan">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected((auth()->user()->name ?? '') === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Detail Kronologi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengaduan</button>
            </div>
        </form>
    </div>
</div>
@endsection
