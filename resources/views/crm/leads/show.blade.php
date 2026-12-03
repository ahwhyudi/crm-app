@extends('layouts.app')

@section('title', $lead->name . ' — Detail Prospek Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="{{ route('crm.leads.index') }}" class="text-decoration-none text-secondary">Prospek</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">{{ $lead->name }}</li>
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
    $categoryOptions = $categories ?? [
        'Korporasi Prioritas',
        'Korporasi Reguler',
        'UMKM & CV',
        'Perorangan',
        'Lembaga & Koperasi',
    ];
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect([$lead]));
    $isCorpLead = preg_match('/\b(PT|CV|Yayasan|Koperasi)\b/i', (string) $lead->company) === 1;
    $defaultCustomerName = ($lead->company && $lead->company !== 'Pribadi') ? $lead->company : $lead->name;
@endphp

@section('content')
<div class="mb-3">
    <a href="{{ route('crm.leads.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Prospek
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card mb-3">
    <div class="card-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="font-mono-code small text-secondary">{{ $lead->code }}</span>
                <span class="sn-badge sn-badge-primary">{{ $lead->status }}</span>
                <span class="sn-badge sn-badge-neutral">{{ $lead->source }}</span>
            </div>
            <h1 class="sn-page-title">{{ $lead->name }}</h1>
            <div class="text-secondary small mt-1">
                {{ $lead->company ?: 'Pribadi' }} · Layanan: <strong>{{ $lead->interested_service }}</strong> · PIC: {{ $lead->assigned_to }}
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="POST" action="{{ route('crm.leads.update', $lead) }}" class="d-inline">
                @csrf
                @method('PUT')
                <select name="status" class="form-select form-select-sm w-auto" aria-label="Ubah status prospek" onchange="this.form.submit()">
                    @foreach ($leadStages as $st)
                        <option value="{{ $st }}" @selected($lead->status === $st)>Status: {{ $st }}</option>
                    @endforeach
                </select>
            </form>
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditLead">
                <i class="ti ti-pencil me-1"></i> Ubah
            </button>
            @if ($lead->status !== 'Terkonversi')
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalConvertLead">
                    <i class="ti ti-user-check me-1"></i> Konversi ke Pelanggan
                </button>
            @elseif ($lead->convertedCustomer)
                <a href="{{ route('crm.customers.show', $lead->convertedCustomer) }}" class="btn btn-outline-success btn-sm">
                    <i class="ti ti-external-link me-1"></i> Buka Profil Pelanggan
                </a>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Informasi Prospek</h2></div>
            <div class="card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-4 text-secondary">Telepon / WhatsApp</dt><dd class="col-8 font-mono-code">{{ $lead->phone }}</dd>
                    <dt class="col-4 text-secondary">Email</dt><dd class="col-8">{{ $lead->email ?? '—' }}</dd>
                    <dt class="col-4 text-secondary">Estimasi Nilai</dt><dd class="col-8 font-mono-code fw-semibold" style="color: #19365B;">Rp{{ number_format($lead->estimated_value, 0, ',', '.') }}</dd>
                    <dt class="col-4 text-secondary">Kontak Terakhir</dt><dd class="col-8">{{ $lead->last_contact_at ? \Carbon\Carbon::parse($lead->last_contact_at)->translatedFormat('d F Y') : '—' }}</dd>
                    <dt class="col-4 text-secondary">Tindak Lanjut Berikutnya</dt><dd class="col-8">{{ $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->translatedFormat('d F Y') : '—' }}</dd>
                    <dt class="col-4 text-secondary">Catatan</dt><dd class="col-8 mb-0">{{ $lead->notes ?? '—' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title">Aktivitas &amp; Tindak Lanjut</h2>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddLeadActivity">
                    <i class="ti ti-plus me-1"></i> Catat Aktivitas
                </button>
            </div>
            <div class="list-group list-group-flush">
                @php
                    $leadActivities = method_exists($lead, 'activities')
                        ? ($lead->relationLoaded('activities') ? $lead->activities : $lead->activities()->latest('activity_date')->get())
                        : (class_exists(\App\Models\Activity::class) ? \App\Models\Activity::where('lead_id', $lead->id)->latest('activity_date')->get() : collect());
                    $leadFollowUps = method_exists($lead, 'followUps')
                        ? ($lead->relationLoaded('followUps') ? $lead->followUps : $lead->followUps()->latest('scheduled_at')->get())
                        : (class_exists(\App\Models\FollowUp::class) ? \App\Models\FollowUp::where('lead_id', $lead->id)->latest('scheduled_at')->get() : collect());
                @endphp
                @if ($leadActivities->isEmpty() && $leadFollowUps->isEmpty())
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas atau tindak lanjut khusus prospek ini.</div>
                @else
                    @foreach ($leadActivities as $act)
                        <div class="list-group-item px-3 py-2.5">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold small">{{ $act->subject ?? $act->type }}</span>
                                <span class="sn-badge sn-badge-primary">{{ $act->type }}</span>
                            </div>
                            <div class="text-secondary small mt-1">{{ $act->description }}</div>
                            <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                                {{ $act->activity_date ? \Carbon\Carbon::parse($act->activity_date)->translatedFormat('d M Y, H:i') : '—' }}
                            </div>
                        </div>
                    @endforeach
                    @foreach ($leadFollowUps as $fu)
                        @php
                            $fuSchedule = $fu->scheduled_at ?? $fu->scheduled_date ?? null;
                            $fuOverdue = (bool) ($fu->is_overdue ?? ($fu->status !== 'Selesai' && $fuSchedule && \Carbon\Carbon::parse($fuSchedule)->isPast()));
                            $fuStatusLabel = $fuOverdue ? 'Terlambat' : $fu->status;
                            $fuBadgeClass = $fu->status === 'Selesai' ? 'sn-badge-success' : ($fuOverdue ? 'sn-badge-danger' : 'sn-badge-warning');
                        @endphp
                        <div class="list-group-item px-3 py-2.5 bg-light-subtle">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold small">Tindak Lanjut: {{ $fu->subject }}</span>
                                <span class="sn-badge {{ $fuBadgeClass }}">{{ $fuStatusLabel }}</span>
                            </div>
                            <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                                Jadwal: {{ $fuSchedule ? \Carbon\Carbon::parse($fuSchedule)->translatedFormat('d M Y, H:i') : '—' }}
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Riwayat Perubahan Status</h2></div>
            <div class="list-group list-group-flush">
                @forelse ($lead->histories ?? [] as $history)
                    <div class="list-group-item px-3 py-2.5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="sn-badge sn-badge-primary">{{ $history->status }}</span>
                            <span class="font-mono-code text-secondary" style="font-size: 11px;">
                                {{ $history->recorded_at ? \Carbon\Carbon::parse($history->recorded_at)->translatedFormat('d F Y') : '—' }}
                            </span>
                        </div>
                        <div class="small text-dark">{{ $history->note }}</div>
                    </div>
                @empty
                    <div class="p-4 text-center text-secondary small">Belum ada riwayat perubahan status.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Popup Ubah Prospek (sesuai openLeadModal di live preview) --}}
