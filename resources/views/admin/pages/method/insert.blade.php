@extends('admin.partials.master')
@section('admin_content')
    <section id="dashboard-ecommerce">
        <div class="row">
            <div class="col-12">
                <form action="{{route('admin.method.insert')}}" method="POST" enctype="multipart/form-data">@csrf
                    <input type="hidden" name="id" value="{{$data ? $data->id : ''}}">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <div class="d-flex justify-content-between">
                                    <div>{{$data ? 'Update' : 'Create New'}} Payment-method</div>
                                    <div>
                                        <a href="{{route('admin.method.index')}}" class="btn btn-primary btn-sm"> <i
                                                class="bx bx-left-arrow"></i> Method List</a>
                                    </div>
                                </div>
                            </h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="channel">Channel Name</label>
                                        <input type="text" class="form-control is-valid"
                                               name="channel" id="channel"
                                               placeholder="channel" value="{{$data ? $data->channel : old('channel')}}" required>
                                        <div class="valid-feedback">
                                            <i class="bx bx-radio-circle"></i>
                                            Note: This is filed is required
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="receiver">receiver Name</label>
                                        <input type="text" class="form-control is-valid"
                                               name="receiver" id="receiver"
                                               placeholder="receiver" value="{{$data ? $data->receiver : old('receiver')}}" required>
                                        <div class="valid-feedback">
                                            <i class="bx bx-radio-circle"></i>
                                            Note: This is filed is required
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="address">Channel address</label>
                                        <input type="text" class="form-control is-valid"
                                               name="address" id="address"
                                               placeholder="address" value="{{$data ? $data->address : old('address')}}" required>
                                        <div class="valid-feedback">
                                            <i class="bx bx-radio-circle"></i>
                                            Note: This is filed is required
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="minimum">Minimum Deposit</label>
                                        <input type="number" class="form-control is-valid"
                                               name="minimum" id="minimum"
                                               placeholder="minimum" value="{{$data ? $data->minimum : old('minimum')}}" required>
                                        <div class="valid-feedback">
                                            <i class="bx bx-radio-circle"></i>
                                            Note: This is filed is required
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="maximum">maximum Deposit</label>
                                        <input type="number" class="form-control is-valid"
                                               name="maximum" id="maximum"
                                               placeholder="maximum" value="{{$data ? $data->maximum : old('maximum')}}" required>
                                        <div class="valid-feedback">
                                            <i class="bx bx-radio-circle"></i>
                                            Note: This is filed is required
                                        </div>
                                    </div>
                                    
                                     <div class="col-sm-12">
                                            <label for="type">Type</label>
                                            <select name="type" id="type" class="form-control is_valid">
                                                <option value="">Select type</option>
                                                <option value="usdt" @if($data && $data->type == 'usdt') selected @endif>USDT</option>
                                                <option value="wallet" @if($data && $data->type == 'wallet') selected @endif>E-Wallet</option>
                                            </select>
                                        </div>

                                    @if($data)
                                        <div class="col-sm-6">
                                            <label for="status">Status</label>
                                            <select name="status" id="status" class="form-control is_valid">
                                                <option value="">Select status</option>
                                                <option value="active" @if($data->status == 'active') selected @endif>Active</option>
                                                <option value="inactive" @if($data->status == 'inactive') selected @endif>In-Active</option>
                                            </select>
                                        </div>
                                    @endif

                                    {{-- ===== Screenshot Required Toggle ===== --}}
                                    <div class="col-sm-{{ $data ? '6' : '12' }} mt-2">
                                        <label for="screenshot_required">
                                            <i class="bx bx-camera"></i> Screenshot Required from User?
                                        </label>
                                        <select name="screenshot_required" id="screenshot_required" class="form-control">
                                            <option value="no"  @if($data && $data->screenshot_required == 'no')  selected @endif>❌ No  — Transaction ID only</option>
                                            <option value="yes" @if($data && $data->screenshot_required == 'yes') selected @endif>✅ Yes — Require screenshot upload</option>
                                        </select>
                                        <small class="text-muted">
                                            When set to <strong>Yes</strong>, the deposit confirmation page will ask the user to upload a payment screenshot.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Submit Button -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title">
                                <div class="d-flex justify-content-between">
                                    <div style="margin-top: .7rem !important">
                                        Submit Your Payment-method Information
                                    </div>
                                    <div>
                                        <div class="form-group mb-0">
                                            <button type="submit" class="btn btn-success"><i
                                                    class="bx bx-plus"></i>{{$data ? 'Update' : 'Submit'}} </button>
                                        </div>
                                    </div>
                                </div>
                            </h6>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script>
        function showPreview(event){
            if(event.target.files.length > 0){
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("file-ip-1-preview");
                preview.src = src;
                preview.style.display = "block";
            }
        }
    </script>
@endsection
