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
    $serviceOptions = $services ?? [
        'Pembuatan Akta',
        'Pendirian PT',
        'Perubahan Anggaran Dasar',
        'Jual Beli Properti',
        'Balik Nama Sertifikat',
        'Legalisasi',
        'Waarmerking',
        'Perjanjian',
    ];
    $sourceOptions = $sources ?? [
        'Website',
        'WhatsApp',
        'Referral Klien',
        'Telepon Kantor',
        'Kunjungan Kantor',
    ];
    $staffOptions = $staffMembers ?? [
        'Rina Kusuma, S.H., M.Kn.',
        'Bagas Prakoso',
        'Dina Marlina',
    ];
@endphp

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
        @foreach ($leadStages as $stage)
            <div class="sn-kanban-col">
                <div class="sn-kanban-col-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark small">{{ $stage }}</span>
                        <span class="font-mono-code small text-secondary">{{ isset($leadsByStage[$stage]) ? $leadsByStage[$stage]->count() : 0 }}</span>
                    </div>
                </div>
                <div class="p-2 d-flex flex-column gap-2">
                    @forelse ($leadsByStage[$stage] ?? [] as $lead)
                        <div class="sn-kanban-card">
                            <a href="{{ route('crm.leads.show', $lead) }}" class="fw-semibold text-decoration-none d-block" style="color: #19365B;">{{ $lead->name }}</a>
                            <div class="text-secondary small text-truncate">{{ $lead->company ?: 'Pribadi' }}</div>
                            <div class="small fw-medium mt-2">{{ $lead->interested_service }}</div>
                            <div class="font-mono-code small fw-semibold mt-1">Rp{{ number_format($lead->estimated_value, 0, ',', '.') }}</div>
                            <div class="border-top mt-2 pt-2 text-muted" style="font-size: 11px;">
                                <div>Kontak terakhir: {{ $lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d M Y') : '—' }}</div>
                                <div>Tindak lanjut: {{ $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->translatedFormat('d M Y') : '—' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary small py-4">Tidak ada prospek</div>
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
                    @forelse ($leads as $lead)
                        <tr>
                            <td class="font-mono-code small text-secondary">{{ $lead->code }}</td>
                            <td><a href="{{ route('crm.leads.show', $lead) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">{{ $lead->name }}</a></td>
                            <td>{{ $lead->company ?: 'Pribadi' }}</td>
                            <td>{{ $lead->interested_service }}</td>
                            <td>{{ $lead->source }}</td>
                            <td class="text-end font-mono-code">Rp{{ number_format($lead->estimated_value, 0, ',', '.') }}</td>
                            <td class="small text-secondary">{{ $lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d M Y') : '—' }}</td>
                            <td><span class="sn-badge sn-badge-primary">{{ $lead->status }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('crm.leads.show', $lead) }}" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Lihat detail prospek {{ $lead->name }}">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary px-2 py-1 ms-1 js-edit-lead-btn"
                                    title="Ubah prospek {{ $lead->name }}"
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
                    @empty
                        <tr><td colspan="9" class="text-center text-secondary py-5">Belum ada prospek terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($leads, 'hasPages') && $leads->hasPages())
            <div class="card-footer d-flex align-items-center justify-content-between">
                {{ $leads->withQueryString()->links() }}
            </div>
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
</script>
@endpush
@endsection
