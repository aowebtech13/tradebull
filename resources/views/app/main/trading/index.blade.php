<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no">
    @php $site_name = setting('site_name'); $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); $site_logo = setting('photo'); @endphp
    <title>{{ $site_title }} | Binary Trade</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')<link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}"><link rel="shortcut icon" href="{{ asset(view_image($site_logo)) }}">@endif

    <!-- Fonts: Montserrat (UI) + JetBrains Mono (chart numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700;800&family=Montserrat:wght@500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://s3.tradingview.com/tv.js"></script>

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
        body {
            background: var(--bg);
            font-family: var(--font-ui);
            color: #fff;
            padding-bottom: 80px;
            overflow-x: hidden;
        }

        /* â”€â”€ Header â”€â”€ */
        .hdr {
            padding: 14px 20px;
            background: #000;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 200;
        }
        .hdr h1 { font-size: 1.05rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .hdr h1::after { content: '.'; color: var(--g); }
        .live-badge {
            display: flex; align-items: center; gap: 7px;
            background: rgba(130,224,45,.08);
            border: 1px solid rgba(130,224,45,.25);
            padding: 5px 12px; border-radius: 20px;
            font-family: var(--font-mono);
            font-size: .65rem; font-weight: 700; color: var(--g); letter-spacing: 1.5px;
        }
        .dot { width: 6px; height: 6px; background: var(--g); border-radius: 50%; animation: blink 1.1s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.15} }

        /* â”€â”€ Balance strip â”€â”€ */
        .bstrip {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 11px 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .bstrip .lbl { font-size: .58rem; color: var(--dim); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 2px; }
        #user_balance { font-size: 1.2rem; font-weight: 900; color: var(--g); font-family: var(--font-mono); transition: color .3s; }
        .price-wrap { text-align: right; }
        #live_price  { font-size: 1.15rem; font-weight: 800; font-family: var(--font-mono); transition: color .1s; }
        .price-up  { color: var(--up); }
        .price-dn  { color: var(--dn); }
        .price-neu { color: #fff; }

        /* â”€â”€ Chart Box â”€â”€ */
        .chart-box {
            position: relative;
            background: var(--bg);
            border: none;
            user-select: none;
            touch-action: none;
        }

        /* Overlay inside chart */
        .chart-overlay {
            position: absolute; top: 12px; left: 12px; z-index: 10;
            display: flex; flex-direction: column; gap: 6px;
            pointer-events: none;
        }
        .co-trade {
            background: rgba(10, 10, 10, 0.75); backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 6px;
            padding: 5px 8px; display: flex; align-items: center; gap: 8px;
            font-family: var(--font-mono); font-size: .65rem; font-weight: 700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .co-trade.call { border-left: 3px solid var(--up); }
        .co-trade.put  { border-left: 3px solid var(--dn); }
        .co-t { font-size: .75rem; color: #fff; width: 28px; text-align: right; }

        /* â”€â”€ Asset pills â”€â”€ */
        .abar {
            padding: 10px 15px; display: flex; gap: 8px;
            overflow-x: auto; background: var(--card);
            border-bottom: 1px solid var(--border);
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }
        .abar::-webkit-scrollbar { display: none; }
        .apill {
            padding: 6px 13px; border-radius: 20px;
            border: 1px solid var(--border);
            background: transparent; color: var(--dim);
            font-family: var(--font-mono); font-size: .7rem; font-weight: 700;
            white-space: nowrap; cursor: pointer; transition: .15s;
        }
        .apill.on, .apill:hover { background: #7CE10A; color: #000; border-color: #7CE10A; }

        /* â”€â”€ Trade panel â”€â”€ */
        .tpanel { padding: 18px 15px; display: flex; flex-direction: column; gap: 14px; }
        .frow { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
        .fcard {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 10px; padding: 10px 12px;
        }
        .fcard label { display: block; font-size: .55rem; color: var(--dim); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 3px; }
        .fcard input, .fcard select {
            background: transparent; border: none; color: #fff;
            width: 100%; font-size: .95rem; font-weight: 900;
            font-family: var(--font-mono); outline: none;
            cursor: pointer;
        }
        .fcard select option { background: var(--bg); color: #fff; }
        .tbtns { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
        .call-btn, .put-btn {
            border: none; border-radius: 9px; padding: 10px 8px;
            font-weight: 800; font-size: .8rem;
            display: flex; flex-direction: row; justify-content: center; align-items: center; gap: 8px;
            cursor: pointer; font-family: var(--font-ui);
            text-transform: uppercase; letter-spacing: .5px; transition: .12s;
        }
        .call-btn { background: var(--up); color: #fff; box-shadow: 0 4px 12px rgba(46,204,113,.15); }
        .put-btn  { background: var(--dn); color: #fff; box-shadow: 0 4px 12px rgba(231,76,60,.15); }
        .call-btn:active,.put-btn:active { transform:scale(.95); opacity:.85; }
        .call-btn:disabled,.put-btn:disabled { filter:grayscale(.7); cursor:not-allowed; opacity:.5; }
        .call-btn i,.put-btn i { font-size: .95rem; }
        .payout { font-size: .6rem; opacity: .8; font-family: var(--font-mono); display: none; }

        /* â”€â”€ History â”€â”€ */
        .sh { padding: 10px 15px 5px; display: flex; justify-content: space-between; align-items: center; }
        .st { font-size: .78rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .st::after { content: '.'; color: var(--g); }
        .sync { font-size: .68rem; color: var(--g); font-weight: 700; cursor: pointer; font-family: var(--font-mono); }
        .tlist { padding: 0 15px; display: flex; flex-direction: column; gap: 9px; }
        .tc {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 14px; padding: 14px;
            display: flex; justify-content: space-between; align-items: center;
        }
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

        /* â”€â”€ Toasts â”€â”€ */
        #toasts { position: fixed; top: 14px; left: 14px; right: 14px; z-index: 9999; display: flex; flex-direction: column; gap: 9px; pointer-events: none; }
        .tst { background: #161616; border-left: 4px solid var(--g); border-radius: 9px; padding: 11px 15px; font-size: .78rem; font-weight: 700; box-shadow: 0 8px 24px rgba(0,0,0,.6); animation: fd .25s ease; }
        @keyframes fd { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }

        /* â”€â”€ Overlay â”€â”€ */
        .ovl { position: fixed; inset: 0; background: rgba(0,0,0,.87); z-index: 9998; display: none; flex-direction: column; align-items: center; justify-content: center; gap: 14px; }
        .spin { width: 42px; height: 42px; border: 4px solid rgba(130,224,45,.12); border-top-color: var(--g); border-radius: 50%; animation: sp .65s linear infinite; }
        @keyframes sp { to{transform:rotate(360deg)} }
        .ovl p { font-family: var(--font-mono); font-size: .75rem; font-weight: 800; color: var(--g); letter-spacing: 2px; }
    </style>
</head>
<body>
    <div id="toasts"></div>
    <div class="ovl" id="ovl"><div class="spin"></div><p>EXECUTING ORDER...</p></div>

    <!-- Header -->
    <div class="hdr">
        <h1>Binary Trade</h1>
        <div class="live-badge"><div class="dot"></div>LIVE WSS</div>
    </div>

    <!-- Balance + price strip -->
    <div class="bstrip">
        <div>
            <div class="lbl">Main Balance</div>
            <div id="user_balance">{{price(user()->balance)}}</div>
        </div>
        <div class="price-wrap">
            <div class="lbl" id="alabel">BTC/USDT</div>
            <div id="live_price" class="price-neu">â€”â€”</div>
        </div>
    </div>

    <!-- TradingView Chart Box -->
    <div style="position: relative;">
        <div class="chart-box" id="chart-box" style="height: 55vh; min-height: 340px; max-height: 600px;"></div>
        <div class="chart-overlay" id="chart-overlay"></div>
    </div>

    <!-- Asset pills -->
    <div class="abar">
        @php
            $assets = explode("\n", str_replace("\r", "", $tradeSettings['trade_assets']));
            $first = true;
        @endphp
        @foreach($assets as $asset)
            @php
                $parts = explode(':', trim($asset));
                if(count($parts) < 2) continue;
                $asym = $parts[0];
                $albl = $parts[1];
            @endphp
            <button class="apill {{ $first ? 'on' : '' }}" 
                    data-sym="{{ $asym }}" 
                    data-lbl="{{ $albl }}" 
                    onclick="pickAsset(this)">{{ $albl }}</button>
            @php 
                if($first) { $firstSym = $asym; $firstLbl = $albl; $first = false; }
            @endphp
        @endforeach
    </div>

    <!-- Trade controls -->
    <div class="tpanel">
        <div class="frow">
            <div class="fcard">
                <label>Amount ({{currency()}})</label>
                <input type="number" id="tamount" value="0" min="0" step="100">
            </div>
            <div class="fcard">
                <label>Expiry Time</label>
                <select id="tdur">
                    <option value="30">30 Sec</option>
                    <option value="60">1 Min</option>
                    <option value="300">5 Min</option>
                    <option value="1800">30 Min</option>
                </select>
            </div>
        </div>
        <div class="tbtns">
            <button class="call-btn" id="bc" onclick="placeTrade('call')">
                <i class="fa-solid fa-arrow-trend-up"></i>RISE
                <span class="payout" id="payout-label">+80% Payout</span>
            </button>
            <button class="put-btn" id="bp" onclick="placeTrade('put')">
                <i class="fa-solid fa-arrow-trend-down"></i>FALL
                <span class="payout" id="payout-label2">+80% Payout</span>
            </button>
        </div>
    </div>

    <!-- History -->
    <div class="sh">
        <div class="st">Recent Trades</div>
        <div style="display:flex; gap:12px;">
            <div class="sync" onclick="loadHistory()"><i class="fa-solid fa-arrows-rotate" style="margin-right:4px;"></i>SYNC</div>
            <div class="sync" onclick="location.href='{{route('trade.log')}}'"><i class="fa-solid fa-list" style="margin-right:4px;"></i>HISTORY</div>
        </div>
    </div>
    <div class="tlist" id="trade_history">
        <div class="nodata"><i class="fa-solid fa-chart-bar"></i>Loadingâ€¦</div>
    </div>

    @include('app.main.bottom_nav', ['active' => 'trade'])

<script>
// ── Constants ─────────────────────────────────────────────────────
const CUR = '{{currency()}}';

// ── Trade Settings (loaded from admin) ────────────────────────────
let TRADE_PROFIT = {{ $tradeSettings['trade_profit'] ?? 80 }};
let TRADE_MIN    = {{ $tradeSettings['trade_min_amount'] ?? 100 }};
let TRADE_MAX    = {{ $tradeSettings['trade_max_amount'] ?? 100000 }};


function loadTradeSettings(){
    $.getJSON('{{route("trade.settings")}}', function(s){
        TRADE_PROFIT = s.trade_profit;
        TRADE_MIN    = s.trade_min_amount;
        TRADE_MAX    = s.trade_max_amount;

        // Update amount input limits
        $('#tamount').attr('min', TRADE_MIN).attr('max', TRADE_MAX);

        // Update payout labels
        const label = '+' + TRADE_PROFIT + '% Payout';
        $('#payout-label, #payout-label2').text(label);

        // Rebuild timer dropdown from admin settings
        const timerNames = {30:'30 Sec',60:'1 Min',120:'2 Min',300:'5 Min',600:'10 Min',900:'15 Min',1800:'30 Min',3600:'1 Hour'};
        const sel = $('#tdur');
        const prev = parseInt(sel.val());
        sel.empty();
        s.trade_timers.forEach(function(t){
            const label = timerNames[t] || (t + 's');
            sel.append('<option value="'+t+'"'+(t===prev?' selected':'')+'>'+label+'</option>');
        });
    });
}

// ── State ─────────────────────────────────────────────────────────
let sym = '{{ $firstSym ?? "BTCUSDT" }}', lbl = '{{ $firstLbl ?? "BTC/USDT" }}';
let ws  = null, lastPrice = 0;
let activeTimers = {};

function fp(p){
    if(!p&&p!==0)return'—';
    if(p>=1000)return p.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2});
    if(p>=1)return p.toFixed(4);
    return p.toPrecision(5);
}

// ── TradingView Widget ────────────────────────────────────────────
let tvWidget = null;
function initTV(symbol) {
    if (tvWidget) {
        document.getElementById('chart-box').innerHTML = '';
    }
    tvWidget = new TradingView.widget({
        "autosize": true,
        "symbol": "BINANCE:" + symbol,
        "interval": "1",
        "timezone": "Etc/UTC",
        "theme": "dark",
        "style": "1",
        "locale": "en",
        "enable_publishing": false,
        "backgroundColor": "#0a0a0a",
        "gridColor": "rgba(0, 0, 0, 0)",
        "hide_top_toolbar": true,
        "hide_legend": true,
        "save_image": false,
        "container_id": "chart-box"
    });
}

let pingInterval = null;

function updateLivePrice(price) {
    if (!price || isNaN(price)) return;
    const el = document.getElementById('live_price');
    if (!el) return;
    el.textContent = fp(price);
    if (lastPrice > 0) {
        el.className = price > lastPrice ? 'price-up' : price < lastPrice ? 'price-dn' : 'price-neu';
    }
    lastPrice = price;
}

function connectWS(symbol) {
    if (ws) { try { ws.close(); } catch (e) { } ws = null; }
    if (pingInterval) { clearInterval(pingInterval); pingInterval = null; }

    const s = symbol.trim().toLowerCase();
    if (!s) return;
    
    // Using multi-stream endpoint which is often more stable and handles symbols better
    ws = new WebSocket(`wss://stream.binance.com:9443/stream?streams=${s}@aggTrade`);
    
    ws.onmessage = ev => {
        try {
            const msg = JSON.parse(ev.data);
            // Handle both single-stream and multi-stream data formats
            const data = msg.data || msg;
            if (data && data.p) {
                updateLivePrice(parseFloat(data.p));
            }
        } catch (e) {
            console.error('WS Parse Error', e);
        }
    };

    ws.onopen = () => {
        console.log('Binance WS connected:', s);
    };

    ws.onerror = (err) => {
        console.error('Binance WS Error', err);
        if(ws) ws.close();
    };

    ws.onclose = () => {
        console.log('Binance WS closed, reconnecting...');
        setTimeout(() => { if (sym === symbol) connectWS(symbol); }, 2000);
    };
}

function start(symbol){
    lastPrice=0;
    document.getElementById('live_price').textContent='——';
    document.getElementById('live_price').className='price-neu';
    initTV(symbol);
    connectWS(symbol);
}

// ── Asset switch ──────────────────────────────────────────────────
function pickAsset(el){
    document.querySelectorAll('.apill').forEach(p=>p.classList.remove('on'));
    el.classList.add('on');
    sym=el.dataset.sym; lbl=el.dataset.lbl;
    document.getElementById('alabel').textContent=lbl;
    start(sym);
}

// ── Toast ─────────────────────────────────────────────────────────
function toast(msg,type){
    const c={success:'#82E02D',error:'#e74c3c',warn:'#f1c40f'};
    const id='t'+Date.now();
    $('#toasts').append(`<div class="tst" id="${id}" style="border-left-color:${c[type]||c.warn}">${msg}</div>`);
    setTimeout(()=>$('#'+id).fadeOut(250,function(){$(this).remove();}),3200);
}

// ── Place trade ───────────────────────────────────────────────────
function placeTrade(type){
    const amount=parseFloat($('#tamount').val());
    const seconds=parseInt($('#tdur').val());
    if(!amount||amount<TRADE_MIN){toast('Minimum: '+CUR+TRADE_MIN,'error');return;}
    if(amount>TRADE_MAX){toast('Maximum: '+CUR+TRADE_MAX,'error');return;}
    if(!lastPrice){toast('Waiting for live price…','warn');return;}
    $('#ovl').css('display','flex');$('#bc,#bp').prop('disabled',true);
    $.ajax({
        url:'{{route("trade.store")}}',method:'POST',
        data:{_token:'{{csrf_token()}}',symbol:sym,amount,trade_type:type,duration_minutes:seconds/60,entry_price:lastPrice},
        success(res){
            $('#ovl').hide();$('#bc,#bp').prop('disabled',false);
            if(res.success){
                toast('Order placed!','success');
                $('#user_balance').text(CUR+res.trade.user_balance);
                loadHistory();startTimer(res.trade.id,seconds,amount);
            } else toast(res.message||'Failed','error');
        },
        error(){$('#ovl').hide();$('#bc,#bp').prop('disabled',false);toast('Network error','error');}
    });
}

// ── Timers ────────────────────────────────────────────────────────
function startTimer(id,sec,amount){
    if(activeTimers[id])clearInterval(activeTimers[id]);
    let left=sec;setBadge(id,left);
    activeTimers[id]=setInterval(()=>{left--;setBadge(id,left);if(left<=0){clearInterval(activeTimers[id]);delete activeTimers[id];resolveTrade(id,amount);}},1000);
}
function setBadge(id,l){document.querySelectorAll('.timer-'+id).forEach(el=>el.textContent=l+'s');}

function resolveTrade(id,amount){
    $.ajax({url:'{{route("trade.resolve")}}',method:'POST',
        data:{_token:'{{csrf_token()}}',trade_id:id,exit_price:lastPrice},
        success(res){
            if(!res.success)return;
            setTimeout(() => {
                const s=res.trade.status,prof=+(amount*(TRADE_PROFIT/100)).toFixed(2);
                if(s==='won'){toast('WON ✓ +'+CUR+prof,'success');const b=$('#user_balance');b.css('color','#fff');setTimeout(()=>b.css('color',''),500);}
                else toast('Trade '+s.toUpperCase(),'error');
                $('#user_balance').text(CUR+parseFloat(res.new_balance).toFixed(2));
                loadHistory();
            }, 3000);
        }
    });
}

// ── History ───────────────────────────────────────────────────────
function loadHistory(){
    $.getJSON('{{route("trade.history")}}',res=>{
        if(!res.success)return;
        if(!res.trades.length){$('#trade_history').html('<div class="nodata"><i class="fa-solid fa-chart-bar"></i>No trades yet.</div>'); $('#chart-overlay').html(''); return;}
        let html='', liveHtml='';
        res.trades.forEach(t=>{
            const isC=t.trade_type==='call',icon=isC?'fa-arrow-trend-up':'fa-arrow-trend-down';
            const ep=parseFloat(t.entry_price).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:4});
            const tm=new Date(t.created_at).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
            let th='';
            if(t.status==='pending'){
                const ms=+new Date(t.created_at),dur=t.duration_minutes*60000;
                const left=t.left_seconds !== undefined ? t.left_seconds : Math.max(0,Math.ceil((dur-(Date.now()-ms))/1000));
                
                liveHtml += `<div class="co-trade ${isC?'call':'put'}"><i class="fa-solid ${icon}" style="color:${isC?'var(--up)':'var(--dn)'}"></i> <span>${CUR}${parseFloat(t.amount).toFixed(0)}</span> <span style="opacity:0.75; font-size:0.6rem; margin:0 2px;">@ ${ep}</span> <span class="co-t timer-${t.id}">${left}s</span></div>`;
                
                if(left>0){th=`<div class="tpill"><i class="fa-regular fa-clock"></i><span class="timer-${t.id}">${left}s</span></div>`;if(!activeTimers[t.id])startTimer(t.id,left,+t.amount);}
                else{th=`<div class="tpill"><i class="fa-solid fa-sync fa-spin"></i> Settling…</div>`;if(!activeTimers[t.id])resolveTrade(t.id,+t.amount);}
            } else if (t.close_price) {
                const cp=parseFloat(t.close_price).toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:4});
                th=`<div class="tcmeta" style="margin-top:2px;">Close: ${cp}</div>`;
            }
            const stCls=t.status==='won'?'sw':t.status==='lost'?'sl':t.status==='draw'?'sd':'sp';
            html+=`<div class="tc is-${t.status}"><div class="tcl"><div class="tci ${isC?'c':'p'}"><i class="fa-solid ${icon}"></i></div><div><div class="tcsym">${t.symbol}</div><div class="tcmeta">Entry: ${ep} · ${tm}</div>${th}</div></div><div class="tcr"><div class="tcamt">${CUR}${parseFloat(t.amount).toFixed(2)}</div><div class="tcst ${stCls}">${t.status}</div></div></div>`;
        });
        $('#trade_history').html(html);
        $('#chart-overlay').html(liveHtml);
        
        // If there are settling trades, retry loading history in 3s to get finalized results
        if (html.includes('Settling…')) {
            setTimeout(loadHistory, 3000);
        }
    });
}

// ── Boot ──────────────────────────────────────────────────────────
loadTradeSettings();
start(sym);
loadHistory();
setInterval(loadHistory,15000);
</script>
</body>
</html>
