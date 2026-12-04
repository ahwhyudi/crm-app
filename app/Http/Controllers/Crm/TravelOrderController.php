<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\TravelOrder;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TravelOrderController extends Controller
{
    /**
     * Tampilkan daftar Surat Jalan Operasional beserta filter & data popup pembuatan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $urgentOnly = $request->boolean('urgent');

        $query = TravelOrder::with(['items.customer', 'staffUser', 'creator']);

        if ($search !== '') {
            $like = '%' . Str::lower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(staff_name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(position) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(purpose) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(division, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(destination, '')) LIKE ?", [$like])
                    ->orWhereHas('items', function ($iq) use ($like) {
                        $iq->whereRaw('LOWER(customer_name) LIKE ?', [$like])
                            ->orWhereRaw("LOWER(COALESCE(division, '')) LIKE ?", [$like])
                            ->orWhereRaw("LOWER(COALESCE(destination, '')) LIKE ?", [$like]);
                    });
            });
        }

        if (in_array($statusFilter, ['Dibuat', 'Dalam Perjalanan', 'Selesai', 'Dibatalkan'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($urgentOnly) {
            $query->whereHas('items', fn($iq) => $iq->where('is_urgent', true));
        }

        $travelOrders = $query
            ->orderByDesc('travel_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $totalOrders = TravelOrder::query()->count();
        $inTransitOrders = TravelOrder::query()->where('status', 'Dalam Perjalanan')->count();
        $completedOrders = TravelOrder::query()->where('status', 'Selesai')->count();
        $urgentOrders = TravelOrder::query()
            ->whereHas('items', fn($iq) => $iq->where('is_urgent', true))
            ->count();

        $staffUsers = User::query()
            ->when(Schema::hasColumn('users', 'is_active'), fn($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        $customers = Customer::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('crm.travel-orders.index', compact(
            'travelOrders',
            'totalOrders',
            'inTransitOrders',
            'completedOrders',
            'urgentOrders',
            'staffUsers',
            'customers',
            'search',
            'statusFilter',
            'urgentOnly'
        ));
    }

    /**
     * Simpan Surat Jalan baru beserta daftar pelanggan, divisi, tujuan, dan status mendesak per baris.
     */
    public function store(Request $request): RedirectResponse
    {

        // dd($request->input('items'));
        $validated = $request->validate([
            'source_customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'staff_user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['required', 'string', 'max:120'],
            'travel_date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.customer_id' => ['required', 'integer', 'exists:customers,id'],
            'items.*.division' => ['required', 'string', 'max:120'],
            'items.*.destination' => ['required', 'string', 'max:255'],
            'items.*.info' => ['nullable', 'string', 'max:2000'],
            'items.*.is_urgent' => ['nullable', 'boolean'],
        ], [
            'staff_user_id.required' => 'Nama petugas wajib dipilih.',
            'position.required' => 'Jabatan wajib diisi.',
            'travel_date.required' => 'Tanggal surat jalan wajib diisi.',
            'purpose.required' => 'Keperluan wajib diisi.',
            'items.required' => 'Minimal pilih satu pelanggan.',
            'items.*.customer_id.required' => 'Setiap baris pelanggan wajib dipilih.',
            'items.*.division.required' => 'Divisi wajib diisi untuk setiap pelanggan.',
            'items.*.destination.required' => 'Tujuan wajib diisi untuk setiap pelanggan.',
            'items.*.info.required' => 'Informasi wajib diisi untuk setiap pelanggan.',
        ]);

        $staffUser = User::findOrFail($validated['staff_user_id']);
        $creator = Auth::user();

        $customerIds = collect($validated['items'])
            ->pluck('customer_id')
            ->unique()
            ->values();
        $customerMap = Customer::whereIn('id', $customerIds)->get()->keyBy('id');

        $hasItemDivision = Schema::hasColumn('travel_order_items', 'division');
        $hasItemDestination = Schema::hasColumn('travel_order_items', 'destination');

        $travelOrder = DB::transaction(function () use (
            $validated,
            $staffUser,
            $creator,
            $customerMap,
            $hasItemDivision,
            $hasItemDestination
        ): TravelOrder {
            $lastCode = TravelOrder::query()->lockForUpdate()->orderByDesc('id')->value('code');
            $nextNumber = 1;
            if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
                $nextNumber = ((int) $matches[1]) + 1;
            }
            $code = 'SJ-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $primaryCustomerId = $validated['source_customer_id']
                ?? ($validated['items'][0]['customer_id'] ?? null);

            $divisionSummary = Str::limit(
                collect($validated['items'])->pluck('division')->map(fn($v) => trim((string) $v))->filter()->unique()->implode(', '),
                117,
                '...'
            );
            $destinationSummary = Str::limit(
                collect($validated['items'])->pluck('destination')->map(fn($v) => trim((string) $v))->filter()->unique()->implode(', '),
                252,
                '...'
            );

            $order = TravelOrder::create([
                'code' => $code,
                'customer_id' => $primaryCustomerId,
                'staff_user_id' => $staffUser->id,
                'staff_name' => $staffUser->name,
                'position' => trim($validated['position']),
                'travel_date' => $validated['travel_date'],
                'purpose' => trim($validated['purpose']),
                'division' => $divisionSummary !== '' ? $divisionSummary : '-',
                'destination' => $destinationSummary !== '' ? $destinationSummary : '-',
                'status' => 'Dibuat',
                'created_by' => $creator?->id,
                'created_by_name' => $creator?->name ?? 'Administrator CRM',
            ]);

            $seenRows = [];
            foreach ($validated['items'] as $row) {
                $cid = (int) $row['customer_id'];
                $division = trim((string) $row['division']);
                $destination = trim((string) $row['destination']);
                $dedupKey = $cid . '|' . Str::lower($division) . '|' . Str::lower($destination);

                if (isset($seenRows[$dedupKey])) {
                    continue;
                }
                $seenRows[$dedupKey] = true;
                $cust = $customerMap->get($cid);

                $itemPayload = [
                    'customer_id' => $cid,
                    'customer_name' => $cust?->name ?? 'Pelanggan',
                    'info' => trim($row['info'] ?? ''),
                    'is_urgent' => (bool) ($row['is_urgent'] ?? false),
                ];

                if ($hasItemDivision) {
                    $itemPayload['division'] = $division;
                }
                if ($hasItemDestination) {
                    $itemPayload['destination'] = $destination;
                }

                $order->items()->create($itemPayload);
            }

            return $order;
        });

        return redirect()
            ->route('crm.travel-orders.index')
            ->with('success', "Surat Jalan {$travelOrder->code} berhasil dibuat.");
    }

    /**
     * Tampilkan halaman detail & cetak Surat Jalan.
     */
    public function show(TravelOrder $travelOrder): View
    {
        $travelOrder->load(['items.customer', 'staffUser', 'creator', 'customer']);

        return view('crm.travel-orders.show', compact('travelOrder'));
    }

    /**
     * Cetak PDF Surat Jalan Operasional (mendukung DomPDF jika terpasang atau pratinjau cetak A4).
     */
    public function pdf(Request $request, TravelOrder $travelOrder)
    {
        $travelOrder->load(['items.customer', 'staffUser', 'creator', 'customer']);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) && !$request->boolean('preview')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('crm.travel-orders.pdf', [
                'travelOrder' => $travelOrder,
                'isPdfDownload' => true,
            ])->setPaper('a4', 'portrait');

            return $pdf->stream('Surat-Jalan-Operasional-' . $travelOrder->code . '.pdf');
        }

        return view('crm.travel-orders.pdf', [
            'travelOrder' => $travelOrder,
            'isPdfDownload' => false,
        ]);
    }

    /**
     * Perbarui status Surat Jalan.
     */
    public function update(Request $request, TravelOrder $travelOrder): RedirectResponse
    {
        if ($request->has('status')) {
            $validated = $request->validate([
                'status' => ['required', 'in:Dibuat,Dalam Perjalanan,Selesai,Dibatalkan'],
            ]);

            $travelOrder->update(['status' => $validated['status']]);

            return back()->with('success', "Status Surat Jalan {$travelOrder->code} diperbarui menjadi {$validated['status']}.");
        }
        $validator = Validator::make($request->all(), [
            'staff_user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['required', 'string', 'max:120'],
            'travel_date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.customer_id' => ['required', 'integer', 'exists:customers,id'],
            'items.*.division' => ['required', 'string', 'max:120'],
            'items.*.destination' => ['required', 'string', 'max:255'],
            'items.*.info' => ['nullable', 'string', 'max:2000'],
            'items.*.is_urgent' => ['nullable', 'boolean'],
        ]);

        // Error bag dipisah biar modal "Buat" nggak ikut kebuka
        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'editTravelOrder')
                ->with('edit_old', $request->except('_token', '_method'));
        }

        $validated = $validator->validated();
        $staffUser = User::findOrFail($validated['staff_user_id']);

        // Buang baris dobel (pelanggan + divisi + tujuan sama)
        $items = collect($validated['items'])
            ->unique(fn($r) => $r['customer_id'] . '|' . Str::lower(trim($r['division'])) . '|' . Str::lower(trim($r['destination'])))
            ->values();

        $customerMap = Customer::whereIn('id', $items->pluck('customer_id'))->get()->keyBy('id');
        $hasItemDivision = Schema::hasColumn('travel_order_items', 'division');
        $hasItemDestination = Schema::hasColumn('travel_order_items', 'destination');

        DB::transaction(function () use ($travelOrder, $validated, $staffUser, $items, $customerMap, $hasItemDivision, $hasItemDestination) {
            $summary = fn(string $key, int $limit) => Str::limit(
                $items->pluck($key)->map(fn($v) => trim((string) $v))->filter()->unique()->implode(', '),
                $limit,
                '...'
            );

            $travelOrder->update([
                'customer_id' => $items->contains('customer_id', $travelOrder->customer_id)
                    ? $travelOrder->customer_id
                    : $items->first()['customer_id'],
                'staff_user_id' => $staffUser->id,
                'staff_name' => $staffUser->name,
                'position' => trim($validated['position']),
                'travel_date' => $validated['travel_date'],
                'purpose' => trim($validated['purpose']),
                'division' => $summary('division', 117),
                'destination' => $summary('destination', 252),
            ]);

            // Item lama dihapus, diganti sama isi form
            $travelOrder->items()->delete();

            foreach ($items as $row) {
                $payload = [
                    'customer_id' => (int) $row['customer_id'],
                    'customer_name' => $customerMap->get((int) $row['customer_id'])?->name ?? 'Pelanggan',
                    'info' => trim($row['info'] ?? ''),
                    'is_urgent' => (bool) ($row['is_urgent'] ?? false),
                ];

                if ($hasItemDivision) {
                    $payload['division'] = trim($row['division']);
                }
                if ($hasItemDestination) {
                    $payload['destination'] = trim($row['destination']);
                }

                $travelOrder->items()->create($payload);
            }
        });

        return back()->with('success', "Surat Jalan {$travelOrder->code} berhasil diperbarui.");
    }


    /**
     * Hapus Surat Jalan.
     */
    public function destroy(TravelOrder $travelOrder): RedirectResponse
    {
        $code = $travelOrder->code;
        $travelOrder->delete();

        return redirect()
            ->route('crm.travel-orders.index')
            ->with('success', "Surat Jalan {$code} berhasil dihapus.");
    }
}
