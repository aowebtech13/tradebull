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
    <title>{{ $site_title }} | Register</title>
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

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg);
        }

        body {
            background: linear-gradient(0deg, rgba(0,0,0,1) 15%, rgba(0,0,0,0.5) 100%), 
                        linear-gradient(rgba(229, 188, 52, 0.02) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(229, 188, 52, 0.02) 1px, transparent 1px);
            background-size: cover, 35px 35px, 35px 35px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-wrapper {
            width: 85%;
            max-width: 380px;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-img {
            width: 100px;
            margin-bottom: 10px;
            filter: drop-shadow(0 0 10px rgba(229, 188, 52, 0.2));
        }

        /* Tabs */
        .tabs-wrap {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            margin-bottom: 25px;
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

        /* Solid Input Style */
        .input-group {
            margin-bottom: 12px;
        }

        .label-text {
            color: var(--prime);
            font-size: 0.7rem;
            font-weight: 700;
            margin-bottom: 6px;
            text-transform: uppercase;
            display: block;
            letter-spacing: 1px;
        }

        .input-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 15px;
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
            font-size: 0.95rem;
            font-weight: 500;
            font-family: 'JetBrains Mono', monospace;
        }

        /* Buttons */
        .forgot {
            display: block;
            text-align: right;
            color: #666;
            font-size: 0.8rem;
            margin-top: 15px;
            margin-bottom: 20px;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot span {
            color: var(--prime);
            font-weight: 700;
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

        /* Captcha Box Style */
        #captchaBox {
            background: var(--prime) !important;
            color: #000 !important;
            height: 48px;
            min-width: 100px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 3px;
            cursor: pointer;
            user-select: none;
            text-decoration: line-through;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
            font-family: 'JetBrains Mono', monospace;
        }

        .footer-note {
            text-align: center;
            margin-top: 20px;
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
            <div style="font-size: 40px; color: var(--prime); margin-bottom: 10px;"><i class="bi bi-hexagon-half"></i></div>
        @endif
    </header>

    <div class="tabs-wrap">
        <p class="ac">Register</p>
        <p onclick="window.location.href='{{route ('login')}}'">Log in</p>
    </div>

    <form action="{{url('register')}}" method="post">
        @csrf
        
        <div class="input-group">
            <span class="label-text">Email</span>
            <div class="input-box">
                <div class="phone-left"><p>@</p></div>
                <input type="email" name="email" class="van-field__control" placeholder="Email" required>
            </div>
        </div>

        <div class="input-group">
            <span class="label-text">Set Password</span>
            <div class="input-box">
                <input type="password" name="password" class="van-field__control" placeholder="Password" required>
            </div>
        </div>

        <div class="input-group">
            <span class="label-text">Verification Code</span>
            <div style="display: flex; gap: 10px; align-items: center;">
                <div class="input-box" style="flex: 1; margin-bottom: 0;">
                    <input type="text" id="captchaInput" name="captcha" class="van-field__control" placeholder="Enter Code" required>
                </div>
                
                <div id="captchaBox" onclick="generateCaptcha()">
                    <script>document.write(Math.floor(1000 + Math.random() * 9000));</script>
                </div>
            </div>
        </div>

        <div class="input-group">
            <span class="label-text">Invitation Code</span>
            <div class="input-box">
                <input name="ref_by" value="{{isset($ref_by) && !empty($ref_by) ? $ref_by : rand(1111,9999)}}" type="text" class="van-field__control" placeholder="Referral Code">
            </div>
        </div>

        <a href="{{route('login')}}" class="forgot">Already have an account? <span>Sign In</span></a>
        
        <button type="submit" class="btnsign">Create Account</button>
    </form>

    <div class="footer-note">
        <i class="bi bi-shield-check"></i> Rigel Terminal Encryption Active
    </div>
</div>

<script>
    function generateCaptcha() {
        const randomNo = Math.floor(1000 + Math.random() * 9000);
        document.getElementById("captchaBox").innerHTML = randomNo;
    }
</script>

</body>
@include('partials.preloader')
</html>