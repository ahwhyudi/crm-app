@extends('layouts.app')

@section('title', 'Laporan CRM — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Laporan CRM</li>
</ol>
@endsection

@php
    $hasDateFilter = request()->filled('date_from') || request()->filled('date_to');
    $dateFromInput = request('date_from', $dateFrom ?? now()->startOfYear()->format('Y-m-d'));
    $dateToInput = request('date_to', $dateTo ?? now()->endOfYear()->format('Y-m-d'));
    $startBoundary = request()->filled('date_from') ? \Carbon\Carbon::parse(request('date_from'))->startOfDay() : null;
    $endBoundary = request()->filled('date_to') ? \Carbon\Carbon::parse(request('date_to'))->endOfDay() : null;

    $applyDateRange = function ($query, string $column = 'created_at') use ($startBoundary, $endBoundary) {
        if ($startBoundary) {
            $query->where($column, '>=', $startBoundary);
        }
        if ($endBoundary) {
            $query->where($column, '<=', $endBoundary);
        }
        return $query;
    };

    // 1. Pelanggan
    $customersCollection = class_exists(\App\Models\Customer::class)
        ? $applyDateRange(\App\Models\Customer::query(), 'created_at')->get(['id', 'status'])
        : collect();
    $repTotalCustomers = (!$hasDateFilter && isset($totalCustomers)) ? (int) $totalCustomers : $customersCollection->count();
    $repActiveCustomers = $customersCollection->isNotEmpty()
        ? $customersCollection->where('status', 'Aktif')->count()
        : (int) ($activeCustomers ?? $repTotalCustomers);
    $repInactiveCustomers = max(0, $repTotalCustomers - $repActiveCustomers);

    // 2 & 4. Peluang
    $opportunitiesCollection = class_exists(\App\Models\Opportunity::class)
        ? $applyDateRange(\App\Models\Opportunity::with('customer:id,name'), 'created_at')->get()
        : collect();
    $wonOpps = $opportunitiesCollection->where('status', 'Menang');
    $lostOpps = $opportunitiesCollection->where('status', 'Kalah');
    $repWonCount = $wonOpps->count();
    $repLostCount = $lostOpps->count();
    $repWonValue = (!$hasDateFilter && $opportunitiesCollection->isEmpty() && isset($wonValue)) ? (float) $wonValue : (float) $wonOpps->sum('estimated_value');
    $repLostValue = (!$hasDateFilter && $opportunitiesCollection->isEmpty() && isset($lostValue)) ? (float) $lostValue : (float) $lostOpps->sum('estimated_value');

    $openOpps = $opportunitiesCollection->where('status', 'Terbuka');
    $oppStages = ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
    $repOppPipeline = collect($oppStages)->map(function ($stage) use ($openOpps) {
        $items = $openOpps->where('stage', $stage);
        return [
            'stage' => $stage,
            'count' => $items->count(),
            'value' => (float) $items->sum('estimated_value'),
        ];
    });

    // 3. Konversi Prospek
    $leadsCollection = class_exists(\App\Models\Lead::class)
        ? $applyDateRange(\App\Models\Lead::query(), 'created_at')->get(['id', 'status', 'interested_service', 'estimated_value'])
        : collect();
    $leadStages = ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];
    $repLeadFunnel = collect($leadStages)->map(function ($stage) use ($leadsCollection) {
        $items = $leadsCollection->where('status', $stage);
        return [
            'stage' => $stage,
            'count' => $items->count(),
            'value' => (float) $items->sum('estimated_value'),
        ];
    });

    // 5. Distribusi Layanan Notaris & PPAT
    $serviceCounts = [];
    foreach ($leadsCollection as $ld) {
        if (!empty($ld->interested_service)) {
            $serviceCounts[$ld->interested_service] = ($serviceCounts[$ld->interested_service] ?? 0) + 1;
        }
    }
    foreach ($opportunitiesCollection as $op) {
        if (!empty($op->service)) {
            $serviceCounts[$op->service] = ($serviceCounts[$op->service] ?? 0) + 1;
        }
    }
    arsort($serviceCounts);
    $totalServiceRequests = max(1, array_sum($serviceCounts));
    $repServiceDistribution = collect(array_slice($serviceCounts, 0, 6, true))->map(function ($cnt, $service) use ($totalServiceRequests) {
        return [
            'service' => $service,
            'count' => $cnt,
            'percentage' => (int) round(($cnt / $totalServiceRequests) * 100),
        ];
    })->values();

    // 6. Kinerja Tim Staf Notaris
    $activitiesCollection = class_exists(\App\Models\Activity::class)
        ? $applyDateRange(\App\Models\Activity::query(), 'activity_date')->get(['id', 'created_by'])
        : collect();
    $staffNames = class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']);
    if ($staffNames->isEmpty()) {
        $staffNames = collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']);
    }
    $extraOwners = $opportunitiesCollection->pluck('assigned_to')
        ->merge($activitiesCollection->pluck('created_by'))
        ->filter()
        ->unique();
    $allStaffNames = $staffNames->merge($extraOwners)->unique()->values();

    $repStaffPerf = $allStaffNames->map(function ($member) use ($opportunitiesCollection, $activitiesCollection) {
        $oppOwned = $opportunitiesCollection->where('assigned_to', $member);
        $actCount = $activitiesCollection->where('created_by', $member)->count();
        return [
            'member' => $member,
            'opps' => $oppOwned->count(),
            'value' => (float) $oppOwned->sum('estimated_value'),
            'actCount' => $actCount,
        ];
    });

    // 7. Ringkasan Penyelesaian Pengaduan
    $complaintsCollection = class_exists(\App\Models\Complaint::class)
        ? $applyDateRange(\App\Models\Complaint::query(), 'created_at')->get(['id', 'status'])
        : collect();
    $repTotalComplaints = $complaintsCollection->count();
    $repOpenComplaints = $complaintsCollection->whereIn('status', ['Terbuka', 'Dalam Proses'])->count();
    $repResolvedComplaints = $complaintsCollection->isNotEmpty()
        ? $complaintsCollection->whereIn('status', ['Selesai', 'Ditutup'])->count()
        : (int) ($complaintsResolved ?? 0);

    // 8. Kepatuhan Tindak Lanjut
    $followUpsCollection = class_exists(\App\Models\FollowUp::class)
        ? $applyDateRange(\App\Models\FollowUp::query(), 'scheduled_at')->get(['id', 'status', 'scheduled_at'])
        : collect();
    $repTotalFollowUps = $followUpsCollection->count();
    $repOverdueFollowUps = $followUpsCollection->filter(fn ($fu) => $fu->status !== 'Selesai' && $fu->scheduled_at && \Carbon\Carbon::parse($fu->scheduled_at)->isPast())->count();
    $repDoneFollowUps = $followUpsCollection->where('status', 'Selesai')->count();
    $repComplianceRate = $repTotalFollowUps > 0 ? (int) round(($repDoneFollowUps / $repTotalFollowUps) * 100) : 0;

    $exportRows = $opportunitiesCollection->map(fn ($o) => [
        $o->code,
        $o->title,
        $o->customer->name ?? '—',
        $o->service,
        (float) $o->estimated_value,
        $o->stage,
        $o->status,
        $o->assigned_to,
    ])->values();
