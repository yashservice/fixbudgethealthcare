@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6"><h4>Create Advertisement</h4></div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('public/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item">Ads</li>
                    <li class="breadcrumb-item active">Create Ad</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('ads.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('ads.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="ad_name">Ad Name<span> *</span></label>
                                <input class="form-control" type="text" id="ad_name" name="ad_name"
                                       value="{{ old('ad_name') }}" required>
                                @error('ad_name')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="client_name">Client Name<span> *</span></label>
                                <input class="form-control" type="text" id="client_name" name="client_name"
                                       value="{{ old('client_name') }}" required>
                                @error('client_name')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="photo">Photo<span> *</span></label>
                                <input class="form-control" type="file" id="photo" name="photo" accept="image/*" required>
                                @error('photo')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="start_date">Start Date<span> *</span></label>
                                <input class="form-control" type="date" id="start_date" name="start_date"
                                       value="{{ old('start_date') }}" required>
                                @error('start_date')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="expire_date">Expire Date<span> *</span></label>
                                <input class="form-control" type="date" id="expire_date" name="expire_date"
                                       value="{{ old('expire_date') }}" required>
                                @error('expire_date')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label d-block">Status<span> *</span></label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="active1" name="is_active" value="1"
                                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="active1">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="active0" name="is_active" value="0"
                                           {{ old('is_active') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="active0">Inactive</label>
                                </div>
                                @error('is_active')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"
                                          placeholder="Enter ad description">{{ old('description') }}</textarea>
                                @error('description')<span class="text-danger"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                            <div class="col-12 mt-3 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
