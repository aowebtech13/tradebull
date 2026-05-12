<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no">
    @php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
    <title>{{ $site_title }} | Bill History</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --volta-green: #82E02D;
            --deep-black: #0a0a0a;
            --card-bg: #141414;
            --text-gray: #b4b8d5;
            --border-color: #1f1f1f;
        }

        body {
            background-color: var(--deep-black) !important;
            font-family: 'Montserrat', sans-serif;
            color: #fff;
            margin: 0;
            padding-bottom: 30px;
        }

        /* Header matching VOLTA style */
        .page-header {
            padding: 15px 20px;
            background: #000;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 15px;
        }
        .page-header i { font-size: 1.2rem; color: var(--text-gray); cursor: pointer; }
        .page-header h1 { font-weight: 800; font-size: 1.1rem; letter-spacing: 1px; margin: 0; text-transform: uppercase; }
        .page-header h1::after { content: '.'; color: var(--volta-green); }

        /* Transaction List Container */
        .transaction-container {
            padding: 15px;
        }

        /* Individual Bill Item */
        .bill-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 12px;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: transform 0.2s ease;
        }

        .bill-card:active {
            transform: scale(0.98);
        }

        /* Top row: Reason and Icon */
        .bill-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .reason-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-circle {
            width: 40px;
            height: 40px;
            background: rgba(130, 224, 45, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--volta-green);
            font-size: 1.1rem;
        }

        .reason-text {
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.3px;
            max-width: 200px;
        }

        /* Middle row: Amount and Status */
        .bill-main {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }

        .amount-display {
            font-size: 1.2rem;
            font-weight: 900;
            color: var(--volta-green);
        }

        .status-badge {
            font-size: 0.65rem;
            font-weight: 800;
            background: rgba(130, 224, 45, 0.15);
            color: var(--volta-green);
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        /* Bottom row: Date */
        .bill-footer {
            border-top: 1px solid rgba(255,255,255,0.05);
            padding-top: 10px;
            display: flex;
            align-items: center;
            color: var(--text-gray);
            font-size: 0.7rem;
            font-weight: 500;
            gap: 6px;
        }

        .no-data {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-gray);
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="page-header">
        <i class="fa-solid fa-arrow-left" onclick="window.location.href='{{route('profile')}}'"></i>
        <h1>Bill History</h1>
    </div>

    <div class="transaction-container">
        @forelse(\App\Models\UserLedger::where('user_id', auth()->id())->orderByDesc('id')->get() as $element)
            <div class="bill-card">
                <div class="bill-top">
                    <div class="reason-box">
                        <div class="icon-circle">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <span class="reason-text">{{ strtoupper(str_replace('_', ' ', $element->reason)) }}</span>
                    </div>
                    <span class="status-badge">Completed</span>
                </div>

                <div class="bill-main">
                    <div class="amount-display">
                        {{ price($element->amount) }}
                    </div>
                </div>

                <div class="bill-footer">
                    <i class="fa-regular fa-clock"></i>
                    {{ $element->created_at->format('M d, Y • h:i A') }}
                </div>
            </div>
        @empty
            <div class="no-data">
                <i class="fa-solid fa-folder-open" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.2;"></i>
                <p>No transaction records found.</p>
            </div>
        @endforelse
    </div>

</body>
@include('partials.preloader')
</html>