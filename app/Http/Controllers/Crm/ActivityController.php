<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Complaint;
use App\Models\CrmSetting;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::with(['customer', 'lead', 'opportunity'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('search'), fn ($q) => $q->where('description', 'like', "%{$request->search}%")
                ->orWhere('related_name', 'like', "%{$request->search}%"))
            ->latest('activity_date')
            ->paginate(15);

        return view('crm.activities.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'opportunity_id' => ['nullable', 'exists:opportunities,id'],
            'related_name' => ['required', 'string'],
            'type' => ['required', 'string'],
            'description' => ['required', 'string'],
            'activity_date' => ['required', 'date'],
        ]);
        $data['created_by'] = auth()->user()->name ?? 'Administrator CRM';
        Activity::create($data);

        return back()->with('success', 'Aktivitas berhasil dicatat.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return back()->with('success', 'Aktivitas dihapus.');
    }
}