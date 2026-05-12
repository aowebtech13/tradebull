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
    <title>{{ $site_title }} | Download App</title>
    @if($site_logo && $site_logo !== 'Data Is Empty')
        <link rel="icon" type="image/png" href="{{ asset(view_image($site_logo)) }}">
    @endif
    {{-- Boxicons Library --}}
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --green: #00A65F; /* Play Store Green */
            --dark: #121212;
            --card: #1E1E1E;
            --text-main: #FFFFFF;
            --text-muted: #9E9E9E;
            --border: #2D2D2D;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--dark);
            font-family: 'Inter', 'Roboto', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
            padding-bottom: 90px;
        }

        /* Top Nav - Store Style */
        .store-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            background: var(--dark);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .store-nav i {
            font-size: 1.4rem;
            color: #fff;
            cursor: pointer;
        }
        .store-nav .search-bar {
            flex: 1;
            margin: 0 15px;
            text-align: right;
            color: var(--text-muted);
        }

        /* App Details Header */
        .app-header-container {
            padding: 20px 20px 10px;
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .app-icon-wrap {
            width: 85px;
            height: 85px;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .app-icon-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .app-icon-wrap i { font-size: 3rem; color: var(--green); }
        
        .app-info {
            flex: 1;
        }
        .app-title {
            font-size: 1.4rem;
            font-weight: 600;
            line-height: 1.2;
            margin-bottom: 5px;
            color: var(--text-main);
        }
        .app-dev {
            color: var(--green);
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 4px;
        }
        .app-meta {
            font-size: 0.75rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Stats Row */
        .store-stats {
            display: flex;
            justify-content: space-around;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 15px;
        }
        .s-stat {
            text-align: center;
            position: relative;
        }
        .s-stat:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -25px;
            top: 10%;
            height: 80%;
            width: 1px;
            background: var(--border);
        }
        .s-stat .top {
            font-size: 1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .s-stat .top i { font-size: 0.8rem; }
        .s-stat .bot {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 500;
        }

        /* Action Buttons */
        .actions-wrap {
            padding: 0 20px 20px;
        }
        .btn-install {
            width: 100%;
            background: var(--green);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 12px 0;
            text-align: center;
            text-decoration: none;
            display: block;
            box-shadow: 0 2px 5px rgba(0, 166, 95, 0.3);
            transition: 0.2s ease;
        }
        .btn-install:active { transform: scale(0.98); }

        /* Security Banner */
        .sec-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 20px;
            margin: 0 20px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }
        .sec-banner i { color: #82E02D; font-size: 1.2rem; }
        .sec-text h4 { font-size: 0.85rem; font-weight: 500; margin-bottom: 2px; }
        .sec-text p { font-size: 0.7rem; color: var(--text-muted); }

        /* Screenshots Mock */
        .screen-scroll {
            display: flex;
            gap: 15px;
            overflow-x: auto;
            padding: 0 20px 20px;
            scrollbar-width: none; /* Firefox */
        }
        .screen-scroll::-webkit-scrollbar { display: none; }
        .mock-screen {
            width: 130px;
            height: 260px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2c3e50, #000000);
            flex-shrink: 0;
            border: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.2);
            font-size: 2rem;
        }

        /* About Section */
        .about-section {
            padding: 0 20px 20px;
        }
        .sect-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .sect-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
        }
        .sect-header i { font-size: 1.2rem; color: var(--text-muted); }
        .about-text {
            font-size: 0.85rem;
            color: #ccc;
            line-height: 1.5;
        }
        .tags-wrap {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .tag {
            border: 1px solid var(--border);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            color: #ddd;
            font-weight: 500;
        }

        /* Reviews mock */
        .reviews-section {
            padding: 0 20px 20px;
        }
        .rating-box {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .rating-big {
            font-size: 3.5rem;
            font-weight: 600;
            line-height: 1;
        }
        .rating-stars {
            color: var(--green);
            font-size: 0.8rem;
            margin-top: 4px;
        }
        .rating-count {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 2px;
        }
        .review-card {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }
        .reviewer {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
        }
        .r-avatar {
            width: 32px; height: 32px;
            background: #333;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
        }
        .r-name { font-size: 0.85rem; font-weight: 500; }
        .r-stars { color: var(--green); font-size: 0.6rem; margin-bottom: 5px; }
        .r-text { font-size: 0.8rem; color: #bbb; line-height: 1.4; }
    </style>
</head>
<body>

    @php
        $appTitle = ($slider && $slider->title) ? $slider->title : $site_title;
        $appLink = ($slider && $slider->link) ? $slider->link : route('user.download.apk');
        $appIcon = ($slider && $slider->photo) ? asset('public/' . $slider->photo) : asset(view_image($site_logo));
    @endphp

    <!-- Top Store Nav -->
    <div class="store-nav">
        <i class="fa-solid fa-arrow-left" onclick="window.history.back()"></i>
        <div class="search-bar"><i class="fa-solid fa-magnifying-glass"></i></div>
        <i class="fa-solid fa-ellipsis-vertical"></i>
    </div>

    <!-- App Header -->
    <div class="app-header-container">
        <div class="app-icon-wrap">
            @if($appIcon)
                <img src="{{ $appIcon }}" alt="App Icon">
            @else
                <i class="fa-solid fa-mobile-screen"></i>
            @endif
        </div>
        <div class="app-info">
            <div class="app-title">{{ $appTitle }}</div>
            <div class="app-dev">{{ env('APP_NAME') }} Technologies</div>
            <div class="app-meta">In-app purchases</div>
        </div>
    </div>

    <!-- Stats -->
    <div class="store-stats">
        <div class="s-stat">
            <div class="top">4.8 <i class="fa-solid fa-star"></i></div>
            <div class="bot">13K reviews</div>
        </div>
        <div class="s-stat">
            <div class="top">10MB</div>
            <div class="bot">Size</div>
        </div>
        <div class="s-stat">
            <div class="top">100K+</div>
            <div class="bot">Downloads</div>
        </div>
        <div class="s-stat" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div class="top" style="border: 1px solid #555; width: 20px; height: 20px; display: inline-flex; font-size: 0.6rem;">E</div>
            <div class="bot">Everyone</div>
        </div>
    </div>

    <!-- Install Action -->
    <div class="actions-wrap">
        <a href="{{ $appLink }}" class="btn-install">Install</a>
    </div>

    <!-- Security Banner -->
    <div class="sec-banner">
        <i class="fa-solid fa-shield-check"></i>
        <div class="sec-text">
            <h4>Verified by Play Protect</h4>
            <p>This app is authentic and safe to install.</p>
        </div>
    </div>

    <!-- Screenshots -->
    <div class="screen-scroll">
        @if($slider && ($slider->screenshot_1 || $slider->screenshot_2 || $slider->screenshot_3 || $slider->screenshot_4 || $slider->screenshot_5))
            @if($slider->screenshot_1)
                <div class="mock-screen" style="background: none; border: none;">
                    <img src="{{ asset('public/' . $slider->screenshot_1) }}" alt="Screenshot 1" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                </div>
            @endif
            @if($slider->screenshot_2)
                <div class="mock-screen" style="background: none; border: none;">
                    <img src="{{ asset('public/' . $slider->screenshot_2) }}" alt="Screenshot 2" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                </div>
            @endif
            @if($slider->screenshot_3)
                <div class="mock-screen" style="background: none; border: none;">
                    <img src="{{ asset('public/' . $slider->screenshot_3) }}" alt="Screenshot 3" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                </div>
            @endif
            @if($slider->screenshot_4)
                <div class="mock-screen" style="background: none; border: none;">
                    <img src="{{ asset('public/' . $slider->screenshot_4) }}" alt="Screenshot 4" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                </div>
            @endif
            @if($slider->screenshot_5)
                <div class="mock-screen" style="background: none; border: none;">
                    <img src="{{ asset('public/' . $slider->screenshot_5) }}" alt="Screenshot 5" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                </div>
            @endif
        @else
            <!-- Fallback Mock Screenshots -->
            <div class="mock-screen" style="background: linear-gradient(135deg, #1f4037, #99f2c8);"><i class="fa-solid fa-wallet" style="color:#000;"></i></div>
            <div class="mock-screen" style="background: linear-gradient(135deg, #232526, #414345);"><i class="fa-solid fa-chart-line" style="color:#82E02D;"></i></div>
            <div class="mock-screen" style="background: linear-gradient(135deg, #0f2027, #203a43);"><i class="fa-solid fa-users" style="color:#fff;"></i></div>
        @endif
    </div>

    <!-- About Section -->
    <div class="about-section">
        <div class="sect-header">
            <h3>About this app</h3>
            <i class="fa-solid fa-arrow-right"></i>
        </div>
        <div class="about-text">
            Welcome to the official <b>{{ $appTitle }}</b> application. Start earning daily rewards and manage your portfolio directly from your phone. Enjoy seamless deposits, instant withdrawals, and robust security features tailored for you.
        </div>
        <div class="tags-wrap">
            <div class="tag">Finance</div>
            <div class="tag">#1 Top Free</div>
            <div class="tag">Business</div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="reviews-section">
        <div class="sect-header" style="margin-top: 10px;">
            <h3>Ratings and reviews</h3>
            <i class="fa-solid fa-arrow-right"></i>
        </div>
        <p style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 20px;">Ratings and reviews are verified and are from people who use the same type of device that you use.</p>
        
        <div class="rating-box">
            <div class="rating-big">4.8</div>
            <div>
                <div class="rating-stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <div class="rating-count">13,248</div>
            </div>
        </div>

        <div class="review-card">
            <div class="reviewer">
                <div class="r-avatar">J</div>
                <div class="r-name">John Doe</div>
            </div>
            <div class="r-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <div class="r-text">Extremely fast withdrawals and very easy to configure! The latest update makes the UI incredibly smooth.</div>
        </div>
    </div>

    @include('app.main.bottom_nav')

</body>
</html>
