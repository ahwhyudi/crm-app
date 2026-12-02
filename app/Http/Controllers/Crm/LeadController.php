<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $viewMode = $request->query('view', 'table');
        $stages = ['Baru', 'Dihubungi', 'Terkualifikasi', 'Proposal', 'Negosiasi', 'Terkonversi', 'Hilang'];

        $query = Lead::when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('company', 'like', "%{$request->search}%"))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('source'), fn ($q) => $q->where('source', $request->source))
            ->latest('id');

        $leads = $viewMode === 'kanban' ? $query->get() : $query->paginate(10);
        $leadsByStage = $viewMode === 'kanban' ? $leads->groupBy('status') : collect();

        return view('crm.leads.index', compact('viewMode', 'stages', 'leads', 'leadsByStage'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'interested_service' => ['required', 'string'],
            'source' => ['required', 'string'],
            'estimated_value' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'string'],
            'assigned_to' => ['required', 'string'],
            'next_follow_up_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['code'] = sprintf('PRS-%04d', (Lead::max('id') ?? 0) + 1);
        $data['last_contact_at'] = now()->toDateString();

        $lead = Lead::create($data);
        $lead->histories()->create([
            'status' => $lead->status,
            'note' => 'Prospek baru didaftarkan.',
            'recorded_at' => now()->toDateString(),
        ]);

        return redirect()->route('crm.leads.index')->with('success', 'Prospek baru berhasil ditambahkan.');
    }

    public function show(Lead $lead)
    {
        $lead->load(['histories', 'activities', 'followUps', 'convertedCustomer']);
        return view('crm.leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $oldStatus = $lead->status;
        $data = $request->validate([
            'status' => ['sometimes', 'string'],
            'notes' => ['nullable', 'string'],
            'estimated_value' => ['sometimes', 'integer', 'min:0'],
        ]);

        $lead->update($data);
        if (isset($data['status']) && $data['status'] !== $oldStatus) {
            $lead->histories()->create([
                'status' => $data['status'],
                'note' => "Status berubah dari {$oldStatus} ke {$data['status']}.",
                'recorded_at' => now()->toDateString(),
            ]);
        }

        return back()->with('success', 'Data prospek diperbarui.');
    }

    public function convert(Request $request, Lead $lead)
    {
        DB::transaction(function () use ($request, $lead) {
            $customer = Customer::create([
                'code' => sprintf('PLG-%04d', (Customer::max('id') ?? 0) + 1),
                'name' => $lead->company ?: $lead->name,
                'type' => $lead->company ? 'Perusahaan' : 'Perorangan',
                'primary_contact' => $lead->name,
                'phone' => $lead->phone,
                'email' => $lead->email,
                'identity_number' => $request->input('identity_number', 'Belum dilengkapi'),
                'category' => $request->input('category', 'Korporasi Reguler'),
                'status' => 'Aktif',
                'address' => $request->input('address', 'Jakarta'),
                'registered_at' => now()->toDateString(),
            ]);

            if ($request->boolean('create_opportunity', true)) {
                Opportunity::create([
                    'code' => sprintf('PLU-%04d', (Opportunity::max('id') ?? 0) + 1),
                    'title' => "{$lead->interested_service} — {$customer->name}",
                    'customer_id' => $customer->id,
                    'lead_id' => $lead->id,
                    'service' => $lead->interested_service,
                    'estimated_value' => $lead->estimated_value,
                    'probability' => 60,
                    'stage' => 'Proposal',
                    'status' => 'Terbuka',
                    'expected_close_date' => now()->addDays(30)->toDateString(),
                    'assigned_to' => $lead->assigned_to,
                ]);
            }

            $lead->update(['status' => 'Terkonversi', 'converted_customer_id' => $customer->id]);
            $lead->histories()->create([
                'status' => 'Terkonversi',
                'note' => "Dikonversi menjadi pelanggan {$customer->code}.",
                'recorded_at' => now()->toDateString(),
            ]);
        });

        return redirect()->route('crm.customers.index')->with('success', 'Prospek berhasil dikonversi menjadi pelanggan.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('crm.leads.index')->with('success', 'Prospek dihapus.');
    }
}