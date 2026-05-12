<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no">
    @php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
    <title>{{ $site_title }} | Trade Login</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&family=JetBrains+Mono:wght@400;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --g: #82E02D;
            --bg: #0a0a0a;
            --card: #111111;
            --border: #1e1e1e;
            --dim: #555;
            --font-ui: 'Montserrat', sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            font-family: var(--font-ui);
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Ambient glow blobs */
        body::before {
            content: '';
            position: fixed;
            top: -120px; right: -80px;
            width: 360px; height: 360px;
            background: radial-gradient(circle, rgba(130,224,45,0.12) 0%, transparent 70%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; left: -60px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(130,224,45,0.07) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Back button */
        .back-btn {
            position: fixed;
            top: 18px; left: 18px;
            width: 40px; height: 40px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #aaa;
            text-decoration: none;
            font-size: 1rem;
            transition: 0.2s;
            z-index: 100;
        }
        .back-btn:hover { border-color: var(--g); color: var(--g); }

        /* Card */
        .login-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 40px 30px 35px;
            width: 100%;
            max-width: 380px;
            position: relative;
            z-index: 1;
            animation: slide-up 0.4s ease both;
        }
        @keyframes slide-up {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Icon ring */
        .icon-ring {
            width: 72px; height: 72px;
            background: rgba(130,224,45,0.08);
            border: 2px solid rgba(130,224,45,0.25);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: var(--g);
            animation: pulse 2.5s infinite;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(130,224,45,0.15); }
            50%      { box-shadow: 0 0 0 14px rgba(130,224,45,0); }
        }

        .card-title {
            text-align: center;
            font-size: 1.3rem;
            font-weight: 900;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .card-title span { color: var(--g); }

        .card-sub {
            text-align: center;
            font-size: 0.72rem;
            color: var(--dim);
            margin-bottom: 30px;
            letter-spacing: 0.3px;
        }

        /* PIN dots display */
        .pin-dots {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 28px;
        }
        .pin-dot {
            width: 14px; height: 14px;
            border-radius: 50%;
            border: 2px solid #333;
            background: transparent;
            transition: 0.2s;
        }
        .pin-dot.filled {
            background: var(--g);
            border-color: var(--g);
            box-shadow: 0 0 8px rgba(130,224,45,0.5);
        }
        .pin-dot.error {
            background: #e74c3c;
            border-color: #e74c3c;
            animation: shake 0.4s ease;
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            20%      { transform: translateX(-5px); }
            40%      { transform: translateX(5px); }
            60%      { transform: translateX(-4px); }
            80%      { transform: translateX(4px); }
        }

        /* Numpad */
        .numpad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .num-btn {
            background: #161616;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 10px;
            font-size: 1.4rem;
            font-weight: 700;
            font-family: var(--font-mono);
            color: #fff;
            cursor: pointer;
            transition: 0.15s;
            text-align: center;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .num-btn:active, .num-btn:hover {
            background: rgba(130,224,45,0.1);
            border-color: rgba(130,224,45,0.4);
            color: var(--g);
            transform: scale(0.95);
        }
        .num-btn.del-btn {
            font-size: 1rem;
            color: #888;
        }
        .num-btn.zero-btn { grid-column: 2; }
        .num-btn.blank { background: transparent; border-color: transparent; pointer-events: none; }

        /* Enter btn */
        .enter-btn {
            width: 100%;
            background: var(--g);
            color: #000;
            border: none;
            border-radius: 14px;
            padding: 16px;
            font-size: 0.9rem;
            font-weight: 900;
            font-family: var(--font-ui);
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .enter-btn:active { transform: scale(0.97); opacity: 0.85; }
        .enter-btn:disabled { filter: grayscale(0.5); cursor: not-allowed; opacity: 0.6; }

        /* Forgot PIN link */
        .forgot-link {
            display: block;
            text-align: center;
            color: var(--dim);
            font-size: 0.72rem;
            margin-top: 16px;
            text-decoration: none;
        }
        .forgot-link:hover { color: var(--g); }

        /* Error / success alert */
        .alert {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-error   { background: rgba(231,76,60,0.12); border: 1px solid rgba(231,76,60,0.3); color: #e74c3c; }
        .alert-success { background: rgba(130,224,45,0.10); border: 1px solid rgba(130,224,45,0.3); color: var(--g); }

        /* No-PIN notice */
        .no-pin-notice {
            text-align: center;
            padding: 24px 0 8px;
        }
        .no-pin-notice p {
            font-size: 0.78rem;
            color: var(--dim);
            margin-bottom: 18px;
            line-height: 1.6;
        }
        .set-pin-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(130,224,45,0.1);
            border: 1px solid rgba(130,224,45,0.3);
            color: var(--g);
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }
        .set-pin-btn:hover { background: var(--g); color: #000; }

        /* Hidden real input */
        #pin-real { position: absolute; opacity: 0; pointer-events: none; height: 0; width: 0; }
    </style>
</head>
<body>

    <a href="{{ route('profile') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i>
    </a>

    <div class="login-card">
        <div class="icon-ring">
            <i class="fa-solid fa-chart-line"></i>
        </div>

        <div class="card-title">Trade <span>Login</span></div>
        <div class="card-sub">Enter your transaction PIN to access trading</div>

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @php $hasPin = user()->withdraw_password && strlen(trim(user()->withdraw_password)) > 0; @endphp

        @if($hasPin)
            {{-- PIN pad UI --}}
            <div class="pin-dots" id="pin-dots">
                <div class="pin-dot" id="d0"></div>
                <div class="pin-dot" id="d1"></div>
                <div class="pin-dot" id="d2"></div>
                <div class="pin-dot" id="d3"></div>
                <div class="pin-dot" id="d4"></div>
                <div class="pin-dot" id="d5"></div>
            </div>

            <form id="pin-form" action="{{ route('trade.login.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="pin" id="pin-real" value="">

                <div class="numpad">
                    @foreach([1,2,3,4,5,6,7,8,9] as $n)
                        <button type="button" class="num-btn" onclick="addDigit('{{ $n }}')">{{ $n }}</button>
                    @endforeach
                    <div class="num-btn blank"></div>
                    <button type="button" class="num-btn zero-btn" onclick="addDigit('0')">0</button>
                    <button type="button" class="num-btn del-btn" onclick="delDigit()">
                        <i class="fa-solid fa-delete-left"></i>
                    </button>
                </div>

                <button type="button" class="enter-btn" id="enter-btn" onclick="submitPin()" disabled>
                    <i class="fa-solid fa-unlock-keyhole"></i> Unlock Trading
                </button>
            </form>

            <a href="{{ route('user.change.tpassword') }}" class="forgot-link">
                <i class="fa-regular fa-circle-question" style="margin-right:4px;"></i>Forgot PIN? Reset it here
            </a>
        @else
            {{-- No PIN set yet --}}
            <div class="no-pin-notice">
                <p>You haven't set a transaction PIN yet.<br>Please set one to access the trading area.</p>
                <a href="{{ route('user.change.tpassword') }}" class="set-pin-btn">
                    <i class="fa-solid fa-lock"></i> Set Transaction PIN
                </a>
            </div>
        @endif
    </div>

    @if($hasPin)
    <script>
        let pin = '';
        const MAX = 6;

        function renderDots() {
            for (let i = 0; i < MAX; i++) {
                const d = document.getElementById('d' + i);
                d.className = 'pin-dot' + (i < pin.length ? ' filled' : '');
            }
            document.getElementById('enter-btn').disabled = pin.length < 4;
        }

        function addDigit(d) {
            if (pin.length >= MAX) return;
            pin += d;
            renderDots();
        }

        function delDigit() {
            if (!pin.length) return;
            pin = pin.slice(0, -1);
            renderDots();
        }

        function submitPin() {
            if (pin.length < 4) return;
            document.getElementById('pin-real').value = pin;
            document.getElementById('pin-form').submit();
        }

        // Keyboard support
        document.addEventListener('keydown', (e) => {
            if (e.key >= '0' && e.key <= '9') addDigit(e.key);
            else if (e.key === 'Backspace') delDigit();
            else if (e.key === 'Enter') submitPin();
        });

        // Shake on error from PHP
        @if(session('pin_error'))
            document.querySelectorAll('.pin-dot').forEach(d => d.classList.add('error'));
        @endif
    </script>
    @endif

</body>
</html>
