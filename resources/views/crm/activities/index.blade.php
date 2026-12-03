@extends('layouts.app')

@section('title', 'Aktivitas — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Aktivitas</li>
</ol>
@endsection

@php
    $activityTypes = $types ?? [
        'Panggilan Telepon',
        'WhatsApp',
        'Email',
        'Rapat',
        'Konsultasi',
        'Kunjungan Kantor',
        'Lainnya',
    ];
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect());
    $opportunityOptions = $opportunities ?? (class_exists(\App\Models\Opportunity::class) ? \App\Models\Opportunity::orderByDesc('id')->get(['id', 'code', 'title']) : collect());
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
@endphp

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Aktivitas</h1>
        <p class="sn-page-subtitle">Riwayat komunikasi dan interaksi pelanggan, prospek, serta transaksi akta.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddActivity">
            <i class="ti ti-plus me-1"></i> Tambah Aktivitas
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<form method="GET" action="{{ route('crm.activities.index') }}" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 mb-2">
            <div class="col-12 col-lg-4">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari subjek, klien, atau deskripsi..." aria-label="Cari aktivitas">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <select name="type" class="form-select" aria-label="Filter jenis aktivitas" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    @foreach ($activityTypes as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="customer_id" class="form-select" aria-label="Filter pelanggan" onchange="this.form.submit()">
                    <option value="">Semua Pelanggan</option>
                    @foreach ($customerOptions as $cust)
                        <option value="{{ $cust->id }}" @selected((string) request('customer_id') === (string) $cust->id)>{{ $cust->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 col-lg-3">
                <select name="lead_id" class="form-select" aria-label="Filter prospek" onchange="this.form.submit()">
                    <option value="">Semua Prospek</option>
                    @foreach ($leadOptions as $ld)
                        <option value="{{ $ld->id }}" @selected((string) request('lead_id') === (string) $ld->id)>{{ $ld->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-5">
                <select name="opportunity_id" class="form-select form-select-sm" aria-label="Filter peluang" onchange="this.form.submit()">
                    <option value="">Semua Peluang</option>
                    @foreach ($opportunityOptions as $opp)
                        <option value="{{ $opp->id }}" @selected((string) request('opportunity_id') === (string) $opp->id)>{{ $opp->code }} — {{ $opp->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label for="actFrom" class="col-form-label small text-secondary">Dari:</label>
            </div>
            <div class="col-auto">
                <input id="actFrom" type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-auto">
                <label for="actTo" class="col-form-label small text-secondary">Sampai:</label>
            </div>
            <div class="col-auto">
                <input id="actTo" type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-auto ms-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Terapkan</button>
                <a href="{{ route('crm.activities.index') }}" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Tanggal Aktivitas</th>
                    <th>Subjek</th>
                    <th>Pelanggan / Prospek</th>
                    <th>Jenis Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Hasil</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                    <tr>
                        <td class="font-mono-code small text-secondary text-nowrap">
                            {{ $activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d M Y, H:i') : '—' }}
                        </td>
                        <td class="fw-medium">{{ $activity->subject ?? $activity->type }}</td>
                        <td>
                            @if ($activity->customer_id)
                                <a href="{{ route('crm.customers.show', $activity->customer_id) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">
                                    {{ $activity->related_name }}
                                </a>
                            @elseif ($activity->lead_id)
                                <a href="{{ route('crm.leads.show', $activity->lead_id) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">
                                    {{ $activity->related_name }}
                                </a>
                            @else
                                {{ $activity->related_name }}
                            @endif
                        </td>
                        <td><span class="sn-badge sn-badge-primary">{{ $activity->type }}</span></td>
                        <td><div class="text-secondary small" style="max-width: 240px;">{{ $activity->description }}</div></td>
                        <td><div class="small" style="max-width: 200px;">{{ $activity->outcome ?: '—' }}</div></td>
                        <td class="small">{{ $activity->created_by }}</td>
                        <td class="text-end text-nowrap">
                            @if ($activity->customer_id)
                                <a href="{{ route('crm.customers.show', $activity->customer_id) }}" class="btn btn-sm btn-outline-secondary">Lihat Klien</a>
                            @elseif ($activity->lead_id)
                                <a href="{{ route('crm.leads.show', $activity->lead_id) }}" class="btn btn-sm btn-outline-secondary">Lihat Prospek</a>
                            @endif
                            <form action="{{ route('crm.activities.destroy', $activity) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan aktivitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1 ms-1" title="Hapus">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada catatan aktivitas yang sesuai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if (method_exists($activities, 'hasPages') && $activities->hasPages())
        <div class="card-footer d-flex align-items-center justify-content-between">
            {{ $activities->withQueryString()->links() }}
        </div>
    @endif
</div>

{{-- Popup Catat Aktivitas Baru (sama persis dengan openActivityModal di live preview) --}}
<div class="modal fade" id="modalAddActivity" tabindex="-1" aria-labelledby="modalAddActivityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.activities.store') }}" id="formAddActivity" class="modal-content">
            @csrf
            <input type="hidden" name="related_name" id="addActRelatedName" value="Umum Kantor">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddActivityTitle">Catat Aktivitas Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-8">
                        <label class="form-label small fw-semibold">Subjek Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Rapat pembahasan draf AJB">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Jenis Aktivitas</label>
                        <select name="type" class="form-select" required>
                            @foreach ($activityTypes as $actType)
                                <option value="{{ $actType }}">{{ $actType }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan Terkait</label>
                        <select name="customer_id" id="addActCustomerId" class="form-select">
                            <option value="">-- Tidak dipilih / Prospek --</option>
                            @foreach ($customerOptions as $cust)
                                <option value="{{ $cust->id }}" data-name="{{ $cust->name }}">{{ $cust->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prospek Terkait (Opsional)</label>
                        <select name="lead_id" id="addActLeadId" class="form-select">
                            <option value="">-- Tidak dipilih --</option>
                            @foreach ($leadOptions as $ld)
                                <option value="{{ $ld->id }}" data-name="{{ $ld->name }} ({{ $ld->company ?: 'Pribadi' }})">{{ $ld->name }} ({{ $ld->company ?: 'Pribadi' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tanggal &amp; Waktu</label>
                        <input type="datetime-local" name="activity_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Dibuat Oleh</label>
                        <select name="created_by" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected((auth()->user()->name ?? '') === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Komunikasi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="2" class="form-control" required placeholder="Ringkasan pembicaraan atau catatan pertemuan..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Hasil / Tindak Lanjut</label>
                        <input type="text" name="outcome" class="form-control" placeholder="Kesepakatan atau langkah berikutnya">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const custSelect = document.getElementById('addActCustomerId');
        const leadSelect = document.getElementById('addActLeadId');
        const relatedInput = document.getElementById('addActRelatedName');
        function syncRelatedName() {
            const custOpt = custSelect && custSelect.selectedOptions[0];
            const leadOpt = leadSelect && leadSelect.selectedOptions[0];
            if (custOpt && custOpt.value) {
                relatedInput.value = custOpt.dataset.name || custOpt.textContent.trim();
            } else if (leadOpt && leadOpt.value) {
                relatedInput.value = leadOpt.dataset.name || leadOpt.textContent.trim();
            } else {
                relatedInput.value = 'Umum Kantor';
            }
        }
        custSelect?.addEventListener('change', syncRelatedName);
        leadSelect?.addEventListener('change', syncRelatedName);
        document.getElementById('formAddActivity')?.addEventListener('submit', syncRelatedName);
    })();
</script>
@endpush
@endsection
