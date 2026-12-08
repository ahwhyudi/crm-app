<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const DEFAULT_ROLES = [
        'Administrator CRM',
        'Notaris / PPAT',
        'Staf Notaris',
        'Staf PPAT',
        'Ops',
        'Staff Ops',
        'Spv Ops',
        'Staf Lapangan',
        'Kurir',
    ];

    private const ADMIN_ROLE_KEYS = [
        'administrator crm',
        'administrator',
        'admin',
        'super admin',
        'notaris',
        'notaris / ppat',
        'notaris & ppat',
    ];

    /**
     * Pastikan pengguna saat ini berhak mengelola akun staf & admin.
     */
    private function authorizeUserManagement(): User
    {
        /** @var User|null $actor */
        $actor = Auth::user();
        abort_unless($actor !== null, 401);

        if (method_exists($actor, 'canManageUsers')) {
            abort_unless($actor->canManageUsers(), 403, 'Anda tidak memiliki izin untuk mengelola pengguna.');
        }

        return $actor;
    }

    /**
     * Periksa apakah sebuah string peran termasuk kategori pengelola admin.
     */
    private function isAdminRole(?string $role): bool
    {
        return in_array(Str::lower(trim((string) $role)), self::ADMIN_ROLE_KEYS, true);
    }

    /**
     * Hitung jumlah administrator aktif selain user tertentu.
     */
    private function otherActiveAdminsCount(int $excludeUserId): int
    {
        $query = User::query()->where('id', '!=', $excludeUserId);

        if (Schema::hasColumn('users', 'is_active')) {
            $query->where('is_active', true);
        }

        if (Schema::hasColumn('users', 'role')) {
            $placeholders = implode(', ', array_fill(0, count(self::ADMIN_ROLE_KEYS), '?'));
            $query->whereRaw("LOWER(TRIM(COALESCE(role, ''))) IN ({$placeholders})", self::ADMIN_ROLE_KEYS);
        }

        return $query->count();
    }

    /**
     * Cabut sesi aktif milik pengguna saat akun dinonaktifkan.
     */
    private function revokeUserSessions(int $userId): void
    {
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $userId)->delete();
        }
    }

    /**
     * Tampilkan halaman manajemen pengguna berdasarkan tabel users.
     */
    public function index(Request $request): View
    {
        $this->authorizeUserManagement();

        $search = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $hasRoleCol = Schema::hasColumn('users', 'role');
        $hasActiveCol = Schema::hasColumn('users', 'is_active');

        $query = User::query();

        if ($search !== '') {
            $like = '%' . Str::lower($search) . '%';
            $query->where(function ($q) use ($like, $hasRoleCol) {
                $q->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
                if ($hasRoleCol) {
                    $q->orWhereRaw("LOWER(COALESCE(role, '')) LIKE ?", [$like]);
                }
            });
        }

        if ($hasRoleCol && $roleFilter !== '') {
            $query->where('role', $roleFilter);
        }

        if ($hasActiveCol && in_array($statusFilter, ['active', 'inactive'], true)) {
            $query->where('is_active', $statusFilter === 'active');
        }

        $users = $query->orderBy('id')->paginate(15)->withQueryString();

        $totalUsers = User::query()->count();
        $activeUsers = $hasActiveCol ? User::query()->where('is_active', true)->count() : $totalUsers;
        $inactiveUsers = $hasActiveCol ? User::query()->where('is_active', false)->count() : 0;

        $placeholders = implode(', ', array_fill(0, count(self::ADMIN_ROLE_KEYS), '?'));
        $adminUsers = $hasRoleCol
            ? User::query()->whereRaw("LOWER(TRIM(COALESCE(role, ''))) IN ({$placeholders})", self::ADMIN_ROLE_KEYS)->count()
            : $totalUsers;

        $dbRoles = $hasRoleCol
            ? User::query()->whereNotNull('role')->where('role', '!=', '')->distinct()->orderBy('role')->pluck('role')->all()
            : [];
        $roleOptions = collect(array_merge(self::DEFAULT_ROLES, $dbRoles))->unique()->values()->all();

        return view('crm.users.index', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'adminUsers',
            'roleOptions',
            'search',
            'roleFilter',
            'statusFilter'
        ));
    }

    /**
     * Simpan pengguna baru ke tabel users.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeUserManagement();

        $emailNormalized = Str::lower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $emailNormalized]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
            'role.required' => 'Peran / jabatan wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = trim($validated['role']);
        }

        if (Schema::hasColumn('users', 'is_active')) {
            $payload['is_active'] = $request->boolean('is_active', true);
        }

        $created = User::create($payload);

        return redirect()
            ->route('crm.users.index')
            ->with('success', "Pengguna {$created->name} berhasil ditambahkan.");
    }

    /**
     * Perbarui data pengguna yang ada.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $actor = $this->authorizeUserManagement();

        $emailNormalized = Str::lower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $emailNormalized]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
            'role.required' => 'Peran / jabatan wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $nextIsActive = $request->boolean('is_active', true);
        $nextRole = trim($validated['role']);

        if ($user->id === $actor->id && !$nextIsActive) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($user->id === $actor->id && Schema::hasColumn('users', 'role') && !$this->isAdminRole($nextRole)) {
            return back()->with('error', 'Anda tidak dapat menurunkan peran admin pada akun Anda sendiri.');
        }

        $wasAdmin = !Schema::hasColumn('users', 'role') || $this->isAdminRole($user->role);
        $willRemainActiveAdmin = $nextIsActive && (!Schema::hasColumn('users', 'role') || $this->isAdminRole($nextRole));

        if ($wasAdmin && !$willRemainActiveAdmin && $this->otherActiveAdminsCount($user->id) === 0) {
            return back()->with('error', 'Minimal harus ada satu administrator aktif di dalam sistem.');
        }

        $payload = [
            'name' => trim($validated['name']),
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = $nextRole;
        }

        if (Schema::hasColumn('users', 'is_active')) {
            $payload['is_active'] = $nextIsActive;
        }

        $user->update($payload);

        if (!$nextIsActive) {
            $this->revokeUserSessions($user->id);
        }

        return redirect()
            ->route('crm.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Aktifkan atau nonaktifkan status akun pengguna secara cepat.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $actor = $this->authorizeUserManagement();

        if (!Schema::hasColumn('users', 'is_active')) {
            return back()->with('error', 'Kolom status aktif pengguna belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        if ($user->id === $actor->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan.');
        }

        $nextActive = !$user->isActive();
        $isAdmin = !Schema::hasColumn('users', 'role') || $this->isAdminRole($user->role);

        if (!$nextActive && $isAdmin && $this->otherActiveAdminsCount($user->id) === 0) {
            return back()->with('error', 'Minimal harus ada satu administrator aktif di dalam sistem.');
        }

        $user->update(['is_active' => $nextActive]);

        if (!$nextActive) {
            $this->revokeUserSessions($user->id);
        }

        $label = $nextActive ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$label}.");
    }

    /**
     * Hapus pengguna dari sistem.
     */
    public function destroy(User $user): RedirectResponse
    {
        $actor = $this->authorizeUserManagement();

        if ($user->id === $actor->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $isAdmin = !Schema::hasColumn('users', 'role') || $this->isAdminRole($user->role);
        if ($isAdmin && $this->otherActiveAdminsCount($user->id) === 0) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya administrator aktif.');
        }

        $name = $user->name;
        $this->revokeUserSessions($user->id);
        $user->delete();

        return redirect()
            ->route('crm.users.index')
            ->with('success', "Pengguna {$name} berhasil dihapus.");
    }
}
