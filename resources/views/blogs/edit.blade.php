@extends('layouts.panel.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/quill.snow.css') }}">
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Edit Blog</h4>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('public/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item">Blogs</li>
                    <li class="breadcrumb-item active">Edit Blog</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-end">
                    <a class="btn btn-primary btn-sm" href="{{ route('blogs.index') }}">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label" for="title">Title<span> *</span></label>
                                <input class="form-control" type="text" id="title" name="title"
                                       value="{{ old('title', $blog->title) }}" required>
                                @error('title')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="slug">Slug<span> *</span></label>
                                <input class="form-control" type="text" id="slug" name="slug"
                                       value="{{ old('slug', $blog->slug) }}" required>
                                @error('slug')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="feature_image">Feature Image</label>
                                <input class="form-control" type="file" id="feature_image" name="feature_image" accept="image/*">
                                @error('feature_image')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror

                                @if($blog->feature_image)
                                    <div class="mt-2">
                                        <p class="mb-1">Current Image:</p>
                                        <img src="{{ asset('public/'.$blog->feature_image) }}" alt="Feature Image" style="max-height:130px;border-radius:5px;">
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="publish_date">Publish Date</label>
                                <input class="form-control" type="date" id="publish_date" name="publish_date"
                                       value="{{ old('publish_date', $blog->publish_date) }}">
                                @error('publish_date')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label d-block">Status<span> *</span></label>
                                @php
                                    $status = old('is_active', $blog->is_active);
                                @endphp
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="active1" name="is_active" value="1"
                                           {{ $status == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="active1">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="active0" name="is_active" value="0"
                                           {{ $status == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="active0">Inactive</label>
                                </div>
                                @error('is_active')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label" for="short_description">Short Description</label>
                                <textarea class="form-control" id="short_description" name="short_description" rows="2">{{ old('short_description', $blog->short_description) }}</textarea>
                                @error('short_description')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Long Description</label>

                                {{-- hidden textarea for submit --}}
                                <textarea id="long_description" name="long_description" class="d-none">
                                    {{ old('long_description', $blog->long_description) }}
                                </textarea>

                                {{-- Quill editor container (show initial HTML) --}}
                                <div id="long_description_editor" style="min-height: 200px;">
                                    {!! old('long_description', $blog->long_description) !!}
                                </div>

                                @error('long_description')
                                <span class="text-danger"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-12 mt-3 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('public/assets/js/editors/quill.js') }}"></script> {{-- adjust path if needed --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var quill = new Quill('#long_description_editor', {
            theme: 'snow'
        });

        var form = document.querySelector('form');
        form.onsubmit = function () {
            var html = quill.root.innerHTML;
            document.getElementById('long_description').value = html;
        };
    });
</script>
@endsection
