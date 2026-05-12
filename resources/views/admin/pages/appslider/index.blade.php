@extends('admin.partials.master')
@section('admin_content')
    <section id="dashboard-ecommerce">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title">
                            <div class="d-flex justify-content-between">
                                <div>App Icon</div>
                                <div>
                                    <a href="{{ route('admin.appslider.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bx bx-plus"></i> Add New Icon
                                    </a>
                                </div>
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
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Link</th>
                                        <th>Status</th>
                                        <th>Screenshots</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($sliders as $key => $row)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <img src="{{ asset('public/' . $row->photo) }}"
                                                     alt="slide"
                                                     style="width:90px;height:50px;object-fit:cover;border-radius:6px;">
                                            </td>
                                            <td>{{ $row->title ?? '--' }}</td>
                                            <td>{{ $row->link ?? '--' }}</td>
                                            <td>
                                                <span class="badge {{ $row->status == 'active' ? 'badge-success' : 'badge-secondary' }}">
                                                    {{ ucfirst($row->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($row->screenshot_1) <img src="{{ asset('public/' . $row->screenshot_1) }}" style="width:30px;height:30px;border-radius:4px;margin-right:2px;"> @endif
                                                @if($row->screenshot_2) <img src="{{ asset('public/' . $row->screenshot_2) }}" style="width:30px;height:30px;border-radius:4px;margin-right:2px;"> @endif
                                                @if($row->screenshot_3) <img src="{{ asset('public/' . $row->screenshot_3) }}" style="width:30px;height:30px;border-radius:4px;margin-right:2px;"> @endif
                                                @if($row->screenshot_4) <img src="{{ asset('public/' . $row->screenshot_4) }}" style="width:30px;height:30px;border-radius:4px;margin-right:2px;"> @endif
                                                @if($row->screenshot_5) <img src="{{ asset('public/' . $row->screenshot_5) }}" style="width:30px;height:30px;border-radius:4px;"> @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.appslider.create', $row->id) }}"
                                                   class="btn btn-warning btn-sm" data-toggle="tooltip" title="Edit">
                                                    <i class="bx bx-pencil"></i>
                                                </a>
                                                <form method="POST"
                                                      action="{{ route('admin.appslider.delete', $row->id) }}"
                                                      class="d-inline">
                                                    @csrf
                                                    {{ method_field('DELETE') }}
                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm delete_confirm{{ $row->id }}"
                                                            data-toggle="tooltip" title="Delete">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                    @include('admin.partials.delete-confirmation')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
