<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    @php
        $site_name  = setting('site_name');
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME');
        $site_logo  = setting('photo');
    @endphp
    <title>{{ $site_title }} | Login</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')
        <link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}">
        <link rel="shortcut icon"      href="{{ asset(view_image($site_logo)) }}">
    @endif
    
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --prime: #8BEE16; /* Institutional Gold */
            --bg: #060606;
            --surface: #121212;
            --border: rgba(229, 188, 52, 0.15);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            height: 100vh;
            width: 100vw;
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg);
            /* Technical Grid Background */
            background-image: 
                linear-gradient(rgba(229, 188, 52, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(229, 188, 52, 0.02) 1px, transparent 1px);
            background-size: 35px 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            overflow: hidden;
        }

        .login-wrapper {
            width: 85%;
            max-width: 380px;
            position: relative;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-img {
            width: 110px;
            margin-bottom: 15px;
            filter: drop-shadow(0 0 10px rgba(229, 188, 52, 0.2));
        }

        .p1 {
            color: #ffffff;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .p1 span {
            color: var(--prime);
        }

        /* --- TABS --- */
        .tabs-wrap {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border);
        }

        .tabs-wrap p {
            color: #555;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            text-transform: uppercase;
            padding-bottom: 10px;
            transition: 0.3s;
        }

        .tabs-wrap p.ac {
            color: #fff;
            border-bottom: 3px solid var(--prime);
        }

        /* --- INPUTS --- */
        .input-group {
            margin-bottom: 15px;
        }

        .label-text {
            color: var(--prime);
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
            display: block;
            letter-spacing: 1px;
        }

        .input-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 15px;
            display: flex;
            align-items: center;
            transition: 0.3s ease;
        }

        .input-box:focus-within {
            border-color: var(--prime);
            background: #000;
            box-shadow: 0 0 15px rgba(229, 188, 52, 0.1);
        }

        .phone-left p {
            color: #fff;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            margin-right: 12px;
            padding-right: 12px;
            border-right: 1px solid var(--border);
        }

        .van-field__control {
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            font-family: 'JetBrains Mono', monospace;
        }

        /* --- BUTTONS --- */
        .forgot {
            display: block;
            text-align: right;
            color: #666;
            font-size: 0.8rem;
            margin-top: 10px;
            margin-bottom: 30px;
            text-decoration: none;
            font-weight: 600;
        }

        .btnsign {
            background: var(--prime);
            color: #000;
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 8px;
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

        .footer-note {
            text-align: center;
            margin-top: 25px;
            font-size: 10px;
            color: #444;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <header>
        @php $site_logo = setting('photo'); @endphp
        @if($site_logo && $site_logo !== 'Data Is Empty')
            <img src="{{ asset(view_image($site_logo)) }}" alt="{{ env('APP_NAME') }}" class="logo-img">
        @else
            <div style="font-size: 50px; color: var(--prime); margin-bottom: 10px;"><i class="bi bi-shield-lock"></i></div>
        @endif
        <p class="p1">Welcome<span>.</span></p>
    </header>

    <div class="tabs-wrap">
        <p class="ac">Login</p>
        <p onclick="window.location.href='{{route ('register')}}'">Register</p>
    </div>

    <form action="{{route ('login')}}" method="post">
        @csrf
        
        <div class="input-group">
<span class="label-text">Email</span>
            <div class="input-box">
                <div class="phone-left"><p>@</p></div>
                <input type="email" name="email" class="van-field__control" placeholder="Email" required>
            </div>
        </div>

        <div class="input-group">
            <span class="label-text">Password</span>
            <div class="input-box">
                <input type="password" name="password" class="van-field__control" placeholder="Password" required>
            </div>
        </div>

        <a href="#" class="forgot">Reset Password?</a>
        
        <button type="submit" class="btnsign">Login Account</button>
    </form>

    <div class="footer-note">
        <i class="bi bi-lock-fill"></i> Secure Institutional Access
    </div>
</div>

</body>
</html>