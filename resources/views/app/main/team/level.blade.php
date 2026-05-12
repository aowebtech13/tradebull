<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
    @endphp
    <title>{{ $site_title }} | Level {{ $level ?? '' }} Details</title>
    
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
            padding: 0;
            color: var(--text-primary);
        }

        /* --- Institutional Header --- */
        .header {
            height: 60px;
            background: var(--binance-black);
            display: flex;
            align-items: center;
            padding: 0 16px;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--binance-border);
        }
        .header .back-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            font-size: 1.1rem;
            text-decoration: none;
            background: var(--binance-gray);
            border-radius: 8px;
        }
        .header .title {
            flex: 1;
            text-align: center;
            font-weight: 700;
            font-size: 0.95rem;
            margin-right: 32px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header .title span { color: var(--binance-yellow); }

        /* --- List View --- */
        .list-container {
            padding: 16px;
            min-height: calc(100vh - 60px);
        }

        .member-card {
            background: var(--binance-gray);
            border-radius: 12px;
            margin-bottom: 12px;
            padding: 16px;
            border: 1px solid var(--binance-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .member-info { flex: 1; }
        .member-info .phone {
            margin: 0 0 6px 0;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-primary);
            font-family: monospace;
        }
        .member-info .date {
            margin: 0;
            font-size: 0.7rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .member-status { text-align: right; }
        .member-status .balance {
            display: block;
            color: var(--binance-yellow);
            font-weight: 800;
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        /* --- Dynamic Badge Colors --- */
        .badge {
            font-size: 0.6rem;
            padding: 3px 10px;
            border-radius: 4px;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-block;
        }
        .badge-vip {
            background: rgba(14, 203, 129, 0.1);
            color: var(--binance-green);
            border: 1px solid rgba(14, 203, 129, 0.2);
        }
        .badge-standard {
            background: rgba(132, 142, 156, 0.1);
            color: var(--text-secondary);
            border: 1px solid var(--binance-border);
        }

        /* --- Empty State --- */
        .no-data {
            text-align: center;
            padding: 100px 20px;
            color: var(--text-secondary);
        }
        .no-data i {
            font-size: 4rem;
            color: var(--binance-gray);
            margin-bottom: 20px;
        }

        .end-text {
            text-align: center;
            font-size: 0.65rem;
            color: var(--binance-border);
            padding: 30px 0;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
    </style>
</head>
<body>

    <div class="header">
        <a href="{{route('user.team')}}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="title">LEVEL <span>{{$level}}</span> ROSTER</div>
    </div>

    <div class="list-container">
        @if(count($users) > 0)
            @foreach($users as $element)
                <div class="member-card">
                    <div class="member-info">
                        <div class="phone">
                            {{ substr($element->phone, 0, 4) }}****{{ substr($element->phone, -3) }}
                        </div>
                        <div class="date">
                            <i class="fa-regular fa-calendar"></i> 
                            {{ $element->created_at->format('M d, Y') }}
                        </div>
                    </div>
                    
                    <div class="member-status">
                        <span class="balance">{{price($element->balance)}}</span>
                        @if($element->investor == 1)
                            <span class="badge badge-vip">Active VIP</span>
                        @else
                            <span class="badge badge-standard">Standard</span>
                        @endif
                    </div>
                </div>
            @endforeach
            
            <div class="end-text">Registry Complete</div>
        @else
            <div class="no-data">
                <i class="fa-solid fa-users-viewfinder"></i>
                <p>No connections recorded at this level.</p>
            </div>
        @endif
    </div>

</body>
</html>