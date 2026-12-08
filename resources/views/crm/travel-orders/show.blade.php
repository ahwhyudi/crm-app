@extends('layouts.app')

@section('title', $travelOrder->code . ' — Surat Jalan Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    @if (Route::has('crm.travel-orders.index'))
        <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="{{ route('crm.travel-orders.index') }}" class="text-decoration-none text-secondary">Surat Jalan</a></li>
    @endif
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">{{ $travelOrder->code }}</li>
</ol>
@endsection

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 d-print-none">
    <div>
        @if (Route::has('crm.travel-orders.index'))
            <a href="{{ route('crm.travel-orders.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
                <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Surat Jalan
            </a>
        @else
            <a href="{{ route('crm.customers.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
                <i class="ti ti-arrow-left me-1"></i> Kembali ke Pelanggan
            </a>
        @endif
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <form method="POST" action="{{ route('crm.travel-orders.update', $travelOrder) }}" class="d-flex align-items-center gap-2">
            @csrf
            @method('PUT')
            <select name="status" class="form-select form-select w-auto" onchange="this.form.submit()" aria-label="Status surat jalan">
                @foreach (['Dibuat', 'Dalam Perjalanan', 'Selesai', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" @selected($travelOrder->status === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </form>
        @if (Route::has('crm.travel-orders.pdf'))
            <a href="{{ route('crm.travel-orders.pdf', $travelOrder) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                <i class="ti ti-file-type-pdf me-1"></i> Cetak PDF
            </a>
        @else
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="ti ti-printer me-1"></i> Cetak Surat Jalan
            </button>
        @endif
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small d-print-none" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 border-bottom pb-4 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="sn-brand-mark">DNW</span>
                    <div>
                        <div class="fw-bold text-dark fs-4">Kantor Notaris &amp; PPAT</div>
                        <div class="text-secondary small">Notaris CRM · Dokumen Resmi Pengantaran Berkas</div>
                    </div>
                </div>
            </div>
            <div class="text-md-end">
                <div class="text-secondary small text-uppercase fw-semibold">Surat Jalan</div>
                <div class="font-mono-code fw-bold fs-3" style="color: #19365B;">{{ $travelOrder->code }}</div>
                <div class="mt-1">
                    <span class="sn-badge {{ $travelOrder->status === 'Selesai' ? 'sn-badge-success' : ($travelOrder->status === 'Dibatalkan' ? 'sn-badge-danger' : 'sn-badge-info') }}">
                        {{ $travelOrder->status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="p-3 rounded border bg-light-subtle h-100">
                    <div class="text-secondary small fw-semibold mb-2">Informasi Petugas</div>
                    <dl class="row mb-0 small g-1">
                        <dt class="col-4 text-secondary">Nama</dt>
                        <dd class="col-8 fw-semibold mb-1">{{ $travelOrder->staffUser->name ?? $travelOrder->staff_name }}</dd>
                        <dt class="col-4 text-secondary">Jabatan</dt>
                        <dd class="col-8 mb-1">{{ $travelOrder->position }}</dd>
                        <dt class="col-4 text-secondary">Tanggal</dt>
                        <dd class="col-8 font-mono-code mb-1">{{ $travelOrder->travel_date ? \Carbon\Carbon::parse($travelOrder->travel_date)->translatedFormat('d F Y') : '—' }}</dd>
                        <dt class="col-4 text-secondary">Keperluan</dt>
                        <dd class="col-8 mb-0">{{ $travelOrder->purpose }}</dd>
                    </dl>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="p-3 rounded border bg-light-subtle h-100">
                    <div class="text-secondary small fw-semibold mb-2">Informasi Pencatatan</div>
                    <dl class="row mb-0 small g-1">
                        <dt class="col-4 text-secondary">Dibuat Oleh</dt>
                        <dd class="col-8 fw-semibold mb-1">{{ $travelOrder->creator->name ?? $travelOrder->created_by_name }}</dd>
                        <dt class="col-4 text-secondary">Waktu Catat</dt>
                        <dd class="col-8 font-mono-code mb-1">{{ $travelOrder->created_at ? $travelOrder->created_at->translatedFormat('d M Y, H:i') : '—' }}</dd>
                        <dt class="col-4 text-secondary">Jumlah Tujuan</dt>
                        <dd class="col-8 mb-0">{{ $travelOrder->items->count() }} Pelanggan / Debitur</dd>
                    </dl>
                </div>
            </div>
        </div>

        <h2 class="h6 fw-semibold mb-2">Daftar Pelanggan, Divisi &amp; Tujuan Pengantaran</h2>
        <div class="table-responsive mb-4">
            <table class="table sn-table border">
                <thead>
                    <tr>
                        <th style="width: 56px;">No.</th>
                        <th>Nama Pelanggan / Debitur</th>
                        <th>Dokumen</th>
                        <th>Divisi</th>
                        <th>Tujuan</th>
                        <th>Prioritas</th>
                        <th>Bukti Kirim</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($travelOrder->items as $idx => $item)
                        @php
                            $proof = ($hasProofsTable ?? false) ? $item->latestDeliveryProof : null;
                            $customerLabel = $item->customer->name ?? $item->customer_name;
                            $itemDivision = $item->division ?: ($travelOrder->division ?: '—');
                            $itemDestination = $item->destination ?: ($travelOrder->destination ?: '—');
                        @endphp
                        <tr>
                            <td class="font-mono-code">{{ $idx + 1 }}</td>
                            <td class="fw-medium">{{ $customerLabel }}</td>
                            <td class="font-mono-code small text-secondary">{{ $item->info ?? '—' }}</td>
                            <td>{{ $itemDivision }}</td>
                            <td>{{ $itemDestination }}</td>
                            <td>
                                @if ($item->is_urgent)
                                    <span class="sn-badge sn-badge-danger">Mendesak</span>
                                @else
                                    <span class="sn-badge sn-badge-neutral">Normal</span>
                                @endif
                            </td>
                            <td>
                                @if ($proof)
                                    <div class="d-flex align-items-center gap-2">
                                        <a
                                            href="{{ route('crm.travel-orders.proof.image', $proof) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="d-inline-block border rounded overflow-hidden flex-shrink-0"
                                            title="Buka bukti kirim di tab baru"
                                        >
                                            <img
                                                src="{{ route('crm.travel-orders.proof.image', $proof) }}"
                                                alt="Bukti kirim {{ $customerLabel }}"
                                                style="width: 44px; height: 44px; object-fit: cover; display: block;"
                                            >
                                        </a>
                                        <div class="small lh-sm">
                                            <a
                                                href="{{ route('crm.travel-orders.proof.image', $proof) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="sn-badge sn-badge-success text-decoration-none"
                                            >
                                                Terkirim <i class="ti ti-external-link ms-1"></i>
                                            </a>
                                            <div class="text-secondary font-mono-code mt-1" style="font-size: 11px;">
                                                {{ $proof->submitted_at ? $proof->submitted_at->translatedFormat('d M Y H:i') : '—' }}
                                            </div>
                                            @if ($proof->notes)
                                                <div class="text-secondary mt-1" style="font-size: 11px; max-width: 180px;">
                                                    {{ $proof->notes }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="sn-badge sn-badge-neutral">Belum Diunggah</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row g-4 text-center pt-4 mt-4 border-top small">
            <div class="col-6">
                <div class="text-secondary mb-5">Petugas Pembawa,</div>
                <div class="fw-semibold text-dark border-top pt-2 mx-3">{{ $travelOrder->staffUser->name ?? $travelOrder->staff_name }}</div>
            </div>
            <div class="col-6">
                <div class="text-secondary mb-5">Dibuat Oleh,</div>
                <div class="fw-semibold text-dark border-top pt-2 mx-3">{{ $travelOrder->creator->name ?? $travelOrder->created_by_name }}</div>
            </div>
        </div>
    </div>
</div>

@endsection
