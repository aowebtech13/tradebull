<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no,viewport-fit=cover">
    @php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
    <title>{{ $site_title }} | Withdrawal History</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --prime: #8BEE16; /* Institutional Gold */
            --bg-dark: #080808;
            --surface: #121212;
            --border: rgba(229, 188, 52, 0.15);
            --text-dim: #a0a0a0;
            --up: #0ecb81;
            --down: #ff4d4d;
            --warn: #ffcc00;
        }

        body {
            background-color: var(--bg-dark) !important;
            font-family: 'Outfit', sans-serif;
            color: #fff;
            margin: 0;
            padding-bottom: 30px;
        }

        /* --- Header matching Executive Terminal --- */
        .page-header {
            padding: 18px 20px;
            background: rgba(8, 8, 8, 0.95);
            backdrop-filter: blur(15px);
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
            gap: 15px;
        }
        .page-header i { font-size: 1.1rem; color: var(--prime); cursor: pointer; }
        .page-header h1 { 
            font-weight: 800; 
            font-size: 1rem; 
            letter-spacing: 1px; 
            margin: 0; 
            text-transform: uppercase; 
        }
        .page-header h1 span { color: var(--prime); }

        .list-container { padding: 15px; max-width: 500px; margin: 0 auto; }

        /* --- Institutional Log Cards --- */
        .record-card {
            background: var(--surface);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid var(--border);
            transition: transform 0.2s;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .record-card:active { transform: scale(0.98); }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .info-group { display: flex; align-items: center; gap: 14px; }

        .icon-circle {
            width: 44px;
            height: 44px;
            background: rgba(229, 188, 52, 0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--prime);
            font-size: 1.1rem;
        }

        .label-small {
            font-size: 0.6rem;
            color: var(--text-dim);
            text-transform: uppercase;
            font-weight: 800;
            display: block;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .amount-display {
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
            font-family: 'JetBrains Mono';
        }

        /* Status Indicators */
        .status-badge {
            font-size: 0.6rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .st-success { color: var(--up); background: rgba(14, 203, 129, 0.1); border: 1px solid rgba(14, 203, 129, 0.2); }
        .st-pending { color: var(--warn); background: rgba(255, 204, 0, 0.1); border: 1px solid rgba(255, 204, 0, 0.2); }
        .st-failed { color: var(--down); background: rgba(255, 77, 77, 0.1); border: 1px solid rgba(255, 77, 77, 0.2); }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid rgba(229, 188, 52, 0.08);
        }

        .date-val {
            font-size: 0.7rem;
            color: var(--text-dim);
            font-family: 'JetBrains Mono';
        }

        .withdrawal-tag {
            font-size: 0.6rem;
            color: var(--prime);
            font-weight: 800;
            background: rgba(229, 188, 52, 0.1);
            padding: 3px 10px;
            border-radius: 6px;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    <div class="page-header">
        <div onclick="window.location.href='{{route('user.withdraw')}}'">
            <i class="fa-solid fa-arrow-left"></i>
        </div>
        <h1>Withdrawal<span>Log</span></h1>
    </div>

    <div class="list-container">
        @forelse(\App\Models\Withdrawal::where('user_id', user()->id)->orderByDesc('id')->get() as $element)
            <div class="record-card">
                <div class="card-header">
                    <div class="info-group">
                        <div class="icon-circle">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <div>
                            <span class="label-small">Settlement Value</span>
                            <div class="amount-display">{{price($element->amount)}}</div>
                        </div>
                    </div>

                    @if($element->status == 'rejected')
                        <span class="status-badge st-failed">Rejected</span>
                    @elseif($element->status == 'approved')
                        <span class="status-badge st-success">Completed</span>
                    @elseif($element->status == 'pending')
                        <span class="status-badge st-pending">Queued</span>
                    @endif
                </div>

                <div class="card-footer">
                    <span class="date-val">
                        <i class="fa-regular fa-calendar-check" style="margin-right: 5px; opacity: 0.6;"></i>
                        {{$element->created_at}}
                    </span>
                    <span class="withdrawal-tag">Payout</span>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 50px 20px; color: var(--text-dim);">
                <i class="fa-solid fa-folder-open" style="font-size: 2rem; margin-bottom: 15px; opacity: 0.2;"></i>
                <p style="font-size: 0.8rem; font-weight: 600;">No institutional records found.</p>
            </div>
        @endforelse
    </div>

</body>
@include('partials.preloader')
</html>