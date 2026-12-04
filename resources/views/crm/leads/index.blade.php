@extends('layouts.app')

@section('title', 'Prospek — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Prospek</li>
</ol>
@endsection

@php
    $leadStages = $stages ?? ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];
    $stageTopColors = [
        'Baru' => '#3978B8',
        'Dihubungi' => '#52677F',
        'Terkualifikasi' => '#19365B',
        'Proposal' => '#C18A32',
        'Negosiasi' => '#C18A32',
        'Terkonversi' => '#25845B',
        'Hilang' => '#C65353',
    ];
    $statusBadgeMap = [
        'Baru' => 'sn-badge-info',
        'Dihubungi' => 'sn-badge-primary',
        'Terkualifikasi' => 'sn-badge-primary',
        'Proposal' => 'sn-badge-warning',
        'Negosiasi' => 'sn-badge-warning',
        'Terkonversi' => 'sn-badge-success',
        'Hilang' => 'sn-badge-danger',
    ];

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
    if (is_countable($serviceOptions) && count($serviceOptions) === 0) {
        $serviceOptions = ['Pembuatan Akta', 'Pendirian PT', 'Perubahan Anggaran Dasar', 'Jual Beli Properti', 'Balik Nama Sertifikat', 'Legalisasi', 'Waarmerking', 'Perjanjian'];
    }

    $sourceOptions = $sources ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::whereIn('group_key', ['leadSources', 'lead_sources'])->where('is_active', true)->orderBy('id')->get()
        : ['Website', 'WhatsApp', 'Referral Klien', 'Telepon Kantor', 'Kunjungan Kantor']);
    if (is_countable($sourceOptions) && count($sourceOptions) === 0) {
        $sourceOptions = ['Website', 'WhatsApp', 'Referral Klien', 'Telepon Kantor', 'Kunjungan Kantor'];
    }

    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }

    $activeViewMode = request('view', $viewMode ?? 'table') === 'kanban' ? 'kanban' : 'table';
    $searchQuery = trim((string) request('q', $search ?? ''));
    $statusFilter = trim((string) request('status', $status ?? ''));
    $sourceFilter = trim((string) request('source', $source ?? ''));
    $hasActiveFilter = $searchQuery !== '' || $statusFilter !== '' || $sourceFilter !== '';

    $compactIdr = static function ($amount): string {
        $num = (float) ($amount ?? 0);
        if (abs($num) >= 1000000000) {
            $val = rtrim(rtrim(number_format($num / 1000000000, 1, '.', ''), '0'), '.');
            return 'Rp' . str_replace('.', ',', $val) . ' M';
        }
        if (abs($num) >= 1000000) {
            return 'Rp' . (int) round($num / 1000000) . ' Jt';
        }
        return 'Rp' . number_format($num, 0, ',', '.');
    };

    if (class_exists(\App\Models\Lead::class)) {
        $summaryTotal = \App\Models\Lead::count();
        $summaryBaru = \App\Models\Lead::where('status', 'Baru')->count();
        $summaryQualified = \App\Models\Lead::where('status', 'Terkualifikasi')->count();
        $summaryConverted = \App\Models\Lead::where('status', 'Terkonversi')->count();
        $summaryLost = \App\Models\Lead::where('status', 'Hilang')->count();

        $filteredQuery = \App\Models\Lead::query();
        if ($searchQuery !== '') {
            $like = '%' . \Illuminate\Support\Str::lower($searchQuery) . '%';
            $filteredQuery->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(company, '')) LIKE ?", [$like])
                    ->orWhereRaw('LOWER(code) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(interested_service, '')) LIKE ?", [$like]);
            });
        }
        if ($statusFilter !== '') {
            $filteredQuery->where('status', $statusFilter);
        }
        if ($sourceFilter !== '') {
            $filteredQuery->where('source', $sourceFilter);
        }

        $allFilteredLeads = (clone $filteredQuery)->orderByDesc('id')->get();
        $displayLeads = $hasActiveFilter || !isset($leads)
            ? (clone $filteredQuery)->orderByDesc('id')->paginate(7)->withQueryString()
            : $leads;
        $displayLeadsByStage = $allFilteredLeads->groupBy('status');
    } else {
        $baseCollection = collect($leads ?? []);
        $summaryTotal = method_exists($baseCollection, 'total') ? $baseCollection->total() : $baseCollection->count();
        $summaryBaru = $baseCollection->where('status', 'Baru')->count();
        $summaryQualified = $baseCollection->where('status', 'Terkualifikasi')->count();
        $summaryConverted = $baseCollection->where('status', 'Terkonversi')->count();
        $summaryLost = $baseCollection->where('status', 'Hilang')->count();
        $displayLeads = $leads ?? collect();
        $displayLeadsByStage = collect($leadsByStage ?? $baseCollection->groupBy('status'));
        $allFilteredLeads = $baseCollection;
    }

    $exportRows = $allFilteredLeads->map(static function ($l): array {
        return [
            $l->code,
            $l->name,
            $l->company ?: 'Pribadi',
            $l->phone,
            $l->email ?: '',
            $l->interested_service,
            $l->source,
            (float) ($l->estimated_value ?? 0),
            $l->status,
            $l->last_contact_at ? \Carbon\Carbon::parse($l->last_contact_at)->format('Y-m-d') : '',
        ];
    })->values();
