<style>
    /* High-Performance Bottom Nav */
    .bottom-nav {
        position: fixed;
        bottom: 0; 
        left: 0; 
        width: 100%;
        background: rgba(11, 14, 17, 0.98); /* Deep Binance Black */
        backdrop-filter: blur(15px);
        /* Handles iPhone notch/home bar padding */
        padding: 10px 0 calc(env(safe-area-inset-bottom) + 8px); 
        display: flex;
        border-top: 1px solid #2B3139;
        z-index: 1000;
        box-shadow: 0 -8px 25px rgba(0,0,0,0.5);
    }

    .bottom-nav-item { 
        flex: 1; 
        text-align: center; 
        color: #848E9C; /* Subtle Gray */
        cursor: pointer; 
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    /* Active State: Binance Gold & Glow */
    .bottom-nav-item.active { 
        color: #7CE10A; 
    }

    .bottom-nav-item.active i {
        transform: translateY(-3px);
        text-shadow: 0 0 12px rgba(252, 213, 53, 0.5);
    }

    .bottom-nav-item i { 
        font-size: 1.3rem; 
        margin-bottom: 5px;
        transition: transform 0.2s ease;
    }

    .bottom-nav-item p { 
        font-size: 0.62rem; 
        font-weight: 700; 
        margin: 0; 
        text-transform: uppercase;
        letter-spacing: 0.4px;
        opacity: 0.9;
    }

    /* Subtle active indicator dot */
    .bottom-nav-item.active::after {
        content: '';
        position: absolute;
        bottom: -5px;
        width: 4px;
        height: 4px;
        background: #7CE10A;
        border-radius: 50%;
        box-shadow: 0 0 8px #7CE10A;
    }
</style>

<div class="bottom-nav">
    <div class="bottom-nav-item {{ ($active ?? '') == 'home' ? 'active' : '' }}" onclick="window.location.href='{{ route('dashboard') }}'">
        <i class="fa-solid fa-house-chimney"></i>
        <p>Home</p>
    </div>
    
    <div class="bottom-nav-item {{ ($active ?? '') == 'trade' ? 'active' : '' }}" onclick="window.location.href='{{ route('trade.index') }}'">
        <i class="fa-solid fa-chart-line"></i>
        <p>Trade</p>
    </div>

    <div class="bottom-nav-item {{ ($active ?? '') == 'order' ? 'active' : '' }}" onclick="window.location.href='{{route('trade.log')}}'">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <p>Logs</p>
    </div>

    <div class="bottom-nav-item {{ ($active ?? '') == 'team' ? 'active' : '' }}" onclick="window.location.href='{{ route('user.team') }}'">
        <i class="fa-solid fa-users-viewfinder"></i>
        <p>Team</p>
    </div>

    <div class="bottom-nav-item {{ ($active ?? '') == 'mine' ? 'active' : '' }}" onclick="window.location.href='{{ route('profile') }}'">
        <i class="fa-solid fa-wallet"></i>
        <p>Assets</p>
    </div>
</div>