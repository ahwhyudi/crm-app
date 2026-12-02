@extends('layouts.app')

@section('title', $customer->name . ' — Profil Pelanggan Supernotaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Supernotaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="{{ route('crm.customers.index') }}" class="text-decoration-none text-secondary">Pelanggan</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">{{ $customer->name }}</li>
</ol>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('crm.customers.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Pelanggan
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="font-mono-code small text-secondary">{{ $customer->code }}</span>
                    <span class="sn-badge {{ $customer->status === 'Aktif' ? 'sn-badge-success' : 'sn-badge-neutral' }}">{{ $customer->status }}</span>
                    <span class="sn-badge sn-badge-primary">{{ $customer->category }}</span>
                </div>
                <h1 class="sn-page-title">{{ $customer->name }}</h1>
                <div class="text-secondary small mt-1">
                    Kontak Utama: <strong>{{ $customer->primary_contact }}</strong> · {{ $customer->phone }} · {{ $customer->email ?? '—' }}
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('crm.customers.edit', $customer) }}" class="btn btn-outline-secondary btn-sm"><i class="ti ti-pencil me-1"></i> Ubah Profil</a>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddActivity"><i class="ti ti-message-plus me-1"></i> Catat Aktivitas</button>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFollowUp"><i class="ti ti-calendar-plus me-1"></i> Jadwalkan Tindak Lanjut</button>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-5 g-2 mt-3 pt-3 border-top">
            <div class="col"><div class="text-secondary small">Total Peluang</div><div class="fw-bold fs-4 tabular-nums">{{ $customer->opportunities->count() }}</div></div>
            <div class="col"><div class="text-secondary small">Nilai Transaksi</div><div class="fw-bold fs-4 tabular-nums text-primary">Rp{{ number_format($customer->opportunities->sum('estimated_value'), 0, ',', '.') }}</div></div>
            <div class="col"><div class="text-secondary small">Aktivitas</div><div class="fw-bold fs-4 tabular-nums">{{ $customer->activities->count() }}</div></div>
            <div class="col"><div class="text-secondary small">Tindak Lanjut</div><div class="fw-bold fs-4 tabular-nums">{{ $customer->followUps->count() }}</div></div>
            <div class="col"><div class="text-secondary small">Pengaduan</div><div class="fw-bold fs-4 tabular-nums">{{ $customer->complaints->count() }}</div></div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs sn-nav-tabs mb-3 overflow-x-auto flex-nowrap" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-ringkasan" type="button">Ringkasan</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kontak" type="button">Kontak ({{ $customer->contacts->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-peluang" type="button">Prospek &amp; Peluang ({{ $customer->opportunities->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-aktivitas" type="button">Aktivitas ({{ $customer->activities->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-tindaklanjut" type="button">Tindak Lanjut ({{ $customer->followUps->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pengaduan" type="button">Pengaduan ({{ $customer->complaints->count() }})</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-dokumen" type="button">Dokumen ({{ $customer->documents->count() }})</button></li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-ringkasan">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Profil &amp; Identitas Pelanggan</h2></div>
            <div class="card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-md-3 text-secondary">Kode Pelanggan</dt><dd class="col-md-9 font-mono-code">{{ $customer->code }}</dd>
                    <dt class="col-md-3 text-secondary">NIK / NPWP</dt><dd class="col-md-9 font-mono-code">{{ $customer->identity_number }}</dd>
                    <dt class="col-md-3 text-secondary">Alamat</dt><dd class="col-md-9">{{ $customer->address }}</dd>
                    <dt class="col-md-3 text-secondary">Tanggal Registrasi</dt><dd class="col-md-9">{{ $customer->registered_at->translatedFormat('d F Y') }}</dd>
                    <dt class="col-md-3 text-secondary">Catatan Internal</dt><dd class="col-md-9 mb-0">{{ $customer->notes ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="tab-kontak">@include('crm.customers.partials.contacts-table')</div>
    <div class="tab-pane fade" id="tab-peluang">@include('crm.customers.partials.opportunities-table')</div>
    <div class="tab-pane fade" id="tab-aktivitas">@include('crm.customers.partials.activities-list')</div>
    <div class="tab-pane fade" id="tab-tindaklanjut">@include('crm.customers.partials.followups-table')</div>
    <div class="tab-pane fade" id="tab-pengaduan">@include('crm.customers.partials.complaints-table')</div>
    <div class="tab-pane fade" id="tab-dokumen">@include('crm.customers.partials.documents-table')</div>
</div>
@endsection
