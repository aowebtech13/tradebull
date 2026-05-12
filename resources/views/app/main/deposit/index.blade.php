<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
    @endphp
    <title>{{ $site_title }} | Asset Funding</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            font-family: 'Inter', sans-serif;
            margin: 0; padding: 0; color: var(--text-primary);
            padding-bottom: 50px;
        }

        /* --- Custom Header --- */
        .nav-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: var(--binance-black);
            border-bottom: 1px solid var(--binance-border);
            position: sticky; top: 0; z-index: 100;
        }
        .nav-header i { font-size: 1.2rem; }
        .nav-header span { font-weight: 700; font-size: 1rem; letter-spacing: 0.5px; }
        .record-btn { color: var(--binance-yellow); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }

        /* --- Account Overview --- */
        .balance-container {
            display: flex; gap: 12px; padding: 20px;
        }
        .mini-card {
            flex: 1; background: var(--binance-gray); padding: 16px;
            border-radius: 16px; border: 1px solid var(--binance-border);
        }
        .mini-card span { display: block; font-size: 0.6rem; color: var(--text-secondary); margin-bottom: 4px; text-transform: uppercase; font-weight: 600; }
        .mini-card b { font-size: 1rem; color: var(--text-primary); }

        /* --- Recharge Controls --- */
        .section-box { margin: 0 20px; }
        .label { font-size: 0.75rem; font-weight: 600; margin-bottom: 12px; display: block; color: var(--text-secondary); }

        .amount-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 24px;
        }
        .amount-item {
            background: var(--binance-gray); border: 1px solid var(--binance-border); padding: 14px 5px;
            border-radius: 12px; text-align: center; font-size: 0.9rem;
            font-weight: 700; cursor: pointer; transition: 0.2s;
        }
        .amount-item.active {
            background: rgba(252, 213, 53, 0.1);
            border-color: var(--binance-yellow);
            color: var(--binance-yellow);
        }

        .input-wrapper {
            background: var(--binance-gray); border-radius: 12px;
            border: 1px solid var(--binance-border); padding: 15px; display: flex;
            align-items: center; margin-bottom: 24px;
        }
        .input-wrapper span { color: var(--binance-yellow); font-weight: 800; margin-right: 12px; font-size: 1.1rem; }
        .input-wrapper input {
            background: transparent; border: none; color: #fff; width: 100%;
            font-size: 1.1rem; outline: none; font-weight: 700; font-family: 'Inter', sans-serif;
        }

        .select-wrapper {
            background: var(--binance-gray); border-radius: 12px;
            border: 1px solid var(--binance-border); padding: 15px; margin-bottom: 30px;
            display: flex; align-items: center;
        }
        .select-wrapper i { color: var(--binance-yellow); margin-right: 12px; }
        .select-wrapper select {
            background: transparent; border: none; color: #fff; width: 100%;
            outline: none; font-size: 0.9rem; font-weight: 600;
        }

        /* --- Action Button --- */
        .recharge-btn {
            width: 100%; background: var(--binance-yellow); color: #000;
            border: none; padding: 16px; border-radius: 12px;
            font-weight: 800; font-size: 0.95rem; text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(252, 213, 53, 0.2);
            cursor: pointer;
        }
        .recharge-btn:active { transform: scale(0.98); opacity: 0.9; }

        /* --- Footer Info --- */
        .reminder-box {
            margin-top: 30px; background: rgba(255,255,255,0.02);
            border-radius: 16px; padding: 16px; border: 1px dashed var(--binance-border);
        }
        .reminder-box h4 { margin: 0 0 10px; color: var(--binance-yellow); font-size: 0.8rem; display: flex; align-items: center; gap: 8px; }
        .reminder-box p { margin: 0; font-size: 0.7rem; color: var(--text-secondary); line-height: 1.6; }

        /* --- Global Loader --- */
        #loader {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.85); z-index: 1000;
            justify-content: center; align-items: center; flex-direction: column;
        }
        .spinner {
            width: 45px; height: 45px; border: 3px solid var(--binance-border);
            border-top: 3px solid var(--binance-yellow); border-radius: 50%;
            animation: spin 0.8s linear infinite; margin-bottom: 15px;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <div class="nav-header">
        <i class="fa-solid fa-chevron-left" onclick="window.history.back()"></i>
        <span>RECHARGE ASSETS</span>
        <div class="record-btn" onclick="window.location.href='{{route('recharge.history')}}'">History</div>
    </div>

    <div class="balance-container">
        <div class="mini-card">
            <span>Current Balance</span>
            <b>{{price(user()->balance)}}</b>
        </div>
        <div class="mini-card">
            <span>Total Funded</span>
            <b>{{price(\App\Models\Deposit::where('user_id', user()->id)->where('status', 'approved')->sum('amount'))}}</b>
        </div>
    </div>

    <section class="section-box">
        <span class="label">Choose Fast Amount</span>
        <div class="amount-grid">
            <div class="amount-item" onclick="setAmount(this, 10)">10</div>
            <div class="amount-item" onclick="setAmount(this, 50)">50</div>
            <div class="amount-item" onclick="setAmount(this, 100)">100</div>
            <div class="amount-item" onclick="setAmount(this, 200)">200</div>
            <div class="amount-item" onclick="setAmount(this, 300)">300</div>
            <div class="amount-item" onclick="setAmount(this, 500)">500</div>
            <div class="amount-item" onclick="setAmount(this, 1000)">1000</div>
        </div>

        <span class="label">Custom Amount</span>
        <div class="input-wrapper">
            <span>{{currency()}}</span>
            <input type="number" name="amount" id="amount-input" placeholder="Min. 10">
        </div>

        <span class="label">Payment Gateway</span>
        @php($oxapayMethod = \App\Models\PaymentMethod::where('channel','oxapay')->first())
        {{-- Remove gateway select to enforce single OxPay merchant flow (users pay once and for all) --}}
        @if($oxapayMethod)
            <input type="hidden" id="oxapay_channel_id" value="{{$oxapayMethod->id}}">
        @endif
        <div class="select-wrapper">
            <i class="fa-solid fa-building-columns"></i>
            <select name="channel" id="channel" disabled>
                @if($oxapayMethod)
                    <option value="{{$oxapayMethod->id}}" selected>{{$oxapayMethod->channel}}</option>
                @else
                    <option value="" selected>OxaPay not configured</option>
                @endif
            </select>
        </div>

        <button class="recharge-btn" onclick="deposit()">Confirm Deposit</button>


        <div class="reminder-box">
            <h4><i class="fa-solid fa-shield-halved"></i> DEPOSIT GUIDELINES
            </h4>
            <p>
                1.⁠ ⁠Minimum deposit: $10 per transaction. <br>
                2.⁠ ⁠All transactions are processed via our secure automated API gateway. <br>
                3.⁠ ⁠Funds are credited automatically once network confirmation is completed. <br>
                4.⁠ ⁠Please ensure payments are made from your registered account for seamless processing. <br>
                5.⁠ ⁠Typical processing time: 1–5 minutes (may vary depending on network conditions). <br>
                6.⁠ ⁠No manual verification or screenshot upload is required.
            </p>
        </div>
    </section>

    <div id="loader">
        <div class="spinner"></div>
        <p style="font-size: 0.75rem; letter-spacing: 2px; font-weight: 700; color: var(--binance-yellow);">SECURE GATEWAY LOADING...</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var l = document.getElementById('loader');
            if (l) l.style.display = 'none';
        });

        // If the user comes back from a failed payment initiation,
        // hide the loader so the toast/toastr can be seen.
        window.addEventListener('pageshow', function () {
            var l = document.getElementById('loader');
            if (l) l.style.display = 'none';
        });

        function setAmount(el, val) {

            document.querySelectorAll('.amount-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');
            document.getElementById('amount-input').value = val;
        }

        function deposit() {
            var amount = document.getElementById('amount-input').value;
            var channel = document.getElementById('oxapay_channel_id') ? document.getElementById('oxapay_channel_id').value : null;

            if (amount >= 10) {
                if (!channel) {
                    alert('OxaPay not configured');
                    return;
                }
                // Show loader only when navigation succeeds; hide immediately after return.
                document.getElementById('loader').style.display = 'flex';
                window.location.href = '{{url('siglepay/request')}}' + "/" + amount + "/" + channel;

            } else {
                alert('Minimum deposit required: 10 $');
            }
        }


    </script>
</body>
</html>