@endphp

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Laporan CRM</h1>
        <p class="sn-page-subtitle">Ringkasan kinerja komersial, konversi prospek, produktivitas tim, dan kepatuhan tindak lanjut.</p>
    </div>
    <div class="d-flex flex-wrap gap-2 sn-no-print d-print-none">
        @if (Route::has('crm.reports.export'))
            <a href="{{ route('crm.reports.export', request()->query()) }}" class="btn btn-outline-secondary">
                <i class="ti ti-file-spreadsheet me-1"></i> Ekspor Excel (CSV)
            </a>
        @else
            <button type="button" id="btnExportReportCsv" class="btn btn-outline-secondary">
                <i class="ti ti-file-spreadsheet me-1"></i> Ekspor Excel (CSV)
            </button>
        @endif
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="ti ti-printer me-1"></i> Cetak / PDF
        </button>
    </div>
</div>

<form method="GET" action="{{ route('crm.reports.index') }}" class="card mb-3 sn-no-print d-print-none">
    <div class="card-body py-2.5 d-flex flex-wrap align-items-center gap-3">
        <span class="small fw-semibold text-secondary">Rentang Periode Laporan:</span>
        <input type="date" name="date_from" class="form-control form-control-sm w-auto" value="{{ $dateFromInput }}" aria-label="Tanggal mulai laporan">
        <span class="text-secondary small">s/d</span>
        <input type="date" name="date_to" class="form-control form-control-sm w-auto" value="{{ $dateToInput }}" aria-label="Tanggal akhir laporan">
        <button type="submit" class="btn btn-sm btn-outline-primary">Terapkan</button>
        @if ($hasDateFilter)
            <a href="{{ route('crm.reports.index') }}" class="btn btn-link btn-sm text-decoration-none">Reset Periode</a>
        @endif
    </div>
