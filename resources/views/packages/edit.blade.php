@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Edit Package</h4>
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
                    <li class="breadcrumb-item">Packages</li>
                    <li class="breadcrumb-item active">Edit Package</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('packages.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('packages.update', $package->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="department_id">Department Name<span> *</span></label>
                                <select class="form-control" type="text" id="department_id" name="department_id" required>
                                    <option value="">Select Department</option>
                                    @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" @if ($department->id == $package->department_id) selected @endif>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="name">Package Name<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $package->name }}" placeholder="Enter Package Name" id="name" name="name" required>
                                @error('name')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="description">Description<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $package->description }}" placeholder="Enter Description" id="description" name="description" required>
                                @error('description')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="rate">Rate<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $package->rate }}" placeholder="Enter Rate" id="rate" name="rate" required>
                                @error('rate')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="commission_type">Commission Type<span> *</span></label>
                                <select class="form-control" type="text" id="commission_type" name="commission_type" required>
                                    <option value="">Select Commission Type</option>
                                    <option value="Flat Rate" @if($package->commission_type == 'Flat Rate') selected @endif>Flat Rate</option>
                                    <option value="Percentage" @if($package->commission_type == 'Percentage') selected @endif>Percentage</option>
                                </select>
                                @error('commission_type')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="commission_value">Commission %<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $package->commission_value }}" placeholder="Enter Commission Value" id="commission_value" name="commission_value" required>
                                @error('commission_value')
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