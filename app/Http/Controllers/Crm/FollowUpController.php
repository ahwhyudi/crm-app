<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index(Request $request)
    {
        $followUps = FollowUp::when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->priority))
            ->orderBy('scheduled_at')
            ->paginate(15);

        return view('crm.follow-ups.index', compact('followUps'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'opportunity_id' => ['nullable', 'exists:opportunities,id'],
            'related_name' => ['required', 'string'],
            'subject' => ['required', 'string'],
            'type' => ['required', 'string'],
            'priority' => ['required', 'in:Rendah,Sedang,Tinggi'],
            'scheduled_at' => ['required', 'date'],
            'assigned_to' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['status'] = 'Tertunda';
        FollowUp::create($data);

        return back()->with('success', 'Jadwal tindak lanjut berhasil dibuat.');
    }

    public function update(Request $request, FollowUp $followUp)
    {
        $followUp->update($request->validate([
            'status' => ['sometimes', 'in:Tertunda,Selesai'],
            'scheduled_at' => ['sometimes', 'date'],
            'notes' => ['nullable', 'string'],
        ]));

        return back()->with('success', 'Tindak lanjut diperbarui.');
    }

    public function destroy(FollowUp $followUp)
    {
        $followUp->delete();
        return back()->with('success', 'Tindak lanjut dihapus.');
    }
}
