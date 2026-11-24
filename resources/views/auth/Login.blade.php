<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f5f7">
    <title>Masuk - {{ config('app.name', 'Peminjaman Ruang UISI') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: #202124;
            background: #f4f5f7;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
        }

        button,
        input {
            font: inherit;
        }

        .page-shell {
            display: block;
            min-height: 100vh;
            padding: 0;
            background: #fff;
        }

        .login-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            min-height: 100vh;
            overflow: hidden;
            border: 0;
            border-radius: 0;
            background: #fff;
            box-shadow: none;
        }

        .campus-panel {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            background: #8a1d25;
        }

        .campus-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .campus-panel::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(24, 25, 30, 0.08), rgba(24, 25, 30, 0.58));
            content: "";
        }

        .campus-caption {
            position: absolute;
            z-index: 1;
            right: 34px;
            bottom: 30px;
            left: 34px;
            color: #fff;
        }

        .campus-caption p {
            margin: 0 0 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        .campus-caption h2 {
            max-width: 340px;
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 34px;
            font-weight: 500;
            letter-spacing: -0.025em;
            line-height: 1.12;
        }

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100%;
            margin: 0 auto;
            padding: 48px clamp(32px, 5vw, 72px);
            background: #f7f7f5;
        }

        .login-form-card {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
            padding: 34px;
            border: 1px solid #e7e7e3;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 16px 45px rgba(38, 40, 44, 0.09);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 34px;
            color: #202124;
            text-decoration: none;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border: 1px solid #ececef;
            border-radius: 50%;
            background: #fff;
            object-fit: contain;
            padding: 5px;
        }

        .brand-copy {
            display: grid;
            gap: 3px;
        }

        .brand-copy strong {
            font-size: 13px;
            letter-spacing: 0.01em;
        }

        .brand-copy span {
            color: #85878d;
            font-size: 11px;
        }

        .form-heading {
            margin-bottom: 26px;
        }

        .form-heading h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: -0.035em;
            line-height: 1.2;
        }

        .form-heading p {
            margin: 8px 0 0;
            color: #777982;
            font-size: 13px;
            line-height: 1.55;
        }

        .field {
            margin-bottom: 17px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #34353a;
            font-size: 12px;
            font-weight: 700;
        }

        .field input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #dfe1e5;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #202124;
            font-size: 13px;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .field input::placeholder {
            color: #a5a7ad;
        }

        .field input:focus {
            border-color: #b81520;
            box-shadow: 0 0 0 3px rgba(184, 21, 32, 0.09);
        }

        .field input[aria-invalid="true"] {
            border-color: #b81520;
        }

        .field-error {
            margin: 7px 0 0;
            color: #a30f19;
            font-size: 11px;
        }

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 46px;
            margin-top: 6px;
            border: 0;
            border-radius: 8px;
            background: #b81520;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            transition: background-color 150ms ease, transform 150ms ease;
        }

        .submit-button:hover {
            background: #991018;
            transform: translateY(-1px);
        }

        .submit-button:focus-visible {
            outline: 3px solid rgba(184, 21, 32, 0.18);
            outline-offset: 3px;
        }

        .form-footer {
            margin: 20px 0 0;
            color: #97999f;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 760px) {
            .page-shell {
                padding: 0;
            }

            .login-card {
                grid-template-columns: 1fr;
                min-height: 0;
                margin: 0 auto;
            }

            .campus-panel {
                min-height: 220px;
            }

            .campus-caption {
                right: 24px;
                bottom: 22px;
                left: 24px;
            }

            .campus-caption h2 {
                max-width: 300px;
                font-size: 26px;
            }

            .form-panel {
                width: 100%;
                min-height: calc(100vh - 220px);
                padding: 28px 20px 32px;
                background: #f7f7f5;
            }

            .login-form-card {
                max-width: 460px;
                padding: 30px;
            }

            .brand {
                margin-bottom: 26px;
            }
        }

        @media (max-width: 480px) {
            .page-shell {
                padding: 0;
            }

            .login-card {
                border-radius: 0;
            }

            .campus-panel {
                min-height: 170px;
            }

            .campus-caption h2 {
                max-width: 260px;
                font-size: 22px;
            }

            .form-panel {
                width: 100%;
                min-height: calc(100vh - 170px);
                padding: 24px 16px;
            }

            .login-form-card {
                padding: 24px 20px;
                border-radius: 12px;
            }

            .brand {
                margin-bottom: 22px;
            }

            .brand-logo {
                width: 44px;
                height: 44px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <section class="login-card" aria-label="Login portal peminjaman ruang">
            <aside class="campus-panel" aria-label="Universitas Internasional Semen Indonesia">
                <img class="campus-image" src="{{ asset('image/image.png') }}" alt="Gedung Universitas Internasional Semen Indonesia">
            </aside>

            <div class="form-panel">
                <div class="login-form-card">
                <a class="brand" href="{{ route('login') }}" aria-label="Kembali ke halaman login">
                    <img class="brand-logo" src="{{ asset('image/LogoUisi.png') }}" alt="Logo UISI">
                    <span class="brand-copy">
                        <strong>Universitas Internasional Semen Indonesia</strong>
                        <span>Sistem Peminjaman Ruang</span>
                    </span>
                </a>

                <header class="form-heading">
                    <h1>Masuk</h1>
                    <p>Gunakan akun Anda untuk mengelola peminjaman ruang.</p>
                </header>

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@uisi.ac.id"
                            autocomplete="username"
                            inputmode="email"
                            required
                            autofocus
                            @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                        >
                        @error('email')
                            <p class="field-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                            @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                        >
                        @error('password')
                            <p class="field-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="submit-button" type="submit">Masuk</button>
                </form>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
