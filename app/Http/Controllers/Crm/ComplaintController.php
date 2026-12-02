<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::with('customer')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->priority))
            ->latest('reported_at')
            ->paginate(15);

        return view('crm.complaints.index', compact('complaints'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'subject' => ['required', 'string'],
            'category' => ['required', 'string'],
            'priority' => ['required', 'in:Rendah,Sedang,Tinggi'],
            'description' => ['required', 'string'],
            'assigned_to' => ['required', 'string'],
        ]);
        $data['code'] = sprintf('ADU-%04d', (Complaint::max('id') ?? 0) + 1);
        $data['status'] = 'Terbuka';
        $data['reported_at'] = now();
        Complaint::create($data);

        return back()->with('success', 'Pengaduan pelanggan dicatat.');
    }

    public function update(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Terbuka,Dalam Proses,Selesai,Ditutup'],
            'assigned_to' => ['required', 'string'],
            'resolution_note' => ['nullable', 'string'],
        ]);
        if (in_array($data['status'], ['Selesai', 'Ditutup'], true) && !$complaint->resolved_at) {
            $data['resolved_at'] = now();
        }
        $complaint->update($data);

        return back()->with('success', 'Status pengaduan diperbarui.');
    }
}
