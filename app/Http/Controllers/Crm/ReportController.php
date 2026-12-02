<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Customer;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('crm.reports.index', [
            'totalCustomers' => Customer::where('status', 'Aktif')->count(),
            'wonValue' => Opportunity::where('status', 'Menang')->sum('estimated_value'),
            'lostValue' => Opportunity::where('status', 'Kalah')->sum('estimated_value'),
            'complaintsResolved' => Complaint::whereIn('status', ['Selesai', 'Ditutup'])->count(),
        ]);
    }
}
