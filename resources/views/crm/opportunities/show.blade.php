@extends('layouts.app')

@section('title', $opportunity->code . ' — Detail Peluang Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="{{ route('crm.opportunities.index') }}" class="text-decoration-none text-secondary">Peluang</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">{{ $opportunity->code }}</li>
</ol>
@endsection

@php
    $oppStages = $stages ?? ['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'];
    $currentStageIdx = array_search($opportunity->stage, $oppStages, true);
    $weightedValue = ((float) $opportunity->estimated_value * max(0, min(100, (int) $opportunity->probability))) / 100;

    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'code', 'name']) : collect());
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
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect());
    $oppActivities = method_exists($opportunity, 'activities')
        ? ($opportunity->relationLoaded('activities') ? $opportunity->activities : $opportunity->activities()->latest('activity_date')->get())
        : (class_exists(\App\Models\Activity::class) ? \App\Models\Activity::where('opportunity_id', $opportunity->id)->latest('activity_date')->get() : collect());
@endphp

@section('content')
<div class="mb-3">
    <a href="{{ route('crm.opportunities.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar Peluang
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="font-mono-code small text-secondary">{{ $opportunity->code }}</span>
                    <span class="sn-badge {{ $opportunity->status === 'Menang' ? 'sn-badge-success' : ($opportunity->status === 'Kalah' ? 'sn-badge-danger' : 'sn-badge-info') }}">
                        {{ $opportunity->status }}
                    </span>
                    <span class="sn-badge sn-badge-primary">{{ $opportunity->stage }}</span>
                </div>
                <h1 class="sn-page-title">{{ $opportunity->title }}</h1>
                <div class="text-secondary small mt-1">
                    Pelanggan:
                    @if ($opportunity->customer)
                        <a href="{{ route('crm.customers.show', $opportunity->customer) }}" class="fw-semibold text-decoration-none" style="color: #19365B;">
                            {{ $opportunity->customer->name }}
                        </a>
                    @else
                        <span>—</span>
                    @endif
                    · Layanan: <strong>{{ $opportunity->service }}</strong> · PIC: {{ $opportunity->assigned_to }}
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditOpportunity">
                    <i class="ti ti-pencil me-1"></i> Ubah
                </button>
                @if ($opportunity->status === 'Terbuka')
                    <form method="POST" action="{{ route('crm.opportunities.update', $opportunity) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="Menang">
                        <input type="hidden" name="probability" value="100">
                        <button type="submit" class="btn btn-success btn-sm"><i class="ti ti-check me-1"></i> Tandai Menang</button>
                    </form>
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalLostReason">
                        <i class="ti ti-x me-1"></i> Tandai Kalah
                    </button>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <div class="text-secondary small fw-semibold mb-2">Tahapan Pipeline</div>
            <div class="sn-stepper">
                @foreach ($oppStages as $idx => $stg)
                    @php
                        $cls = ($currentStageIdx !== false && $idx === $currentStageIdx)
                            ? 'is-current'
                            : (($currentStageIdx !== false && $idx < $currentStageIdx) ? 'is-done' : '');
                    @endphp
                    <form method="POST" action="{{ route('crm.opportunities.update', $opportunity) }}" class="flex-fill d-flex">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="stage" value="{{ $stg }}">
                        <button type="submit" class="sn-step-btn w-100 {{ $cls }}" @disabled($opportunity->status !== 'Terbuka')>
                            <div class="font-mono-code" style="font-size: 11px; opacity: 0.8;">Tahap {{ $idx + 1 }}</div>
                            <div class="fw-semibold small mt-1">{{ $stg }}</div>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Ringkasan Nilai &amp; Negosiasi</h2></div>
            <div class="card-body">
                <dl class="row mb-0 small g-2">
                    <dt class="col-5 text-secondary">Estimasi Nilai</dt>
                    <dd class="col-7 font-mono-code fw-bold" style="color: #19365B;">Rp{{ number_format($opportunity->estimated_value, 0, ',', '.') }}</dd>
                    <dt class="col-5 text-secondary">Probabilitas</dt>
                    <dd class="col-7 font-mono-code">{{ $opportunity->probability }}%</dd>
                    <dt class="col-5 text-secondary">Nilai Tertimbang</dt>
                    <dd class="col-7 font-mono-code fw-semibold text-success">Rp{{ number_format($weightedValue, 0, ',', '.') }}</dd>
                    <dt class="col-5 text-secondary">Target Penutupan</dt>
                    <dd class="col-7">{{ $opportunity->expected_close_date ? \Carbon\Carbon::parse($opportunity->expected_close_date)->translatedFormat('d F Y') : '—' }}</dd>
                    <dt class="col-5 text-secondary">Tanggal Dibuat</dt>
                    <dd class="col-7">{{ $opportunity->created_at ? \Carbon\Carbon::parse($opportunity->created_at)->translatedFormat('d F Y') : '—' }}</dd>
                    @if ($opportunity->lost_reason)
                        <dt class="col-5 text-danger">Alasan Kalah</dt>
                        <dd class="col-7 text-danger">{{ $opportunity->lost_reason }}</dd>
                    @endif
                    <dt class="col-5 text-secondary">Catatan</dt>
                    <dd class="col-7 mb-0">{{ $opportunity->notes ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title">Aktivitas Terkait Peluang</h2>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddOpportunityActivity">
                    <i class="ti ti-plus me-1"></i> Catat Aktivitas
                </button>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($oppActivities as $act)
                    <div class="list-group-item px-3 py-3">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="fw-semibold small">{{ $act->subject ?? $act->type }}</span>
                            <span class="sn-badge sn-badge-primary">{{ $act->type }}</span>
                        </div>
                        <div class="text-secondary small mt-1">{{ $act->description }}</div>
                        <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                            {{ $act->activity_date ? \Carbon\Carbon::parse($act->activity_date)->translatedFormat('d M Y, H:i') : '—' }} · {{ $act->created_by ?? 'Admin' }}
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-secondary small">Belum ada aktivitas tercatat untuk peluang ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Popup Ubah Peluang Bisnis (struktur sama persis dengan openOpportunityModal, data dinamis dari DB) --}}
<div class="modal fade" id="modalEditOpportunity" tabindex="-1" aria-labelledby="modalEditOpportunityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.opportunities.update', $opportunity) }}" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditOpportunityTitle">Ubah Peluang Bisnis</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Peluang <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $opportunity->title) }}" placeholder="Contoh: Akta Jual Beli Ruko Sudirman" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            @forelse ($customerOptions as $cust)
                                <option value="{{ $cust->id }}" @selected((int) old('customer_id', $opportunity->customer_id) === (int) $cust->id)>
                                    {{ $cust->name }} ({{ $cust->code }})
                                </option>
                            @empty
                                @if ($opportunity->customer)
                                    <option value="{{ $opportunity->customer_id }}" selected>{{ $opportunity->customer->name }} ({{ $opportunity->customer->code }})</option>
                                @endif
                            @endforelse
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Layanan <span class="text-danger">*</span></label>
                        <select name="service" class="form-select" required>
                            @foreach ($serviceOptions as $svc)
                                @php $svcName = is_object($svc) ? $svc->name : $svc; @endphp
                                <option value="{{ $svcName }}" @selected(old('service', $opportunity->service) === $svcName)>{{ $svcName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Estimasi Nilai (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="estimated_value" class="form-control" min="0" step="500000" value="{{ old('estimated_value', $opportunity->estimated_value) }}" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Probabilitas (%)</label>
                        <input type="number" name="probability" class="form-control" min="0" max="100" value="{{ old('probability', $opportunity->probability) }}" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Target Penutupan</label>
                        <input type="date" name="expected_close_date" class="form-control" value="{{ old('expected_close_date', $opportunity->expected_close_date ? \Carbon\Carbon::parse($opportunity->expected_close_date)->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Tahap Pipeline</label>
                        <select name="stage" class="form-select" required>
                            @foreach ($oppStages as $stg)
                                <option value="{{ $stg }}" @selected(old('stage', $opportunity->stage) === $stg)>{{ $stg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected(old('assigned_to', $opportunity->assigned_to) === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $opportunity->notes) }}</textarea>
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

{{-- Popup Tandai Peluang Kalah (struktur sama persis dengan openLostReasonModal) --}}
@if ($opportunity->status === 'Terbuka')
<div class="modal fade" id="modalLostReason" tabindex="-1" aria-labelledby="modalLostReasonTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.opportunities.update', $opportunity) }}" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Kalah">
            <input type="hidden" name="probability" value="0">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalLostReasonTitle">Tandai Peluang Kalah</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-secondary mb-3">
                    Catat alasan mengapa peluang <strong>{{ $opportunity->title }}</strong> tidak berlanjut.
                </p>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Alasan Kalah <span class="text-danger">*</span></label>
                    <textarea name="lost_reason" rows="3" class="form-control" required placeholder="Contoh: Klien menunda transaksi atau memilih jadwal lain...">{{ old('lost_reason') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Simpan Status Kalah</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Popup Catat Aktivitas Baru (sama persis dengan openActivityModal) --}}
<div class="modal fade" id="modalAddOpportunityActivity" tabindex="-1" aria-labelledby="modalAddOppActivityTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" action="{{ route('crm.activities.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="opportunity_id" value="{{ $opportunity->id }}">
            <input type="hidden" name="related_name" value="{{ $opportunity->customer->name ?? $opportunity->title }}">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddOppActivityTitle">Catat Aktivitas Baru</h2>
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
                            @forelse ($customerOptions as $cust)
                                <option value="{{ $cust->id }}" @selected((int) $opportunity->customer_id === (int) $cust->id)>{{ $cust->name }}</option>
                            @empty
                                @if ($opportunity->customer)
                                    <option value="{{ $opportunity->customer_id }}" selected>{{ $opportunity->customer->name }}</option>
                                @endif
                            @endforelse
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prospek Terkait (Opsional)</label>
                        <select name="lead_id" class="form-select">
                            <option value="">-- Tidak dipilih --</option>
                            @foreach ($leadOptions as $ld)
                                <option value="{{ $ld->id }}">{{ $ld->name }} ({{ $ld->company ?: 'Pribadi' }})</option>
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
@endsection
