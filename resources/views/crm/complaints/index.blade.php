@extends('layouts.app')

@section('title', 'Pengaduan — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pengaduan</li>
</ol>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="sn-page-title">Pengaduan</h1>
        <p class="sn-page-subtitle">Pantau dan selesaikan keluhan pelanggan terkait akta, draf, maupun layanan kantor.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddComplaint">
            <i class="ti ti-plus me-1"></i> Tambah Pengaduan
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<form method="GET" action="{{ route('crm.complaints.index') }}" class="card mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-6 col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="priority" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Prioritas</option>
                    @foreach (['Tinggi', 'Sedang', 'Rendah'] as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <a href="{{ route('crm.complaints.index') }}" class="btn btn-link btn-sm text-decoration-none">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Kategori</th>
                    <th>Subjek</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($complaints as $complaint)
                    <tr>
                        <td class="font-mono-code small text-secondary">{{ $complaint->code }}</td>
                        <td class="fw-medium">{{ $complaint->customer->name ?? '—' }}</td>
                        <td class="small">{{ $complaint->category }}</td>
                        <td class="fw-semibold" style="color: #19365B;">{{ $complaint->subject }}</td>
                        <td><span class="sn-badge {{ $complaint->priority === 'Tinggi' ? 'sn-badge-danger' : ($complaint->priority === 'Sedang' ? 'sn-badge-warning' : 'sn-badge-neutral') }}">{{ $complaint->priority }}</span></td>
                        <td><span class="sn-badge {{ $complaint->status === 'Selesai' ? 'sn-badge-success' : ($complaint->status === 'Terbuka' ? 'sn-badge-danger' : 'sn-badge-warning') }}">{{ $complaint->status }}</span></td>
                        <td class="small">{{ $complaint->assigned_to }}</td>
                        <td class="small text-secondary text-nowrap">{{ $complaint->reported_at->translatedFormat('d F Y') }}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalUpdateComplaint{{ $complaint->id }}">
                                Tindak Lanjuti
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalUpdateComplaint{{ $complaint->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form method="POST" action="{{ route('crm.complaints.update', $complaint) }}" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h2 class="modal-title h5 mb-0">{{ $complaint->code }} — {{ $complaint->subject }}</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body d-flex flex-column gap-3">
                                    <div class="p-2 rounded border bg-light-subtle small text-secondary">{{ $complaint->description }}</div>
                                    <div>
                                        <label class="form-label small fw-semibold">Status Penyelesaian</label>
                                        <select name="status" class="form-select" required>
                                            @foreach (['Terbuka', 'Dalam Proses', 'Selesai', 'Ditutup'] as $st)
                                                <option value="{{ $st }}" @selected($complaint->status === $st)>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Penanggung Jawab</label>
                                        <input type="text" name="assigned_to" class="form-control" value="{{ $complaint->assigned_to }}" required>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Catatan Penyelesaian</label>
                                        <textarea name="resolution_note" rows="3" class="form-control">{{ $complaint->resolution_note }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="9" class="text-center text-secondary py-5">Tidak ada pengaduan tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($complaints->hasPages())
        <div class="card-footer d-flex align-items-center justify-content-between">
            {{ $complaints->withQueryString()->links() }}
        </div>
    @endif
</div>

<div class="modal fade" id="modalAddComplaint" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('crm.complaints.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0">Catat Pengaduan Pelanggan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3">
                <div>
                    <label class="form-label small fw-semibold">ID Pelanggan <span class="text-danger">*</span></label>
                    <input type="number" name="customer_id" class="form-control" min="1" required placeholder="Masukkan ID Pelanggan">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Subjek Pengaduan <span class="text-danger">*</span></label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            @foreach (['Keterlambatan Berkas', 'Revisi Draf Akta', 'Informasi Biaya', 'Pelayanan Staf', 'Lainnya'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Prioritas <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select" required>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Penanggung Jawab <span class="text-danger">*</span></label>
                    <input type="text" name="assigned_to" class="form-control" value="{{ auth()->user()->name ?? 'Rina Kusuma, S.H., M.Kn.' }}" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Detail Keluhan <span class="text-danger">*</span></label>
                    <textarea name="description" rows="3" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengaduan</button>
            </div>
        </form>
    </div>
</div>
@endsection
