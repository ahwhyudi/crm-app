@extends('layouts.app')

@section('title', 'Aktivitas — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Aktivitas</li>
</ol>
@endsection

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
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-6">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari klien atau deskripsi aktivitas...">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    @foreach (['Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya'] as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Terapkan</button>
                <a href="{{ route('crm.activities.index') }}" class="btn btn-link btn-sm text-decoration-none">Reset</a>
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
                    <th>Pelanggan / Prospek</th>
                    <th>Jenis Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                    <tr>
                        <td class="font-mono-code small text-secondary text-nowrap">
                            {{ $activity->activity_date->translatedFormat('d F Y, H:i') }} WIB
                        </td>
                        <td class="fw-medium">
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
                        <td><div class="text-secondary small" style="max-width: 340px;">{{ $activity->description }}</div></td>
                        <td class="small">{{ $activity->created_by }}</td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('crm.activities.destroy', $activity) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan aktivitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">Belum ada catatan aktivitas yang sesuai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($activities->hasPages())
        <div class="card-footer d-flex align-items-center justify-content-between">
            {{ $activities->withQueryString()->links() }}
        </div>
    @endif
</div>

<div class="modal fade" id="modalAddActivity" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.activities.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0">Catat Aktivitas Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3">
                <div>
                    <label class="form-label small fw-semibold">Nama Pelanggan / Prospek <span class="text-danger">*</span></label>
                    <input type="text" name="related_name" class="form-control" required placeholder="Contoh: PT Nusantara Properti">
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Jenis Aktivitas <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            @foreach (['Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya'] as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Waktu Aktivitas <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="activity_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Ringkasan Komunikasi <span class="text-danger">*</span></label>
                    <textarea name="description" rows="3" class="form-control" required placeholder="Tuliskan catatan diskusi atau hasil komunikasi..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>
@endsection
