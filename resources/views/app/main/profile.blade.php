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
    <title>{{ $site_title }} | Profile</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --bg-main: #06080a;
        --card-bg: #11141b;
        --accent-gold: #f3ba2f; 
        --accent-success: #0ecb81;
        --accent-danger: #f6465d;
        --text-secondary: #848e9c;
        --border-color: rgba(255, 255, 255, 0.08);
    }

    * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

    body { 
        background-color: var(--bg-main) !important; 
        color: #eaecef; 
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding-bottom: 100px;
    }

    /* --- App Header --- */
    .app-header {
        padding: 25px 20px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .user-info-box { display: flex; align-items: center; gap: 12px; }
    
    .avatar-wrapper {
        width: 50px;
        height: 50px;
        background: linear-gradient(45deg, var(--accent-gold), #1e2329);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #000;
        font-weight: 700;
        border: 2px solid var(--bg-main);
        box-shadow: 0 0 0 1px var(--accent-gold);
    }

    .vip-badge {
        background: rgba(243, 186, 47, 0.15);
        color: var(--accent-gold);
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid rgba(243, 186, 47, 0.2);
    }

    /* --- Wallet Hero --- */
    .wallet-hero {
        background: linear-gradient(135deg, #1e2329 0%, #0b0e11 100%);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 24px;
        margin: 0 16px 20px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.5);
    }

    .balance-main { font-size: 30px; font-weight: 700; letter-spacing: -0.5px; margin: 4px 0; }
    .label-small { color: var(--text-secondary); font-size: 11px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }

    /* --- Action Grid --- */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .action-btn {
        text-decoration: none !important;
        text-align: center;
    }

    .icon-circle {
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        color: var(--accent-gold);
        font-size: 20px;
        transition: 0.2s;
    }
    .action-btn:active .icon-circle { background: var(--accent-gold); color: #000; }

    /* --- Stats Grid --- */
    .stats-container { padding: 0 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    
    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        padding: 16px;
        border-radius: 16px;
    }
    .stat-card .val { font-size: 15px; font-weight: 700; margin-top: 4px; display: block; }

    /* --- Menu List --- */
    .menu-list {
        margin: 20px 16px;
        background: var(--card-bg);
        border-radius: 20px;
        padding: 6px;
        border: 1px solid var(--border-color);
    }

    .menu-item {
        display: flex;
        align-items: center;
        padding: 14px 12px;
        color: #fff !important;
        text-decoration: none !important;
        border-radius: 12px;
        transition: 0.2s;
    }

    .menu-item:active { background: rgba(255,255,255,0.05); }

    .menu-icon {
        width: 34px;
        height: 34px;
        background: rgba(243, 186, 47, 0.08);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-gold);
        margin-right: 14px;
        font-size: 16px;
    }

    .menu-label { flex-grow: 1; font-size: 14px; font-weight: 500; }
    .chevron { color: var(--text-secondary); font-size: 12px; }

    /* --- Logout --- */
    .logout-btn {
        margin: 20px 16px;
        background: rgba(246, 70, 93, 0.05);
        color: var(--accent-danger);
        padding: 16px;
        border-radius: 16px;
        text-align: center;
        font-weight: 700;
        text-decoration: none !important;
        display: block;
        border: 1px solid rgba(246, 70, 93, 0.1);
        font-size: 15px;
    }
</style>

<div class="dashboard-wrapper">
    <div class="app-header">
        <div class="user-info-box">
            <div class="avatar-wrapper">
                {{ substr(user()->email, 0, 1) }}
            </div>
            <div>
                <div class="label-small">Account ID</div>
                <div style="font-weight: 700; font-size: 17px;">{{ user()->email }}</div>

            </div>
        </div>
        <div class="vip-badge">
            <i class="bi bi-shield-check me-1"></i> VIP {{user()->level ?? '1'}}
        </div>
    </div>

    <div class="wallet-hero">
        <div class="row align-items-end">
            <div class="col-7">
                <div class="label-small">Wallet Balance</div>
                <div class="balance-main">{{price(user()->balance)}}</div>
                <div style="color: var(--accent-success); font-size: 12px; font-weight: 600;">
                    <i class="bi bi-shield-lock-fill me-1"></i> Secured Assets
                </div>
            </div>
            <div class="col-5 text-end">
                <div class="label-small">Total Profits</div>
                <div style="font-size: 18px; font-weight: 700; color: var(--accent-gold);">
                    
                </div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="{{route('user.deposit')}}" class="action-btn">
                <div class="icon-circle"><i class="bi bi-wallet2"></i></div>
                <div class="label-small">Deposit</div>
            </a>
            <a href="{{route('user.withdraw')}}" class="action-btn">
                <div class="icon-circle"><i class="bi bi-cash-stack"></i></div>
                <div class="label-small">Withdraw</div>
            </a>
            <a href="{{route('history')}}" class="action-btn">
                <div class="icon-circle"><i class="bi bi-journal-text"></i></div>
                <div class="label-small">Log</div>
            </a>
            <a href="{{route('user.bank.create')}}" class="action-btn">
                <div class="icon-circle"><i class="bi bi-bank"></i></div>
                <div class="label-small">Connect Wallet</div>
            </a>
        </div>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <div class="label-small"><i class="bi bi-arrow-down-circle me-1 text-success"></i> Total Deposit</div>
            <span class="val">{{price(\App\Models\Deposit::where('user_id', user()->id)->where('status', 'approved')->sum('amount'))}}</span>
        </div>
        <div class="stat-card">
            <div class="label-small"><i class="bi bi-arrow-up-circle me-1 text-danger"></i> Total Withdraw</div>
            <span class="val">{{price(\App\Models\Withdrawal::where('user_id', user()->id)->where('status', 'approved')->sum('amount'))}}</span>
        </div>
    </div>

    <div class="menu-list">
        <a href="{{route('user.change.password')}}" class="menu-item">
            <div class="menu-icon"><i class="bi bi-person-gear"></i></div>
            <div class="menu-label">Security</div>
            <i class="bi bi-chevron-right chevron"></i>
        </a>
        <a href="{{route('user.change.tpassword')}}" class="menu-item">
            <div class="menu-icon"><i class="fa-solid fa-lock"></i></div>
            <div class="menu-label">Transaction Password</div>
            <i class="bi bi-chevron-right chevron"></i>
        </a>
        <a href="{{route('user.service')}}" class="menu-item">
            <div class="menu-icon"><i class="bi bi-chat-dots"></i></div>
            <div class="menu-label">Online Service</div>
            <i class="bi bi-chevron-right chevron"></i>
        </a>
        <a href="{{route('ordered')}}" class="menu-item">
            <div class="menu-icon"><i class="fa-notdog fa-solid fa-list"></i></div>
            <div class="menu-label">Ordered</div>
            <i class="bi bi-chevron-right chevron"></i>
        </a>
        <a href="/app-download" class="menu-item">
            <div class="menu-icon"><i class="fa-solid fa-mobile-screen"></i></div>
            <div class="menu-label">APP</div>
            <i class="bi bi-chevron-right chevron"></i>
        </a>
    </div>

    <a href="{{route('logout')}}" class="logout-btn">
        <i class="bi bi-door-open me-2"></i> Log Out Account
    </a>
</div>

@include('app.main.bottom_nav', ['active' => 'mine'])

</body>
</html>