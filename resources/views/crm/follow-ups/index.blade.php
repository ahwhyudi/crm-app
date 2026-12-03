@extends('layouts.app')

@section('title', 'Tindak Lanjut — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Tindak Lanjut</li>
</ol>
@endsection

@php
    $viewMode = $viewMode ?? request('view', 'list');
    $customerOptions = $customers ?? (class_exists(\App\Models\Customer::class) ? \App\Models\Customer::orderBy('name')->get(['id', 'name']) : collect());
    $leadOptions = $leads ?? (class_exists(\App\Models\Lead::class) ? \App\Models\Lead::orderBy('name')->get(['id', 'name', 'company']) : collect());
    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }

    $todayCarbon = now();
    if (class_exists(\App\Models\FollowUp::class)) {
        $allFu = \App\Models\FollowUp::get(['id', 'subject', 'related_name', 'scheduled_at', 'status']);
    } else {
        $allFu = collect($followUps instanceof \Illuminate\Pagination\AbstractPaginator ? $followUps->items() : $followUps);
    }

    $overdueCount = $overdueCount ?? $allFu->filter(fn ($item) => ($item->status !== 'Selesai') && $item->scheduled_at && \Carbon\Carbon::parse($item->scheduled_at)->isPast())->count();
    $todayCount = $todayCount ?? $allFu->filter(fn ($item) => ($item->status !== 'Selesai') && $item->scheduled_at && \Carbon\Carbon::parse($item->scheduled_at)->isSameDay($todayCarbon))->count();
    $upcomingCount = $upcomingCount ?? $allFu->filter(fn ($item) => ($item->status !== 'Selesai') && $item->scheduled_at && \Carbon\Carbon::parse($item->scheduled_at)->isFuture() && !\Carbon\Carbon::parse($item->scheduled_at)->isSameDay($todayCarbon))->count();
    $doneCount = $doneCount ?? $allFu->where('status', 'Selesai')->count();

    $monthStart = $todayCarbon->copy()->startOfMonth();
    $daysInMonth = $todayCarbon->daysInMonth;
    $firstDayOffset = $monthStart->dayOfWeekIso - 1; // Senin = 0 .. Minggu = 6
    $calDays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $calendarSource = $followUps instanceof \Illuminate\Pagination\AbstractPaginator ? collect($followUps->items()) : collect($followUps);
