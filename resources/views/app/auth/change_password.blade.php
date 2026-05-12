<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no,viewport-fit=cover">
    @php 
        $site_name = setting('site_name'); 
        $site_title = ($site_name && $site_name !== 'Data Is Empty') ? $site_name : env('APP_NAME'); 
        $site_logo = setting('photo'); 
    @endphp
    <title>{{ $site_title }} | Security Protocol</title>
    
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
        }

        /* --- HEADER --- */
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

        .back-icon {
            width: 40px; height: 40px; background: var(--surface); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid var(--border); cursor: pointer; color: var(--text-gray);
        }

        /* --- SECURITY CARD --- */
        .security-card {
            background: linear-gradient(145deg, #141414, #080808);
            border-radius: 24px;
            margin: 25px 20px;
            padding: 30px 20px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .input-group { margin-bottom: 25px; }
        
        .h-label { 
            color: var(--prime); 
            font-size: 0.7rem; 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
            display: block;
            opacity: 0.9;
        }

        .input-box {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 14px;
            display: flex;
            align-items: center;
            padding: 5px 18px;
            transition: 0.3s;
        }
        .input-box:focus-within {
            border-color: var(--prime);
            background: rgba(229, 188, 52, 0.05);
        }

        .input-box input {
            background: transparent;
            border: none;
            color: #fff;
            padding: 14px 0;
            width: 100%;
            outline: none;
            font-size: 1rem;
            font-weight: 500;
        }
        .input-box i { font-size: 1.1rem; color: #444; transition: 0.3s; }
        .input-box:focus-within i { color: var(--prime); }

        /* --- ACTION BUTTON --- */
        .btn-update {
            width: 100%;
            background: var(--prime);
            color: #000;
            border: none;
            padding: 18px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 10px 20px var(--prime-glow);
            transition: 0.3s;
        }

        .btn-update:active { transform: scale(0.97); }

        .security-footer {
            text-align: center;
            padding: 0 40px;
            color: var(--text-gray);
            font-size: 0.8rem;
            line-height: 1.6;
        }
        .security-footer i { color: var(--prime); margin-bottom: 10px; display: block; font-size: 1.5rem; }
    </style>
</head>

<body>
    <div id="app">
        <div class="page-title">
            <div class="back-icon" onclick="window.history.back()">
                <i class="fa-solid fa-chevron-left"></i>
            </div>
            <p>Vault <span>Security</span></p>
            <i class="fa-solid fa-shield-halved" style="color: var(--prime);"></i>
        </div>

        <form action="{{route('user.change.password.confirmation')}}" method="post" id="securityForm">
            @csrf
            <div class="security-card">
                
                <div class="input-group">
                    <span class="h-label">Current Authentication</span>
                    <div class="input-box">
                        <input type="password" name="old_password" placeholder="Enter current password" required>
                        <i class="fa-solid fa-lock"></i>
                    </div>
                </div>

                <div class="input-group">
                    <span class="h-label">New Security Key</span>
                    <div class="input-box">
                        <input type="password" name="new_password" id="new_pass" placeholder="Enter new password" required>
                        <i class="fa-solid fa-key"></i>
                    </div>
                </div>

                <div class="input-group">
                    <span class="h-label">Verify New Key</span>
                    <div class="input-box">
                        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                </div>

                <button type="submit" class="btn-update" id="submitBtn">
                    <i class="fa-solid fa-fingerprint"></i>
                    Authorize Change
                </button>
            </div>
        </form>

        <div class="security-footer">
            <i class="fa-solid fa-user-shield"></i>
            Our end-to-end encryption ensures your security keys are never stored in plain text. Update your password regularly to maintain ecosystem integrity.
        </div>
    </div>

    <script>
        document.getElementById('securityForm').onsubmit = function() {
            const btn = document.getElementById('submitBtn');
            btn.style.opacity = '0.7';
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Encrypting...';
        };
    </script>
</body>
</html>