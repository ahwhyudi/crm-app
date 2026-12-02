@extends('layouts.app')

@section('title', 'Dashboard CRM — Supernotaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Dashboard CRM</li>
</ol>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Dashboard CRM</h1>
        <p class="sn-page-subtitle">Ringkasan hubungan pelanggan, prospek, dan peluang bisnis kantor Notaris &amp; PPAT.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('crm.follow-ups.index', ['action' => 'create']) }}" class="btn btn-outline-secondary">
            <i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut
        </a>
        <a href="{{ route('crm.leads.index', ['action' => 'create']) }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </a>
    </div>
</div>

{{-- 5 Kartu KPI Utama --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
    @foreach ($kpis as $kpi)
        <div class="col">
            <a href="{{ $kpi['url'] }}" class="sn-kpi-card d-block text-decoration-none">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="sn-kpi-label">{{ $kpi['label'] }}</span>
                    <span class="sn-kpi-icon" style="background-color: {{ $kpi['bg'] }}; color: {{ $kpi['color'] }};">
                        <i class="ti {{ $kpi['icon'] }}"></i>
                    </span>
                </div>
                <div class="sn-kpi-value">{{ $kpi['value'] }}</div>
                <div class="sn-kpi-meta">{{ $kpi['meta'] }}</div>
            </a>
        </div>
    @endforeach
</div>

{{-- Grafik Pertumbuhan & Corong Konversi Prospek --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Pertumbuhan Pelanggan (12 Bulan Terakhir)</h2>
                    <div class="card-subtitle">Akumulasi pertumbuhan pelanggan aktif Jan – Des {{ date('Y') }}</div>
                </div>
                <a href="{{ route('crm.reports.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Lihat Laporan <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                @include('crm.dashboard.partials.growth-chart', ['points' => $monthlyGrowth])
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Corong Konversi Prospek</h2>
                    <div class="card-subtitle">Distribusi prospek pada 7 tahap penawaran</div>
                </div>
                <a href="{{ route('crm.leads.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Kelola Prospek <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                @foreach ($leadFunnel as $item)
                    <div>
                        <div class="d-flex align-items-center justify-content-between small mb-1">
                            <span class="fw-medium text-dark">{{ $item['stage'] }}</span>
                            <span class="font-mono-code text-secondary">
                                {{ $item['count'] }} prospek <span class="text-muted">(Rp{{ number_format($item['value'], 0, ',', '.') }})</span>
                            </span>
                        </div>
                        <div class="sn-bar-track">
                            <div class="sn-bar-fill" style="width: {{ $item['percent'] }}%; background-color: {{ $item['color'] }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Pipeline Peluang & Layanan Terpopuler --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Pipeline Peluang Bisnis</h2>
                    <div class="card-subtitle">Jumlah peluang terbuka dan estimasi nilai transaksi per tahap</div>
                </div>
                <a href="{{ route('crm.opportunities.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">
                    Buka Pipeline <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead>
                        <tr>
                            <th>Tahap Pipeline</th>
                            <th class="text-end">Jumlah Peluang</th>
                            <th class="text-end">Estimasi Nilai Bisnis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opportunityPipeline as $row)
                            <tr>
                                <td class="fw-medium">{{ $row['stage'] }}</td>
                                <td class="text-end font-mono-code">{{ $row['count'] }}</td>
                                <td class="text-end font-mono-code fw-medium text-primary">Rp{{ number_format($row['value'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Layanan Paling Banyak Diminta</h2>
                    <div class="card-subtitle">Distribusi permintaan layanan Notaris &amp; PPAT</div>
                </div>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                @foreach ($topServices as $svc)
                    <div>
                        <div class="d-flex align-items-center justify-content-between small mb-1">
                            <span class="fw-medium text-dark">{{ $svc['name'] }}</span>
                            <span class="font-mono-code text-secondary">{{ $svc['count'] }} permintaan ({{ $svc['percentage'] }}%)</span>
                        </div>
                        <div class="sn-bar-track">
                            <div class="sn-bar-fill" style="width: {{ $svc['percentage'] }}%; background-color: #19365B;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Tindak Lanjut Mendatang & Aktivitas Terbaru --}}
<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Tindak Lanjut Mendatang</h2>
                    <div class="card-subtitle">Jadwal komunikasi prioritas yang perlu segera diselesaikan</div>
                </div>
                <a href="{{ route('crm.follow-ups.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead>
                        <tr>
                            <th>Pelanggan / Prospek</th>
                            <th>Subjek</th>
                            <th>Waktu</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($upcomingFollowUps as $followUp)
                            <tr class="{{ $followUp->is_overdue ? 'sn-row-overdue' : '' }}">
                                <td class="fw-medium">{{ $followUp->related_name }}</td>
                                <td>{{ Str::limit($followUp->subject, 42) }}</td>
                                <td class="font-mono-code small text-secondary text-nowrap">{{ $followUp->scheduled_at->translatedFormat('d F Y, H:i') }} WIB</td>
                                <td><span class="sn-badge sn-badge-warning">{{ $followUp->priority }}</span></td>
                                <td><span class="sn-badge {{ $followUp->is_overdue ? 'sn-badge-danger' : 'sn-badge-warning' }}">{{ $followUp->is_overdue ? 'Terlambat' : $followUp->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada jadwal tindak lanjut mendatang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="card-title">Aktivitas Terbaru</h2>
                    <div class="card-subtitle">Riwayat interaksi komunikasi terkini</div>
                </div>
                <a href="{{ route('crm.activities.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium">Semua Aktivitas</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($recentActivities as $activity)
                    <div class="list-group-item px-3 py-2.5">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="fw-medium text-dark small">{{ $activity->related_name }}</span>
                            <span class="sn-badge sn-badge-primary">{{ $activity->type }}</span>
                        </div>
                        <div class="text-secondary small mt-1">{{ $activity->description }}</div>
                        <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">{{ $activity->activity_date->translatedFormat('d F Y, H:i') }} WIB</div>
                    </div>
                @empty
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas terbaru.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
