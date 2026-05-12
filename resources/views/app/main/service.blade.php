<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no,viewport-fit=cover">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
        $site_logo = setting('photo'); 
    @endphp
    <title>{{ $site_title }} | Concierge</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --prime: #8BEE16; /* Institutional Gold */
            --bg: #080808;
            --surface: #121212;
            --dim: #a0a0a0;
            --border: rgba(229, 188, 52, 0.12);
            --up: #0ecb81;
            --font-ui: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg) !important;
            font-family: var(--font-ui);
            color: #fff;
            margin: 0;
            padding-bottom: 50px;
            -webkit-font-smoothing: antialiased;
        }

        /* --- Header --- */
        .page-title {
            padding: 25px 20px;
            background: linear-gradient(to bottom, rgba(229,188,52,0.05) 0%, transparent 100%);
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
            gap: 20px;
        }
        .page-title i { font-size: 1.2rem; color: var(--prime); cursor: pointer; }
        .page-title p { font-weight: 800; font-size: 1.1rem; letter-spacing: 1.5px; margin: 0; text-transform: uppercase; }

        /* --- Concierge Banner --- */
        .service-banner {
            margin: 20px 16px;
            padding: 30px 20px;
            background: var(--surface);
            border-radius: 24px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .service-banner::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(229,188,52,0.03) 0%, transparent 70%);
            pointer-events: none;
        }

        .service-banner img { 
            width: 65px; 
            height: 65px; 
            filter: grayscale(1) brightness(1.5) sepia(1) saturate(5) hue-rotate(-10deg);
        }
        
        .banner-text span { display: block; font-size: 0.9rem; color: #fff; font-weight: 400; line-height: 1.5; opacity: 0.9; }
        .banner-text p { margin: 10px 0 0; font-size: 11px; color: var(--prime); font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }

        /* --- List Section --- */
        .section-box { padding: 0 16px; }
        .list-title { font-size: 10px; font-weight: 800; color: var(--dim); margin: 25px 0 12px 4px; text-transform: uppercase; letter-spacing: 2px; }

        .service-item {
            background: var(--surface);
            border-radius: 20px;
            padding: 18px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            transition: 0.3s;
        }
        
        .service-item:active {
            transform: scale(0.98);
            background: rgba(229, 188, 52, 0.05);
        }

        .item-left { display: flex; align-items: center; gap: 18px; }
        .item-left .icon-box {
            width: 48px;
            height: 48px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--prime);
            font-size: 1.4rem;
        }

        .item-info p { margin: 0; font-size: 0.95rem; font-weight: 700; color: #fff; letter-spacing: 0.3px; }
        .item-info span { font-size: 0.75rem; color: var(--dim); font-weight: 500; }

        .btn-contact {
            background: var(--prime);
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(229, 188, 52, 0.2);
        }

        .arrow-icon { color: var(--border); font-size: 0.9rem; }

        /* Status Badge */
        .status-dot {
            width: 7px;
            height: 7px;
            background: var(--up);
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            box-shadow: 0 0 10px var(--up);
            vertical-align: middle;
        }
    </style>
</head>

<body>

    <div class="page-title">
        <i class="bi bi-chevron-left" onclick="window.location.href='{{route('dashboard')}}'"></i>
        <p>Rigel Concierge</p>
    </div>

    <div class="service-banner">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Support">
        <div class="banner-text">
            <span>Our institutional desk is available for real-time trade assistance.</span>
            <p><span class="status-dot"></span> Active: 09:00 - 19:00 (GMT+3)</p>
        </div>
    </div>

    <section class="section-box">
        <p class="list-title">Direct Terminal Support</p>
        
        <div class="service-item">
            <div class="item-left">
                <div class="icon-box"><i class="bi bi-telegram"></i></div>
                <div class="item-info">
                    <p>Telegram Official</p>
                    <span>Priority 1-on-1 Desk</span>
                </div>
            </div>
            <a href="#" class="btn-contact">Connect</a>
        </div>

        <p class="list-title">Network & Intelligence</p>

        <div class="service-item" onclick="window.location.href='#'">
            <div class="item-left">
                <div class="icon-box"><i class="bi bi-megaphone"></i></div>
                <div class="item-info">
                    <p>Rigel News Feed</p>
                    <span>Market updates & daily yield</span>
                </div>
            </div>
            <i class="bi bi-chevron-right arrow-icon"></i>
        </div>

        <div class="service-item" onclick="window.location.href='#'">
            <div class="item-left">
                <div class="icon-box"><i class="bi bi-people"></i></div>
                <div class="item-info">
                    <p>Global Exchange</p>
                    <span>Discuss with Rigel members</span>
                </div>
            </div>
            <i class="bi bi-chevron-right arrow-icon"></i>
        </div>

        <div class="service-item" onclick="window.location.href='#'">
            <div class="item-left">
                <div class="icon-box"><i class="bi bi-whatsapp"></i></div>
                <div class="item-info">
                    <p>WhatsApp Terminal</p>
                    <span>Secure legacy channel</span>
                </div>
            </div>
            <i class="bi bi-chevron-right arrow-icon"></i>
        </div>
    </section>
@include('app.main.bottom_nav', ['active' => ''])
</body>
</html>