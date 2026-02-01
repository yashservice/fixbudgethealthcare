@extends('layouts.authentication.master')

@section('css')
@endsection

@section('main_content')
<!-- login page start-->
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-7"><img class="bg-img-cover bg-center" src="{{ asset('public/assets/images/login/2.jpg') }}"
                alt="looginpage"></div>
        <div class="col-xl-5 p-0">
            <div class="login-card login-dark">
                <div>
                    <div><a class="logo text-start" href="#"><img class="img-fluid for-dark"
                                src="{{ asset('public/assets/images/logo/logo.png') }}" alt="looginpage"><img
                                class="img-fluid for-light" src="{{ asset('public/assets/images/logo/logo_dark.png') }}"
                                alt="looginpage"></a></div>
                    <div class="login-main">
                        <form class="theme-form" method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <h4>{{ __('Reset Password') }}</h4>
                            <p>Enter your email to reset password</p>
                            @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                            @endif
                            <div class="form-group">
                                <label class="col-form-label">Email Address</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="test@gmail.com">

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary btn-block w-100" type="submit">{{ __('Send Password Reset Link') }}</button>
                            </div>
                            <div class="form-group">
                                <a class="btn btn-link" href="{{ route('login') }}">
                                    {{ __('Login Your Account?') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@endsection