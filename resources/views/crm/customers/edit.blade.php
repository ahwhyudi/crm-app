@extends('layouts.app')

@section('title', 'Ubah ' . $customer->name . ' — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item d-none d-sm-inline-flex"><a href="{{ route('crm.customers.index') }}" class="text-decoration-none text-secondary">Pelanggan</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark text-truncate" aria-current="page">Ubah Profil</li>
</ol>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('crm.customers.show', $customer) }}" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary">
        <i class="ti ti-arrow-left me-1"></i> Kembali ke Profil Pelanggan
    </a>
</div>

<div class="card">
    <div class="card-header"><h1 class="card-title">Ubah Data Pelanggan — {{ $customer->code }}</h1></div>
    <form method="POST" action="{{ route('crm.customers.update', $customer) }}" class="card-body">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Pelanggan / Badan Usaha <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    @foreach (['Perusahaan', 'Perorangan', 'Lembaga'] as $type)
                        <option value="{{ $type }}" @selected(old('type', $customer->type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak Utama <span class="text-danger">*</span></label>
                <input type="text" name="primary_contact" class="form-control" value="{{ old('primary_contact', $customer->primary_contact) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">NIK / NPWP <span class="text-danger">*</span></label>
                <input type="text" name="identity_number" class="form-control" value="{{ old('identity_number', $customer->identity_number) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                @php
                    $categoryOptions = $categories ?? (class_exists(\App\Models\CrmSettingItem::class)
                        ? \App\Models\CrmSettingItem::where('group_key', 'customerCategories')->where('is_active', true)->orderBy('id')->get()
                        : collect(['Korporasi Prioritas', 'Korporasi Reguler', 'UMKM & CV', 'Perorangan', 'Lembaga & Koperasi']));
                @endphp
                <select name="category" class="form-select" required>
                    @foreach ($categoryOptions as $cat)
                        @php $catName = is_object($cat) ? $cat->name : $cat; @endphp
                        <option value="{{ $catName }}" @selected(old('category', $customer->category) === $catName)>{{ $catName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Aktif" @selected(old('status', $customer->status) === 'Aktif')>Aktif</option>
                    <option value="Tidak Aktif" @selected(old('status', $customer->status) === 'Tidak Aktif')>Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kota</label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $customer->city) }}">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $customer->address) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Catatan</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes', $customer->notes) }}</textarea>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('crm.customers.show', $customer) }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
