<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no">
    @php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
    <title>{{ $site_title }} | Trade History</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700;800&family=Montserrat:wght@500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --g: #82E02D;
            --bg: #0a0a0a;
            --card: #141414;
            --dim: #6b7280;
            --border: #1f1f1f;
            --up: #2ecc71;
            --dn: #e74c3c;
            --font-ui:    'Montserrat',    sans-serif;
            --font-mono:  'JetBrains Mono', monospace;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); font-family: var(--font-ui); color: #fff; padding-bottom: 80px; overflow-x: hidden; }

        /* â”€â”€ Header â”€â”€ */
        .hdr { padding: 15px 20px; background: #000; display: flex; align-items: center; gap: 15px; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 200; }
        .hdr i { font-size: 1.2rem; color: var(--dim); cursor: pointer; }
        .hdr h1 { font-size: 1.05rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; margin: 0; }
        .hdr h1::after { content: '.'; color: var(--g); }

        /* â”€â”€ History â”€â”€ */
        .sh { padding: 15px 15px 10px; display: flex; justify-content: space-between; align-items: center; }
        .st { font-size: .78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .st::after { content: '.'; color: var(--g); }
        .sync { font-size: .68rem; color: var(--g); font-weight: 700; cursor: pointer; font-family: var(--font-mono); }
        .tlist { padding: 0 15px; display: flex; flex-direction: column; gap: 9px; }
        .tc { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 14px; display: flex; justify-content: space-between; align-items: center; }
        .tc.is-pending { border-left: 3px solid var(--g); }
        .tc.is-won     { border-left: 3px solid var(--up); }
        .tc.is-lost    { border-left: 3px solid var(--dn); }
        .tc.is-draw    { border-left: 3px solid var(--dim); }
        .tcl { display: flex; gap: 11px; align-items: center; }
        .tci { width: 38px; height: 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; }
        .tci.c { background: rgba(46,204,113,.1); color: var(--up); }
        .tci.p { background: rgba(231,76,60,.1);  color: var(--dn); }
        .tcsym { font-weight: 800; font-size: .88rem; }
        .tcmeta { font-size: .62rem; color: var(--dim); margin-top: 2px; font-family: var(--font-mono); }
        .tpill { margin-top: 4px; display: inline-flex; align-items: center; gap: 3px; background: rgba(130,224,45,.08); color: var(--g); padding: 2px 8px; border-radius: 20px; font-size: .65rem; font-weight: 700; font-family: var(--font-mono); }
        .tcr { text-align: right; }
        .tcamt { font-size: .9rem; font-weight: 900; font-family: var(--font-mono); }
        .tcst { font-size: .6rem; font-weight: 800; text-transform: uppercase; margin-top: 2px; font-family: var(--font-mono); }
        .sp{color:#f1c40f;}.sw{color:var(--up);}.sl{color:var(--dn);}.sd{color:var(--dim);}
        .nodata { text-align: center; padding: 35px 20px; color: var(--dim); font-size: .82rem; }
        .nodata i { font-size: 2rem; opacity: .1; display: block; margin-bottom: 10px; }
        
        /* â”€â”€ Bottom nav â”€â”€ */
        .bottom { position: fixed; bottom: 0; left: 0; width: 100%; background: #000; padding: 12px 0; display: flex; border-top: 1px solid #1a1a1a; z-index: 300; }
        .bi { flex: 1; text-align: center; color: #444; cursor: pointer; }
        .bi.on { color: var(--g); }
        .bi i { font-size: 1.1rem; display: block; margin-bottom: 2px; }
        .bi p { font-size: .6rem; font-weight: 700; }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="hdr">
        <i class="fa-solid fa-arrow-left" onclick="window.location.href='{{route('trade.index')}}'"></i>
        <h1>Trade Log</h1>
    </div>

    <!-- History -->
    <div class="sh">
        <div class="st">All History</div>
        <div class="sync" onclick="loadHistory()"><i class="fa-solid fa-arrows-rotate" style="margin-right:4px;"></i>SYNC</div>
    </div>
    
    <div class="tlist" id="trade_history">
        <div class="nodata"><i class="fa-solid fa-chart-bar"></i>Loading…</div>
    </div>
    
    @include('app.main.bottom_nav', ['active' => 'order'])

<script>
const CUR = '{{currency()}}';

function loadHistory(){
    $.getJSON('{{route("trade.history")}}?limit=all', res => {
        if(!res.success)return;
        if(!res.trades.length){$('#trade_history').html('<div class="nodata"><i class="fa-solid fa-chart-bar"></i>No trades yet.</div>'); return;}
        let html='';
        res.trades.forEach(t=>{
            const isC=t.trade_type==='call',icon=isC?'fa-arrow-trend-up':'fa-arrow-trend-down';
            const ep=parseFloat(t.entry_price).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:4});
            const tm=new Date(t.created_at).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
            let th='';
            if(t.status==='pending'){
                const ms=+new Date(t.created_at),dur=t.duration_minutes*60000;
                const left=t.left_seconds !== undefined ? t.left_seconds : Math.max(0,Math.ceil((dur-(Date.now()-ms))/1000));
                
                if(left>0){th=`<div class="tpill"><i class="fa-regular fa-clock"></i><span>${left}s</span></div>`;}
                else{th=`<div class="tpill"><i class="fa-solid fa-sync fa-spin"></i> Settling…</div>`;}
            } else if (t.close_price) {
                const cp = parseFloat(t.close_price).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:4});
                th = `<div class="tcmeta">Close: ${cp}</div>`;
            }
            const stCls=t.status==='won'?'sw':t.status==='lost'?'sl':t.status==='draw'?'sd':'sp';
            html+=`<div class="tc is-${t.status}"><div class="tcl"><div class="tci ${isC?'c':'p'}"><i class="fa-solid ${icon}"></i></div><div><div class="tcsym">${t.symbol}</div><div class="tcmeta">Entry: ${ep} · ${tm}</div>${th}</div></div><div class="tcr"><div class="tcamt">${CUR}${parseFloat(t.amount).toFixed(2)}</div><div class="tcst ${stCls}">${t.status}</div></div></div>`;
        });
        $('#trade_history').html(html);
    });
}

loadHistory();
</script>
</body>
</html>
