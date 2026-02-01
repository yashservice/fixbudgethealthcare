@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Blog</h4>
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
                    <li class="breadcrumb-item active">Show Blog</li>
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
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input class="form-control" type="text" value="{{ $blog->title }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Slug</label>
                            <input class="form-control" type="text" value="{{ $blog->slug }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Publish Date</label>
                            <input class="form-control" type="text" value="{{ $blog->publish_date }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <input class="form-control" type="text"
                                   value="{{ $blog->is_active == 1 ? 'Active' : 'Inactive' }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Feature Image</label><br>
                            @if($blog->feature_image)
                                <img src="{{ asset('public/'.$blog->feature_image) }}" alt="Feature Image" style="max-height:150px;border-radius:5px;">
                            @else
                                <p>No Image Uploaded</p>
                            @endif
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Short Description</label>
                            <textarea class="form-control" rows="2" readonly>{{ $blog->short_description }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Long Description</label>
                            <div class="border rounded p-2" style="min-height:120px;">
                                {!! $blog->long_description !!}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
