@extends('admin.partials.master')
@section('admin_content')
    <section id="dashboard-ecommerce">
        <div class="row">
            <div class="col-12">
                <form action="{{ route('admin.appslider.insert') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $data ? $data->id : '' }}">

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <div class="d-flex justify-content-between">
                                    <div>{{ $data ? 'Update' : 'Add New' }} App Icon</div>
                                    <div>
                                        <a href="{{ route('admin.appslider.index') }}" class="btn btn-primary btn-sm">
                                            <i class="bx bx-left-arrow"></i> Back to List
                                        </a>
                                    </div>
                                </div>
                            </h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="row">

                                    {{-- Current Image Preview --}}
                                    @if($data && $data->photo)
                                        <div class="col-12 mb-1">
                                            <label>Current Image</label><br>
                                            <img src="{{ asset('public/' . $data->photo) }}"
                                                 alt="current slide"
                                                 style="height:120px;border-radius:8px;border:1px solid #ddd;">
                                        </div>
                                    @endif

                                    {{-- Upload Image --}}
                                    <div class="col-12 mb-1">
                                        <label for="photo">
                                            Slide Image {{ $data ? '(leave empty to keep current)' : '' }}
                                            @if(!$data) <span class="text-danger">*</span> @endif
                                        </label>
                                        <input type="file" name="photo" id="photo"
                                               class="form-control"
                                               accept="image/*"
                                               onchange="showPreview(event)"
                                               {{ !$data ? 'required' : '' }}>
                                        <img id="file-ip-1-preview" src="" alt="preview"
                                             style="display:none;margin-top:10px;height:120px;border-radius:8px;border:1px solid #ddd;">
                                        <small class="text-muted">Recommended size: 1200×400px (banner ratio)</small>
                                    </div>

                                    {{-- Title --}}
                                    <div class="col-12 mb-1">
                                        <label for="title">Title (Optional)</label>
                                        <input type="text" name="title" id="title"
                                               class="form-control"
                                               placeholder="e.g. Welcome Offer"
                                               value="{{ $data ? $data->title : old('title') }}">
                                    </div>

                                    {{-- Screenshots --}}
                                    <div class="col-12 mb-1">
                                        <label for="screenshot_1">Screenshot 1 (Optional)</label>
                                        @if($data && $data->screenshot_1)
                                            <div class="mb-1">
                                                <img src="{{ asset('public/' . $data->screenshot_1) }}" style="height:100px;border-radius:8px;">
                                            </div>
                                        @endif
                                        <input type="file" name="screenshot_1" id="screenshot_1" class="form-control" accept="image/*">
                                    </div>

                                    <div class="col-12 mb-1">
                                        <label for="screenshot_2">Screenshot 2 (Optional)</label>
                                        @if($data && $data->screenshot_2)
                                            <div class="mb-1">
                                                <img src="{{ asset('public/' . $data->screenshot_2) }}" style="height:100px;border-radius:8px;">
                                            </div>
                                        @endif
                                        <input type="file" name="screenshot_2" id="screenshot_2" class="form-control" accept="image/*">
                                    </div>

                                    <div class="col-12 mb-1">
                                        <label for="screenshot_3">Screenshot 3 (Optional)</label>
                                        @if($data && $data->screenshot_3)
                                            <div class="mb-1">
                                                <img src="{{ asset('public/' . $data->screenshot_3) }}" style="height:100px;border-radius:8px;">
                                            </div>
                                        @endif
                                        <input type="file" name="screenshot_3" id="screenshot_3" class="form-control" accept="image/*">
                                    </div>

                                    <div class="col-12 mb-1">
                                        <label for="screenshot_4">Screenshot 4 (Optional)</label>
                                        @if($data && $data->screenshot_4)
                                            <div class="mb-1">
                                                <img src="{{ asset('public/' . $data->screenshot_4) }}" style="height:100px;border-radius:8px;">
                                            </div>
                                        @endif
                                        <input type="file" name="screenshot_4" id="screenshot_4" class="form-control" accept="image/*">
                                    </div>

                                    <div class="col-12 mb-1">
                                        <label for="screenshot_5">Screenshot 5 (Optional)</label>
                                        @if($data && $data->screenshot_5)
                                            <div class="mb-1">
                                                <img src="{{ asset('public/' . $data->screenshot_5) }}" style="height:100px;border-radius:8px;">
                                            </div>
                                        @endif
                                        <input type="file" name="screenshot_5" id="screenshot_5" class="form-control" accept="image/*">
                                    </div>

                                    {{-- Link --}}
                                    <div class="col-12 mb-1">
                                        <label for="link">Link / URL (Optional)</label>
                                        <input type="text" name="link" id="link"
                                               class="form-control"
                                               placeholder="e.g. /vip or https://example.com"
                                               value="{{ $data ? $data->link : old('link') }}">
                                    </div>

                                    {{-- Status --}}
                                    <div class="col-12 mb-1">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="active" {{ ($data && $data->status == 'active') ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ ($data && $data->status == 'inactive') ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Save Icon</span>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bx bx-check"></i> {{ $data ? 'Update' : 'Submit' }}
                                    </button>
                                </div>
                            </h6>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>

    <script>
        function showPreview(event) {
            if (event.target.files.length > 0) {
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("file-ip-1-preview");
                preview.src = src;
                preview.style.display = "block";
            }
        }
    </script>
@endsection
