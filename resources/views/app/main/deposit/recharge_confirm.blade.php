<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>{{ setting('site_name') ?? env('APP_NAME') }} | Deposit Confirm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{background:#0B0E11;color:#EAECEF;font-family:Inter,system-ui;margin:0;padding:0;display:flex;min-height:100vh;align-items:center;justify-content:center;}
        .card{width:92%;max-width:520px;background:#1E2329;border:1px solid #2B3139;border-radius:18px;padding:20px;}
        .title{font-weight:800;font-size:18px;margin-bottom:10px;}
        .pill{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:12px;margin:14px 0;}
        .pill .k{color:#848E9C;font-size:11px;font-weight:700;text-transform:uppercase;display:block;margin-bottom:6px;}
        .pill .v{font-size:24px;font-weight:900;}
        .btn{width:100%;background:#7CE10A;color:#000;border:none;border-radius:12px;padding:14px 16px;font-weight:900;cursor:pointer;text-transform:uppercase;margin-top:10px;}
        .btn.secondary{background:transparent;color:#7CE10A;border:1px solid #7CE10A;}
        .btn:active{transform:scale(.99);opacity:.9}
        .muted{color:#848E9C;font-size:13px;line-height:1.6;margin-top:12px;}
    </style>
</head>
<body>
<div class="card">
    <div class="title"><i class="fa-solid fa-credit-card" style="color:#7CE10A"></i> Confirm OxPay Amount</div>

    <div class="pill">
        <span class="k">Amount</span>
        <span class="v">{{ $amount ?? 0 }}</span>
    </div>

    <div class="muted">
        You are about to fund the wallet using your OxPay integration.
        After payment is confirmed on the blockchain/network, it will be credited automatically.
    </div>

    <button class="btn" onclick="window.location.href='{{ route('recharge.history') }}'">View Deposit History</button>
    <button class="btn secondary" onclick="window.location.href='{{ route('user.deposit') }}'">Back</button>
</div>
</body>
</html>

