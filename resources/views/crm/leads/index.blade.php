@extends('layouts.app')

@section('title', 'Prospek — Supernotaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Prospek</li>
</ol>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Prospek</h1>
        <p class="sn-page-subtitle">Kelola calon pelanggan potensial dan pantau progres konversi layanan kenotariatan.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan prospek">
            <a href="{{ route('crm.leads.index', array_merge(request()->query(), ['view' => 'table'])) }}" class="btn-seg text-decoration-none {{ ($viewMode ?? 'table') === 'table' ? 'active' : '' }}">
                <i class="ti ti-table me-1"></i> Tampilan Tabel
            </a>
            <a href="{{ route('crm.leads.index', array_merge(request()->query(), ['view' => 'kanban'])) }}" class="btn-seg text-decoration-none {{ ($viewMode ?? 'table') === 'kanban' ? 'active' : '' }}">
                <i class="ti ti-layout-kanban me-1"></i> Pipeline / Kanban
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddLead">
            <i class="ti ti-plus me-1"></i> Tambah Prospek
        </button>
    </div>
</div>

@if (($viewMode ?? 'table') === 'kanban')
    <div class="sn-kanban-board">
        @foreach ($stages as $stage)
            <div class="sn-kanban-col">
                <div class="sn-kanban-col-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark small">{{ $stage }}</span>
                        <span class="font-mono-code small text-secondary">{{ $leadsByStage[$stage]->count() ?? 0 }}</span>
                    </div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                    @foreach ($leadsByStage[$stage] ?? [] as $lead)
                        <div class="sn-kanban-card">
                            <a href="{{ route('crm.leads.show', $lead) }}" class="fw-semibold text-decoration-none d-block" style="color: #19365B;">{{ $lead->name }}</a>
                            <div class="text-secondary small">{{ $lead->company }}</div>
                            <div class="small fw-medium mt-2">{{ $lead->interested_service }}</div>
                            <div class="font-mono-code small fw-semibold mt-1">Rp{{ number_format($lead->estimated_value, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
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
                        <th>Kode</th>
                        <th>Nama Prospek</th>
                        <th>Perusahaan / Entitas</th>
                        <th>Layanan Diminati</th>
                        <th>Sumber</th>
                        <th class="text-end">Estimasi Nilai</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        <tr>
                            <td class="font-mono-code small text-secondary">{{ $lead->code }}</td>
                            <td><a href="{{ route('crm.leads.show', $lead) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">{{ $lead->name }}</a></td>
                            <td>{{ $lead->company }}</td>
                            <td>{{ $lead->interested_service }}</td>
                            <td>{{ $lead->source }}</td>
                            <td class="text-end font-mono-code">Rp{{ number_format($lead->estimated_value, 0, ',', '.') }}</td>
                            <td><span class="sn-badge sn-badge-primary">{{ $lead->status }}</span></td>
                            <td class="text-end"><a href="{{ route('crm.leads.show', $lead) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada prospek terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
