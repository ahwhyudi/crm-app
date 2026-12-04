<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\CrmSetting;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::withCount('opportunities')
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(fn($sub) => $sub->where('name', 'like', "%{$s}%")
                    ->orWhere('code', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhere('identity_number', 'like', "%{$s}%"));
            })
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('registered_at', '>=', $request->date_from))
            ->latest('id')
            ->paginate(10);

        $categories = CrmSetting::where('group', 'customerCategories')->where('active', true)->orderBy('sort_order')->get();
        $categoryOptions = $categories ?? (
            class_exists(\App\Models\CrmSetting::class)
            ? \App\Models\CrmSetting::where('group', 'customerCategories')
            ->where('active', true)
            ->orderBy('sort_order')
            ->get()
            : collect()
        );

        if ($categoryOptions->isEmpty()) {
            $categoryOptions = collect([
                'Korporasi Prioritas',
                'Korporasi Reguler',
                'UMKM & CV',
                'Perorangan',
                'Lembaga & Koperasi',
            ]);
        }
        // dd($categories);

        return view('crm.customers.index', compact('customers', 'categories', 'categoryOptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Perusahaan,Perorangan,Lembaga'],
            'primary_contact' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'identity_number' => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $nextNumber = (Customer::max('id') ?? 0) + 1;
        $data['code'] = sprintf('PLG-%04d', $nextNumber);
        $data['registered_at'] = now()->toDateString();

        Customer::create($data);

        return redirect()->route('crm.customers.index')->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['contacts', 'documents', 'opportunities', 'activities', 'followUps', 'complaints']);
        return view('crm.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $categories = CrmSetting::where('group', 'customer_categories')->where('active', true)->get();
        return view('crm.customers.edit', compact('customer', 'categories'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Perusahaan,Perorangan,Lembaga'],
            'primary_contact' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'identity_number' => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer->update($data);

        return redirect()->route('crm.customers.show', $customer)->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('crm.customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function export()
    {
        $customers = Customer::orderBy('code')->get();
        return response()->streamDownload(function () use ($customers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Nama', 'Tipe', 'Kontak Utama', 'Telepon', 'Kategori', 'Status', 'Registrasi']);
            foreach ($customers as $c) {
                fputcsv($out, [$c->code, $c->name, $c->type, $c->primary_contact, $c->phone, $c->category, $c->status, $c->registered_at->format('Y-m-d')]);
            }
            fclose($out);
        }, 'pelanggan-crm.csv');
    }
}