</form>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">1. Pertumbuhan &amp; Status Pelanggan</h2></div>
            <div class="card-body">
                <div class="row g-2 text-center">
                    <div class="col-4"><div class="p-2 border rounded bg-light-subtle"><div class="small text-secondary">Total Pelanggan</div><div class="fw-bold fs-3 tabular-nums mt-1">{{ $repTotalCustomers }}</div></div></div>
                    <div class="col-4"><div class="p-2 border rounded bg-light-subtle"><div class="small text-secondary">Aktif</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">{{ $repActiveCustomers }}</div></div></div>
                    <div class="col-4"><div class="p-2 border rounded bg-light-subtle"><div class="small text-secondary">Non-Aktif</div><div class="fw-bold fs-3 tabular-nums text-secondary mt-1">{{ $repInactiveCustomers }}</div></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">2. Perbandingan Peluang Menang vs Kalah</h2></div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6"><div class="p-3 border rounded bg-light-subtle"><div class="small text-success fw-semibold">Menang ({{ $repWonCount }})</div><div class="fw-bold fs-4 font-mono-code mt-1">Rp{{ number_format($repWonValue, 0, ',', '.') }}</div></div></div>
                    <div class="col-6"><div class="p-3 border rounded bg-light-subtle"><div class="small text-danger fw-semibold">Kalah ({{ $repLostCount }})</div><div class="fw-bold fs-4 font-mono-code mt-1">Rp{{ number_format($repLostValue, 0, ',', '.') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">3. Ringkasan Konversi Prospek</h2></div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead><tr><th>Tahap</th><th class="text-end">Jumlah</th><th class="text-end">Estimasi Nilai</th></tr></thead>
                    <tbody>
                        @foreach ($repLeadFunnel as $item)
                            <tr>
                                <td>{{ $item['stage'] }}</td>
                                <td class="text-end font-mono-code">{{ $item['count'] }}</td>
                                <td class="text-end font-mono-code">Rp{{ number_format($item['value'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">4. Pipeline Peluang per Tahap</h2></div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead><tr><th>Tahap</th><th class="text-end">Terbuka</th><th class="text-end">Nilai Pipeline</th></tr></thead>
                    <tbody>
                        @foreach ($repOppPipeline as $pipe)
                            <tr>
                                <td>{{ $pipe['stage'] }}</td>
                                <td class="text-end font-mono-code">{{ $pipe['count'] }}</td>
                                <td class="text-end font-mono-code">Rp{{ number_format($pipe['value'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">5. Distribusi Layanan Notaris &amp; PPAT</h2></div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead><tr><th>Layanan</th><th class="text-end">Permintaan</th><th class="text-end">Porsi</th></tr></thead>
                    <tbody>
                        @forelse ($repServiceDistribution as $svc)
                            <tr>
                                <td>{{ $svc['service'] }}</td>
                                <td class="text-end font-mono-code">{{ $svc['count'] }}</td>
                                <td class="text-end font-mono-code">{{ $svc['percentage'] }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada data permintaan layanan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">6. Kinerja Tim Staf Notaris</h2></div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead><tr><th>Nama Staf</th><th class="text-end">Peluang</th><th class="text-end">Nilai Kelolaan</th><th class="text-end">Aktivitas</th></tr></thead>
                    <tbody>
                        @forelse ($repStaffPerf as $sp)
                            <tr>
                                <td class="fw-medium">{{ $sp['member'] }}</td>
                                <td class="text-end font-mono-code">{{ $sp['opps'] }}</td>
                                <td class="text-end font-mono-code">Rp{{ number_format($sp['value'], 0, ',', '.') }}</td>
                                <td class="text-end font-mono-code">{{ $sp['actCount'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data aktivitas tim.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">7. Ringkasan Penyelesaian Pengaduan</h2></div>
            <div class="card-body d-flex flex-column gap-2 small">
                <div class="d-flex justify-content-between py-1 border-bottom"><span>Total Pengaduan Tercatat</span><strong class="font-mono-code">{{ $repTotalComplaints }}</strong></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span>Sedang Ditangani (Terbuka / Proses)</span><strong class="font-mono-code text-warning">{{ $repOpenComplaints }}</strong></div>
                <div class="d-flex justify-content-between py-1"><span>Tuntas (Selesai / Ditutup)</span><strong class="font-mono-code text-success">{{ $repResolvedComplaints }}</strong></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">8. Kepatuhan Tindak Lanjut</h2></div>
            <div class="card-body d-flex flex-column gap-2 small">
                <div class="d-flex justify-content-between py-1 border-bottom"><span>Total Jadwal Tindak Lanjut</span><strong class="font-mono-code">{{ $repTotalFollowUps }}</strong></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span>Melewati Tenggat (Terlambat)</span><strong class="font-mono-code text-danger">{{ $repOverdueFollowUps }}</strong></div>
                <div class="d-flex justify-content-between py-1"><span>Tingkat Penyelesaian</span><strong class="font-mono-code text-primary">{{ $repComplianceRate }}%</strong></div>
            </div>
        </div>
    </div>
</div>

@if (!Route::has('crm.reports.export'))
@push('scripts')
<script>
    (function () {
        const btn = document.getElementById('btnExportReportCsv');
        if (!btn) return;
        const rows = @json($exportRows);
        btn.addEventListener('click', function () {
            const headers = ['Kode Peluang', 'Nama Peluang', 'Pelanggan', 'Layanan', 'Estimasi Nilai', 'Tahap', 'Status', 'PIC'];
            const escapeCell = (cell) => '"' + String(cell ?? '').replace(/"/g, '""') + '"';
            const csv = '\uFEFF' + [headers, ...rows].map((row) => row.map(escapeCell).join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'laporan-ringkas-crm.csv';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });
    })();
</script>
@endpush
@endif
@endsection
