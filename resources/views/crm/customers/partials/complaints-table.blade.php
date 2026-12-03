@php
    $complaintCategories = $complaintCategories ?? (class_exists(\App\Models\CrmSettingItem::class)
        ? \App\Models\CrmSettingItem::where('group_key', 'complaintCategories')->where('is_active', true)->orderBy('id')->get()
        : collect(['Keterlambatan Pemrosesan', 'Kesalahan Pengetikan Draf', 'Kejelasan Biaya & Pajak', 'Komunikasi & Respons']));
    if (is_countable($complaintCategories) && count($complaintCategories) === 0) {
        $complaintCategories = ['Keterlambatan Pemrosesan', 'Kesalahan Pengetikan Draf', 'Kejelasan Biaya & Pajak', 'Komunikasi & Respons'];
    }

    $staffOptions = $staffMembers ?? (class_exists(\App\Models\User::class)
        ? \App\Models\User::orderBy('name')->pluck('name')
        : collect(['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina']));
    if (is_countable($staffOptions) && count($staffOptions) === 0) {
        $staffOptions = ['Rina Kusuma, S.H., M.Kn.', 'Bagas Prakoso', 'Dina Marlina'];
    }
@endphp

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Riwayat Pengaduan</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddCustomerComplaint">
            <i class="ti ti-plus me-1"></i> Catat Pengaduan
        </button>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Subjek</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customer->complaints as $complaint)
                    <tr>
                        <td class="font-mono-code small">{{ $complaint->code }}</td>
                        <td>
                            <button type="button" class="btn btn-link p-0 text-start fw-semibold text-decoration-none" style="color: #19365B;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasComplaint-{{ $complaint->id }}">
                                {{ $complaint->subject }}
                            </button>
                        </td>
                        <td>{{ $complaint->category }}</td>
                        <td>
                            <span class="sn-badge {{ $complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">
                                {{ $complaint->priority }}
                            </span>
                        </td>
                        <td>
                            <span class="sn-badge {{ $complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning') }}">
                                {{ $complaint->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada pengaduan tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Offcanvas Detail & Pembaruan Pengaduan (sama persis dengan openComplaintDrawer) --}}
@foreach ($customer->complaints as $complaint)
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasComplaint-{{ $complaint->id }}" aria-labelledby="offcanvasComplaintTitle-{{ $complaint->id }}" style="width: 460px; max-width: 100vw;">
        <div class="offcanvas-header border-bottom">
            <div>
                <div class="font-mono-code small text-secondary">{{ $complaint->code }}</div>
                <h2 class="offcanvas-title h5 mb-0" id="offcanvasComplaintTitle-{{ $complaint->id }}">{{ $complaint->subject }}</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="sn-badge {{ $complaint->status === 'Selesai' || $complaint->status === 'Ditutup' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning') }}">{{ $complaint->status }}</span>
                <span class="sn-badge {{ $complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">{{ $complaint->priority }}</span>
                <span class="sn-badge sn-badge-neutral">{{ $complaint->category }}</span>
            </div>
            <div class="mb-3 small">
                <div class="text-secondary">Pelanggan</div>
                <div class="fw-semibold">{{ $customer->name }}</div>
            </div>
            <div class="mb-3 small">
                <div class="text-secondary">Kronologi Pengaduan</div>
                <div class="p-2.5 rounded border bg-light-subtle mt-1">{{ $complaint->description }}</div>
            </div>
            <form method="POST" action="{{ route('crm.complaints.update', $complaint) }}" class="border-top pt-3">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Penanganan</label>
                    <select name="status" class="form-select" required>
                        @foreach (['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'] as $st)
                            <option value="{{ $st }}" @selected($complaint->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Penanggung Jawab</label>
                    <select name="assigned_to" class="form-select" required>
                        @foreach ($staffOptions as $staff)
                            @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                            <option value="{{ $staffName }}" @selected($complaint->assigned_to === $staffName)>{{ $staffName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan Penyelesaian Internal</label>
                    <textarea name="resolution_note" rows="3" class="form-control">{{ $complaint->resolution_note }}</textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembaruan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Popup Catat Pengaduan Baru (sama persis dengan openComplaintModal) --}}
<div class="modal fade" id="modalAddCustomerComplaint" tabindex="-1" aria-labelledby="modalAddCustComplaintTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.complaints.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddCustComplaintTitle">Catat Pengaduan Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select" required>
                            <option value="{{ $customer->id }}" selected>{{ $customer->name }}</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Kategori Pengaduan</label>
                        <select name="category" class="form-select" required>
                            @foreach ($complaintCategories as $cat)
                                @php $catName = is_object($cat) ? $cat->name : $cat; @endphp
                                <option value="{{ $catName }}">{{ $catName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Subjek Keluhan <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Ringkasan keluhan pelanggan">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Prioritas</label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                        <select name="assigned_to" class="form-select" required>
                            @foreach ($staffOptions as $staff)
                                @php $staffName = is_object($staff) ? $staff->name : $staff; @endphp
                                <option value="{{ $staffName }}" @selected((auth()->user()->name ?? '') === $staffName)>{{ $staffName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Detail Kronologi <span class="text-danger">*</span></label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengaduan</button>
            </div>
        </form>
    </div>
</div>
