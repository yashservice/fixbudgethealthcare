@extends('layouts.panel.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/quill.snow.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/dropzone.css') }}">
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Edit Agent</h4>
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
                    <li class="breadcrumb-item">Agents</li>
                    <li class="breadcrumb-item active">Edit Agent</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('agents.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('agents.update', $agent->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Name<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $agent->name }}" placeholder="Enter Name" id="name" name="name" required>
                                @error('name')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="father_name">Father Name<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $agent->father_name }}" placeholder="Enter Father Name" id="father_name" name="father_name" required>
                                @error('father_name')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email <small>(using panel access)</small><span> *</span></label>
                                <input class="form-control" type="text" value="{{ $agent->email }}" placeholder="Enter Email" id="email" name="email">
                                @error('email')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $agent->mobile_number }}" placeholder="(xxx)xxx-xxxx" id="mobile_number" name="mobile_number" required>
                                @error('mobile_number')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="address">Address</label>
                                <input class="form-control" type="text" value="{{ $agent->address }}" placeholder="Enter Address" id="address" name="address">
                                @error('address')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="city">City<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $agent->city }}" placeholder="Enter City" id="city" name="city" required>
                                @error('city')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="state">State<span> *</span></label>
                                <select class="form-control" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                    <option value="{{ $state->name }}" @if($agent->state==$state->name) selected @endif>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                                @error('state')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="zip_code">ZIP Code<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $agent->zip_code }}" placeholder="XXXXXX" id="zip_code" name="zip_code" required>
                                @error('zip_code')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="country">Country<span> *</span></label>
                                <input class="form-control" type="text" value="India" readonly id="country" name="country" required>
                                @error('country')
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

@section('scripts')
<!-- calendar js-->
<script src="{{ asset('public/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('public/assets/js/bookmark/jquery.validate.min.js') }}"></script>
<script src="{{ asset('public/assets/js/custom-validation/validation.js') }}"></script>
<script src="{{ asset('public/assets/js/cleave/cleave.min.js') }}"></script>
<script>
    $(document).ready(function() {
        //Mobile Number
        var cleave = new Cleave("#mobile_number", {
            delimiters: ["(", ")", "-"],
            blocks: [0, 3, 3, 4],
            numericOnly: true,
            uppercase: true,
        });

        //ZIP Code
        var cleave = new Cleave("#zip_code", {
            delimiters: [],
            blocks: [6],
            numericOnly: true,
            uppercase: true,
        });
    });
</script>
@endsection