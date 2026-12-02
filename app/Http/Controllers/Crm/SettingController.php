<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\CrmSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = CrmSetting::orderBy('sort_order')->get()->groupBy('group');
        return view('crm.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        CrmSetting::create($request->validate([
            'group' => ['required', 'string'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'active' => ['boolean'],
        ]));

        return back()->with('success', 'Item referensi ditambahkan.');
    }

    public function destroy(CrmSetting $setting)
    {
        $setting->delete();
        return back()->with('success', 'Item referensi dihapus.');
    }
}
