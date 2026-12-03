<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Jadwal Tindak Lanjut</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFollowUp">
            <i class="ti ti-plus me-1"></i> Jadwalkan Tindak Lanjut
        </button>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Subjek</th>
                    <th>Jadwal</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customer->followUps as $fu)
                    @php
                        $isOverdue = (bool) ($fu->is_overdue ?? ($fu->status !== 'Selesai' && $fu->scheduled_at && \Carbon\Carbon::parse($fu->scheduled_at)->isPast()));
                    @endphp
                    <tr class="{{ $isOverdue ? 'sn-row-overdue' : '' }}">
                        <td class="fw-medium">{{ $fu->subject }}</td>
                        <td class="font-mono-code small">{{ $fu->scheduled_at ? \Carbon\Carbon::parse($fu->scheduled_at)->translatedFormat('d M Y, H:i') : '—' }}</td>
                        <td>
                            <span class="sn-badge {{ $fu->priority === 'Tinggi' ? 'sn-badge-danger' : ($fu->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">
                                {{ $fu->priority }}
                            </span>
                        </td>
                        <td>
                            <span class="sn-badge {{ $fu->status === 'Selesai' ? 'sn-badge-success' : ($isOverdue ? 'sn-badge-danger' : 'sn-badge-warning') }}">
                                {{ $isOverdue ? 'Terlambat' : $fu->status }}
                            </span>
                        </td>
                        <td>{{ $fu->assigned_to }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal tindak lanjut.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
