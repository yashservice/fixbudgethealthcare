@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Edit Ambulance</h4>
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
                    <li class="breadcrumb-item">Ambulances</li>
                    <li class="breadcrumb-item active">Edit Ambulance</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('ambulances.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('ambulances.update', $ambulance->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="registration_number">Registration Number<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $ambulance->registration_number }}" placeholder="Enter Registration Number" id="registration_number" name="registration_number" required>
                                @error('registration_number')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="model">Model<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $ambulance->model }}" placeholder="Enter Model" id="model" name="model" required>
                                @error('model')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="making_year">Making Year<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $ambulance->making_year }}" placeholder="Enter Making Year" id="making_year" name="making_year" required>
                                @error('making_year')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="fuel">Fuel<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $ambulance->fuel }}" placeholder="Enter Fuel" id="fuel" name="fuel" required>
                                @error('fuel')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="remark">Remark<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $ambulance->remark }}" placeholder="Enter Remark" id="remark" name="remark" required>
                                @error('remark')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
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