@endphp

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Prospek</h1>
        <p class="sn-page-subtitle">Kelola calon pelanggan potensial dan pantau progres konversi layanan kenotariatan.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan prospek">
            <a href="{{ route('crm.leads.index', array_merge(request()->query(), ['view' => 'table'])) }}" class="btn-seg text-decoration-none {{ $activeViewMode === 'table' ? 'active' : '' }}">
                <i class="ti ti-table me-1"></i> Tampilan Tabel
            </a>
            <a href="{{ route('crm.leads.index', array_merge(request()->query(), ['view' => 'kanban'])) }}" class="btn-seg text-decoration-none {{ $activeViewMode === 'kanban' ? 'active' : '' }}">
                <i class="ti ti-layout-kanban me-1"></i> Pipeline / Kanban
            </a>
        </div>
        @if (Route::has('crm.leads.export'))
            <a href="{{ route('crm.leads.export', request()->query()) }}" class="btn btn-outline-secondary">
                <i class="ti ti-download me-1"></i> Ekspor
            </a>
        @else
            <button type="button" id="btnExportLeadsCsv" class="btn btn-outline-secondary">
                <i class="ti ti-download me-1"></i> Ekspor
            </button>
        @endif
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddLead">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <div class="fw-semibold mb-1">Periksa kembali input prospek:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

{{-- 5 Kartu Ringkasan KPI Prospek --}}
<div class="row row-cols-2 row-cols-md-5 g-3 mb-3">
    <div class="col">
        <div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Total Prospek</div><div class="fw-bold fs-3 tabular-nums text-dark mt-1">{{ $summaryTotal }}</div></div></div>
    </div>
    <div class="col">
        <div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Prospek Baru</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1">{{ $summaryBaru }}</div></div></div>
    </div>
    <div class="col">
        <div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Prospek Terkualifikasi</div><div class="fw-bold fs-3 tabular-nums text-dark mt-1">{{ $summaryQualified }}</div></div></div>
    </div>
    <div class="col">
        <div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Prospek Terkonversi</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">{{ $summaryConverted }}</div></div></div>
    </div>
    <div class="col">
        <div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Prospek Hilang</div><div class="fw-bold fs-3 tabular-nums text-danger mt-1">{{ $summaryLost }}</div></div></div>
    </div>
</div>

