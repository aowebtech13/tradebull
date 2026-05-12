@extends('admin.partials.master')
@section('admin_content')
    <style>
        .card-body {
            background: #425c49;
        }

        .text-muted {
            color: #fff !important;
        }

        h3 {
            color: #fff;
        }

        /* ===== TODAY SECTION ===== */
        .today-section {
            margin-top: 30px;
        }
        .today-section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .today-section-heading .today-badge {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .today-section-heading h5 {
            margin: 0;
            color: #e0ffe8;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: .5px;
        }
        .today-section-heading small {
            color: #aed9b8;
            font-size: 12px;
        }

        /* Today stat cards */
        .today-card {
            border-radius: 14px;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            transition: transform .2s, box-shadow .2s;
            margin-bottom: 18px;
        }
        .today-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 28px rgba(0,0,0,0.35);
        }
        .today-card .card-body {
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .today-card .tc-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .today-card .tc-info {
            flex: 1;
        }
        .today-card .tc-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 4px;
            opacity: .85;
        }
        .today-card .tc-value {
            font-size: 22px;
            font-weight: 800;
            line-height: 1;
            color: #fff;
        }
        .today-card .tc-sub {
            font-size: 11px;
            opacity: .7;
            margin-top: 3px;
        }

        /* Color themes */
        .tc-green  { background: linear-gradient(135deg, #1f4d35, #2e7d52); }
        .tc-teal   { background: linear-gradient(135deg, #0f3d40, #1a6b70); }
        .tc-amber  { background: linear-gradient(135deg, #4a3000, #8a5e00); }
        .tc-red    { background: linear-gradient(135deg, #4a1010, #8a2020); }
        .tc-blue   { background: linear-gradient(135deg, #102040, #1a4080); }
        .tc-purple { background: linear-gradient(135deg, #2d1050, #5a1e9a); }
        .tc-indigo { background: linear-gradient(135deg, #151540, #282878); }
        .tc-rose   { background: linear-gradient(135deg, #4a1030, #8a1050); }

        .tc-icon.green  { background: rgba(56,239,125,.15); color: #38ef7d; }
        .tc-icon.teal   { background: rgba(17,153,142,.15); color: #11998e; }
        .tc-icon.amber  { background: rgba(255,193,7,.15);  color: #ffc107; }
        .tc-icon.red    { background: rgba(220,53,69,.15);  color: #e05260; }
        .tc-icon.blue   { background: rgba(13,110,253,.15); color: #4d9eff; }
        .tc-icon.purple { background: rgba(111,66,193,.15); color: #a56ef5; }
        .tc-icon.indigo { background: rgba(102,16,242,.15); color: #8c5cf7; }
        .tc-icon.rose   { background: rgba(214,51,132,.15); color: #e8658d; }

        .divider-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #7ab98a;
            margin: 8px 0 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .divider-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(122,185,138,.25);
        }
    </style>

    <section id="dashboard-ecommerce">
        <div class="row">
            <div class="col-xl-12 col-12 dashboard-users">
                <div class="row  ">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-user font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Users</div>
                                            <h3 class="mb-0">{{\App\Models\User::get()->count()}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4 col-12 dashboard-users-success">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-success mx-auto mb-50">
                                                <i class="bx bx-briefcase-alt font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Total Purchase</div>
                                            <h3 class="mb-0">{{\App\Models\Purchase::get()->count()}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4 col-12 dashboard-users-success">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-success mx-auto mb-50">
                                                <i class="bx bx-briefcase-alt font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Total Checkin</div>
                                            <h3 class="mb-0">{{\App\Models\Checkin::get()->count()}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Approved Withdraw</div>
                                            <h3 class="mb-0">{{price(\App\Models\Withdrawal::where('status', 'approved')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Pending Withdraw</div>
                                            <h3 class="mb-0">{{price(\App\Models\Withdrawal::where('status', 'pending')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Rejected Withdraw</div>
                                            <h3 class="mb-0">{{price(\App\Models\Withdrawal::where('status', 'rejected')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Approved Deposit</div>
                                            <h3 class="mb-0">{{price(\App\Models\Deposit::where('status', 'approved')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Pending Deposit</div>
                                            <h3 class="mb-0">{{price(\App\Models\Deposit::where('status', 'pending')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Rejected Deposit</div>
                                            <h3 class="mb-0">{{price(\App\Models\Deposit::where('status', 'rejected')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
         TODAY'S SUMMARY SECTION
    ============================================================ --}}
    <section class="today-section">
        <div class="row">
            <div class="col-12">
                {{-- Section heading --}}
                <div class="today-section-heading">
                    <h5><i class="bx bx-calendar-check me-1"></i> Today's Summary</h5>
                    <span class="today-badge">Live</span>
                    <small>{{ \Carbon\Carbon::today()->format('D, d M Y') }}</small>
                </div>
            </div>
        </div>

        {{-- Row 1: Users & Checkins --}}
        <div class="divider-label">Users &amp; Activity</div>
        <div class="row">
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-green">
                    <div class="card-body">
                        <div class="tc-icon green"><i class="bx bx-user-plus"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">New Registrations</div>
                            <div class="tc-value">{{ $today_users }}</div>
                            <div class="tc-sub text-white">Users joined today</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-teal">
                    <div class="card-body">
                        <div class="tc-icon teal"><i class="bx bx-check-circle"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Today Checkins</div>
                            <div class="tc-value">{{ $today_checkins }}</div>
                            <div class="tc-sub text-white">Check-ins done today</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-purple">
                    <div class="card-body">
                        <div class="tc-icon purple"><i class="bx bx-package"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Active Plans Today</div>
                            <div class="tc-value">{{ $today_plans_active }}</div>
                            <div class="tc-sub text-white">Out of {{ $today_plans_total }} purchased</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-indigo">
                    <div class="card-body">
                        <div class="tc-icon indigo"><i class="bx bx-cart"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Total Purchases</div>
                            <div class="tc-value">{{ $today_plans_total }}</div>
                            <div class="tc-sub text-white">Plans purchased today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 2: Today Deposits --}}
        <div class="divider-label">Deposits <span style="font-size:10px;color:#5eb87a;">({{ $today_deposit_count }} transactions)</span></div>
        <div class="row">
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-blue">
                    <div class="card-body">
                        <div class="tc-icon blue"><i class="bx bx-money"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Total Deposit</div>
                            <div class="tc-value">{{ price($today_deposit_total) }}</div>
                            <div class="tc-sub text-white">All deposits today</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-green">
                    <div class="card-body">
                        <div class="tc-icon green"><i class="bx bx-badge-check"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Approved Deposit</div>
                            <div class="tc-value">{{ price($today_deposit_approved) }}</div>
                            <div class="tc-sub text-white">Confirmed today</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-amber">
                    <div class="card-body">
                        <div class="tc-icon amber"><i class="bx bx-time-five"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Pending Deposit</div>
                            <div class="tc-value">{{ price($today_deposit_pending) }}</div>
                            <div class="tc-sub text-white">Awaiting approval</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-red">
                    <div class="card-body">
                        <div class="tc-icon red"><i class="bx bx-x-circle"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Rejected Deposit</div>
                            <div class="tc-value">{{ price($today_deposit_rejected) }}</div>
                            <div class="tc-sub text-white">Declined today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 3: Today Withdrawals --}}
        <div class="divider-label">Withdrawals <span style="font-size:10px;color:#5eb87a;">({{ $today_withdraw_count }} transactions)</span></div>
        <div class="row">
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-indigo">
                    <div class="card-body">
                        <div class="tc-icon indigo"><i class="bx bx-transfer"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Total Withdrawal</div>
                            <div class="tc-value">{{ price($today_withdraw_total) }}</div>
                            <div class="tc-sub text-white">All withdrawals today</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-teal">
                    <div class="card-body">
                        <div class="tc-icon teal"><i class="bx bx-badge-check"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Approved Withdraw</div>
                            <div class="tc-value">{{ price($today_withdraw_approved) }}</div>
                            <div class="tc-sub text-white">Paid out today</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-amber">
                    <div class="card-body">
                        <div class="tc-icon amber"><i class="bx bx-time-five"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Pending Withdraw</div>
                            <div class="tc-value">{{ price($today_withdraw_pending) }}</div>
                            <div class="tc-sub text-white">Awaiting approval</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card today-card tc-rose">
                    <div class="card-body">
                        <div class="tc-icon rose"><i class="bx bx-x-circle"></i></div>
                        <div class="tc-info">
                            <div class="tc-label text-white">Rejected Withdraw</div>
                            <div class="tc-value">{{ price($today_withdraw_rejected) }}</div>
                            <div class="tc-sub text-white">Declined today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
