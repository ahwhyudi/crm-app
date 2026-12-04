<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($needsInitialAdmin ?? false) ? 'Aktivasi Akun Admin' : 'Masuk' }} — Notaris CRM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/vendor/tabler/tabler.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/supernotaris.css') }}">
</head>
<body class="d-flex flex-column min-vh-100 justify-content-center py-4">
    <main class="container-tight py-4" style="max-width: 440px; width: 100%;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center gap-2 text-start">
                <span class="sn-brand-mark" style=" font-size: 15px;">DNW</span>
                <div>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fw-bold text-dark" style="font-size: 18px; letter-spacing: -0.02em;">Notaris</span>
                        <span class="small fw-semibold text-secondary">CRM</span>
                    </div>
                    <div class="text-secondary" style="font-size: 11.5px;">Customer Relationship Management</div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4 p-sm-5">
                @if (session('status'))
                    <div class="alert alert-info small mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success small mb-3" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger small mb-3" role="alert">
                        <div class="fw-semibold mb-1">Periksa kembali data Anda:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($needsInitialAdmin ?? false)
                    <h1 class="h4 fw-bold text-dark mb-1">Aktivasi Administrator Pertama</h1>
                    <p class="text-secondary small mb-4">Belum ada pengguna terdaftar. Buat akun administrator utama untuk mulai mengakses Notaris CRM.</p>

                    <form method="POST" action="{{ route('setup-admin.store') }}" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label for="setupName" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input
                                id="setupName"
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Rina Kusuma, S.H., M.Kn."
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-3">
                            <label for="setupEmail" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input
                                id="setupEmail"
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="admin@kantornotaris.co.id"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="setupRole" class="form-label small fw-semibold">Peran / Jabatan</label>
                            <input
                                id="setupRole"
                                type="text"
                                name="role"
                                class="form-control"
                                value="{{ old('role', 'Administrator CRM') }}"
                                placeholder="Administrator CRM"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="setupPassword" class="form-label small fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input
                                    id="setupPassword"
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter"
                                    minlength="8"
                                    required
                                >
                                <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="setupPassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                    <i class="ti ti-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="setupPasswordConfirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                            <input
                                id="setupPasswordConfirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi kata sandi"
                                minlength="8"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-shield-check me-1"></i> Aktifkan Akun &amp; Masuk
                        </button>
                    </form>
                @else
                    <h1 class="h4 fw-bold text-dark mb-1">Masuk ke Portal Staf</h1>
                    <p class="text-secondary small mb-4">Gunakan akun terdaftar untuk mengelola data pelanggan, prospek, dan berkas akta kantor.</p>

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <div class="input-icon">
                                <span class="input-icon-addon"><i class="ti ti-mail"></i></span>
                                <input
                                    id="loginEmail"
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="nama@kantornotaris.co.id"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="loginPassword" class="form-label small fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input
                                    id="loginPassword"
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    autocomplete="current-password"
                                    required
                                >
                                <button type="button" class="btn btn-outline-secondary js-toggle-password" data-target="loginPassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                    <i class="ti ti-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-check">
                                <input type="checkbox" name="remember" value="1" class="form-check-input" @checked(old('remember'))>
                                <span class="form-check-label small text-secondary">Ingat sesi saya di perangkat ini</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-login me-1"></i> Masuk
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="text-center text-secondary small mt-3">
            Kantor Notaris &amp; PPAT · Sistem Manajemen Pelanggan
        </div>
    </main>

    <script src="{{ asset('assets/vendor/tabler/tabler.min.js') }}"></script>
    <script>
        document.querySelectorAll('.js-toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = document.getElementById(btn.dataset.target);
                const icon = btn.querySelector('i');
                if (!target) return;
                const isPassword = target.type === 'password';
                target.type = isPassword ? 'text' : 'password';
                if (icon) {
                    icon.className = isPassword ? 'ti ti-eye-off' : 'ti ti-eye';
                }
            });
        });
    </script>
</body>
</html>
