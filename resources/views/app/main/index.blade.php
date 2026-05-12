<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no,viewport-fit=cover">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
        $site_logo = setting('photo'); 
    @endphp
    <title>{{ $site_title }} | Executive Terminal</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --prime: #8BEE16; /* Visionary Gold */
            --prime-glow: rgba(229, 188, 52, 0.2);
            --bg-dark: #080808;
            --surface: #121212;
            --border: rgba(229, 188, 52, 0.15);
            --text-primary: #ffffff;
            --text-secondary: #a0a0a0;
            --pos-green: #0ecb81;
        }

        body {
            background-color: var(--bg-dark) !important;
            background-image: radial-gradient(circle at top right, #1a150a, transparent);
            font-family: 'Outfit', sans-serif;
            color: var(--text-primary);
            margin: 0;
            padding-bottom: 100px;
        }

        /* --- Institutional Header --- */
        .page-title {
            padding: 18px 20px;
            background: rgba(8, 8, 8, 0.95);
            backdrop-filter: blur(20px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .page-title p { 
            font-weight: 800; 
            font-size: 1.1rem; 
            letter-spacing: 1px; 
            margin: 0; 
            text-transform: uppercase;
        }
        .page-title p span { color: var(--prime); }

        .header-icons i {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-left: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .header-icons i:hover { color: var(--prime); }

        /* --- Banner Section --- */
        .swiper-wrap { padding: 15px; }
        .promo-banner {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.8);
            border: 1px solid var(--border);
            display: block;
        }

        /* --- Executive Balance Display --- */
        .balance-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding: 0 15px;
            margin-bottom: 25px;
        }
        .balance-card {
            background: linear-gradient(145deg, #161616, #0d0d0d);
            padding: 22px 16px;
            border-radius: 20px;
            border: 1px solid var(--border);
            position: relative;
        }
        .balance-card .l-til {
            font-size: 0.65rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1.2px;
            margin-bottom: 10px;
        }
        .balance-card .amou {
            font-size: 1.25rem;
            font-weight: 800;
            margin: 0;
            color: #fff;
            font-family: 'JetBrains Mono', monospace;
        }

        /* --- Fast Action Grid --- */
        .nav-wrap {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: var(--surface);
            margin: 0 15px 30px;
            border-radius: 20px;
            padding: 4px;
            border: 1px solid var(--border);
        }
        .nav-item {
            padding: 18px 5px;
            text-align: center;
            border-radius: 16px;
            transition: 0.2s;
        }
        .nav-item:active { background: rgba(229, 188, 52, 0.1); }
        .nav-item i { 
            font-size: 1.3rem; 
            color: var(--prime); 
            margin-bottom: 8px; 
            display: block; 
        }
        .nav-item p { font-size: 0.65rem; font-weight: 800; margin: 0; color: #fff; text-transform: uppercase; letter-spacing: 0.5px; }

        /* --- Asset List Design --- */
        .section-header {
            padding: 0 20px;
            margin-bottom: 15px;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .list-product {
            background: var(--surface);
            margin: 0 15px 12px;
            padding: 16px;
            border-radius: 20px;
            border: 1px solid rgba(229,188,52,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.3s;
        }
        .list-product:hover { border-color: var(--border); }

        .product-main { display: flex; align-items: center; gap: 15px; }
        .product-img img { 
            width: 48px; height: 48px; 
            border-radius: 12px; 
            background: #000;
            border: 1px solid var(--border);
            object-fit: cover;
        }
        .product-meta .title { 
            font-size: 0.95rem; 
            font-weight: 700; 
            margin: 0 0 4px 0; 
        }
        .product-meta .sub { 
            font-size: 0.7rem; 
            color: var(--text-secondary); 
            margin: 0; 
            font-weight: 500;
        }

        .product-stats { text-align: right; }
        .stats-price { 
            display: block; 
            font-weight: 800; 
            font-size: 1rem; 
            color: #fff; 
            font-family: 'JetBrains Mono';
            margin-bottom: 2px;
        }
        .stats-yield { 
            font-size: 0.7rem; 
            color: var(--pos-green); 
            font-weight: 800; 
        }

        .btn-action {
            background: var(--prime);
            color: #000;
            border: none;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.65rem;
            font-weight: 900;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(229, 188, 52, 0.2);
        }
        .btn-sold-out { 
            background: rgba(255,255,255,0.05); 
            color: var(--text-secondary); 
            box-shadow: none; 
            border: 1px solid rgba(255,255,255,0.1);
        }

    </style>
</head>

<body>

    <div id="app">
        <div class="page-title">
            <p>StopLose<span>Xrp</span></p>
            <div class="header-icons">
                
                {{-- Elfsight Website Translator --}}
                <div class="elfsight-app-f4aad9a2-e6ce-4d12-95a8-b19bf291c369" data-elfsight-app-lazy></div>
            </div>
            <script src="https://elfsightcdn.com/platform.js" async></script>
        </div>

        <div class="swiper-wrap">
            <img class="promo-banner" src="https://res.cloudinary.com/dqi7g7lky/image/upload/v1778130152/WhatsApp_Image_2026-05-06_at_05.52.42_qri0lq.jpg" alt="Institutional Promo">
        </div>

        @php $tWithdraw = \App\Models\Withdrawal::where('user_id', auth()->user()->id)->where('status', 'approved')->sum('amount'); @endphp

        <div class="balance-container">
            <div class="balance-card">
                <p class="l-til">Liquidity Vault</p>
                <p class="amou">{{currency()}}{{number_format(auth()->user()->balance, 2)}}</p>
            </div>
            <div class="balance-card">
                <p class="l-til">Historical PNL</p>
                <p class="amou">{{currency()}}{{number_format($tWithdraw, 2)}}</p>
            </div>
        </div>

        <div class="nav-wrap">
            <div class="nav-item" onclick="window.location.href='{{route('user.deposit')}}'">
                <i class="fa-solid fa-circle-plus"></i>
                <p>Deposit</p>
            </div>
            <div class="nav-item" onclick="window.location.href='{{route('user.withdraw')}}'">
                <i class="fa-solid fa-receipt"></i>
                <p>withdraw</p>
            </div>
            <div class="nav-item" onclick="window.location.href='{{route('exchange')}}'">
                <i class="fa-solid fa-vault"></i>
                <p>Vault</p>
            </div>
            <div class="nav-item" onclick="window.location.href='{{route('user.service')}}'">
                <i class="fa-solid fa-headset"></i>
                <p>Support</p>
            </div>
        </div>

        <div class="section-header">
            <span>Market Directives</span>
            <span style="color: var(--prime); font-size: 0.6rem; letter-spacing: 0;">TERMINAL ACCESS <i class="fa-solid fa-chevron-right" style="font-size: 0.5rem;"></i></span>
        </div>

        <section class="asset-list">
            @foreach(\App\Models\Package::where('status', 'active')->get() as $key=>$element)
                @php $myPackage = \App\Models\Purchase::where('user_id', user()->id)->where('package_id', $element->id)->where('status', 'active')->first(); @endphp
                
                <div class="list-product">
                    <div class="product-main">
                        <div class="product-img">
                            <img src="{{asset($element->photo)}}">
                        </div>
                        <div class="product-meta">
                            <p class="title">{{$element->name}}</p>
                            <p class="sub">Period: {{$element->validity}} Days</p>
                        </div>
                    </div>

                    <div class="product-stats">
                        <span class="stats-price">{{currency()}}{{number_format($element->price, 0)}}</span>
                        <span class="stats-yield">+{{ number_format(($element->commission_with_avg_amount / $element->validity), 2) }} ROI</span>
                        <br>
                        @if($myPackage)
                            <button class="btn-action btn-sold-out">Active</button>
                        @else
                            <button onclick="window.location.href='{{route('purchase.confirmation', $element->id)}}'" class="btn-action">
                                Invest
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>

        @include('app.main.bottom_nav', ['active' => 'home'])
    </div>
</body>
</html>