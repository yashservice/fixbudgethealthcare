@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Advertisement</h4>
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
                    <li class="breadcrumb-item">Ads</li>
                    <li class="breadcrumb-item active">Show Ad</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('ads.index') }}">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Ad Name</label>
                            <input class="form-control" type="text" value="{{ $ad->ad_name }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Client Name</label>
                            <input class="form-control" type="text" value="{{ $ad->client_name }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input class="form-control" type="text" value="{{ $ad->start_date }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Expire Date</label>
                            <input class="form-control" type="text" value="{{ $ad->expire_date }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <input class="form-control" type="text"
                                   value="{{ $ad->is_active == 1 ? 'Active' : 'Inactive' }}"
                                   readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Photo</label><br>
                            @if($ad->photo)
                                <img src="{{ asset('public/'.$ad->photo) }}" alt="Ad Photo" style="max-height:130px;width: 400px; border-radius:5px;"> 
                            @else
                                <p>No Image Uploaded</p>
                            @endif
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="4" readonly>{{ $ad->description }}</textarea>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
