@extends('admin.partials.master')
@section('admin_content')
<section id="dashboard-ecommerce">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span id="live-dot" style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#28c76f;margin-right:6px;animation:blink 1s infinite;"></span>
                                Live Binary Trades
                                <span class="badge badge-success ml-1" id="trade-count">{{ $trades->count() }} Open</span>
                                <small class="text-muted ml-2" id="last-updated" style="font-size:11px;font-weight:400;"></small>
                            </div>
                            <div class="d-flex align-items-center" style="gap:8px;">
                                <span class="badge badge-pill badge-light border" style="font-size:12px;font-weight:400;">
                                    Auto-refresh: <span id="countdown" class="text-success font-weight-bold">5s</span>
                                </span>
                                <a href="{{ route('admin.binary-trade.settings') }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-cog"></i> Settings
                                </a>
                                <a href="{{ route('admin.binary-trade.history') }}" class="btn btn-sm btn-secondary">
                                    <i class="bx bx-history"></i> Trade History
                                </a>
                            </div>
                        </div>
                    </h4>
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                            <table class="table table-striped" id="live-trades-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Symbol</th>
                                        <th>Direction</th>
                                        <th>Amount</th>
                                        <th>Open Price</th>
                                        <th>Status / Left</th>
                                        <th>Opened At</th>
                                        <th>Closes At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="live-trades-body">
                                @forelse($trades as $key => $trade)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if($trade->user)
                                                <strong>{{ $trade->user->name }}</strong><br>
                                                <small class="text-muted">{{ $trade->user->email }}</small>
                                            @else
                                                <span class="text-muted">Deleted User</span>
                                            @endif
                                        </td>
                                        <td><span class="badge badge-info">{{ $trade->symbol }}</span></td>
                                        <td>
                                            @if($trade->direction === 'up')
                                                <span class="badge badge-success"><i class="bx bx-up-arrow-alt"></i> UP</span>
                                            @else
                                                <span class="badge badge-danger"><i class="bx bx-down-arrow-alt"></i> DOWN</span>
                                            @endif
                                        </td>
                                        <td>{{ price($trade->amount) }}</td>
                                        <td>{{ $trade->open_price ?? '-' }}</td>
                                        @php
                                            $left = $trade->closes_at ? max(0, $trade->closes_at->timestamp - now()->timestamp) : 0;
                                        @endphp
                                        <td>
                                            <span class="badge badge-warning" style="animation:blink 1s infinite;">LIVE</span>
                                            <br>
                                            <span class="trade-duration" data-left="{{ $left }}" style="font-size:12px; font-weight:bold;">
                                                {{ $left > 0 ? $left . 's' : 'Settling...' }}
                                            </span>
                                        </td>
                                        <td>{{ $trade->opened_at ? $trade->opened_at->format('d-m-Y H:i:s') : '-' }}</td>
                                        <td>
                                            @if($trade->closes_at)
                                                <span class="{{ $trade->closes_at->isPast() ? 'text-danger' : 'text-success' }}">
                                                    {{ $trade->closes_at->format('d-m-Y H:i:s') }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <div style="display:flex; gap:4px; flex-wrap:wrap">
                                                <button onclick="forceTrade({{ $trade->id }}, 'win')" class="btn btn-sm btn-success" style="padding: 3px 8px;">Win</button>
                                                <button onclick="forceTrade({{ $trade->id }}, 'loss')" class="btn btn-sm btn-danger" style="padding: 3px 8px;">Loss</button>
                                                <button onclick="forceTrade({{ $trade->id }}, 'draw')" class="btn btn-sm btn-secondary" style="padding: 3px 8px;">Draw</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-row">
                                        <td colspan="11" class="text-center text-muted py-3">
                                            <i class="bx bx-info-circle"></i> No open trades at the moment.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0.2; }
    }
</style>

