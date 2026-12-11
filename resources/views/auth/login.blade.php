<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Terpadu SMA IT Al-Fadhilah Pekanbaru.">
    <title>Login – SMA IT Al-Fadhilah Pekanbaru</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-sekolah.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/public-style.css') }}">
</head>

<body class="d-flex flex-column"
    style="min-height: 100vh; background: linear-gradient(135deg, #0D6B65 0%, #117A74 45%, #138C85 100%);">
    <style>
        .btn-teal {
            background-color: #117A74;
            border-color: #117A74;
            color: #ffffff;
            transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .btn-teal:hover,
        .btn-teal:focus {
            background-color: #0D6B65;
            border-color: #0D6B65;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(17, 122, 116, 0.35);
        }

        .btn-teal:active {
            background-color: #0A5C57;
            border-color: #0A5C57;
            color: #ffffff;
        }

        .link-teal {
            color: #117A74 !important;
        }

        .link-teal:hover {
            color: #0D6B65 !important;
        }

        .link-lupa {
            color: #117A74 !important;
            font-weight: 500;
            transition: color 0.15s ease, opacity 0.15s ease;
        }

        .link-lupa:hover,
        .link-lupa:focus-visible {
            color: #0A463B !important;
            text-decoration: underline !important;
        }

        .link-beranda {
            color: #64748B !important;
        }

        .link-beranda:hover {
            color: #0F172A !important;
        }

        /* ── Custom Info Modal (Bantuan Reset Password) ─────────────────── */
        .info-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 2050;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background-color: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }

        .info-modal-overlay.is-open {
            opacity: 1;
            visibility: visible;
        }

        .info-modal-card {
            width: 100%;
            max-width: 420px;
            background: #FFFFFF;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 1.75rem 1.5rem 1.5rem;
            text-align: center;
            transform: scale(0.92);
            opacity: 0;
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
        }

        .info-modal-overlay.is-open .info-modal-card {
            transform: scale(1);
            opacity: 1;
        }

        .info-modal-icon {
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto 1rem;
            border-radius: 9999px;
            background-color: #E6F4F1;
            color: #0A463B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .info-modal-title {
            color: #0F172A;
            font-size: 1.125rem;
            font-weight: 700;
            margin: 0 0 0.5rem;
        }

        .info-modal-text {
            color: #334155;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .info-modal-steps {
            background-color: #F0FDF9;
            border: 1px solid #CCFBF1;
            border-radius: 0.75rem;
            padding: 0.85rem 1rem;
            text-align: left;
            margin-bottom: 1.35rem;
        }

        .info-modal-steps-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #0F172A;
            font-size: 0.84rem;
            font-weight: 500;
            line-height: 1.45;
        }

        .info-modal-steps-item + .info-modal-steps-item {
            margin-top: 0.5rem;
        }

        .info-modal-steps-num {
            width: 1.35rem;
            height: 1.35rem;
            flex-shrink: 0;
            border-radius: 9999px;
            background-color: #0A463B;
            color: #FFFFFF;
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .info-modal-btn-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.65rem 1.25rem;
            border-radius: 0.75rem;
            background-color: #117A74;
            border: 1px solid #117A74;
            color: #FFFFFF;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.1s ease;
        }

        .info-modal-btn-primary:hover {
            background-color: #0D6B65;
            border-color: #0D6B65;
            box-shadow: 0 4px 14px rgba(17, 122, 116, 0.35);
        }

        .info-modal-btn-primary:active {
            transform: scale(0.96);
            background-color: #0A463B;
            border-color: #0A463B;
        }
    </style>

    <div class="container d-flex align-items-center justify-content-center flex-grow-1 py-5">
        <div class="w-100" style="max-width: 420px;">

            {{-- Logo & Judul --}}
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-tahfiz-baru.png') }}" alt="Logo Tahfiz SMA IT Al-Fadhilah" width="72"
                    height="72" class="rounded-circle bg-white p-2 shadow-sm mb-3 d-block mx-auto object-fit-contain">
                <h1 class="fw-bold text-white mb-1" style="font-size: 1.4rem;">TahfizKu</h1>
                <p class="text-white-50 mb-0 small">Sistem Informasi Sekolah &amp; Monitoring Tahfiz</p>
            </div>

            {{-- Kartu Login --}}
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h2 class="fw-bold mb-1" style="color:#117A74; text-align:center;">Login</h2>
                    <p class="text-muted small mb-4" style="text-align:center;">Masuk menggunakan NIP/NIS dan password
                        Anda.</p>

                    {{-- Pesan peringatan (mis. token CSRF kadaluarsa / sesi berakhir) --}}
                    @if (session('warning'))
                        <div class="alert alert-warning d-flex align-items-center gap-2 py-2" role="alert">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span class="small">{{ session('warning') }}</span>
                        </div>
                    @endif

                    {{-- Pesan error global --}}
                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span class="small">{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}">
                        @csrf

                        {{-- NIP/NIS --}}
                        <div class="mb-3">
                            <label for="nip_nis" class="form-label fw-semibold small">NIP / NIS</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-person-fill"></i></span>
                                <input type="text" name="nip_nis" id="nip_nis"
                                    class="form-control border-start-0 {{ $errors->has('nip_nis') ? 'is-invalid' : '' }}"
                                    value="{{ old('nip_nis') }}" placeholder="Masukkan NIP / NIS"
                                    autocomplete="username" autofocus required>
                            </div>
                            @error('nip_nis')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-semibold small mb-0">Password</label>
                                <button type="button" id="btnLupaPassword" class="btn btn-link btn-sm p-0 link-lupa text-decoration-none"
                                    style="font-size: 0.78rem;">
                                    Lupa password?
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" id="password"
                                    class="form-control border-start-0 border-end-0 {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                    placeholder="Masukkan password" autocomplete="current-password" required>
                                <button type="button" id="togglePassword"
                                    class="input-group-text bg-light border-start-0" aria-label="Tampilkan password"
                                    style="cursor:pointer;">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Remember --}}
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>

                        {{-- Tombol Login --}}
                        <button type="submit" class="btn btn-teal w-100 py-2 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </button>
                    </form>

                    <script>
                        (function () {
                            const btn = document.getElementById('togglePassword');
                            const inp = document.getElementById('password');
                            const icon = document.getElementById('togglePasswordIcon');
                            btn.addEventListener('click', function () {
                                const isHidden = inp.type === 'password';
                                inp.type = isHidden ? 'text' : 'password';
                                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                                btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                            });
                        })();
                    </script>

                    <hr class="my-4">

                    <a href="{{ route('public.beranda') }}"
                        class="text-decoration-none small d-flex align-items-center justify-content-center gap-1 link-beranda">
                        <i class="bi bi-arrow-left"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>

            <p class="text-center text-white-50 small mt-4 mb-0">&copy; {{ date('Y') }} SMA IT Al-Fadhilah Pekanbaru</p>
        </div>
    </div>

    {{-- ── Custom Info Modal: Bantuan Reset Password ────────────────────── --}}
    <div id="forgotPasswordModal"
         class="info-modal-overlay"
         role="dialog"
         aria-modal="true"
         aria-labelledby="forgotPasswordTitle"
         aria-describedby="forgotPasswordDesc"
         aria-hidden="true">
        <div class="info-modal-card">
            <div class="info-modal-icon" aria-hidden="true">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h3 id="forgotPasswordTitle" class="info-modal-title">
                Bantuan Reset Password
            </h3>

            <p id="forgotPasswordDesc" class="info-modal-text">
                Demi keamanan akun, fitur reset password mandiri dinonaktifkan. Silakan hubungi <strong class="text-dark">Administrator Sekolah</strong> atau <strong class="text-dark">Ustadz Pembimbing Halaqah</strong> dengan menyertakan NIS/NIP Anda untuk pembaruan kata sandi.
            </p>

            <div class="info-modal-steps">
                <div class="info-modal-steps-item">
                    <span class="info-modal-steps-num">1</span>
                    <span>Siapkan NIS / NIP akun Anda</span>
                </div>
                <div class="info-modal-steps-item">
                    <span class="info-modal-steps-num">2</span>
                    <span>Hubungi Admin Tata Usaha atau Ustadz Pembimbing</span>
                </div>
            </div>

            <button type="button" id="forgotPasswordCloseBtn" class="info-modal-btn-primary">
                <i class="bi bi-check2-circle" aria-hidden="true"></i>
                <span>Mengerti</span>
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmCKEEWCS5oVsBoMiCjE7I+Vb0Y"
        crossorigin="anonymous"></script>

    <script>
        (function () {
            const modal = document.getElementById('forgotPasswordModal');
            const trigger = document.getElementById('btnLupaPassword');
            const closeBtn = document.getElementById('forgotPasswordCloseBtn');

            if (!modal || !trigger || !closeBtn) {
                return;
            }

            function openInfoModal() {
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                closeBtn.focus();
            }

            function closeInfoModal() {
                if (!modal.classList.contains('is-open')) {
                    return;
                }

                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                trigger.focus();
            }

            trigger.addEventListener('click', openInfoModal);
            closeBtn.addEventListener('click', closeInfoModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeInfoModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeInfoModal();
                }
            });
        })();
    </script>
</body>

</html>