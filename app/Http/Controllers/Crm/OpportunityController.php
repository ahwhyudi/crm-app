<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $viewMode = $request->query('view', 'table');
        $opportunities = Opportunity::with('customer')
            ->when($request->filled('stage'), fn ($q) => $q->where('stage', $request->stage))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('id')
            ->get();

        $openCount = $opportunities->where('status', 'Terbuka')->count();
        $openValue = $opportunities->where('status', 'Terbuka')->sum('estimated_value');
        $wonCount = $opportunities->where('status', 'Menang')->count();
        $lostCount = $opportunities->where('status', 'Kalah')->count();

        return view('crm.opportunities.index', compact(
            'viewMode', 'opportunities', 'openCount', 'openValue', 'wonCount', 'lostCount'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'customer_id' => ['required', 'exists:customers,id'],
            'service' => ['required', 'string'],
            'estimated_value' => ['required', 'integer', 'min:0'],
            'probability' => ['required', 'integer', 'between:0,100'],
            'stage' => ['required', 'string'],
            'expected_close_date' => ['required', 'date'],
            'assigned_to' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['code'] = sprintf('PLU-%04d', (Opportunity::max('id') ?? 0) + 1);
        $data['status'] = 'Terbuka';
        Opportunity::create($data);

        return redirect()->route('crm.opportunities.index')->with('success', 'Peluang baru berhasil ditambahkan.');
    }

    public function show(Opportunity $opportunity)
    {
        $opportunity->load(['customer', 'activities', 'followUps']);
        return view('crm.opportunities.show', compact('opportunity'));
    }

    public function update(Request $request, Opportunity $opportunity)
    {
        $data = $request->validate([
            'stage' => ['sometimes', 'string'],
            'status' => ['sometimes', 'in:Terbuka,Menang,Kalah'],
            'probability' => ['sometimes', 'integer', 'between:0,100'],
            'lost_reason' => ['nullable', 'string'],
        ]);

        if (($data['status'] ?? null) === 'Menang') {
            $data['stage'] = 'Penutupan';
            $data['probability'] = 100;
        }

        $opportunity->update($data);
        return back()->with('success', 'Peluang berhasil diperbarui.');
    }

    public function destroy(Opportunity $opportunity)
    {
        $opportunity->delete();
        return redirect()->route('crm.opportunities.index')->with('success', 'Peluang dihapus.');
    }
}