@push('scripts')
<script>
(function () {
    const POLL_INTERVAL  = 5;   // seconds between each fetch
    const JSON_URL       = '{{ route('admin.binary-trade.live-json') }}';

    let countdown = POLL_INTERVAL;
    let timer;

    /* ---------- Build one table row from a trade object ---------- */
    function buildRow(index, trade) {
        const dirBadge = trade.direction === 'up'
            ? '<span class="badge badge-success"><i class="bx bx-up-arrow-alt"></i> UP</span>'
            : '<span class="badge badge-danger"><i class="bx bx-down-arrow-alt"></i> DOWN</span>';

        const closesCell = trade.closes_at !== '-'
            ? `<span class="${trade.closes_at_past ? 'text-danger' : 'text-success'}">${trade.closes_at}</span>`
            : '-';

        return `
            <tr data-id="${trade.id}">
                <td>${index}</td>
                <td><strong>${trade.user}</strong><br><small class="text-muted">${trade.email}</small></td>
                <td><span class="badge badge-info">${trade.symbol}</span></td>
                <td>${dirBadge}</td>
                <td>${trade.amount}</td>
                <td>${trade.open_price}</td>
                <td>
                    <span class="badge badge-warning" style="animation:blink 1s infinite;">LIVE</span>
                    <br>
                    <span class="trade-duration" data-left="${trade.left_seconds}" style="font-size:12px; font-weight:bold;">
                        ${trade.left_seconds > 0 ? trade.left_seconds + 's' : 'Settling...'}
                    </span>
                </td>
                <td>${trade.opened_at}</td>
                <td>${closesCell}</td>
                <td>
                    <div style="display:flex; gap:4px; flex-wrap:wrap">
                        <button onclick="forceTrade(${trade.id}, 'win')" class="btn btn-sm btn-success" style="padding: 3px 8px;">Win</button>
                        <button onclick="forceTrade(${trade.id}, 'loss')" class="btn btn-sm btn-danger" style="padding: 3px 8px;">Loss</button>
                        <button onclick="forceTrade(${trade.id}, 'draw')" class="btn btn-sm btn-secondary" style="padding: 3px 8px;">Draw</button>
                    </div>
                </td>
            </tr>`;
    }

    window.forceTrade = function(id, result) {
        if(!confirm(`Are you sure you want to force this trade as ${result.toUpperCase()}?`)) return;

        fetch('{{ route('admin.binary-trade.force-resolve') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ trade_id: id, result: result })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                countdown = POLL_INTERVAL;
                fetchLiveTrades();
            } else {
                alert(data.message || 'Error occurred');
            }
        })
        .catch(err => alert('Network error.'));
    };

    /* ---------- Fetch live trades & refresh tbody ---------- */
    function fetchLiveTrades() {
        fetch(JSON_URL, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('live-trades-body');

            /* Update count badge */
            document.getElementById('trade-count').textContent = data.count + ' Open';

            /* Update last-updated timestamp */
            const now = new Date();
            document.getElementById('last-updated').textContent =
                'Updated ' + now.toLocaleTimeString();

            /* Rebuild rows */
            if (data.trades.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="11" class="text-center text-muted py-3">
                            <i class="bx bx-info-circle"></i> No open trades at the moment.
                        </td>
                    </tr>`;
            } else {
                /* Collect existing IDs so we can animate new rows */
                const existingIds = new Set(
                    [...tbody.querySelectorAll('tr[data-id]')].map(r => r.dataset.id)
                );

                let html = '';
                data.trades.forEach((trade, i) => {
                    html += buildRow(i + 1, trade);
                });
                tbody.innerHTML = html;

                /* Flash-highlight any brand-new rows */
                tbody.querySelectorAll('tr[data-id]').forEach(row => {
                    if (!existingIds.has(row.dataset.id)) {
                        row.style.transition = 'background 0.6s';
                        row.style.background = '#d4edda';
                        setTimeout(() => row.style.background = '', 1200);
                    }
                });
            }
        })
        .catch(() => {
            /* On error just show a small indicator, don't break the page */
            document.getElementById('last-updated').textContent = '⚠ fetch failed';
        });
    }

    /* ---------- Countdown ticker ---------- */
    function startCountdown() {
        clearInterval(timer);
        countdown = POLL_INTERVAL;

        timer = setInterval(() => {
            countdown--;
            document.getElementById('countdown').textContent = countdown + 's';

            if (countdown <= 0) {
                countdown = POLL_INTERVAL;
                fetchLiveTrades();
            }
        }, 1000);
    }

    /* ---------- Boot ---------- */
    document.addEventListener('DOMContentLoaded', function () {
        startCountdown();

        // Live seconds ticker
        setInterval(() => {
            document.querySelectorAll('.trade-duration').forEach(el => {
                let left = parseInt(el.getAttribute('data-left'));
                if (!isNaN(left) && left > 0) {
                    left--;
                    el.setAttribute('data-left', left);
                    el.textContent = left + 's';
                } else {
                    el.textContent = 'Settling...';
                }
            });
        }, 1000);
    });
})();
</script>
@endpush
@endsection
