@extends('layouts.app')

@section('title', 'Hasil Pencarian — Notaris CRM')

@section('breadcrumb')
<ol class="breadcrumb mb-0 small flex-nowrap">
    <li class="breadcrumb-item d-none d-sm-inline-flex sn-mobile-root-hidden"><a href="{{ route('crm.dashboard') }}" class="text-decoration-none text-secondary">Notaris CRM</a></li>
    <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">Pencarian</li>
</ol>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="sn-page-title">Hasil Pencarian Global</h1>
    <p class="sn-page-subtitle">Menampilkan hasil untuk kata kunci: <strong>"{{ $q }}"</strong></p>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Pelanggan ({{ $customers->count() }})</h2></div>
            <div class="list-group list-group-flush">
                @forelse ($customers as $customer)
                    <a href="{{ route('crm.customers.show', $customer) }}" class="list-group-item list-group-item-action">
                        <div class="fw-semibold small" style="color: #19365B;">{{ $customer->name }}</div>
                        <div class="text-secondary" style="font-size: 11.5px;">{{ $customer->code }} · {{ $customer->category }}</div>
                    </a>
                @empty
                    <div class="p-3 text-secondary small">Tidak ada pelanggan cocok.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Prospek ({{ $leads->count() }})</h2></div>
            <div class="list-group list-group-flush">
                @forelse ($leads as $lead)
                    <a href="{{ route('crm.leads.show', $lead) }}" class="list-group-item list-group-item-action">
                        <div class="fw-semibold small" style="color: #19365B;">{{ $lead->name }}</div>
                        <div class="text-secondary" style="font-size: 11.5px;">{{ $lead->code }} · {{ $lead->status }}</div>
                    </a>
                @empty
                    <div class="p-3 text-secondary small">Tidak ada prospek cocok.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">Peluang ({{ $opportunities->count() }})</h2></div>
            <div class="list-group list-group-flush">
                @forelse ($opportunities as $opp)
                    <a href="{{ route('crm.opportunities.show', $opp) }}" class="list-group-item list-group-item-action">
                        <div class="fw-semibold small" style="color: #19365B;">{{ $opp->title }}</div>
                        <div class="text-secondary" style="font-size: 11.5px;">{{ $opp->code }} · {{ $opp->stage }}</div>
                    </a>
                @empty
                    <div class="p-3 text-secondary small">Tidak ada peluang cocok.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
