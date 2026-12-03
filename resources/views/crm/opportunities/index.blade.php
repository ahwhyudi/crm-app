@extends('layouts.app')

@section('title', 'Peluang — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Peluang</li>
</ol>
@endsection

@php
    $oppStages = $stages ?? ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
    $stageBorder = [
        'Kualifikasi' => '#3978B8',
        'Proposal' => '#C18A32',
        'Negosiasi' => '#19365B',
        'Penutupan' => '#25845B',
    ];
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'code', 'name']) : collect());
    $serviceOptions = $services ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'services')->where('is_active', true)->orderBy('id')->get()
        : [
            'Pembuatan Akta',
            'Pendirian PT',
            'Perubahan Anggaran Dasar',
            'Jual Beli Properti',
            'Balik Nama Sertifikat',
            'Legalisasi',
            'Waarmerking',
            'Perjanjian',
        ]);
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
        <h1 class="sn-page-title">Peluang</h1>
        <p class="sn-page-subtitle">Pantau potensi transaksi akta, progres negosiasi, dan perkiraan nilai pendapatan.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan peluang">
            <a href="{{ route('crm.opportunities.index', array_merge(request()->query(), ['view' => 'table'])) }}" class="btn-seg text-decoration-none {{ ($viewMode ?? 'table') === 'table' ? 'active' : '' }}">
                <i class="ti ti-table me-1"></i> Tampilan Tabel
            </a>
            <a href="{{ route('crm.opportunities.index', array_merge(request()->query(), ['view' => 'kanban'])) }}" class="btn-seg text-decoration-none {{ ($viewMode ?? 'table') === 'kanban' ? 'active' : '' }}">
                <i class="ti ti-layout-kanban me-1"></i> Pipeline Kanban
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddOpportunity">
            <i class="ti ti-plus me-1"></i> Tambah Peluang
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
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Peluang Terbuka</div><div class="fw-bold fs-3 tabular-nums mt-1">{{ $openCount ?? 0 }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Estimasi Nilai</div><div class="fw-bold fs-3 tabular-nums mt-1" style="color: #19365B;">Rp{{ number_format($openValue ?? 0, 0, ',', '.') }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Peluang Menang</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">{{ $wonCount ?? 0 }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Peluang Kalah</div><div class="fw-bold fs-3 tabular-nums text-danger mt-1">{{ $lostCount ?? 0 }}</div></div></div></div>
</div>

@if (($viewMode ?? 'table') === 'kanban')
    <div class="sn-kanban-board">
        @foreach ($oppStages as $stage)
            @php
                $colItems = isset($opportunitiesByStage[$stage])
                    ? $opportunitiesByStage[$stage]
                    : collect($opportunities)->where('stage', $stage);
                $colTotalVal = $colItems->sum('estimated_value');
            @endphp
            <div class="sn-kanban-col" style="border-top: 3px solid {{ $stageBorder[$stage] ?? '#19365B' }};">
                <div class="sn-kanban-col-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark small">{{ $stage }}</span>
                        <span class="font-mono-code small text-secondary">{{ $colItems->count() }}</span>
                    </div>
                    <div class="font-mono-code text-muted" style="font-size: 11px;">Rp{{ number_format($colTotalVal, 0, ',', '.') }}</div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                    @forelse ($colItems as $opp)
                        <div class="sn-kanban-card">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <a href="{{ route('crm.opportunities.show', $opp) }}" class="fw-semibold text-decoration-none small" style="color: #19365B;">{{ $opp->title }}</a>
                                <span class="sn-badge {{ $opp->status === 'Menang' ? 'sn-badge-success' : ($opp->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-info') }}">{{ $opp->status }}</span>
                            </div>
                            <div class="text-secondary small mt-1">{{ $opp->customer->name ?? '—' }}</div>
                            <div class="text-dark small">{{ $opp->service }}</div>
                            <div class="d-flex justify-content-between font-mono-code small mt-2">
                                <span class="fw-semibold">Rp{{ number_format($opp->estimated_value, 0, ',', '.') }}</span>
                                <span class="text-secondary">{{ $opp->probability }}%</span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 11px;">
                                Target tutup: {{ $opp->expected_close_date ? \Carbon\Carbon::parse($opp->expected_close_date)->translatedFormat('d M Y') : '—' }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary small py-4">Kosong</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table sn-table">
                <thead>
                    <tr>
                        <th>Kode Peluang</th>
                        <th>Nama Peluang</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th class="text-end">Estimasi Nilai</th>
                        <th class="text-end">Probabilitas</th>
                        <th>Target Penutupan</th>
                        <th>Tahap</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($opportunities as $opp)
                        <tr>
                            <td class="font-mono-code small text-secondary">{{ $opp->code }}</td>
                            <td><a href="{{ route('crm.opportunities.show', $opp) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">{{ $opp->title }}</a></td>
                            <td>{{ $opp->customer->name ?? '—' }}</td>
                            <td>{{ $opp->service }}</td>
                            <td class="text-end font-mono-code">Rp{{ number_format($opp->estimated_value, 0, ',', '.') }}</td>
                            <td class="text-end font-mono-code">{{ $opp->probability }}%</td>
                            <td class="small text-secondary">{{ $opp->expected_close_date ? \Carbon\Carbon::parse($opp->expected_close_date)->translatedFormat('d M Y') : '—' }}</td>
                            <td><span class="sn-badge sn-badge-primary">{{ $opp->stage }}</span></td>
                            <td><span class="sn-badge {{ $opp->status === 'Menang' ? 'sn-badge-success' : ($opp->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-info') }}">{{ $opp->status }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('crm.opportunities.show', $opp) }}" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Lihat detail peluang {{ $opp->title }}">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1 js-edit-opp-btn"
                                    title="Ubah peluang {{ $opp->title }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditOpportunity"
                                    data-action-url="{{ route('crm.opportunities.update', $opp) }}"
                                    data-title="{{ $opp->title }}"
                                    data-customer-id="{{ $opp->customer_id }}"
                                    data-service="{{ $opp->service }}"
                                    data-value="{{ $opp->estimated_value }}"
                                    data-probability="{{ $opp->probability }}"
                                    data-close-date="{{ $opp->expected_close_date ? \Carbon\Carbon::parse($opp->expected_close_date)->format('Y-m-d') : '' }}"
                                    data-stage="{{ $opp->stage }}"
                                    data-assigned="{{ $opp->assigned_to }}"
                                    data-notes="{{ $opp->notes }}"
                                >
                                    <i class="ti ti-pencil"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center text-secondary py-5">Belum ada peluang bisnis tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($opportunities, 'hasPages') && $opportunities->hasPages())
            <div class="card-footer d-flex align-items-center justify-content-between">
                {{ $opportunities->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endif

{{-- Popup Tambah Peluang Baru (struktur sama persis dengan openOpportunityModal, data dinamis dari DB) --}}
<div class="modal fade" id="modalAddOpportunity" tabindex="-1" aria-labelledby="modalAddOpportunityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.opportunities.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddOpportunityTitle">Tambah Peluang Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Peluang <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Akta Jual Beli Ruko Sudirman">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            @forelse ($customerOptions as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->code }})</option>
                            @empty
                                <option value="" disabled selected>Belum ada data pelanggan di database</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan <span class="text-danger">*</span></label>
                        <select name="service" class="form-select" required>
                            @foreach ($serviceOptions as $svc)
                                @php $svcName = is_object($svc) ? $svc->name : $svc; @endphp
                                <option value="{{ $svcName }}">{{ $svcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_value" class="form-control" value="25000000" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Probabilitas (%)</label>
                        <input type="number" name="probability" class="form-control" value="60" min="0" max="100" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Target Penutupan</label>
                        <input type="date" name="expected_close_date" class="form-control" value="{{ now()->addDays(14)->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tahap Pipeline</label>
                        <select name="stage" class="form-select" required>
                            @foreach ($oppStages as $stg)
                                <option value="{{ $stg }}">{{ $stg }}</option>
                            @endforeach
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
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Peluang</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Ubah Peluang Bisnis --}}
<div class="modal fade" id="modalEditOpportunity" tabindex="-1" aria-labelledby="modalEditOpportunityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="#" id="formEditOpportunity" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditOpportunityTitle">Ubah Peluang Bisnis</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Peluang <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="editOppTitle" class="form-control" required placeholder="Contoh: Akta Jual Beli Ruko Sudirman">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" id="editOppCustomerId" class="form-select" required>
                            @foreach ($customerOptions as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan <span class="text-danger">*</span></label>
                        <select name="service" id="editOppService" class="form-select" required>
                            @foreach ($serviceOptions as $svc)
                                @php $svcName = is_object($svc) ? $svc->name : $svc; @endphp
                                <option value="{{ $svcName }}">{{ $svcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_value" id="editOppValue" class="form-control" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Probabilitas (%)</label>
                        <input type="number" name="probability" id="editOppProbability" class="form-control" min="0" max="100" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Target Penutupan</label>
                        <input type="date" name="expected_close_date" id="editOppCloseDate" class="form-control" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tahap Pipeline</label>
                        <select name="stage" id="editOppStage" class="form-select" required>
                            @foreach ($oppStages as $stg)
                                <option value="{{ $stg }}">{{ $stg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" id="editOppAssigned" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}">{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" id="editOppNotes" rows="2" class="form-control"></textarea>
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

@push('scripts')
<script>
    document.querySelectorAll('.js-edit-opp-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditOpportunity').action = btn.dataset.actionUrl || '#';
            document.getElementById('editOppTitle').value = btn.dataset.title || '';
            document.getElementById('editOppCustomerId').value = btn.dataset.customerId || '';
            document.getElementById('editOppService').value = btn.dataset.service || '';
            document.getElementById('editOppValue').value = btn.dataset.value || '0';
            document.getElementById('editOppProbability').value = btn.dataset.probability || '0';
            document.getElementById('editOppCloseDate').value = btn.dataset.closeDate || '';
            document.getElementById('editOppStage').value = btn.dataset.stage || 'Kualifikasi';
            document.getElementById('editOppAssigned').value = btn.dataset.assigned || '';
            document.getElementById('editOppNotes').value = btn.dataset.notes || '';
        });
    });
</script>
@endpush
@endsection
