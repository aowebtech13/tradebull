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
    <title>{{ $site_title }} | Executive Rewards</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')
        <link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --prime: #8BEE16; /* Visionary Gold */
            --prime-glow: rgba(229, 188, 52, 0.3);
            --bg-dark: #080808;
            --surface: rgba(255, 255, 255, 0.05);
            --border: rgba(229, 188, 52, 0.2);
            --text-gray: #a0a0a0;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family:'Outfit', sans-serif; -webkit-tap-highlight-color: transparent; }

        body {
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at top right, #1a150a, transparent);
            color: #fff;
            min-height: 100vh;
            padding-bottom: 100px;
        }

        /* --- NAVIGATION --- */
        .page-title {
            padding: 20px;
            background: rgba(8, 8, 8, 0.8);
            backdrop-filter: blur(15px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .page-title p { font-weight: 800; font-size: 1.1rem; letter-spacing: 2px; text-transform: uppercase; margin: 0; }
        .page-title p span { color: var(--prime); }

        .history-btn {
            width: 40px; height: 40px; background: var(--surface); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid var(--border); cursor: pointer;
        }

        /* --- CONTENT --- */
        .content-wrap { padding: 25px 20px; }

        .redeem-card {
            background: linear-gradient(145deg, #141414, #080808);
            border-radius: 24px;
            padding: 40px 20px;
            border: 1px solid var(--border);
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .redeem-icon {
            font-size: 3.5rem;
            color: var(--prime);
            margin-bottom: 20px;
            filter: drop-shadow(0 0 15px var(--prime-glow));
        }

        .redeem-card h2 {
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .redeem-card p {
            color: var(--text-gray);
            font-size: 0.9rem;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* --- INPUT BOX --- */
        .input-group {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }
        .input-group:focus-within {
            border-color: var(--prime);
            background: rgba(229, 188, 52, 0.05);
        }

        .input-group i { color: var(--prime); font-size: 1.2rem; }

        .input-group input {
            background: transparent;
            border: none;
            color: #fff;
            width: 100%;
            font-size: 1rem;
            font-weight: 600;
            outline: none;
            text-transform: uppercase;
        }
        .input-group input::placeholder { color: #555; text-transform: none; }

        /* --- ACTION BUTTON --- */
        .btn-redeem {
            width: 100%;
            background: var(--prime);
            color: #000;
            border: none;
            padding: 18px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            box-shadow: 0 10px 20px var(--prime-glow);
        }
        .btn-redeem:active { transform: scale(0.96); }

        .telegram-note {
            margin-top: 25px;
            padding: 15px;
            border-radius: 16px;
            background: rgba(229, 188, 52, 0.05);
            border: 1px dashed var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .telegram-note p {
            font-size: 0.75rem;
            color: var(--prime);
            margin: 0;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* --- POPUP OVERLAY --- */
        .overlay { 
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.9); z-index: 1000; display: none; 
            backdrop-filter: blur(8px);
        }
        .ex { 
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 85%; max-width: 350px; background: #111; border-radius: 30px; z-index: 1001; 
            display: none; text-align: center; padding: 30px 20px; 
            border: 1px solid var(--border);
        }
        .ex img { width: 120px; margin-bottom: 20px; }
        .ex h3.ccon { color: var(--prime); font-weight: 800; font-size: 1.2rem; margin-bottom: 10px; }
        .ex h3.ttik { font-size: 2.2rem; font-weight: 800; margin-bottom: 25px; color: #fff; }
        .takeIt {
            display: block; background: var(--prime); color: #000;
            padding: 16px; border-radius: 14px; text-decoration: none;
            font-weight: 800; text-transform: uppercase;
        }
    </style>
</head>

<body>

    <div class="page-title">
        <p>Vault <span>Rewards</span></p>
        <div class="history-btn" onclick="window.location.href='{{route('history')}}'">
            <i class="fa-solid fa-clock-rotate-left" style="color: var(--prime);"></i>
        </div>
    </div>

    <div class="content-wrap">
        <div class="redeem-card">
            <i class="fa-solid fa-crown redeem-icon"></i>
            <h2>Executive Claim</h2>
            <p>Decrypt your exclusive voucher code to inject liquid capital directly into your ecosystem wallet.</p>

            <div class="input-group">
                <i class="fa-solid fa-key"></i>
                <input type="text" name="client" placeholder="Enter Authentication Code" id="giftCode" autocomplete="off">
            </div>

            <button onclick="toClient()" class="btn-redeem" id="mainRedeemBtn">
                <i class="fa-solid fa-bolt-lightning"></i> Claim Assets
            </button>
        </div>

        <div class="telegram-note">
            <i class="fa-brands fa-telegram" style="color: var(--prime); font-size: 1.2rem;"></i>
            <p>MONITOR TELEGRAM FOR DAILY LIQUIDITY CODES</p>
        </div>
    </div>

    @include('app.main.bottom_nav')

    <?php $bonus = \App\Models\Bonus::where('status', 'active')->first(); ?>
    <div class="overlay" onclick="closePop()"></div>
    <div class="ex">
        <i class="fa-solid fa-circle-check" style="font-size: 4rem; color: var(--prime); margin-bottom: 15px;"></i>
        <h3 class="ccon">AUTHENTICATED!</h3>
        <h3 class="ttik">{{currency()}}{{($bonus ? $bonus->amount : 0)}}</h3>
        <a href="javascript:void(0)" class="takeIt" onclick="getClaiemCode()">Credit My Wallet</a>
    </div>

    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script>
        function closePop(){
            $('.overlay, .ex').fadeOut(300);
        }

        function toClient(){
            let cliem = $('input[name="client"]').val();
            let btn = $('#mainRedeemBtn');

            if (cliem == ''){
                alert('Access Denied: Please enter a valid security code.');
                return;
            }

            btn.html('<i class="fa-solid fa-circle-notch fa-spin"></i> Verifying...').prop('disabled', true);

            $.ajax({
                type:'GET',
                url:'{{url("submit-bonus-check")}}/'+cliem,
                success:function(data){
                    if (data.status == true){
                        $('.overlay, .ex').fadeIn(300);
                        btn.html('<i class="fa-solid fa-bolt-lightning"></i> Claim Assets').prop('disabled', false);
                    } else {
                        alert(data.message);
                        btn.html('<i class="fa-solid fa-bolt-lightning"></i> Claim Assets').prop('disabled', false);
                        $('input[name="client"]').val('');
                    }
                },
                error: function() {
                    btn.html('<i class="fa-solid fa-bolt-lightning"></i> Claim Assets').prop('disabled', false);
                    alert('System Error: Connection unstable.');
                }
            });
        }

        function getClaiemCode(){
            let cliem = $('input[name="client"]').val();
            $('.takeIt').html('<i class="fa-solid fa-spinner fa-spin"></i> Processing...');

            $.ajax({
                type:'GET',
                url:'{{url("submit-bonus-amount")}}/'+cliem,
                success:function(data){
                    alert(data.message);
                    $('.takeIt').text('Credit My Wallet');
                    closePop();
                    $('input[name="client"]').val('');
                    window.location.reload();
                }
            });
        }
    </script>
</body>
</html>