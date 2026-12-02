@extends('layouts.app')

@section('title', 'Pengaturan CRM — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pengaturan CRM</li>
</ol>
@endsection

@section('content')
@php
    $groups = [
        'customer_categories' => 'Kategori Pelanggan',
        'services' => 'Layanan Notaris & PPAT',
        'lead_sources' => 'Sumber Prospek',
        'lead_statuses' => 'Status Prospek',
        'opportunity_stages' => 'Tahapan Peluang',
        'activity_types' => 'Jenis Aktivitas',
        'follow_up_priorities' => 'Prioritas Tindak Lanjut',
        'complaint_categories' => 'Kategori Pengaduan',
    ];
    $activeGroup = request('group', 'customer_categories');
    if (!array_key_exists($activeGroup, $groups)) {
        $activeGroup = 'customer_categories';
    }
    $items = ($settings[$activeGroup] ?? collect());
@endphp

<div class="mb-4">
    <h1 class="sn-page-title">Pengaturan CRM</h1>
    <p class="sn-page-subtitle">Kelola daftar master referensi layanan, kategori, dan status pipeline.</p>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row g-3">
    <div class="col-12 col-lg-3">
        <div class="card">
            <div class="list-group list-group-flush">
                @foreach ($groups as $key => $label)
                    <a
                        href="{{ route('crm.settings.index', ['group' => $key]) }}"
                        class="list-group-item list-group-item-action py-2.5 px-3 small fw-medium {{ $activeGroup === $key ? 'active' : '' }}"
                        @if ($activeGroup === $key) style="background-color: #19365B; border-color: #19365B;" @endif
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-9">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="card-title">{{ $groups[$activeGroup] }}</h2>
                    <div class="card-subtitle">Master data referensi untuk formulir dan filter CRM</div>
                </div>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddSetting">
                    <i class="ti ti-plus me-1"></i> Tambah Item
                </button>
            </div>
            <div class="table-responsive">
                <table class="table sn-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->name }}</td>
                                <td class="text-secondary small">{{ $item->description ?? '—' }}</td>
                                <td>
                                    <span class="sn-badge {{ $item->active ? 'sn-badge-success' : 'sn-badge-neutral' }}">
                                        {{ $item->active ? 'Aktif' : 'Non-Aktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('crm.settings.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item referensi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada item pada kategori ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAddSetting" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.settings.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="group" value="{{ $activeGroup }}">
            <input type="hidden" name="active" value="1">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0">Tambah Item {{ $groups[$activeGroup] }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3">
                <div>
                    <label class="form-label small fw-semibold">Nama Item <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Keterangan</label>
                    <input type="text" name="description" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
