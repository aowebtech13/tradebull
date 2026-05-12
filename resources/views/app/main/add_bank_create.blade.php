<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Withdrawal Account | {{ env('APP_NAME') }}</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --binance-yellow: #7CE10A;
            --binance-black: #0B0E11;
            --card-gray: #1E2329;
            --input-bg: #2B3139;
            --text-main: #EAECEF;
            --text-muted: #848E9C;
            --neon-glow: rgba(252, 213, 53, 0.15);
        }

        body {
            background-color: var(--binance-black);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(252, 213, 53, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(252, 213, 53, 0.03) 0%, transparent 40%);
            font-family: 'Inter', sans-serif;
            margin: 0; padding: 0; color: var(--text-main);
            min-height: 100vh;
        }

        /* Institutional Nav */
        .nav-header {
            display: flex; align-items: center; padding: 18px 24px;
            background: rgba(11, 14, 17, 0.9); backdrop-filter: blur(20px);
            position: sticky; top: 0; z-index: 100;
            border-bottom: 1px solid #2B3139;
        }
        .nav-header i { font-size: 1.1rem; margin-right: 18px; color: var(--binance-yellow); cursor: pointer; }
        .nav-header span { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 1.1rem; letter-spacing: -0.5px; }

        .container { padding: 24px 20px; max-width: 480px; margin: 0 auto; }

        /* Cyber-Shift Virtual Card */
        .virtual-card {
            background: linear-gradient(135deg, #1e2329 0%, #0b0e11 100%);
            border: 1px solid rgba(252, 213, 53, 0.2); border-radius: 16px;
            padding: 28px; margin-bottom: 35px;
            position: relative; overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .virtual-card::after {
            content: ''; position: absolute; top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: repeating-linear-gradient(45deg, transparent, transparent 2px, rgba(252,213,53,0.02) 2px, rgba(252,213,53,0.02) 4px);
        }
        .card-chip { 
            width: 48px; height: 36px; 
            background: linear-gradient(135deg, #7CE10A 0%, #B79400 100%); 
            border-radius: 6px; margin-bottom: 30px; 
            position: relative; z-index: 2;
        }
        .card-number { 
            font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; 
            letter-spacing: 2px; font-weight: 500; margin-bottom: 25px; 
            color: #fff; position: relative; z-index: 2;
        }
        .card-info-row { display: flex; justify-content: space-between; align-items: flex-end; position: z-index: 2; }
        .card-holder-group { position: relative; z-index: 2; }
        .card-holder-label { font-size: 0.6rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 2px; margin-bottom: 4px; }
        .card-name { font-size: 1rem; font-weight: 700; color: var(--text-main); text-transform: uppercase; }
        .bank-tag { 
            font-family: 'Space Grotesk', sans-serif; font-weight: 700; 
            color: var(--binance-yellow); text-transform: uppercase; font-size: 0.85rem; opacity: 0.9;
        }

        /* Institutional Form */
        .form-section { background: transparent; }
        .form-group { margin-bottom: 24px; }
        .form-group label { 
            display: block; font-size: 0.85rem; color: var(--text-muted); 
            margin-bottom: 10px; font-weight: 500; 
        }
        
        .input-wrapper {
            background: var(--input-bg); border: 1px solid transparent; 
            border-radius: 12px; display: flex; align-items: center; 
            padding: 4px 16px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .input-wrapper:focus-within { 
            border-color: var(--binance-yellow); 
            background: #1e2329;
            box-shadow: 0 0 0 4px var(--neon-glow);
        }
        .input-wrapper i { color: var(--text-muted); font-size: 1rem; margin-right: 12px; }
        .input-wrapper input, .input-wrapper select {
            background: transparent; border: none; color: #fff; 
            padding: 14px 0; width: 100%; outline: none; 
            font-size: 1rem; font-family: 'Inter', sans-serif;
        }
        
        select option { background: var(--card-gray); color: #fff; }

        .btn-update {
            width: 100%; background: var(--binance-yellow); color: #000;
            border: none; padding: 18px; border-radius: 12px;
            font-weight: 700; font-size: 1rem; margin-top: 10px;
            cursor: pointer; transition: 0.2s;
            font-family: 'Inter', sans-serif;
        }
        .btn-update:hover { background: #e2c02d; transform: translateY(-1px); }
        .btn-update:active { transform: translateY(0); }

        /* Notifications */
        .alert { 
            padding: 16px; border-radius: 12px; margin-bottom: 24px; 
            font-size: 0.9rem; font-weight: 500;
        }
        .alert-success { background: rgba(46, 189, 133, 0.1); color: #2ebd85; border: 1px solid rgba(46, 189, 133, 0.2); }
        .alert-error { background: rgba(246, 70, 93, 0.1); color: #f6465d; border: 1px solid rgba(246, 70, 93, 0.2); }

        .security-badge {
            margin-top: 32px; padding: 20px;
            background: rgba(255,255,255,0.02);
            border-radius: 12px; border: 1px solid #2B3139;
            text-align: center;
        }
        .security-badge i { color: var(--binance-yellow); font-size: 1.5rem; margin-bottom: 12px; display: block; }
        .security-badge p { font-size: 0.75rem; color: var(--text-muted); margin: 0; line-height: 1.6; }
    </style>
</head>
<body>

    <nav class="nav-header">
        <i class="fa-solid fa-chevron-left" onclick="history.back()"></i>
        <span>Bank Channel Setup</span>
    </nav>

    <div class="container">
        
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-shield-check"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="virtual-card">
            <div class="card-chip"></div>
            <div class="card-number" id="preview-number">
                @if(auth()->user()->gateway_number)
                    **** **** **** {{ substr(auth()->user()->gateway_number, -4) }}
                @else
                    0000 0000 0000 0000
                @endif
            </div>
            
            <div class="card-info-row">
                <div class="card-holder-group">
                    <div class="card-holder-label">Account Name</div>
                    <div class="card-name" id="preview-name">{{ auth()->user()->name ?? 'Primary User' }}</div>
                </div>
                <div class="bank-tag" id="preview-method">{{ auth()->user()->gateway_method ?? 'Institutional' }}</div>
            </div>
        </div>

        <form action="{{ route('setup.gateway.submit') }}" method="POST">
            @csrf
            <div class="form-section">
                <div class="form-group">
                    <label>Withdrawal Account Number</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-fingerprint"></i>
                        <input type="text" name="gateway_number" id="input-number" placeholder="Enter account details" value="{{ auth()->user()->gateway_number }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Official Full Name</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-id-card"></i>
                        <input type="text" name="name" id="input-name" placeholder="Legal name only" value="{{ auth()->user()->name }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Payout Network / Bank</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-landmark"></i>
                        <select name="gateway_method" id="input-method" required>
                            <option value="" disabled {{ !auth()->user()->gateway_method ? 'selected' : '' }}>Select Method</option>
                            @php $paymentMethods = \App\Models\PaymentMethod::all(); @endphp
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->channel }}" {{ auth()->user()->gateway_method == $method->channel ? 'selected' : '' }}>
                                    {{ $method->channel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-update">Confirm and Link Account</button>
            </div>
        </form>

        <div class="security-badge">
            <i class="fa-solid fa-shield-halved"></i>
            <p>Vault Protection Enabled. Your withdrawal credentials are hashed and stored in a secure cold-layer database. Changes may require 24h verification.</p>
        </div>
    </div>

    

    <script>
        const nameInput = document.getElementById('input-name');
        const numInput = document.getElementById('input-number');
        const methodInput = document.getElementById('input-method');
        
        const namePreview = document.getElementById('preview-name');
        const numPreview = document.getElementById('preview-number');
        const methodPreview = document.getElementById('preview-method');

        nameInput.addEventListener('input', (e) => {
            namePreview.textContent = e.target.value.toUpperCase() || 'PRIMARY USER';
        });

        numInput.addEventListener('input', (e) => {
            const val = e.target.value;
            if (val.length >= 4) {
                numPreview.textContent = '**** **** **** ' + val.slice(-4);
            } else {
                numPreview.textContent = val || '0000 0000 0000 0000';
            }
        });

        methodInput.addEventListener('change', (e) => {
            methodPreview.textContent = e.target.value;
        });
    </script>

</body>
</html>