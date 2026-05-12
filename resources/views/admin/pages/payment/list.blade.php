@extends('admin.partials.master')
@section('admin_content')
<style>
    div#DataTables_Table_0_wrapper .btn {
    padding: 0 1.5rem;
    margin: 9px !important;
}
/* Screenshot Thumbnail */
.screenshot-thumb {
    width: 60px;
    height: 45px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid #ddd;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}
.screenshot-thumb:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}
/* Lightbox Modal */
#screenshotModal .modal-dialog { max-width: 700px; }
#screenshotModal img { width: 100%; border-radius: 8px; }
.badge-no-screenshot {
    background: #f0f0f0;
    color: #999;
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 10px;
    font-weight: 500;
}
</style>
    <section id="dashboard-ecommerce">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title">
                            <div class="d-flex justify-content-between">
                                <div>{{$title}} Payment Lists</div>
                            </div>
                        </h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard">
                            <div class="table-responsive">
                                <table class="table table-striped dataex-html5-selectors">
                                    <thead>
                                    <tr>
                                        <th>S.N</th>
                                        <th>User</th>
                                        <th>Channel</th>
                                        <th>Number</th>
                                        <th>Transaction</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Screenshot</th>
                                        <th>Active</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($payments as $key => $row)
                                        <tr>
                                            <td>{{$key + 1}}</td>
                                            <td>
                                                {{$row->user->ref_id ?? '--'}}
                                            </td>
                                            <td>
                                                {{$row->method_name}}
                                            </td>
                                            <td>
                                                {{$row->address}}
                                            </td>
                                            <td>
                                                {{$row->transaction_id}}
                                            </td>
                                            <td>
                                                {{price($row->amount)}}
                                            </td>
                                            <td>
                                                <span class="badge @if($row->status == 'pending') badge-warning @elseif($row->status == 'approved') badge-success  @elseif($row->status == 'rejected') badge-danger @endif" style="font-size: 8px">{{$row->status}}</span>
                                            </td>
                                            <td>
                                                @if($row->screenshot)
                                                    <img
                                                        src="{{ asset('public/' . $row->screenshot) }}"
                                                        class="screenshot-thumb"
                                                        alt="Payment Screenshot"
                                                        onclick="showScreenshot('{{ asset('public/' . $row->screenshot) }}')"
                                                    >
                                                @else
                                                    <span class="badge-no-screenshot">None</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($row->status == 'approved')
                                                    <span style="color: green">Payment Approved</span>
                                                @elseif($row->status == 'pending')
                                                    <a href="{{route('payment.status.change.approved', $row->id)}}" class="btn btn-success">Approved</a>
                                                    <a href="{{route('payment.status.change.rejected', $row->id)}}" class="btn btn-danger">Rejected</a>
                                                @elseif($row->status == 'rejected')
                                                    <span style="color: red">Payment Rejected</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Screenshot Lightbox Modal --}}
    <div class="modal fade" id="screenshotModal" tabindex="-1" role="dialog" aria-labelledby="screenshotModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="screenshotModalLabel"><i class="bx bx-image-alt"></i> Payment Screenshot</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center p-2">
                    <img id="modalScreenshotImg" src="" alt="Payment Screenshot" style="max-width:100%; border-radius:8px; display:block; margin:auto;">
                </div>
                <div class="modal-footer">
                    <a id="modalScreenshotDownload" href="" target="_blank" class="btn btn-primary btn-sm">
                        <i class="bx bx-link-external"></i> Open Full Size
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showScreenshot(imgUrl) {
            document.getElementById('modalScreenshotImg').src = imgUrl;
            document.getElementById('modalScreenshotDownload').href = imgUrl;
            // Support both Bootstrap 4 (jQuery) and Bootstrap 5
            if (typeof $ !== 'undefined' && $.fn.modal) {
                $('#screenshotModal').modal('show');
            } else if (typeof bootstrap !== 'undefined') {
                var modal = new bootstrap.Modal(document.getElementById('screenshotModal'));
                modal.show();
            }
        }
    </script>
@endsection


