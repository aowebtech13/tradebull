<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
        $site_logo = setting('photo'); 
    @endphp
    <title>{{ $site_title }} | Change PIN</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')
        <link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}">
        <link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --prime: #8BEE16; /* Rigel Gold */
            --bg: #060606;
            --surface: #121212;
            --border: rgba(229, 188, 52, 0.15);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg);
            background-image: 
                linear-gradient(rgba(229, 188, 52, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(229, 188, 52, 0.02) 1px, transparent 1px);
            background-size: 30px 30px;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Navigation */
        .nav-header {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .back-btn {
            font-size: 1.5rem;
            color: var(--prime);
            cursor: pointer;
            margin-right: 15px;
        }

        .nav-title {
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Security Tabs */
        .security-tabs {
            display: flex;
            background: #111;
            margin: 20px;
            border-radius: 12px;
            padding: 5px;
            border: 1px solid var(--border);
        }

        .tab-item {
            flex: 1;
            text-align: center;
            padding: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #666;
            cursor: pointer;
            border-radius: 8px;
            transition: 0.3s;
        }

        .tab-item.active {
            background: var(--prime);
            color: #000;
        }

        /* Form Container */
        .form-container {
            padding: 0 20px;
            flex: 1;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .h-label {
            color: var(--prime);
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
        }

        .input-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 15px;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }

        .input-box:focus-within {
            border-color: var(--prime);
            box-shadow: 0 0 15px rgba(229, 188, 52, 0.1);
        }

        .van-field__control {
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            width: 100%;
            font-size: 1rem;
            font-family: 'JetBrains Mono', monospace;
        }

        .eye-icon {
            color: var(--prime);
            font-size: 1.2rem;
            opacity: 0.7;
            cursor: pointer;
        }

        /* Revise Button */
        .btn-wrap {
            padding: 30px 20px;
        }

        .btnsign {
            background: var(--prime);
            color: #000;
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 800;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 4px 0px #b08d20;
            transition: 0.2s;
        }

        .btnsign:active {
            transform: translateY(3px);
            box-shadow: none;
        }

        .security-note {
            text-align: center;
            font-size: 10px;
            color: #444;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

    <div class="nav-header">
        <i class="bi bi-chevron-left back-btn" onclick="window.location.href='{{route ('profile')}}'"></i>
        <div class="nav-title">Account Security</div>
    </div>

    <div class="security-tabs">
        <div class="tab-item active">Transaction PIN</div>
        <div class="tab-item" onclick="window.location.href='{{route ('user.change.password')}}'">Login Password</div>
    </div>

    <form action="{{route('user.change.tpassword.confirmation')}}" method="post">
        @csrf
        
        <div class="form-container">
            <div class="input-group">
                <span class="h-label">New Transaction Password</span>
                <div class="input-box">
                    <input name="new_password" type="password" class="van-field__control" placeholder="Enter new PIN" required>
                    <i class="bi bi-eye eye-icon"></i>
                </div>
            </div>

            <div class="input-group">
                <span class="h-label">Confirm Transaction Password</span>
                <div class="input-box">
                    <input name="confirm_password" type="password" class="van-field__control" placeholder="Re-enter PIN" required>
                    <i class="bi bi-eye eye-icon"></i>
                </div>
            </div>
        </div>

        <div class="btn-wrap">
            <button type="submit" class="btnsign">Revise PIN</button>
            <div class="security-note">
                <i class="bi bi-shield-lock-fill"></i> Rigel Encryption Protocol 2.0.22
            </div>
        </div>
    </form>

</body>
@include('partials.preloader')
</html>