<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
    @endphp
    <title>{{ $site_title }} | Affiliate Center</title>
    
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
            padding-bottom: 90px;
            color: var(--text-primary);
        }

        /* --- Header --- */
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

        /* --- Global Stats Card --- */
        .team-stats-card {
            width: 92%;
            margin: 16px auto;
            background: linear-gradient(135deg, #1e2329 0%, #0b0e11 100%);
            border-radius: 16px;
            padding: 24px 16px;
            border: 1px solid var(--binance-border);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }
        .stats-grid { display: flex; justify-content: space-around; align-items: center; text-align: center; }
        .stat-item h3 { font-size: 1.4rem; color: var(--binance-yellow); margin: 0; font-weight: 800; }
        .stat-item p { font-size: 0.65rem; color: var(--text-secondary); margin-top: 6px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }
        .stat-divider { width: 1px; height: 35px; background: var(--binance-border); }

        /* --- Referral Section --- */
        .invite-section {
            width: 92%;
            margin: 0 auto 20px;
            background: var(--binance-gray);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--binance-border);
        }
        .invite-label { font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 12px; display: block; font-weight: 600; }
        
        .invite-link-box {
            background: var(--binance-black);
            border: 1px dashed var(--binance-border);
            padding: 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            cursor: pointer;
        }
        .invite-link-box span { font-size: 0.75rem; color: var(--text-primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; font-family: monospace; }
        .copy-icon { color: var(--binance-yellow); font-size: 1.1rem; margin-left: 10px; }

        /* --- Level Progress Cards --- */
        .level-card {
            width: 92%;
            margin: 0 auto 12px;
            background: var(--binance-gray);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--binance-border);
        }
        .level-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .level-title { display: flex; align-items: center; gap: 10px; }
        .level-title i { font-size: 1.5rem; color: var(--binance-yellow); }
        .level-title span { font-weight: 700; font-size: 0.95rem; }
        .rebate-badge { background: rgba(14, 203, 129, 0.1); color: var(--binance-green); padding: 3px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; }
        
        .level-stats { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 12px; 
            background: var(--binance-black); 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 12px;
        }
        .l-stat small { font-size: 0.6rem; color: var(--text-secondary); display: block; margin-bottom: 2px; text-transform: uppercase; }
        .l-stat b { font-size: 0.95rem; color: var(--text-primary); }

        .view-btn {
            display: block;
            background: var(--binance-border);
            color: var(--text-primary);
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }
        .view-btn:active { background: var(--binance-yellow); color: #000; }

        /* --- Rules/Summary --- */
        .rules-box { width: 92%; margin: 24px auto; padding: 16px; background: rgba(252, 213, 53, 0.03); border-radius: 12px; border: 1px solid rgba(252, 213, 53, 0.1); }
        .rules-box h4 { font-size: 0.85rem; color: var(--binance-yellow); margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px; }
        .rules-box p { font-size: 0.75rem; color: var(--text-secondary); line-height: 1.6; margin: 6px 0; }
        .rules-box b { color: var(--text-primary); }

    </style>
</head>

<body>

    <div class="page-title">
        <p>Affiliate <span>Center</span></p>
        <div onclick="window.location.href='{{route('user.service')}}'">
            <i class="fa-solid fa-headset" style="color: var(--binance-yellow);"></i>
        </div>
    </div>

    <div class="team-stats-card">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>{{$team_size}}</h3>
                <p>Team Size</p>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <h3>{{price($levelTotalCommission1 + $levelTotalCommission2 + $levelTotalCommission3)}}</h3>
                <p>Total Bonus</p>
            </div>
        </div>
    </div>

    <div class="invite-section">
        <span class="invite-label">Invite Friends to Earn Rewards</span>
        <div class="invite-link-box" onclick="copyLink('{{url('account/create').'?inviteCode='.auth()->user()->ref_id}}')">
            <span>{{url('account/create').'?inviteCode='.auth()->user()->ref_id}}</span>
            <i class="fa-regular fa-copy copy-icon"></i>
        </div>
        <div class="invite-link-box" onclick="copyLink('{{auth()->user()->ref_id}}')">
            <span style="letter-spacing: 1px; font-weight: 700;">Referral Code: {{auth()->user()->ref_id}}</span>
            <i class="fa-solid fa-share-nodes copy-icon"></i>
        </div>
    </div>

    <div class="level-card">
        <div class="level-header">
            <div class="level-title">
                <i class="fa-solid fa-users-gear"></i>
                <span>Direct Team</span>
            </div>
            <span class="rebate-badge">{{$rebate->interest_commission1}}% Rebate</span>
        </div>
        <div class="level-stats">
            <div class="l-stat">
                <small>Active Members</small>
                <b>{{$first_level_users->count()}}</b>
            </div>
            <div class="l-stat">
                <small>Bonus Earned</small>
                <b>{{price($levelTotalCommission1)}}</b>
            </div>
        </div>
        <a href="{{route('team.level', 1)}}" class="view-btn">MANAGE TEAM</a>
    </div>

    <div class="level-card">
        <div class="level-header">
            <div class="level-title">
                <i class="fa-solid fa-users-viewfinder"></i>
                <span>Level 2 Team</span>
            </div>
            <span class="rebate-badge">{{$rebate->interest_commission2}}% Rebate</span>
        </div>
        <div class="level-stats">
            <div class="l-stat">
                <small>Active Members</small>
                <b>{{$second_level_users->count()}}</b>
            </div>
            <div class="l-stat">
                <small>Bonus Earned</small>
                <b>{{price($levelTotalCommission2)}}</b>
            </div>
        </div>
        <a href="{{route('team.level', 2)}}" class="view-btn">VIEW DETAILS</a>
    </div>

    <div class="level-card">
        <div class="level-header">
            <div class="level-title">
                <i class="fa-solid fa-network-wired"></i>
                <span>Level 3 Team</span>
            </div>
            <span class="rebate-badge">{{$rebate->interest_commission3}}% Rebate</span>
        </div>
        <div class="level-stats">
            <div class="l-stat">
                <small>Active Members</small>
                <b>{{$third_level_users->count()}}</b>
            </div>
            <div class="l-stat">
                <small>Bonus Earned</small>
                <b>{{price($levelTotalCommission3)}}</b>
            </div>
        </div>
        <a href="{{route('team.level', 3)}}" class="view-btn">VIEW DETAILS</a>
    </div>

    <div class="rules-box">
        <h4><i class="fa-solid fa-circle-info"></i> Commission Structure</h4>
        <p>• <b>Direct (L1):</b> Earn <b>{{$rebate->interest_commission1}}%</b> instantly when your direct referral invests.</p>
        <p>• <b>Secondary (L2):</b> Earn <b>{{$rebate->interest_commission2}}%</b> from users invited by your L1 team.</p>
        <p>• <b>Tertiary (L3):</b> Earn <b>{{$rebate->interest_commission3}}%</b> from users invited by your L2 team.</p>
    </div>

    @include('app.main.bottom_nav', ['active' => 'team'])

    <script>
        function copyLink(text) {
            const input = document.createElement("input");
            input.value = text;
            document.body.appendChild(input);
            input.select();
            document.execCommand("copy");
            document.body.removeChild(input);
            
            // Modern Toast/Alert replacement
            alert('Success: Information copied to clipboard');
        }
    </script>
</body>
</html>