<div class="modal fade" id="modalEditLead" tabindex="-1" aria-labelledby="modalEditLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.leads.update', $lead) }}" class="modal-content">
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
                        <input type="text" name="name" class="form-control" value="{{ old('name', $lead->name) }}" placeholder="Nama lengkap calon klien" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Perusahaan / Entitas</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company', $lead->company) }}" placeholder="PT / CV / Pribadi">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $lead->phone) }}" placeholder="+62 812-xxxx-xxxx" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $lead->email) }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan Diminati <span class="text-danger">*</span></label>
                        <select name="interested_service" class="form-select" required>
                            @foreach ($serviceOptions as $svc)
                                @php $svcName = is_object($svc) ? $svc->name : $svc; @endphp
                                <option value="{{ $svcName }}" @selected(old('interested_service', $lead->interested_service) === $svcName)>{{ $svcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Sumber Prospek</label>
                        <select name="source" class="form-select" required>
                            @foreach ($sourceOptions as $src)
                                @php $srcName = is_object($src) ? $src->name : $src; @endphp
                                <option value="{{ $srcName }}" @selected(old('source', $lead->source) === $srcName)>{{ $srcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp)</label>
                        <input type="number" name="estimated_value" class="form-control" min="0" step="500000" value="{{ old('estimated_value', $lead->estimated_value) }}" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach ($leadStages as $st)
                                <option value="{{ $st }}" @selected(old('status', $lead->status) === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected(old('assigned_to', $lead->assigned_to) === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tindak Lanjut Berikutnya</label>
                        <input type="date" name="next_follow_up_at" class="form-control" value="{{ old('next_follow_up_at', $lead->next_follow_up_at ? \Carbon\Carbon::parse($lead->next_follow_up_at)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $lead->notes) }}</textarea>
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

{{-- Popup Catat Aktivitas Baru (sama persis dengan openActivityModal) --}}
<div class="modal fade" id="modalAddLeadActivity" tabindex="-1" aria-labelledby="modalAddLeadActivityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.activities.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="related_name" value="{{ $lead->name }}{{ $lead->company ? ' (' . $lead->company . ')' : '' }}">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddLeadActivityTitle">Catat Aktivitas Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-8">
                        <label class="form-label small fw-semibold">Subjek Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Rapat pembahasan draf AJB">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Jenis Aktivitas</label>
                        <select name="type" class="form-select" required>
                            @foreach (['Panggilan Telepon', 'WhatsApp', 'Email', 'Rapat', 'Konsultasi', 'Kunjungan Kantor', 'Lainnya'] as $actType)
                                <option value="{{ $actType }}">{{ $actType }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan Terkait</label>
                        <select name="customer_id" class="form-select">
                            <option value="">-- Tidak dipilih / Prospek --</option>
                            @foreach ($customerOptions as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prospek Terkait (Opsional)</label>
                        <select name="lead_id" class="form-select">
                            <option value="">-- Tidak dipilih --</option>
                            @foreach ($leadOptions as $ld)
                                <option value="{{ $ld->id }}" @selected((int) $ld->id === (int) $lead->id)>{{ $ld->name }} ({{ $ld->company ?: 'Pribadi' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tanggal &amp; Waktu</label>
                        <input type="datetime-local" name="activity_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Dibuat Oleh</label>
                        <select name="created_by" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected((auth()->user()->name ?? '') === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Komunikasi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="2" class="form-control" required placeholder="Ringkasan pembicaraan atau catatan pertemuan..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Hasil / Tindak Lanjut</label>
                        <input type="text" name="outcome" class="form-control" placeholder="Kesepakatan atau langkah berikutnya">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Konversi Prospek ke Pelanggan (sesuai openConvertLeadModal di live preview) --}}
@if ($lead->status !== 'Terkonversi')
<div class="modal fade" id="modalConvertLead" tabindex="-1" aria-labelledby="modalConvertLeadTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.leads.convert', $lead) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalConvertLeadTitle">Konversi Prospek ke Pelanggan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light border small mb-3">
                    Mengonversi <strong>{{ $lead->name }}</strong> ({{ $lead->code }}) akan membuat data pelanggan resmi dan menyimpan riwayat prospek.
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Pelanggan Resmi <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $defaultCustomerName) }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tipe Pelanggan</label>
                        <select name="customer_type" class="form-select">
                            @foreach (['Perusahaan', 'Perorangan', 'Lembaga'] as $custType)
                                <option value="{{ $custType }}" @selected(old('customer_type', $isCorpLead ? 'Perusahaan' : 'Perorangan') === $custType)>{{ $custType }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="category" class="form-select">
                            @foreach ($categoryOptions as $cat)
                                @php $catName = is_object($cat) ? $cat->name : $cat; @endphp
                                <option value="{{ $catName }}" @selected(old('category') === $catName)>{{ $catName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                        <input type="text" name="identity_number" class="form-control" value="{{ old('identity_number') }}" placeholder="16 digit NIK atau 15 digit NPWP" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Alamat domisili atau kantor" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="create_opportunity" value="1" id="chkCreateOpp" checked>
                            <label class="form-check-label small" for="chkCreateOpp">
                                Sekaligus buat Peluang Bisnis ({{ $lead->interested_service }} — Rp{{ number_format($lead->estimated_value, 0, ',', '.') }})
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Konversi Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
