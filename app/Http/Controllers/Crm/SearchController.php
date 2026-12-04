<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Opportunity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Pencarian global lintas Pelanggan, Prospek, dan Peluang.
     */
    public function index(Request $request): View|JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $lowerQ = Str::lower($q);
        $pattern = '%' . addcslashes($lowerQ, '%_\\') . '%';

        if ($q === '') {
            $customers = collect();
            $leads = collect();
            $opportunities = collect();
        } else {
            $customers = Customer::query()
                ->where(function ($query) use ($pattern) {
                    $query->whereRaw('LOWER(name) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(code) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(phone) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(COALESCE(identity_number, \'\')) LIKE ?', [$pattern]);
                })
                ->orderBy('name')
                ->limit(15)
                ->get();

            $leads = Lead::query()
                ->where(function ($query) use ($pattern) {
                    $query->whereRaw('LOWER(name) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(code) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(COALESCE(company, \'\')) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(COALESCE(interested_service, \'\')) LIKE ?', [$pattern]);
                })
                ->orderBy('name')
                ->limit(15)
                ->get();

            $opportunities = Opportunity::query()
                ->with('customer:id,name')
                ->where(function ($query) use ($pattern) {
                    $query->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(code) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(COALESCE(service, \'\')) LIKE ?', [$pattern]);
                })
                ->orderByDesc('created_at')
                ->limit(15)
                ->get();
        }

        if ($request->expectsJson() || $request->boolean('ajax')) {
            $matches = collect();

            foreach ($customers as $c) {
                $matches->push([
                    'title' => $c->name,
                    'sub' => "{$c->code} · Pelanggan",
                    'url' => route('crm.customers.show', $c),
                ]);
            }

            foreach ($leads as $l) {
                $matches->push([
                    'title' => $l->name,
                    'sub' => "{$l->code} · Prospek",
                    'url' => route('crm.leads.show', $l),
                ]);
            }

            foreach ($opportunities as $o) {
                $matches->push([
                    'title' => $o->title,
                    'sub' => "{$o->code} · Peluang",
                    'url' => route('crm.opportunities.show', $o),
                ]);
            }

            return response()->json([
                'q' => $q,
                'matches' => $matches->take(7)->values(),
            ]);
        }

        return view('crm.search.index', compact('q', 'customers', 'leads', 'opportunities'));
    }
}
