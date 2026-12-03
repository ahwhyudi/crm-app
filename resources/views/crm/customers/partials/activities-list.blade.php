<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Riwayat Aktivitas Pelanggan</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddActivity">
            <i class="ti ti-plus me-1"></i> Catat Aktivitas
        </button>
    </div>
    <div class="list-group list-group-flush">
        @forelse ($customer->activities as $activity)
            <div class="list-group-item px-3 py-3">
                <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold small">{{ $activity->subject ?? $activity->type }}</div>
                    <span class="sn-badge sn-badge-primary">{{ $activity->type }}</span>
                </div>
                <div class="text-secondary small mt-1">{{ $activity->description }}</div>
                <div class="font-mono-code text-muted mt-1" style="font-size: 11px;">
                    {{ $activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d M Y, H:i') : '—' }} · {{ $activity->created_by ?? 'Admin' }}
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-secondary small">Belum ada aktivitas komunikasi.</div>
        @endforelse
    </div>
</div>
