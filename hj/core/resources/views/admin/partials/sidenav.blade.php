@php $admin = auth()->guard('admin')->user(); @endphp
<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{ route('admin.dashboard') }}" class="sidebar__main-logo"><img src="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" alt="@lang('image')"></a>
        </div>
        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                
                {{-- Dashboard Section --}}
                <li class="sidebar-menu-item {{ menuActive('admin.dashboard') }}">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-house"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>

                {{-- Quick Access Links --}}
                @if($admin->hasPermission('admin.users.duplicate'))
                <li class="sidebar-menu-item {{ menuActive('admin.users.duplicate') }}">
                    <a href="{{ route('admin.users.duplicate') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-users-viewfinder"></i>
                        <span class="menu-title">@lang('Duplicate Users')</span>
                    </a>
                </li>
                @endif

                @if($admin->hasPermission('admin.referrals.*'))
                <li class="sidebar-menu-item {{ menuActive('admin.referrals.*') }}">
                    <a href="{{ route('admin.referrals.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-sitemap"></i>
                        <span class="menu-title">@lang('Referral/Team')</span>
                    </a>
                </li>
                @endif

                @if($admin->hasPermission('admin.leaderboard.*'))
                <li class="sidebar-menu-item {{ menuActive('admin.leaderboard.index') }}">
                    <a href="{{ route('admin.leaderboard.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-trophy"></i>
                        <span class="menu-title">@lang('Leaderboard')</span>
                    </a>
                </li>
                @endif

                @if($admin->hasPermission('admin.analytics.index') || $admin->hasPermission('admin.system.optimize'))
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.analytics*', 'admin.system.optimize'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.analytics*', 'admin.system.optimize'], 3) }}">
                        <i class="menu-icon fa-solid fa-chart-line"></i>
                        <span class="menu-title">@lang('Site Overview')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.analytics*', 'admin.system.optimize'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.analytics.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.analytics.index') }}">
                                <a href="{{ route('admin.analytics.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Site Analytics')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.system.optimize'))
                            <li class="sidebar-menu-item {{ menuActive('admin.system.optimize') }}">
                                <a href="{{ route('admin.system.optimize') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Clear Cache')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if($admin->hasPermission('admin.users.all') || $admin->hasPermission('admin.users.active') || $admin->hasPermission('admin.users.banned') || $admin->hasPermission('admin.users.with.balance') || $admin->hasPermission('admin.users.profitable') || $admin->hasPermission('admin.users.email.unverified') || $admin->hasPermission('admin.users.mobile.unverified') || $admin->hasPermission('admin.users.kyc.pending') || $admin->hasPermission('admin.users.kyc.rejected'))
                {{-- User management Section --}}
                <li class="sidebar__menu-header">@lang('User Management')</li>
                
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.users.all', 'admin.users.active', 'admin.users.banned', 'admin.users.with.balance', 'admin.users.profitable', 'admin.users.email.*', 'admin.users.mobile.*', 'admin.users.kyc.*', 'admin.users.detail'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.users.all', 'admin.users.active', 'admin.users.banned', 'admin.users.with.balance', 'admin.users.profitable', 'admin.users.email.*', 'admin.users.mobile.*', 'admin.users.kyc.*', 'admin.users.detail'], 3) }}">
                        <i class="menu-icon fa-solid fa-users"></i>
                        <span class="menu-title">@lang('Manage Users')</span>
                        @if ($bannedUsersCount > 0 || $emailUnverifiedUsersCount > 0 || $mobileUnverifiedUsersCount > 0 || $kycUnverifiedUsersCount > 0 || $kycPendingUsersCount > 0)
                            <span class="menu-badge pill bg--danger ms-auto"><i class="fa fa-exclamation"></i></span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.users.all', 'admin.users.active', 'admin.users.banned', 'admin.users.with.balance', 'admin.users.profitable', 'admin.users.email.*', 'admin.users.mobile.*', 'admin.users.kyc.*', 'admin.users.detail'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.users.all'))
                            <li class="sidebar-menu-item {{ menuActive('admin.users.all') }}">
                                <a href="{{ route('admin.users.all') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Users')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.users.active'))
                            <li class="sidebar-menu-item {{ menuActive('admin.users.active') }}">
                                <a href="{{ route('admin.users.active') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Active Users')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.users.banned'))
                            <li class="sidebar-menu-item {{ menuActive('admin.users.banned') }}">
                                <a href="{{ route('admin.users.banned') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Banned Users')</span>
                                    @if ($bannedUsersCount) <span class="badge badge--danger ms-1">{{ $bannedUsersCount }}</span> @endif
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.users.with.balance'))
                            <li class="sidebar-menu-item {{ menuActive('admin.users.with.balance') }}">
                                <a href="{{ route('admin.users.with.balance') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('With Balance')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.users.profitable'))
                            <li class="sidebar-menu-item {{ menuActive('admin.users.profitable') }}">
                                <a href="{{ route('admin.users.profitable') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Profitable Users')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if($admin->hasPermission('admin.users.duplicate') || $admin->hasPermission('admin.referrals.index') || $admin->hasPermission('admin.leaderboard.index'))
                {{-- Referral & Rankings Section --}}
                <li class="sidebar__menu-header">@lang('Referral & Rankings')</li>

                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.users.duplicate', 'admin.referrals.*', 'admin.leaderboard.*'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.users.duplicate', 'admin.referrals.*', 'admin.leaderboard.*'], 3) }}">
                        <i class="menu-icon fa-solid fa-sitemap"></i>
                        <span class="menu-title">@lang('Referral & Rankings')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.users.duplicate', 'admin.referrals.*', 'admin.leaderboard.*'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.users.duplicate'))
                            <li class="sidebar-menu-item {{ menuActive('admin.users.duplicate') }}">
                                <a href="{{ route('admin.users.duplicate') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Duplicate Users')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.referrals.*'))
                            <li class="sidebar-menu-item {{ menuActive('admin.referrals.*') }}">
                                <a href="{{ route('admin.referrals.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Referral Management')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.leaderboard.*'))
                            <li class="sidebar-menu-item {{ menuActive('admin.leaderboard.index') }}">
                                <a href="{{ route('admin.leaderboard.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Leaderboard')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Earning Modules Section --}}
                <li class="sidebar__menu-header">@lang('Earning Modules')</li>
                
                @if($admin->hasPermission('admin.earning.methods.*'))
                <li class="sidebar-menu-item {{ menuActive('admin.earning.methods.index') }}">
                    <a href="{{ route('admin.earning.methods.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-list-check"></i>
                        <span class="menu-title">@lang('Modules Manager')</span>
                    </a>
                </li>
                @endif

                {{-- Investment Plans --}}
                @if(gs('investment_module') && ($admin->hasPermission('admin.plan.index') || $admin->hasPermission('admin.time.index')))
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.plan*', 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.plan*', 3) }}">
                        <i class="menu-icon fa-solid fa-clipboard-list"></i>
                        <span class="menu-title">@lang('Investment Plans')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.plan*', 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.plan.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.plan.index') }}">
                                <a href="{{ route('admin.plan.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Plans')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.time.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.time.index') }}">
                                <a href="{{ route('admin.time.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Plan Time')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Games & Casino --}}
                @if(gs('games_module') && ($admin->hasPermission('admin.games.index') || $admin->hasPermission('admin.games.aviator.dashboard')))
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.games*', 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.games*', 3) }}">
                        <i class="menu-icon fa-solid fa-gamepad"></i>
                        <span class="menu-title">@lang('Games & Casino')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.games*', 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.games.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.games.index') }}">
                                <a href="{{ route('admin.games.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Game Settings')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.games.aviator.dashboard'))
                            <li class="sidebar-menu-item {{ menuActive('admin.games.aviator.dashboard') }}">
                                <a href="{{ route('admin.games.aviator.dashboard') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Aviator Dashboard')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- AI Trading Bots --}}
                @if(gs('ai_bot_module') && $admin->hasPermission('admin.aibots.index'))
                <li class="sidebar-menu-item {{ menuActive('admin.aibots.index') }}">
                    <a href="{{ route('admin.aibots.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-robot"></i>
                        <span class="menu-title">@lang('AI Trading Bots')</span>
                    </a>
                </li>
                @endif

                {{-- Cloud Mining --}}
                @if(gs('mining_module') && $admin->hasPermission('admin.mining.index'))
                <li class="sidebar-menu-item {{ menuActive('admin.mining.index') }}">
                    <a href="{{ route('admin.mining.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-microchip"></i>
                        <span class="menu-title">@lang('Cloud Mining')</span>
                    </a>
                </li>
                @endif

                {{-- Options Trading --}}
                @if(gs('trading_module') && $admin->hasPermission('admin.trading.setting.index'))
                <li class="sidebar-menu-item {{ menuActive('admin.trading.setting.index') }}">
                    <a href="{{ route('admin.trading.setting.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-chart-line"></i>
                        <span class="menu-title">@lang('Options Trading')</span>
                    </a>
                </li>
                @endif

                {{-- Stocks Manager --}}
                @if($admin->hasPermission('admin.stock.index'))
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.stock*', 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.stock*', 3) }}">
                        <i class="menu-icon fa-solid fa-arrow-trend-up"></i>
                        <span class="menu-title">@lang('Stocks Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.stock*', 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.stock.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.stock.index') }}">
                                <a href="{{ route('admin.stock.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Stocks')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.stock.setting'))
                            <li class="sidebar-menu-item {{ menuActive('admin.stock.setting') }}">
                                <a href="{{ route('admin.stock.setting') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Trading Settings')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Forex Manager --}}
                @if($admin->hasPermission('admin.forex.index'))
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.forex*', 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.forex*', 3) }}">
                        <i class="menu-icon fa-solid fa-coins"></i>
                        <span class="menu-title">@lang('Forex Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.forex*', 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.forex.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.forex.index') }}">
                                <a href="{{ route('admin.forex.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Pairs')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.forex.setting'))
                            <li class="sidebar-menu-item {{ menuActive('admin.forex.setting') }}">
                                <a href="{{ route('admin.forex.setting') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Trading Settings')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- PTC Ads --}}
                @if(gs('ptc_module') && $admin->hasPermission('admin.ptc.index'))
                <li class="sidebar-menu-item {{ menuActive('admin.ptc.index') }}">
                    <a href="{{ route('admin.ptc.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-rectangle-ad"></i>
                        <span class="menu-title">@lang('PTC Ads Manager')</span>
                    </a>
                </li>
                @endif

                {{-- VIP Plans --}}
                @if($admin->hasPermission('admin.vip.index'))
                <li class="sidebar-menu-item {{ menuActive('admin.vip.index') }}">
                    <a href="{{ route('admin.vip.index') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-gem"></i>
                        <span class="menu-title">@lang('VIP Plans')</span>
                    </a>
                </li>
                @endif



                {{-- Gateways Management Section --}}
                @if($admin->hasPermission('admin.gateway.automatic.index') || $admin->hasPermission('admin.gateway.manual.index') || $admin->hasPermission('admin.withdraw.method.index'))
                <li class="sidebar__menu-header">@lang('Gateways Management')</li>

                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.gateway.*', 'admin.withdraw.method.*'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.gateway.*', 'admin.withdraw.method.*'], 3) }}">
                        <i class="menu-icon fa-solid fa-credit-card"></i>
                        <span class="menu-title">@lang('Manage Gateways')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.gateway.*', 'admin.withdraw.method.*'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.gateway.automatic.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.gateway.automatic.index') }}">
                                <a href="{{ route('admin.gateway.automatic.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Automatic Gateways')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.gateway.manual.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.gateway.manual.index') }}">
                                <a href="{{ route('admin.gateway.manual.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Manual Gateways')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.withdraw.method.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.method.index') }}">
                                <a href="{{ route('admin.withdraw.method.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Withdrawal Gateways')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Deposit Management Section --}}
                @if($admin->hasPermission('admin.deposit.pending') || $admin->hasPermission('admin.deposit.approved') || $admin->hasPermission('admin.deposit.successful') || $admin->hasPermission('admin.deposit.rejected') || $admin->hasPermission('admin.deposit.list'))
                <li class="sidebar__menu-header">@lang('Deposit Management')</li>
                
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.deposit*'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.deposit*'], 3) }}">
                        <i class="menu-icon fa-solid fa-piggy-bank"></i>
                        <span class="menu-title">@lang('Manage Deposits')</span>
                        @if ($pendingDepositsCount > 0)
                            <span class="menu-badge pill bg--danger ms-auto"><i class="fa fa-exclamation"></i></span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.deposit*'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.deposit.pending'))
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.pending') }}">
                                <a href="{{ route('admin.deposit.pending') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Deposits')</span>
                                    @if($pendingDepositsCount) <span class="badge badge--danger ms-1">{{ $pendingDepositsCount }}</span> @endif
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.deposit.approved'))
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.approved') }}">
                                <a href="{{ route('admin.deposit.approved') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Approved Deposits')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.deposit.successful'))
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.successful') }}">
                                <a href="{{ route('admin.deposit.successful') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Successful Deposits')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.deposit.rejected'))
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.rejected') }}">
                                <a href="{{ route('admin.deposit.rejected') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Rejected Deposits')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.deposit.list'))
                            <li class="sidebar-menu-item {{ menuActive('admin.deposit.list') }}">
                                <a href="{{ route('admin.deposit.list') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Deposits')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Withdraw Management Section --}}
                @if($admin->hasPermission('admin.withdraw.data.pending') || $admin->hasPermission('admin.withdraw.data.approved') || $admin->hasPermission('admin.withdraw.data.rejected') || $admin->hasPermission('admin.withdraw.data.all'))
                <li class="sidebar__menu-header">@lang('Withdraw Management')</li>

                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.withdraw*'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.withdraw*'], 3) }}">
                        <i class="menu-icon fa-solid fa-wallet"></i>
                        <span class="menu-title">@lang('Manage Withdrawals')</span>
                        @if ($pendingWithdrawCount > 0)
                            <span class="menu-badge pill bg--danger ms-auto"><i class="fa fa-exclamation"></i></span>
                        @endif
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.withdraw*'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.withdraw.data.pending'))
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.pending') }}">
                                <a href="{{ route('admin.withdraw.data.pending') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Pending Withdrawals')</span>
                                    @if($pendingWithdrawCount) <span class="badge badge--danger ms-1">{{ $pendingWithdrawCount }}</span> @endif
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.withdraw.data.approved'))
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.approved') }}">
                                <a href="{{ route('admin.withdraw.data.approved') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Approved Withdrawals')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.withdraw.data.rejected'))
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.rejected') }}">
                                <a href="{{ route('admin.withdraw.data.rejected') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Rejected Withdrawals')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.withdraw.data.all'))
                            <li class="sidebar-menu-item {{ menuActive('admin.withdraw.data.all') }}">
                                <a href="{{ route('admin.withdraw.data.all') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('All Withdrawals')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Rewards & Bonus Management --}}
                @if($admin->hasPermission('admin.salary.list') || $admin->hasPermission('admin.daily_reward.index') || $admin->hasPermission('admin.promocode.list') || $admin->hasPermission('admin.report.transaction'))
                <li class="sidebar__menu-header">@lang('Rewards & Bonus')</li>
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.promocode.list', 'admin.salary.list', 'admin.daily_reward.index', 'admin.report.transaction'], 3) && (request()->remark == 'balance_transfer' || menuActive(['admin.promocode.list', 'admin.salary.list', 'admin.daily_reward.index'], 1)) ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.promocode.list', 'admin.salary.list', 'admin.daily_reward.index', 'admin.report.transaction'], 3) }}">
                        <i class="menu-icon fa-solid fa-gift"></i>
                        <span class="menu-title">@lang('Bonus Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.promocode.list', 'admin.salary.list', 'admin.daily_reward.index', 'admin.report.transaction'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.salary.list'))
                            <li class="sidebar-menu-item {{ menuActive('admin.salary.list') }}">
                                <a href="{{ route('admin.salary.list') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Salary System')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.daily_reward.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.daily_reward.index') }}">
                                <a href="{{ route('admin.daily_reward.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Daily Rewards')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.promocode.list'))
                            <li class="sidebar-menu-item {{ menuActive('admin.promocode.list') }}">
                                <a href="{{ route('admin.promocode.list') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Promo Codes')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.report.transaction'))
                            <li class="sidebar-menu-item {{ request()->remark == 'balance_transfer' ? 'active' : '' }}">
                                <a href="{{ route('admin.report.transaction') . '?remark=balance_transfer' }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Balance Transfer')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Frontend & CMS Section --}}
                @if($admin->hasPermission('admin.frontend.index') || $admin->hasPermission('admin.frontend.banner') || $admin->hasPermission('admin.frontend.links') || $admin->hasPermission('admin.ticket.index') || $admin->hasPermission('admin.report.transaction'))
                <li class="sidebar__menu-header">@lang('Frontend & CMS')</li>
                
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.frontend.index', 'admin.frontend.sections', 'admin.ticket.index', 'admin.report.transaction'], 3) && request()->remark != 'balance_transfer' ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.frontend.index', 'admin.frontend.sections', 'admin.ticket.index', 'admin.report.transaction'], 3) }}">
                        <i class="menu-icon fa-solid fa-puzzle-piece"></i>
                        <span class="menu-title">@lang('Frontend Hub')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.frontend.index', 'admin.frontend.sections', 'admin.ticket.index', 'admin.report.transaction'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.frontend.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.frontend.index') }}">
                                <a href="{{ route('admin.frontend.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Manage Section')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.frontend.banner'))
                            <li class="sidebar-menu-item {{ request()->path() == 'frontend/frontend-sections/banner' ? 'active' : '' }}">
                                <a href="{{route('admin.frontend.sections', 'banner')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Sliding Banner')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.frontend.links'))
                            <li class="sidebar-menu-item {{ request()->path() == 'frontend/frontend-sections/links' ? 'active' : '' }}">
                                <a href="{{route('admin.frontend.sections', 'links')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Important Links')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.ticket.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.ticket.index') }}">
                                <a href="{{ route('admin.ticket.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Support Tickets')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.report.transaction'))
                            <li class="sidebar-menu-item {{ menuActive(['admin.report.transaction', 'admin.report.transaction.search']) && request()->remark != 'balance_transfer' ? 'active' : '' }}">
                                <a href="{{ route('admin.report.transaction') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Transaction Logs')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- Staff & Roles Section --}}
                @if($admin->hasPermission('admin.staff.admins') || $admin->hasPermission('admin.staff.roles'))
                <li class="sidebar__menu-header">@lang('Staff Management')</li>
                
                @if($admin->hasPermission('admin.staff.admins'))
                <li class="sidebar-menu-item {{ menuActive('admin.staff.admins') }}">
                    <a href="{{ route('admin.staff.admins') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-user-tie"></i>
                        <span class="menu-title">@lang('Manage Admins')</span>
                    </a>
                </li>
                @endif
                @if($admin->hasPermission('admin.staff.roles'))
                <li class="sidebar-menu-item {{ menuActive('admin.staff.roles') }}">
                    <a href="{{ route('admin.staff.roles') }}" class="nav-link">
                        <i class="menu-icon fa-solid fa-user-shield"></i>
                        <span class="menu-title">@lang('Admin Roles')</span>
                    </a>
                </li>
                @endif
                @endif

                {{-- Email Management Section --}}
                @if($admin->hasPermission('admin.setting.notification.email') || $admin->hasPermission('admin.setting.notification.global.email') || $admin->hasPermission('admin.setting.notification.templates'))
                <li class="sidebar__menu-header">@lang('Email Management')</li>
                
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive('admin.setting.notification*', 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive('admin.setting.notification*', 3) }}">
                        <i class="menu-icon fa-solid fa-envelope"></i>
                        <span class="menu-title">@lang('Email Manager')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive('admin.setting.notification*', 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.setting.notification.email'))
                            <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.email') }}">
                                <a href="{{ route('admin.setting.notification.email') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Email Setting')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.setting.notification.global.email'))
                            <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.global.email') }}">
                                <a href="{{ route('admin.setting.notification.global.email') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Global Template')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.setting.notification.templates'))
                            <li class="sidebar-menu-item {{ menuActive('admin.setting.notification.templates') }}">
                                <a href="{{ route('admin.setting.notification.templates') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Notification Templates')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                {{-- System Settings Section --}}
                @if($admin->hasPermission('admin.setting.general') || $admin->hasPermission('admin.setting.system.configuration') || $admin->hasPermission('admin.setting.logo.icon') || $admin->hasPermission('admin.seo') || $admin->hasPermission('admin.security') || $admin->hasPermission('admin.system.update') || $admin->hasPermission('admin.system.backup.index'))
                <li class="sidebar__menu-header">@lang('System & Control')</li>
                
                <li class="sidebar-menu-item sidebar-dropdown {{ menuActive(['admin.setting.*', 'admin.seo', 'admin.security*', 'admin.system.update', 'admin.system.backup.index'], 3) }}">
                    <a href="javascript:void(0)" class="{{ menuActive(['admin.setting.*', 'admin.seo', 'admin.security*', 'admin.system.update', 'admin.system.backup.index'], 3) }}">
                        <i class="menu-icon fa-solid fa-gears"></i>
                        <span class="menu-title">@lang('Global Settings')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['admin.setting.*', 'admin.seo', 'admin.security*', 'admin.system.update', 'admin.system.backup.index'], 2) }}">
                        <ul>
                            @if($admin->hasPermission('admin.setting.general'))
                            <li class="sidebar-menu-item {{ menuActive('admin.setting.general') }}">
                                <a href="{{ route('admin.setting.general') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('General Settings')</span>
                                </a>
                            </li>
                            @endif
                            @if($admin->hasPermission('admin.setting.system.configuration'))
                            <li class="sidebar-menu-item {{ menuActive('admin.setting.system.configuration') }}">
                                <a href="{{ route('admin.setting.system.configuration') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('System Config')</span>
                                </a>
                            </li>
                            @endif

                            @if($admin->hasPermission('admin.setting.logo.icon'))
                            <li class="sidebar-menu-item {{ menuActive('admin.setting.logo.icon') }}">
                                <a href="{{ route('admin.setting.logo.icon') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Logo & Favicon')</span>
                                </a>
                            </li>
                            @endif

                            @if($admin->hasPermission('admin.seo'))
                            <li class="sidebar-menu-item {{ menuActive('admin.seo') }}">
                                <a href="{{ route('admin.seo') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('SEO Configuration')</span>
                                </a>
                            </li>
                            @endif

                            @if($admin->hasPermission('admin.app.settings.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.app.settings.index') }}">
                                <a href="{{ route('admin.app.settings.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('App Settings')</span>
                                </a>
                            </li>
                            @endif

                            @if($admin->hasPermission('admin.security'))
                            <li class="sidebar-menu-item {{ menuActive('admin.security') }}">
                                <a href="{{ route('admin.security') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Security Manager')</span>
                                </a>
                            </li>
                            @endif

                            @if($admin->hasPermission('admin.system.update'))
                            <li class="sidebar-menu-item {{ menuActive('admin.system.update') }}">
                                <a href="{{ route('admin.system.update') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('System Update')</span>
                                </a>
                            </li>
                            
                            @endif
                            @if($admin->hasPermission('admin.system.backup.index'))
                            <li class="sidebar-menu-item {{ menuActive('admin.system.backup.index') }}">
                                <a href="{{ route('admin.system.backup.index') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('System Backup')</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

            </ul>
        </div>
    </div>
</div>
@push('script')
    <script>
        if ($('li').hasClass('active')) {
            $('#sidebar__menuWrapper').animate({
                scrollTop: eval($(".active").offset().top - 320)
            }, 500);
        }
    </script>
@endpush
