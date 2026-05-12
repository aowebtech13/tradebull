<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
        $site_logo = setting('photo'); 
    @endphp
    <title>{{ $site_title }} | Order History</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --binance-yellow: #7CE10A;
            --binance-black: #0B0E11;
            --binance-gray: #1E2329;
            --binance-border: #2B3139;
            --text-primary: #EAECEF;
            --text-secondary: #848E9C;
            --binance-green: #0ECB81;
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        
        body {
            background-color: var(--binance-black) !important;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            color: var(--text-primary);
            padding-bottom: 90px;
        }

        /* --- Institutional Header --- */
        .page-title {
            height: 60px;
            padding: 0 16px;
            background: var(--binance-black);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--binance-border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .page-title p { font-weight: 700; font-size: 1.1rem; margin: 0; }
        .page-title p span { color: var(--binance-yellow); }

        /* --- Income Overview Card --- */
        .income-overview {
            width: 92%;
            margin: 16px auto;
            background: linear-gradient(135deg, #1e2329 0%, #0b0e11 100%);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--binance-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            position: relative;
            overflow: hidden;
        }
        .income-overview::after {
            content: '\f15a'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
            position: absolute; right: -10px; bottom: -10px; font-size: 4rem;
            color: var(--binance-yellow); opacity: 0.05; transform: rotate(-15deg);
        }

        .left-box { flex: 1; }
        .income-amount { 
            font-size: 1.6rem; 
            font-weight: 800; 
            color: var(--binance-yellow); 
            display: block;
        }
        .income-label { font-size: 0.65rem; color: var(--text-secondary); text-transform: uppercase; font-weight: 600; margin-top: 4px; }
        .today-stats { font-size: 0.8rem; margin-top: 12px; color: var(--text-primary); }
        .today-stats span { color: var(--binance-green); font-weight: 700; }

        .exis-img { width: 55px; height: auto; filter: drop-shadow(0 0 10px rgba(252, 213, 53, 0.2)); }

        /* --- Action Button --- */
        .action-btn-wrap { padding: 0 4%; margin-bottom: 24px; }
        .collect-btn {
            width: 100%;
            background: var(--binance-yellow);
            color: #000;
            border: none;
            height: 50px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(252, 213, 53, 0.2);
        }
        .collect-btn:active { transform: scale(0.98); opacity: 0.9; }

        /* --- Tabs --- */
        .custom-tabs { 
            display: flex; 
            padding: 0 16px; 
            border-bottom: 1px solid var(--binance-border); 
            margin-bottom: 8px;
        }
        .tab-item { 
            padding: 12px 16px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            color: var(--text-secondary); 
            position: relative;
        }
        .tab-item.active { color: var(--text-primary); }
        .tab-item.active::after {
            content: ""; position: absolute; bottom: -1px; left: 0;
            width: 100%; height: 2px; background: var(--binance-yellow);
        }

        /* --- Order Cards --- */
        .order-card {
            background: var(--binance-gray);
            margin: 12px 16px;
            border-radius: 14px;
            padding: 16px;
            border: 1px solid var(--binance-border);
        }
        .order-top { display: flex; gap: 14px; align-items: center; padding-bottom: 14px; border-bottom: 1px solid var(--binance-border); }
        .order-img img { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 1px solid #333; }
        
        .order-details { flex: 1; }
        .order-details .name { font-weight: 700; font-size: 0.9rem; margin: 0 0 5px 0; }
        .order-details p { font-size: 0.75rem; color: var(--text-secondary); margin: 3px 0; }
        .order-details span { color: var(--text-primary); font-weight: 600; }

        .order-bottom { 
            padding-top: 12px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        .order-bottom .time { font-size: 0.7rem; color: var(--text-secondary); }
        .status-badge { 
            background: rgba(14, 203, 129, 0.1); 
            color: var(--binance-green); 
            padding: 4px 12px; 
            border-radius: 6px; 
            font-size: 0.65rem; 
            font-weight: 700;
        }

        .empty-state { text-align: center; padding: 80px 0; color: var(--text-secondary); }
    </style>
</head>

<body>

    <div class="page-title">
        <p>Order <span>History</span></p>
        <div onclick="window.location.href='{{route('user.service')}}'">
            <i class="fa-solid fa-headset" style="color: var(--binance-yellow); font-size: 1.2rem;"></i>
        </div>
    </div>

    <div class="income-overview">
        <div class="left-box">
            <span class="income-amount">{{price(auth()->user()->receive_able_amount)}}</span>
            <p class="income-label">Accumulated Profit</p>
            <div class="today-stats">
                Daily Revenue: <span>+{{price(\App\Models\Purchase::where('user_id', auth()->user()->id)->where('status', 'active')->sum('daily_income'))}}</span>
            </div>
        </div>
        <img src="/green/order-processing-3d-icon-png-download-4098724.webp" class="exis-img">
    </div>

    <div class="action-btn-wrap">
        <button class="collect-btn" onclick="window.location.href='{{route('user.received.amount')}}'">
            <i class="fa-solid fa-bolt"></i> CLAIM DAILY REWARD
        </button>
    </div>

    <div class="custom-tabs">
        <div class="tab-item active">Running ({{ \App\Models\Purchase::where('user_id', auth()->id())->where('status', 'active')->count() }})</div>
        <div class="tab-item">Completed (0)</div>
    </div>

    <div class="order-list">
        @if(\App\Models\Purchase::where('user_id', auth()->id())->where('status', 'active')->count() > 0)
            @foreach(\App\Models\Package::whereIn('id', my_active_vips())->where('status', 'active')->get() as $element)
                @php $myPackage = \App\Models\Purchase::where('user_id', auth()->id())->where('package_id', $element->id)->where('status', 'active')->first(); @endphp
                
                <div class="order-card">
                    <div class="order-top">
                        <div class="order-img">
                            <img src="{{ asset($element->photo ?? '') }}">
                        </div>
                        <div class="order-details">
                            <p class="name">{{ $element->name ?? 'Mining Contract' }}</p>
                            <p>Staked: <span>{{ currency() }}{{ number_format($element->price, 2) }}</span></p>
                            <p>ROI: <span style="color: var(--binance-green);">+{{ number_format(($element->commission_with_avg_amount ?? 0) / ($element->validity ?? 1), 2) }}/day</span></p>
                        </div>
                    </div>
                    <div class="order-bottom">
                        <div class="time"><i class="fa-regular fa-clock"></i> Duration: {{ $element->validity }} Days</div>
                        @if($myPackage)
                            <div class="status-badge">Active ({{$myPackage->validity}}d left)</div>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <i class="fa-solid fa-box-open" style="font-size: 3.5rem; opacity: 0.2; margin-bottom: 15px; display: block;"></i>
                <p>No active mining contracts found.</p>
            </div>
        @endif
    </div>

    @include('app.main.bottom_nav', ['active' => 'order'])

</body>
</html>