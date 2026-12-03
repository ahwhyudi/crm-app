<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $activeCustomers = Customer::where('status', 'Aktif')->count();
        $newLeads = Lead::where('status', 'Baru')->count();
        $openOpps = Opportunity::where('status', 'Terbuka')->get();
        $todayFollowUps = FollowUp::where('status', 'Tertunda')->whereDate('scheduled_at', today())->count();
        $overdueFollowUps = FollowUp::where('status', 'Tertunda')->where('scheduled_at', '<', now())->count();

        $kpis = [
            ['label' => 'Total Pelanggan', 'value' => $activeCustomers, 'meta' => 'Pelanggan aktif terdaftar', 'icon' => 'ti-users', 'bg' => '#EEF2F7', 'color' => '#19365B', 'url' => route('crm.customers.index')],
            ['label' => 'Prospek Baru', 'value' => $newLeads, 'meta' => 'Menunggu kontak awal', 'icon' => 'ti-user-plus', 'bg' => '#EDF4FA', 'color' => '#3978B8', 'url' => route('crm.leads.index')],
            ['label' => 'Peluang Aktif', 'value' => $openOpps->count(), 'meta' => 'Rp' . number_format($openOpps->sum('estimated_value'), 0, ',', '.'), 'icon' => 'ti-briefcase', 'bg' => '#EAF5EF', 'color' => '#25845B', 'url' => route('crm.opportunities.index')],
            ['label' => 'Tindak Lanjut Hari Ini', 'value' => $todayFollowUps, 'meta' => now()->translatedFormat('d F Y'), 'icon' => 'ti-calendar-check', 'bg' => '#FBF4E8', 'color' => '#C18A32', 'url' => route('crm.follow-ups.index')],
            ['label' => 'Tindak Lanjut Terlambat', 'value' => $overdueFollowUps, 'meta' => 'Perlu tindakan segera', 'icon' => 'ti-alert-circle', 'bg' => '#FBEEEE', 'color' => '#C65353', 'url' => route('crm.follow-ups.index')],
        ];

        $monthlyGrowth = collect(range(1, 12))->map(function ($month) {
            $count = Customer::whereYear('registered_at', now()->year)->whereMonth('registered_at', '<=', $month)->count();
            return ['label' => now()->month($month)->translatedFormat('M'), 'value' => $count];
        });

        $leadStages = ['Baru' => '#3978B8', 'Dihubungi' => '#52677F', 'Terkualifikasi' => '#19365B', 'Proposal' => '#C18A32', 'Negosiasi' => '#C18A32', 'Terkonversi' => '#25845B', 'Hilang' => '#C65353'];
        $totalLeads = max(Lead::count(), 1);
        $leadFunnel = collect($leadStages)->map(function ($color, $stage) use ($totalLeads) {
            $rows = Lead::where('status', $stage)->get();
            return [
                'stage' => $stage,
                'count' => $rows->count(),
                'value' => $rows->sum('estimated_value'),
                'percent' => round(($rows->count() / $totalLeads) * 100),
                'color' => $color,
            ];
        })->values();

        $opportunityPipeline = collect(['Kualifikasi', 'Proposal', 'Negosiasi', 'Penutupan'])->map(function ($stage) use ($openOpps) {
            $rows = $openOpps->where('stage', $stage);
            return ['stage' => $stage, 'count' => $rows->count(), 'value' => $rows->sum('estimated_value')];
        });

        $serviceCounts = Opportunity::selectRaw('service as name, count(*) as count')
            ->groupBy('service')->orderByDesc('count')->limit(6)->get();
        $svcTotal = max($serviceCounts->sum('count'), 1);
        $topServices = $serviceCounts->map(fn ($s) => [
            'name' => $s->name,
            'count' => $s->count,
            'percentage' => round(($s->count / $svcTotal) * 100),
        ]);

        $upcomingFollowUps = FollowUp::where('status', 'Tertunda')->orderBy('scheduled_at')->limit(6)->get();
        $recentActivities = Activity::latest('activity_date')->limit(5)->get();
        

        return view('crm.dashboard.index', compact(
            'kpis', 'monthlyGrowth', 'leadFunnel', 'opportunityPipeline',
            'topServices', 'upcomingFollowUps', 'recentActivities'
        ));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $customers = Customer::where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")->limit(10)->get();
        $leads = Lead::where('name', 'like', "%{$q}%")->orWhere('company', 'like', "%{$q}%")->limit(10)->get();
        $opportunities = Opportunity::where('title', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")->limit(10)->get();

        return view('crm.search.index', compact('q', 'customers', 'leads', 'opportunities'));
    }
}