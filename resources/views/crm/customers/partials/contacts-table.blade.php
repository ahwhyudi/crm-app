@php
    $contactStoreAction = \Illuminate\Support\Facades\Route::has('crm.customers.contacts.store')
        ? route('crm.customers.contacts.store', $customer)
        : (\Illuminate\Support\Facades\Route::has('crm.contacts.store') ? route('crm.contacts.store') : '#');
@endphp

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="card-title">Daftar Kontak Terkait</h2>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddContact">
            <i class="ti ti-plus me-1"></i> Tambah Kontak
        </button>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Nama Kontak</th>
                    <th>Jabatan</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Peran</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customer->contacts as $contact)
                    <tr>
                        <td class="fw-medium">{{ $contact->name }}</td>
                        <td>{{ $contact->position ?? $contact->role ?? '—' }}</td>
                        <td class="font-mono-code small">{{ $contact->phone }}</td>
                        <td>{{ $contact->email ?? '—' }}</td>
                        <td>
                            <span class="sn-badge {{ $contact->is_primary ? 'sn-badge-primary' : 'sn-badge-neutral' }}">
                                {{ $contact->is_primary ? 'Kontak Utama' : 'Pendukung' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada kontak tambahan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Popup Tambah Kontak Pelanggan (sama persis dengan openContactModal) --}}
<div class="modal fade" id="modalAddContact" tabindex="-1" aria-labelledby="modalAddContactTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ $contactStoreAction }}" class="modal-content">
            @csrf
            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalAddContactTitle">Tambah Kontak Pelanggan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Kontak <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="role" class="form-control" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required placeholder="+62 812-xxxx-xxxx">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Kontak</button>
            </div>
        </form>
    </div>
</div>
