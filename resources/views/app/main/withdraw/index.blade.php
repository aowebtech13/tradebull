<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
    <title>{{ $site_title }} | Withdraw Funds</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --prime: #8BEE16; /* Institutional Gold */
            --bg-dark: #080808;
            --surface: #121212;
            --border: rgba(229, 188, 52, 0.15);
            --text-gray: #a0a0a0;
        }

        body {
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at top right, rgba(229, 188, 52, 0.05), transparent 40%);
            font-family: 'Outfit', sans-serif;
            margin: 0; padding: 0; color: #fff;
            padding-bottom: 50px;
        }

        /* Nav Header */
        .nav-header {
            display: flex; align-items: center; justify-content: space-between; padding: 18px 20px;
            background: rgba(8,8,8,0.95); backdrop-filter: blur(15px);
            position: sticky; top: 0; z-index: 100;
            border-bottom: 1px solid var(--border);
        }
        .nav-header .left-side { display: flex; align-items: center; }
        .nav-header i { font-size: 1.1rem; margin-right: 15px; color: var(--prime); cursor: pointer; }
        .nav-header span { font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; font-size: 0.95rem; }
        .record-btn { 
            color: var(--prime); font-size: 0.75rem; font-weight: 700; 
            text-decoration: none; border: 1px solid var(--border); 
            padding: 5px 15px; border-radius: 10px; text-transform: uppercase; 
        }

        .container { padding: 20px; max-width: 500px; margin: 0 auto; }

        /* Balance Grid */
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
        .stat-card { 
            background: var(--surface); border: 1px solid var(--border); 
            padding: 15px; border-radius: 18px; position: relative; overflow: hidden;
        }
        .stat-label { font-size: 0.65rem; color: var(--text-gray); text-transform: uppercase; margin-bottom: 5px; display: block; font-weight: 600; }
        .stat-value { font-size: 1.1rem; font-weight: 800; color: #fff; font-family: 'JetBrains Mono'; }

        /* Withdrawal Form */
        .form-section { 
            background: var(--surface); border-radius: 24px; 
            border: 1px solid var(--border); padding: 25px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.7rem; color: var(--prime); margin-bottom: 10px; text-transform: uppercase; font-weight: 800; }
        
        .input-box {
            background: #000; border: 1px solid var(--border); border-radius: 15px;
            display: flex; align-items: center; padding: 0 15px; transition: 0.3s;
        }
        .input-box:focus-within { border-color: var(--prime); box-shadow: 0 0 10px rgba(229, 188, 52, 0.1); }
        .currency-tag { color: var(--prime); font-weight: 800; margin-right: 10px; font-size: 1.1rem; font-family: 'JetBrains Mono'; }
        
        .input-box input {
            background: transparent; border: none; color: #fff; padding: 18px 5px;
            width: 100%; outline: none; font-size: 1rem; font-weight: 700; font-family: 'JetBrains Mono';
        }
        
        .fee-calc { font-size: 0.75rem; color: var(--text-gray); margin-top: 10px; display: flex; justify-content: space-between; padding: 0 5px; }
        .fee-calc b { color: var(--prime); }

        .btn-withdraw {
            width: 100%; background: var(--prime); color: #000;
            border: none; padding: 18px; border-radius: 15px;
            font-weight: 900; font-size: 1rem; margin-top: 15px;
            box-shadow: 0 8px 25px rgba(229, 188, 52, 0.2);
            cursor: pointer; text-transform: uppercase; letter-spacing: 1px;
        }

        /* Rules Section */
        .rules-card { 
            margin-top: 30px; background: rgba(229, 188, 52, 0.02); 
            border-radius: 20px; padding: 20px; border: 1px solid var(--border); 
        }
        .rules-title { font-size: 0.8rem; font-weight: 800; color: var(--prime); margin-bottom: 15px; display: flex; align-items: center; gap: 8px; text-transform: uppercase; }
        .rules-list { margin: 0; padding: 0; list-style: none; }
        .rules-list li { font-size: 0.75rem; color: #aaa; line-height: 1.6; margin-bottom: 10px; padding-left: 20px; position: relative; }
        .rules-list li::before { 
            content: '\f058'; font-family: "Font Awesome 6 Free"; font-weight: 900;
            position: absolute; left: 0; color: var(--prime); font-size: 0.75rem;
        }

        .eye-toggle { color: #444; cursor: pointer; padding: 10px; }
    </style>
</head>
<body>

    <div class="nav-header">
        <div class="left-side">
            <i class="fa-solid fa-chevron-left" onclick="window.location.href='{{route('dashboard')}}'"></i>
            <span>Withdraw Funds</span>
        </div>
        <a href="{{route('withdraw.history')}}" class="record-btn">Records</a>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Available</span>
                <div class="stat-value">{{price(user()->balance)}}</div>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total Paid Out</span>
                <div class="stat-value">{{price(\App\Models\Withdrawal::where('user_id', user()->id)->where('status', 'approved')->sum('amount'))}}</div>
            </div>
        </div>

        <form action="{{route('user.withdraw.request')}}" method="post" id="withdrawForm">
            @csrf
            <div class="form-section">
                <div class="form-group">
                    <label>Amount to Withdraw</label>
                    <div class="input-box">
                        <span class="currency-tag">$</span>
                        <input type="number" name="amount" id="amountInput" placeholder="0.00" min="220" required>
                    </div>
                    <div class="fee-calc">
                        <span>Withdrawal Fee: <b>15%</b></span>
                        <span id="receiveLabel">You get: <b>$0.00</b></span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Transaction Password</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock" style="margin-right: 12px; color: #444;"></i>
                        <input type="password" name="password" id="passInput" placeholder="Enter secure pin" required>
                        <i class="fa-solid fa-eye eye-toggle" onclick="togglePass()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-withdraw">Confirm Withdrawal</button>
            </div>
        </form>

        <div class="rules-card">
            <div class="rules-title"><i class="fa-solid fa-circle-info"></i> Withdrawal Guidelines</div>
            <ul class="rules-list">
                <li>Minimum deposit: $10 per transaction.</li>
                <li>All transactions are processed via our secure automated API gateway.</li>
                <li>Funds are credited automatically once network confirmation is completed.</li>
                <li>Please ensure payments are made from your registered account for seamless processing.</li>
                <li>Typical processing time: 1–5 minutes (may vary depending on network conditions).</li>
                <li>No manual verification or screenshot upload is required.</li>
            </ul>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('passInput');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        document.getElementById('amountInput').addEventListener('input', function(e) {
            const val = e.target.value;
            const receive = val > 0 ? (val * 0.85).toFixed(2) : '0.00';
            document.getElementById('receiveLabel').innerHTML = `You get: <b>$${receive}</b>`;
        });
    </script>

</body>
</html>