@extends('admin.partials.master')
@section('admin_content')
<section id="dashboard-ecommerce">
    <div class="row">
        <div class="col-sm-12 col-lg-8 offset-lg-2">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bx bx-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header pb-0">
                    <h4 class="card-title mb-0">
                        <i class="bx bx-cog text-primary mr-1"></i>
                        Binary Trade Settings
                    </h4>
                    <p class="text-muted" style="font-size:13px; margin-top:5px;">
                        Configure profit %, trade timers, and amount limits shown to users on the trading page.
                    </p>
                </div>
                <div class="card-content">
                    <div class="card-body">

                        {{-- Regional Alert Note --}}
                        <div class="alert alert-warning mb-2" style="border-left: 5px solid #ff9f43;">
                            <h6 class="alert-heading font-weight-bold mb-1">
                                <i class="bx bx-error-circle mr-1"></i> API Connection Note
                            </h6>
                            <p class="mb-0" style="font-size: 13px; line-height: 1.5;">
                                If coin prices do not show or the API is not working, it may be because your country or region is blocked by Binance. 
                                In this case, you may need to change your server location, or you can ask your developer or the person you purchased this from for assistance.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.binary-trade.settings.update') }}">
                            @csrf

                            {{-- ── Profit % ──────────────────────────────────────── --}}
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    <i class="bx bx-trending-up text-success mr-1"></i>
                                    Trade Profit %
                                    <small class="text-muted ml-1">(Payout on winning trades, e.g. 80 = 80%)</small>
                                </label>
                                <div class="input-group">
                                    <input type="number"
                                           name="trade_profit"
                                           class="form-control @error('trade_profit') is-invalid @enderror"
                                           value="{{ old('trade_profit', $setting->trade_profit ?? 80) }}"
                                           min="1" max="200" step="0.01"
                                           placeholder="80">
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('trade_profit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr>

                            {{-- ── Amount Limits ────────────────────────────────── --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">
                                            <i class="bx bx-down-arrow-circle text-warning mr-1"></i>
                                            Minimum Trade Amount
                                            <small class="text-muted ml-1">({{ currency() }})</small>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">{{ currency() }}</span>
                                            </div>
                                            <input type="number"
                                                   name="trade_min_amount"
                                                   class="form-control @error('trade_min_amount') is-invalid @enderror"
                                                   value="{{ old('trade_min_amount', $setting->trade_min_amount ?? 100) }}"
                                                   min="1" step="1"
                                                   placeholder="100">
                                            @error('trade_min_amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">
                                            <i class="bx bx-up-arrow-circle text-danger mr-1"></i>
                                            Maximum Trade Amount
                                            <small class="text-muted ml-1">({{ currency() }})</small>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">{{ currency() }}</span>
                                            </div>
                                            <input type="number"
                                                   name="trade_max_amount"
                                                   class="form-control @error('trade_max_amount') is-invalid @enderror"
                                                   value="{{ old('trade_max_amount', $setting->trade_max_amount ?? 100000) }}"
                                                   min="1" step="1"
                                                   placeholder="100000">
                                            @error('trade_max_amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            {{-- ── Timers ───────────────────────────────────────── --}}
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    <i class="bx bx-timer text-info mr-1"></i>
                                    Trade Timers (Expiry Options)
                                    <small class="text-muted ml-1">— check all the times to show</small>
                                </label>

                                @php
                                    $allTimers = [
                                        30    => '30 Seconds',
                                        60    => '1 Minute',
                                        120   => '2 Minutes',
                                        300   => '5 Minutes',
                                        600   => '10 Minutes',
                                        900   => '15 Minutes',
                                        1800  => '30 Minutes',
                                        3600  => '1 Hour',
                                    ];
                                    $savedTimers = array_map('intval', explode(',', $setting->trade_timers ?? '30,60,300,1800'));
                                @endphp

                                <div class="row mt-2">
                                    @foreach($allTimers as $seconds => $label)
                                    <div class="col-6 col-md-3 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox"
                                                   class="custom-control-input"
                                                   id="timer_{{ $seconds }}"
                                                   name="trade_timers[]"
                                                   value="{{ $seconds }}"
                                                   {{ in_array($seconds, $savedTimers) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="timer_{{ $seconds }}">
                                                <strong>{{ $label }}</strong>
                                                <br><small class="text-muted">{{ $seconds }}s</small>
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @error('trade_timers')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <hr>

                            {{-- ── Trade Assets ─────────────────────────────────── --}}
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    <i class="bx bx-coin-stack text-primary mr-1"></i>
                                    Trade Assets (Coins)
                                    <small class="text-muted ml-1">— Enter coins to show on frontend</small>
                                </label>
                                <textarea name="trade_assets" 
                                          class="form-control @error('trade_assets') is-invalid @enderror" 
                                          rows="5" 
                                          placeholder="BTCUSDT:BTC/USDT&#10;ETHUSDT:ETH/USDT&#10;SOLUSDT:SOL/USDT">{{ old('trade_assets', $setting->trade_assets ?? "BTCUSDT:BTC/USDT\nETHUSDT:ETH/USDT\nSOLUSDT:SOL/USDT\nBNBUSDT:BNB/USDT\nXRPUSDT:XRP/USDT\nDOGEUSDT:DOGE/USDT") }}</textarea>
                                <small class="text-muted mt-1 d-block">
                                    Format: <code>SYMBOL:LABEL</code> (One per line). 
                                    Example: <code>BTCUSDT:BTC/USDT</code>
                                </small>
                                @error('trade_assets')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('admin.binary-trade.live') }}" class="btn btn-secondary">
                                    <i class="bx bx-arrow-back mr-1"></i> Back to Live Trades
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bx bx-save mr-1"></i> Save Settings
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
