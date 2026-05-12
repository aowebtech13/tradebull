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
                                <i class="bx bx-history text-primary mr-1"></i>
                                Binary Trade History
                                <span class="badge badge-primary ml-1">{{ $trades->total() }} Total</span>
                            </div>
                            <a href="{{ route('admin.binary-trade.live') }}" class="btn btn-sm btn-success">
                                <i class="bx bx-pulse"></i> View Live Trades
                            </a>
                        </div>
                    </h4>
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                            <table class="table table-striped dataex-html5-selectors">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Symbol</th>
                                        <th>Direction</th>
                                        <th>Amount</th>
                                        <th>Open Price</th>
                                        <th>Close Price</th>
                                        <th>Profit/Loss</th>
                                        <th>Duration</th>
                                        <th>Opened At</th>
                                        <th>Closed At</th>
                                        <th>Result</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($trades as $key => $trade)
                                    <tr>
                                        <td>{{ ($trades->currentPage() - 1) * $trades->perPage() + $key + 1 }}</td>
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
                                        <td>{{ $trade->close_price ?? '-' }}</td>
                                        <td>
                                            @if($trade->result === 'win')
                                                <span class="text-success">+{{ price($trade->profit) }}</span>
                                            @elseif($trade->result === 'loss')
                                                <span class="text-danger">-{{ price($trade->amount) }}</span>
                                            @else
                                                <span class="text-muted">{{ price(0) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $trade->duration }}s</td>
                                        <td>{{ $trade->opened_at ? $trade->opened_at->format('d-m-Y H:i:s') : '-' }}</td>
                                        <td>{{ $trade->closed_at ? $trade->closed_at->format('d-m-Y H:i:s') : '-' }}</td>
                                        <td>
                                            @if($trade->result === 'win')
                                                <span class="badge badge-success">WIN</span>
                                            @elseif($trade->result === 'loss')
                                                <span class="badge badge-danger">LOSS</span>
                                            @else
                                                <span class="badge badge-secondary">DRAW</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center text-muted py-3">
                                            <i class="bx bx-info-circle"></i> No trade history found.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-2">
                            {{ $trades->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
