<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\TravelOrder;
use App\Models\TravelOrderDeliveryProof;
use App\Models\TravelOrderItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OpsTravelOrderController extends Controller
{
    /**
     * Tampilkan daftar Surat Jalan yang ditugaskan khusus kepada pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        /** @var User|null $user */
        $user = Auth::user();
        abort_unless($user !== null, 401);

        $search = trim((string) $request->query('q', ''));
        $filter = trim((string) $request->query('filter', 'all'));
        if (!in_array($filter, ['all', 'pending', 'completed'], true)) {
            $filter = 'all';
        }

        $hasProofsTable = Schema::hasTable('travel_order_delivery_proofs');

        $relations = ['items.customer', 'creator'];
        if ($hasProofsTable) {
            $relations[] = 'items.latestDeliveryProof';
        }

        $baseQuery = TravelOrder::query()->where('staff_user_id', $user->id);

        $query = (clone $baseQuery)->with($relations);

        if ($search !== '') {
            $like = '%' . Str::lower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(code) LIKE ?', [$like])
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

        if ($filter === 'pending') {
            $query->where('status', '!=', 'Dibatalkan');
            if ($hasProofsTable) {
                $query->whereHas('items', fn ($iq) => $iq->whereDoesntHave('deliveryProofs'));
            }
        } elseif ($filter === 'completed') {
            if ($hasProofsTable) {
                $query->where(function ($q) {
                    $q->where('status', 'Selesai')
                        ->orWhere(function ($sq) {
                            $sq->whereHas('items')
                                ->whereDoesntHave('items', fn ($iq) => $iq->whereDoesntHave('deliveryProofs'));
                        });
                });
            } else {
                $query->where('status', 'Selesai');
            }
        }

        $travelOrders = $query
            ->orderByDesc('travel_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalAssigned = (clone $baseQuery)->count();
        $completedOrdersCount = (clone $baseQuery)->where('status', 'Selesai')->count();

        $totalItemsCount = TravelOrderItem::query()
            ->whereHas('travelOrder', fn ($q) => $q->where('staff_user_id', $user->id)->where('status', '!=', 'Dibatalkan'))
            ->count();

        $submittedItemsCount = $hasProofsTable
            ? TravelOrderItem::query()
                ->whereHas('travelOrder', fn ($q) => $q->where('staff_user_id', $user->id))
                ->whereHas('deliveryProofs')
                ->count()
            : 0;

        $pendingItemsCount = $hasProofsTable
            ? TravelOrderItem::query()
                ->whereHas('travelOrder', fn ($q) => $q->where('staff_user_id', $user->id)->where('status', '!=', 'Dibatalkan'))
                ->whereDoesntHave('deliveryProofs')
                ->count()
            : $totalItemsCount;

        return view('crm.ops.travel-orders.index', compact(
            'travelOrders',
            'totalAssigned',
            'completedOrdersCount',
            'submittedItemsCount',
            'pendingItemsCount',
            'search',
            'filter',
            'hasProofsTable'
        ));
    }

    /**
     * Simpan bukti serah terima berkas (foto langsung atau unggahan gambar) per baris pelanggan.
     */
    public function storeProof(Request $request, TravelOrder $travelOrder, TravelOrderItem $item): RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();
        abort_unless($user !== null, 401);
        abort_unless((int) $travelOrder->staff_user_id === (int) $user->id, 403, 'Anda tidak berwenang mengirim bukti untuk surat jalan ini.');
        abort_unless((int) $item->travel_order_id === (int) $travelOrder->id, 404);

        if ($travelOrder->status === 'Dibatalkan') {
            return back()->with('error', "Surat Jalan {$travelOrder->code} telah dibatalkan dan tidak dapat menerima bukti pengiriman.");
        }

        if (!Schema::hasTable('travel_order_delivery_proofs')) {
            return back()->with('error', 'Tabel bukti pengiriman belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'proof_image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'proof_image.required' => 'Foto atau gambar bukti serah berkas wajib dilampirkan.',
            'proof_image.image' => 'File bukti serah harus berupa gambar.',
            'proof_image.mimes' => 'Format gambar yang didukung adalah JPG, JPEG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran gambar bukti serah maksimal 5 MB.',
            'notes.max' => 'Catatan pengiriman maksimal 1000 karakter.',
        ]);

        $file = $request->file('proof_image');
        $storedPath = $file->store('travel-order-proofs', 'local');

        DB::transaction(function () use ($travelOrder, $item, $user, $file, $storedPath, $validated): void {
            TravelOrderDeliveryProof::create([
                'travel_order_id' => $travelOrder->id,
                'travel_order_item_id' => $item->id,
                'customer_id' => $item->customer_id,
                'uploaded_by' => $user->id,
                'uploaded_by_name' => $user->name,
                'file_path' => $storedPath,
                'original_name' => Str::limit(basename((string) $file->getClientOriginalName()), 240, ''),
                'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                'file_size' => (int) ($file->getSize() ?? 0),
                'notes' => isset($validated['notes']) && trim((string) $validated['notes']) !== ''
                    ? trim((string) $validated['notes'])
                    : null,
                'submitted_at' => now(),
            ]);

            $pendingCount = $travelOrder->items()
                ->whereDoesntHave('deliveryProofs')
                ->count();

            if ($pendingCount === 0) {
                $travelOrder->update(['status' => 'Selesai']);
            } elseif ($travelOrder->status === 'Dibuat') {
                $travelOrder->update(['status' => 'Dalam Perjalanan']);
            }
        });

        $customerLabel = $item->customer?->name ?? $item->customer_name;

        return back()->with('success', "Bukti serah berkas untuk {$customerLabel} ({$travelOrder->code}) berhasil dikirim.");
    }
}