{{-- Filter Bar Pencarian, Status & Sumber --}}
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('crm.leads.index') }}" id="snLeadFilterForm" class="row g-2">
            <input type="hidden" name="view" value="{{ $activeViewMode }}">
            <div class="col-12 col-lg-6">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        placeholder="Cari nama prospek, perusahaan, kode, atau layanan..."
                        aria-label="Cari prospek"
                        value="{{ $searchQuery }}"
                    >
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <select name="status" class="form-select" aria-label="Filter status prospek" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach ($leadStages as $s)
                        <option value="{{ $s }}" @selected($statusFilter === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-3">
                <select name="source" class="form-select" aria-label="Filter sumber prospek" onchange="this.form.submit()">
                    <option value="">Semua Sumber</option>
                    @foreach ($sourceOptions as $src)
                        @php $srcName = is_object($src) ? $src->name : $src; @endphp
                        <option value="{{ $srcName }}" @selected($sourceFilter === $srcName)>{{ $srcName }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

@if ($activeViewMode === 'kanban')
    {{-- Tampilan Pipeline / Kanban --}}
    <div class="sn-kanban-board">
        @foreach ($leadStages as $stage)
            @php
                $colItems = collect($displayLeadsByStage[$stage] ?? []);
                $colTotalVal = $colItems->sum(fn ($item) => (float) ($item->estimated_value ?? 0));
                $topBorder = $stageTopColors[$stage] ?? '#19365B';
            @endphp
            <div class="sn-kanban-col" style="border-top: 3px solid {{ $topBorder }};">
                <div class="sn-kanban-col-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark small">{{ $stage }}</span>
                        <span class="font-mono-code small text-secondary">{{ $colItems->count() }}</span>
                    </div>
                    <div class="font-mono-code text-muted" style="font-size: 11px;">{{ $compactIdr($colTotalVal) }}</div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                    @forelse ($colItems as $lead)
                        <div class="sn-kanban-card">
                            <a href="{{ route('crm.leads.show', $lead) }}" class="fw-semibold text-decoration-none d-block" style="color: #19365B;">{{ $lead->name }}</a>
                            <div class="text-secondary small text-truncate">{{ $lead->company ?: 'Pribadi' }}</div>
                            <div class="mt-2 small fw-medium text-dark">{{ $lead->interested_service }}</div>
                            <div class="font-mono-code small fw-semibold mt-1">Rp{{ number_format((float) $lead->estimated_value, 0, ',', '.') }}</div>
                            <div class="border-top mt-2 pt-2 text-muted" style="font-size: 11px;">
                                <div>Kontak terakhir: {{ $lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d F Y') : '—' }}</div>
                                <div>Tindak lanjut: {{ $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->translatedFormat('d F Y') : '—' }}</div>
                            </div>
                            <form method="POST" action="{{ route('crm.leads.update', $lead) }}" class="mt-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $lead->name }}">
                                <input type="hidden" name="company" value="{{ $lead->company }}">
                                <input type="hidden" name="phone" value="{{ $lead->phone }}">
                                <input type="hidden" name="email" value="{{ $lead->email }}">
                                <input type="hidden" name="interested_service" value="{{ $lead->interested_service }}">
                                <input type="hidden" name="source" value="{{ $lead->source }}">
                                <input type="hidden" name="estimated_value" value="{{ $lead->estimated_value }}">
                                <input type="hidden" name="assigned_to" value="{{ $lead->assigned_to }}">
                                <input type="hidden" name="next_follow_up_at" value="{{ $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->format('Y-m-d') : '' }}">
                                <input type="hidden" name="notes" value="{{ $lead->notes }}">
                                <select name="status" class="form-select form-select-sm" aria-label="Ubah tahap {{ $lead->name }}" onchange="this.form.submit()">
                                    @foreach ($leadStages as $st)
                                        <option value="{{ $st }}" @selected($lead->status === $st)>Tahap: {{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    @empty
                        <div class="text-center text-secondary small py-4">Tidak ada prospek</div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@else
    {{-- Tampilan Tabel --}}
    <div class="card">
        @if ($displayLeads->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded bg-light border mb-3" style="width: 44px; height: 44px;">
                    <i class="ti ti-user-plus fs-2 text-secondary"></i>
                </div>
                <div class="fw-semibold text-dark">Tidak ada prospek sesuai filter</div>
                <div class="text-secondary small mt-1 mx-auto" style="max-width: 380px;">Ubah kriteria pencarian atau tambahkan prospek baru.</div>
            </div>
        @else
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
                        @foreach ($displayLeads as $lead)
                            @php
                                $badgeCls = $statusBadgeMap[$lead->status] ?? 'sn-badge-neutral';
                            @endphp
                            <tr>
                                <td class="font-mono-code small text-secondary">{{ $lead->code }}</td>
                                <td><a href="{{ route('crm.leads.show', $lead) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">{{ $lead->name }}</a></td>
                                <td>{{ $lead->company ?: 'Pribadi' }}</td>
                                <td>{{ $lead->interested_service }}</td>
                                <td>{{ $lead->source }}</td>
                                <td class="text-end font-mono-code">Rp{{ number_format((float) $lead->estimated_value, 0, ',', '.') }}</td>
                                <td class="small text-secondary">{{ $lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d F Y') : '—' }}</td>
                                <td><span class="sn-badge {{ $badgeCls }}">{{ $lead->status }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('crm.leads.show', $lead) }}" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Lihat detail prospek {{ $lead->name }}" aria-label="Lihat detail prospek {{ $lead->name }}">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1 js-edit-lead-btn"
                                        title="Ubah prospek {{ $lead->name }}"
                                        aria-label="Ubah prospek {{ $lead->name }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditLead"
                                        data-action-url="{{ route('crm.leads.update', $lead) }}"
                                        data-name="{{ $lead->name }}"
                                        data-company="{{ $lead->company }}"
                                        data-phone="{{ $lead->phone }}"
                                        data-email="{{ $lead->email }}"
                                        data-service="{{ $lead->interested_service }}"
                                        data-source="{{ $lead->source }}"
                                        data-value="{{ $lead->estimated_value }}"
                                        data-status="{{ $lead->status }}"
                                        data-assigned="{{ $lead->assigned_to }}"
                                        data-followup="{{ $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->format('Y-m-d') : '' }}"
                                        data-notes="{{ $lead->notes }}"
                                    >
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (method_exists($displayLeads, 'total'))
                @php
                    $totalCount = $displayLeads->total();
                    $startIdx = $totalCount === 0 ? 0 : ($displayLeads->firstItem() ?? 1);
                    $endIdx = $totalCount === 0 ? 0 : ($displayLeads->lastItem() ?? $displayLeads->count());
                @endphp
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 px-3 py-2 border-top bg-light-subtle">
                    <div class="text-secondary small tabular-nums">
                        Menampilkan <strong>{{ $startIdx }}–{{ $endIdx }}</strong> dari <strong>{{ $totalCount }}</strong> data
                    </div>
                    @if ($displayLeads->hasPages())
                        <div>
                            {{ view()->exists('pagination::bootstrap-5') ? $displayLeads->onEachSide(1)->links('pagination::bootstrap-5') : $displayLeads->onEachSide(1)->links() }}
                        </div>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endif

{{-- Popup Tambah Prospek Baru --}}
<div class="modal fade" id="modalAddLead" tabindex="-1" aria-labelledby="modalAddLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.leads.store') }}" class="modal-content">
            @csrf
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
                            @foreach ($serviceOptions as $svc)
                                @php $svcName = is_object($svc) ? $svc->name : $svc; @endphp
                                <option value="{{ $svcName }}">{{ $svcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Sumber Prospek</label>
                        <select name="source" class="form-select" required>
                            @foreach ($sourceOptions as $src)
                                @php $srcName = is_object($src) ? $src->name : $src; @endphp
                                <option value="{{ $srcName }}">{{ $srcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
                        <input type="number" name="estimated_value" class="form-control" value="15000000" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach ($leadStages as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected((auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.') === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tindak Lanjut Berikutnya</label>
                        <input type="date" name="next_follow_up_at" class="form-control" value="{{ now()->format('Y-m-d') }}">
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

{{-- Popup Ubah Prospek --}}
<div class="modal fade" id="modalEditLead" tabindex="-1" aria-labelledby="modalEditLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="#" id="formEditLead" class="modal-content">
            @csrf
            @method('PUT')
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
                            @foreach ($serviceOptions as $svc)
                                @php $svcName = is_object($svc) ? $svc->name : $svc; @endphp
                                <option value="{{ $svcName }}">{{ $svcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Sumber Prospek</label>
                        <select name="source" id="editLeadSource" class="form-select" required>
                            @foreach ($sourceOptions as $src)
                                @php $srcName = is_object($src) ? $src->name : $src; @endphp
                                <option value="{{ $srcName }}">{{ $srcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
                        <input type="number" name="estimated_value" id="editLeadValue" class="form-control" min="0" step="500000" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" id="editLeadStatus" class="form-select" required>
                            @foreach ($leadStages as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" id="editLeadAssigned" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}">{{ $staffName }}</option>
                            @endforeach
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

@push('scripts')
<script>
    (function () {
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

        const exportBtn = document.getElementById('btnExportLeadsCsv');
        if (exportBtn) {
            const exportRows = @json($exportRows);
            exportBtn.addEventListener('click', function () {
                const headers = ['Kode', 'Nama Prospek', 'Perusahaan / Entitas', 'Telepon', 'Email', 'Layanan Diminati', 'Sumber', 'Estimasi Nilai', 'Status', 'Kontak Terakhir'];
                const escapeCell = function (val) {
                    return '"' + String(val ?? '').replace(/"/g, '""') + '"';
                };
                const csv = '\uFEFF' + [headers].concat(exportRows).map(function (row) {
                    return row.map(escapeCell).join(',');
                }).join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'prospek-notaris-crm.csv';
                document.body.appendChild(a);
                a.click();
                a.remove();
                URL.revokeObjectURL(url);
            });
        }
    })();
</script>
@endpush
@endsection
