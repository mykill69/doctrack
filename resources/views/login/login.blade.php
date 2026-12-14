@php
// Auto-login if coming from KonekTa SSO
if (request()->has('sso_token') && request()->has('email')) {
    header('Location: ' . route('sso.konekta', request()->only(['sso_token', 'email', 'timestamp'])));
    exit;
}
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CPSU DTS | Sign in</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="shortcut icon" href="{{ asset('template/img/cpsu_logo.png') }}">

    <style>
        :root {
            --brand: #1F5036;
            --brand-dark: #133524;
            --brand-light: #2c6b49;
            --brand-50: #eef5f1;
            --gold: #e8c547;
            --ink: #17212b;
            --muted: #5b6672;
            --line: #d9dfe5;
            --danger: #b42318;
            --danger-50: #fef3f2;
            --success: #067647;
            --success-50: #ecfdf3;
            --radius: 12px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body { height: 100%; }

        body {
            margin: 0;
            font-family: 'Source Sans 3', 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 16px;
            line-height: 1.5;
            color: var(--ink);
            background: #f3f6f4;
        }

        .auth {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
        }

        /* ---------- Brand panel ---------- */
        .auth-brand {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
            color: #fff;
            background:
                radial-gradient(circle at 85% 15%, rgba(232, 197, 71, .18), transparent 45%),
                radial-gradient(circle at 10% 90%, rgba(255, 255, 255, .08), transparent 40%),
                linear-gradient(155deg, var(--brand-light) 0%, var(--brand) 45%, var(--brand-dark) 100%);
        }

        /* subtle dotted texture */
        .auth-brand::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .09) 1px, transparent 1px);
            background-size: 22px 22px;
            pointer-events: none;
        }

        .auth-brand > * { position: relative; }

        .brand-id { display: flex; align-items: center; gap: 14px; }

        .brand-id img {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #fff;
            padding: 3px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .25);
        }

        .brand-id .uni { font-size: .8rem; letter-spacing: .08em; text-transform: uppercase; opacity: .85; }
        .brand-id .uni-name { font-weight: 700; font-size: 1.05rem; line-height: 1.25; }

        .brand-hero h1 {
            margin: 0 0 12px;
            font-size: clamp(2rem, 3.2vw, 2.75rem);
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: -.01em;
        }

        .brand-hero h1 span { color: var(--gold); }

        .brand-hero p { margin: 0; max-width: 440px; font-size: 1.05rem; opacity: .88; }

        .brand-points { list-style: none; margin: 28px 0 0; padding: 0; display: grid; gap: 14px; }

        .brand-points li { display: flex; align-items: center; gap: 12px; font-size: .98rem; }

        .brand-points .ic {
            flex: 0 0 36px;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            color: var(--gold);
        }

        .brand-foot { font-size: .85rem; opacity: .7; }

        /* ---------- Form panel ---------- */
        .auth-form {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 40px 36px 32px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 12px 32px rgba(16, 24, 40, .08);
            animation: rise .45s ease-out both;
        }

        .card-logo { display: none; }

        .card h2 { margin: 0 0 4px; font-size: 1.6rem; font-weight: 700; letter-spacing: -.01em; }

        .card .lead { margin: 0 0 28px; color: var(--muted); }

        .field { margin-bottom: 18px; }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: .9rem;
            font-weight: 600;
            color: var(--ink);
        }

        .control { position: relative; }

        .control .lead-ic {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8a94a0;
            font-size: .95rem;
            pointer-events: none;
        }

        .control input {
            width: 100%;
            height: 48px;
            padding: 0 14px 0 42px;
            font: inherit;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .control input::placeholder { color: #9aa4ae; }

        .control input:hover { border-color: #b9c2cb; }

        .control input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(31, 80, 54, .14);
        }

        .control.has-toggle input { padding-right: 52px; }

        .control input[aria-invalid="true"] { border-color: var(--danger); }

        .control input[aria-invalid="true"]:focus { box-shadow: 0 0 0 4px rgba(180, 35, 24, .12); }

        .toggle {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #6b7682;
            cursor: pointer;
        }

        .toggle:hover { color: var(--brand); background: var(--brand-50); }

        .toggle:focus-visible { outline: 2px solid var(--brand); outline-offset: 1px; }

        .error {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-top: 6px;
            font-size: .85rem;
            color: var(--danger);
        }

        .btn {
            width: 100%;
            height: 48px;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font: inherit;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            background: var(--brand);
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color .15s ease, transform .05s ease;
        }

        .btn:hover { background: var(--brand-dark); }

        .btn:active { transform: translateY(1px); }

        .btn:focus-visible { outline: 3px solid rgba(31, 80, 54, .35); outline-offset: 2px; }

        .btn[disabled] { opacity: .75; cursor: progress; }

        .notice {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: .92rem;
        }

        .notice i { margin-top: 3px; }

        .notice-error { color: var(--danger); background: var(--danger-50); border: 1px solid #fecdca; }

        .notice-success { color: var(--success); background: var(--success-50); border: 1px solid #abefc6; }

        .card-foot {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #edf0f2;
            text-align: center;
            font-size: .82rem;
            color: var(--muted);
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .card { animation: none; }
            .btn, .control input { transition: none; }
        }

        /* ---------- Tablet / phone ---------- */
        @media (max-width: 991.98px) {
            .auth { grid-template-columns: minmax(0, 1fr); }

            .auth-brand { padding: 28px 24px 72px; }

            .brand-hero { margin-top: 22px; }

            .brand-hero h1 { font-size: 1.75rem; }

            .brand-hero p { font-size: .98rem; }

            .brand-points, .brand-foot { display: none; }

            .auth-form { align-items: flex-start; padding: 0 16px 32px; margin-top: -48px; }

            .card { padding: 28px 22px 24px; }
        }
    </style>
</head>

<body>
    <main class="auth">
        {{-- ================= Brand ================= --}}
        <section class="auth-brand" aria-label="Central Philippines State University">
            <div class="brand-id">
                <img src="{{ asset('template/img/cpsu_logo.png') }}" alt="CPSU seal">
                <div>
                    <div class="uni">Republic of the Philippines</div>
                    <div class="uni-name">Central Philippines State University</div>
                </div>
            </div>

            <div class="brand-hero">
                <h1>Document <span>Tracking</span> System</h1>
                <p>Route, track and acknowledge university documents in one place, from receipt to release.</p>

                <ul class="brand-points">
                    <li><span class="ic"><i class="fas fa-route" aria-hidden="true"></i></span> Routing slips to the President's Office and back</li>
                    <li><span class="ic"><i class="fas fa-check-double" aria-hidden="true"></i></span> Every acknowledgement logged with date and time</li>
                    <li><span class="ic"><i class="fas fa-stopwatch" aria-hidden="true"></i></span> Turnaround time reports per office</li>
                </ul>
            </div>

            <div class="brand-foot">Kabankalan City, Negros Occidental</div>
        </section>

        {{-- ================= Form ================= --}}
        <section class="auth-form">
            <div class="card">
                <h2>Sign in</h2>
                <p class="lead">Use your institutional email to continue.</p>

                @if (session('error'))
                    <div class="notice notice-error" role="alert">
                        <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="notice notice-success" role="status">
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('postLogin') }}" method="post" id="loginForm" novalidate>
                    @csrf

                    <div class="field">
                        <label for="email">Institutional email</label>
                        <div class="control">
                            <i class="fas fa-envelope lead-ic" aria-hidden="true"></i>
                            <input type="text" id="email" name="email" value="{{ old('email') }}"
                                placeholder="name@cpsu.edu.ph" autocomplete="username" inputmode="email"
                                autofocus @error('email') aria-invalid="true" aria-describedby="emailError" @enderror>
                        </div>
                        @error('email')
                            <div class="error" id="emailError"><i class="fas fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="control has-toggle">
                            <i class="fas fa-lock lead-ic" aria-hidden="true"></i>
                            <input type="password" id="password" name="password" placeholder="Enter your password"
                                autocomplete="current-password"
                                @error('password') aria-invalid="true" aria-describedby="passwordError" @enderror>
                            <button type="button" class="toggle" id="togglePassword" aria-label="Show password"
                                aria-pressed="false">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error" id="passwordError"><i class="fas fa-exclamation-circle" aria-hidden="true"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn" id="signInBtn">
                        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                        <span>Sign in</span>
                    </button>
                </form>

                <div class="card-foot">
                    Maintained and managed by the Management Information System Office.
                </div>
            </div>
        </section>
    </main>

    <script>
        // Show / hide the password
        (function () {
            var input = document.getElementById('password');
            var toggle = document.getElementById('togglePassword');
            toggle.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                toggle.firstElementChild.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
                input.focus();
            });
        })();

        // Loading state, and no double submit
        document.getElementById('loginForm').addEventListener('submit', function () {
            var btn = document.getElementById('signInBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Signing in...</span>';
        });
    </script>
</body>

</html>