@endphp

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Tindak Lanjut</h1>
        <p class="sn-page-subtitle">Pantau jadwal follow up pelanggan, prioritas harian, dan pengingat terlambat.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="sn-segmented" role="group" aria-label="Mode tampilan tindak lanjut">
            <a href="{{ route('crm.follow-ups.index', array_merge(request()->query(), ['view' => 'list'])) }}" class="btn-seg text-decoration-none {{ $viewMode === 'list' ? 'active' : '' }}">
                <i class="ti ti-list me-1"></i> Tampilan Daftar
            </a>
            <a href="{{ route('crm.follow-ups.index', array_merge(request()->query(), ['view' => 'calendar'])) }}" class="btn-seg text-decoration-none {{ $viewMode === 'calendar' ? 'active' : '' }}">
                <i class="ti ti-calendar me-1"></i> Tampilan Kalender
            </a>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddFollowUp">
            <i class="ti ti-plus me-1"></i> Tambah Tindak Lanjut
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Terlambat</div><div class="fw-bold fs-3 tabular-nums text-danger mt-1">{{ $overdueCount }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Hari Ini ({{ $todayCarbon->translatedFormat('d M') }})</div><div class="fw-bold fs-3 tabular-nums text-warning mt-1">{{ $todayCount }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Mendatang</div><div class="fw-bold fs-3 tabular-nums text-primary mt-1">{{ $upcomingCount }}</div></div></div></div>
    <div class="col"><div class="card"><div class="card-body py-2.5 px-3"><div class="text-secondary small">Selesai</div><div class="fw-bold fs-3 tabular-nums text-success mt-1">{{ $doneCount }}</div></div></div></div>
</div>

<form method="GET" action="{{ route('crm.follow-ups.index') }}" class="card mb-3">
    <input type="hidden" name="view" value="{{ $viewMode }}">
    <div class="card-body py-3">
        <div class="row g-2">
            <div class="col-12 col-lg-5">
                <div class="input-icon">
                    <span class="input-icon-addon"><i class="ti ti-search"></i></span>
                    <input type="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari subjek atau nama klien..." aria-label="Cari tindak lanjut">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <select name="status" class="form-select" aria-label="Filter status tindak lanjut" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['Terlambat', 'Tertunda', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <select name="priority" class="form-select" aria-label="Filter prioritas" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    @foreach (['Tinggi', 'Sedang', 'Rendah'] as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 col-lg-3">
                <select name="assigned_to" class="form-select" aria-label="Filter penanggung jawab" onchange="this.form.submit()">
                    <option value="">Semua PIC</option>
                    @foreach ($staffOptions as $staff)
                        @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                        <option value="{{ $staffName }}" @selected(request('assigned_to') === $staffName)>{{ $staffName }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</form>

@if ($viewMode === 'calendar')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="card-title">Kalender Tindak Lanjut — {{ $todayCarbon->translatedFormat('F Y') }}</h2>
            <span class="text-secondary small">Tanggal hari ini: {{ $todayCarbon->translatedFormat('d F Y') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="sn-cal-grid">
                @foreach ($calDays as $dayLabel)
                    <div class="sn-cal-head">{{ $dayLabel }}</div>
                @endforeach
                @for ($i = 0; $i < $firstDayOffset; $i++)
                    <div class="sn-cal-cell is-empty"></div>
                @endfor
                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateObj = $todayCarbon->copy()->setDay($day);
                        $dateIso = $dateObj->format('Y-m-d');
                        $isTodayCell = $dateObj->isSameDay($todayCarbon);
                        $dayItems = $calendarSource->filter(fn ($fu) => $fu->scheduled_at && \Carbon\Carbon::parse($fu->scheduled_at)->format('Y-m-d') === $dateIso);
                    @endphp
                    <div class="sn-cal-cell {{ $isTodayCell ? 'is-today' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-mono-code small fw-semibold {{ $isTodayCell ? 'text-primary' : 'text-secondary' }}">{{ $day }}</span>
                            @if ($isTodayCell)
                                <span class="sn-badge sn-badge-primary" style="font-size: 9.5px; padding: 1px 5px;">Hari Ini</span>
                            @endif
                        </div>
                        <div class="d-flex flex-column gap-1">
                            @foreach ($dayItems as $item)
                                <div class="p-1 rounded border bg-white" style="font-size: 11px;">
                                    <div class="fw-semibold text-truncate">{{ $item->subject }}</div>
                                    <div class="text-secondary text-truncate">{{ $item->related_name }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table sn-table">
                <thead>
                    <tr>
                        <th>Subjek Tindak Lanjut</th>
                        <th>Pelanggan / Prospek</th>
                        <th>Jadwal Waktu</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($followUps as $fu)
                        @php
                            $isOverdue = (bool) ($fu->is_overdue ?? ($fu->status !== 'Selesai' && $fu->scheduled_at && \Carbon\Carbon::parse($fu->scheduled_at)->isPast()));
                        @endphp
                        <tr class="{{ $isOverdue ? 'sn-row-overdue' : '' }}">
                            <td>
                                <div class="fw-medium">{{ $fu->subject }}</div>
                                @if ($fu->notes)
                                    <div class="text-secondary small">{{ $fu->notes }}</div>
                                @endif
                            </td>
                            <td class="fw-medium">{{ $fu->related_name }}</td>
                            <td class="font-mono-code small text-nowrap">{{ $fu->scheduled_at ? \Carbon\Carbon::parse($fu->scheduled_at)->translatedFormat('d M Y, H:i') : '—' }}</td>
                            <td><span class="sn-badge {{ $fu->priority === 'Tinggi' ? 'sn-badge-danger' : ($fu->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">{{ $fu->priority }}</span></td>
                            <td>
                                <span class="sn-badge {{ $fu->status === 'Selesai' ? 'sn-badge-success' : ($isOverdue ? 'sn-badge-danger' : 'sn-badge-warning') }}">
                                    {{ $isOverdue ? 'Terlambat' : $fu->status }}
                                </span>
                            </td>
                            <td class="small">{{ $fu->assigned_to }}</td>
                            <td class="text-end text-nowrap">
                                @if ($fu->status !== 'Selesai')
                                    <form action="{{ route('crm.follow-ups.update', $fu) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Selesai">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Selesaikan</button>
                                    </form>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary ms-1 js-reschedule-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalRescheduleFollowUp"
                                        data-action-url="{{ route('crm.follow-ups.update', $fu) }}"
                                        data-subject="{{ $fu->subject }}"
                                        data-scheduled="{{ $fu->scheduled_at ? \Carbon\Carbon::parse($fu->scheduled_at)->format('Y-m-d\TH:i') : now()->addDay()->format('Y-m-d\TH:i') }}"
                                    >
                                        Jadwal Ulang
                                    </button>
                                @else
                                    <span class="text-secondary small">Tuntas</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-5">Tidak ada jadwal tindak lanjut.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($followUps, 'hasPages') && $followUps->hasPages())
            <div class="card-footer d-flex align-items-center justify-content-between">
                {{ $followUps->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endif

{{-- Popup Jadwalkan Tindak Lanjut (sama persis dengan openFollowUpModal) --}}
<div class="modal fade" id="modalAddFollowUp" tabindex="-1" aria-labelledby="modalAddFollowUpTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.follow-ups.store') }}" id="formAddFollowUp" class="modal-content">
            @csrf
            <input type="hidden" name="type" value="WhatsApp">
            <input type="hidden" name="related_name" id="addFuRelatedName" value="Klien Kantor">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddFollowUpTitle">Jadwalkan Tindak Lanjut</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Subjek Tindak Lanjut <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Contoh: Konfirmasi jadwal tanda tangan akta">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan Terkait</label>
                        <select name="customer_id" id="addFuCustomerId" class="form-select">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($customerOptions as $cust)
                                <option value="{{ $cust->id }}" data-name="{{ $cust->name }}">{{ $cust->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Atau Prospek Terkait</label>
                        <select name="lead_id" id="addFuLeadId" class="form-select">
                            <option value="">-- Pilih Prospek --</option>
                            @foreach ($leadOptions as $ld)
                                <option value="{{ $ld->id }}" data-name="{{ $ld->name }}">{{ $ld->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jadwal Tanggal &amp; Jam <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ now()->addDay()->format('Y-m-d\T14:00') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected((auth()->user()->name ?? '') === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

{{-- Popup Jadwal Ulang Tindak Lanjut (sama persis dengan openRescheduleModal) --}}
<div class="modal fade" id="modalRescheduleFollowUp" tabindex="-1" aria-labelledby="modalRescheduleTitle" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form method="POST" action="#" id="formRescheduleFollowUp" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Tertunda">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalRescheduleTitle">Jadwal Ulang Tindak Lanjut</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-secondary mb-3" id="rescheduleSubjectText"></p>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Waktu Jadwal Baru</label>
                    <input type="datetime-local" name="scheduled_at" id="rescheduleScheduledInput" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const custSelect = document.getElementById('addFuCustomerId');
        const leadSelect = document.getElementById('addFuLeadId');
        const relatedInput = document.getElementById('addFuRelatedName');
        function syncFuRelatedName() {
            const custOpt = custSelect && custSelect.selectedOptions[0];
            const leadOpt = leadSelect && leadSelect.selectedOptions[0];
            if (custOpt && custOpt.value) {
                relatedInput.value = custOpt.dataset.name || custOpt.textContent.trim();
            } else if (leadOpt && leadOpt.value) {
                relatedInput.value = leadOpt.dataset.name || leadOpt.textContent.trim();
            } else {
                relatedInput.value = 'Klien Kantor';
            }
        }
        custSelect?.addEventListener('change', syncFuRelatedName);
        leadSelect?.addEventListener('change', syncFuRelatedName);
        document.getElementById('formAddFollowUp')?.addEventListener('submit', syncFuRelatedName);

        document.querySelectorAll('.js-reschedule-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('formRescheduleFollowUp').action = btn.dataset.actionUrl || '#';
                document.getElementById('rescheduleSubjectText').textContent = btn.dataset.subject || '';
                document.getElementById('rescheduleScheduledInput').value = btn.dataset.scheduled || '';
            });
        });
    })();
</script>
@endpush
@endsection
