@extends('layouts.panel.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/animate.css') }}">
<!-- Range slider css-->
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/rangeslider/rSlider.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/prism.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/fullcalender.css') }}">
<!-- Put this CSS in your main stylesheet (or inside a <style> in the page head) -->
<style>
/* Zoom card */
.card-zoom {
  transition: transform 220ms cubic-bezier(.2,.8,.2,1), box-shadow 220ms;
  transform-origin: center top;
  will-change: transform, box-shadow;
  /* prevents overflow issues when scaling inside grid */
  backface-visibility: hidden;
}

/* Hover / focus state */
.card-zoom:hover,
.card-zoom:focus-within {
  transform: translateY(-6px) scale(1.04);
  box-shadow: 0 18px 30px rgba(15, 23, 42, 0.12), 0 6px 12px rgba(15,23,42,0.06);
  z-index: 5; /* lifts the card above neighbours */
}

/* Optional small-screen tweak: reduce scale on very small screens */
@media (max-width: 575px) {
  .card-zoom:hover,
  .card-zoom:focus-within {
    transform: translateY(-4px) scale(1.02);
  }
}

/* Accessibility: respect users who prefer reduced motion */
@media (prefers-reduced-motion: reduce) {
  .card-zoom,
  .card-zoom:hover,
  .card-zoom:focus-within {
    transition: none;
    transform: none;
    box-shadow: none;
  }
}

/* Make sure images inside don't overflow when scaled */
.card-zoom .card-body,
.card-zoom img {
  transform: none;
}

/* make all cards in dashboard rows equal height */
.size-column .col-md-4,
.size-column .col-sm-6 {
    display: flex;
}

.size-column .boost-up-card {
    flex: 1 1 auto;      /* stretch to full height */
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Make card content stretch and align button to bottom */
.boost-up-card {
    display: flex;
    flex-direction: column;
}

.boost-up-card .p-4 {
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
}

.boost-up-card .boostup-name {
    flex-grow: 1; /* Push button downward */
}

/* Fix button placement */
.boost-up-card .btn-showcase {
    margin-top: auto; /* Stick to bottom */
    padding-top: 10px;
}
.boost-up-card {
    padding-bottom: 5px;
}


/* Update Hospital Card to White */
.boost-up-card {
    background-color: #ffffff !important; /* Forces background to white */
    border: 1px solid #f0f0f0; /* Adds a light border for definition */
    box-shadow: 0 4px 12px rgba(0,0,0,0.05); /* Soft shadow */
}

/* Change the Hospital Title to dark so it's visible on white */
.boost-up-card h6 {
    color: #2b2b2b !important; 
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

/* Ensure the "View Hospital Records" button looks good on white */
.boost-up-card .btn-outline-primary {
    border-color: #007bff;
    color: #007bff;
}

.boost-up-card .btn-outline-primary:hover {
    background-color: #007bff;
    color: #fff;
}

</style>

<style>
/* Zoom card effect */
.card-zoom {
  transition: transform 220ms cubic-bezier(.2,.8,.2,1), box-shadow 220ms;
  transform-origin: center top;
  will-change: transform, box-shadow;
  backface-visibility: hidden;
}

.card-zoom:hover {
  transform: translateY(-6px) scale(1.04);
  box-shadow: 0 18px 30px rgba(0, 0, 0, 0.1) !important;
  z-index: 5;
}

/* FORCE HOSPITAL CARD TO WHITE */
.boost-up-card {
    background-color: #ffffff !important; /* This fixes the teal background */
    background: #ffffff !important;
    border: 1px solid #e6edef !important;
    display: flex;
    flex-direction: column;
    height: 100%;
    border-radius: 15px;
}

/* Make card title dark and clean */
.boost-up-card h6 {
    color: #2c323f !important;
    border-bottom: 1px solid #f2f4f7;
    padding-bottom: 15px;
    margin-bottom: 15px;
}

/* Make sure the column height is equal */
.size-column .col-md-4 {
    display: flex;
}

.boost-up-card .p-4 {
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Button styling for white background */
.btn-outline-primary-custom {
    border: 1px solid #7366ff;
    color: #7366ff;
    background-color: transparent;
    transition: all 0.3s ease;
}

.btn-outline-primary-custom:hover {
    background-color: #7366ff;
    color: #fff;
}

/* Badge spacing */
.badge-container .badge {
    font-size: 11px;
    letter-spacing: 0.5px;
    font-weight: 600;
    padding: 8px;
}
</style>

@endsection

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Dashboard</h4>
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
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div> 
</div>

 

<!-- TOP SUMMARY CARDS -->
<div class="container-fluid">
    <div class="row">
        <!-- OPD Card -->
        <div class="col-sm-6 col-xl-3 col-lg-6">
            <div class="card o-hidden border-0 bg-primary">
                <div class="card-body">
                    <div class="media static-top-widget">
                        <div class="media-body">
                            <h6 class="font-roboto">Total OPD</h6>
                            <h4 class="mb-0 counter">{{ $totals->opd ?? 0 }}</h4>
                        </div>
                        <i class="fa fa-user-md font-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- IPD Card -->
        <div class="col-sm-6 col-xl-3 col-lg-6">
            <div class="card o-hidden border-0 bg-warning">
                <div class="card-body">
                    <div class="media static-top-widget">
                        <div class="media-body">
                            <h6 class="font-roboto">Total IPD</h6>
                            <h4 class="mb-0 counter">{{ $totals->ipd ?? 0 }}</h4>
                        </div>
                        <i class="fa fa-ambulance font-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Discharge Card -->
        <div class="col-sm-6 col-xl-3 col-lg-6">
            <div class="card o-hidden border-0 bg-success">
                <div class="card-body">
                    <div class="media static-top-widget">
                        <div class="media-body">
                            <h6 class="font-roboto">Discharged</h6>
                            <h4 class="mb-0 counter">{{ $totals->discharge ?? 0 }}</h4>
                        </div>
                        <i class="fa fa-sign-out font-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Final Card -->
        <div class="col-sm-6 col-xl-3 col-lg-6">
            <div class="card o-hidden border-0 bg-secondary">
                <div class="card-body">
                    <div class="media static-top-widget">
                        <div class="media-body">
                            <h6 class="font-roboto">Final Patients</h6>
                            <h4 class="mb-0 counter">{{ $totals->final ?? 0 }}</h4>
                        </div>
                        <i class="fa fa-check-circle font-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- HOSPITAL LIST WITH 4 STATUSES -->
<div class="container-fluid">
    <div class="row size-column">
        @foreach($hospitalList as $hospital)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card boost-up-card card-zoom w-100 shadow-sm">
                    <div class="p-4">
                        <h6 class="f-20 f-w-700">
                            {{ $hospital->name }}
                        </h6>
                        
                        <div class="row badge-container text-center mb-3">
                            <div class="col-6 mb-2"> 
                                <a href="{{ route('hospital.hospital_detail', ['id' => $hospital->id, 'vtype' => 'opd']) }}"
                                class="btn btn-primary btn-sm btn-pill w-100">
                                    OPD: {{ $hospital->total_opd }}
                                    <!-- </span> -->
                                </a>
                            </div>
                            <div class="col-6 mb-2">
                                <a href="{{ route('hospital.hospital_detail', ['id' => $hospital->id, 'vtype' => 'ipd']) }}"
                                class="btn btn-warning btn-sm btn-pill w-100">
                                    IPD: {{ $hospital->total_ipd }}
                                </a>
                            </div>
                            <div class="col-6 mb-2"> 
                                <a href="{{ route('hospital.hospital_detail', ['id' => $hospital->id, 'vtype' => 'discharge']) }}" class="btn btn-success btn-sm btn-pill w-100">
                                    DISCHARGE: {{ $hospital->total_discharge }}
                                </a>
                            </div>
                            <div class="col-6 mb-2">
                                <a href="{{ route('hospital.hospital_detail', ['id' => $hospital->id, 'vtype' => 'final']) }}" class="btn btn-danger btn-sm btn-pill w-100"> 
                                    FINAL: {{ $hospital->total_final }}
                                </a>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
  
@endsection

@section('scripts')
<script src="{{ asset('public/assets/js/chart/apex-chart/apex-chart.js') }}"></script>
<script src="{{ asset('public/assets/js/chart/apex-chart/stock-prices.js') }}"></script>
<!-- Range Slider js-->
<script src="{{ asset('public/assets/js/range-slider/rSlider.min.js') }}"></script>
<script src="{{ asset('public/assets/js/rangeslider/rangeslider.js') }}"></script>
<script src="{{ asset('public/assets/js/prism/prism.min.js') }}"></script>
<script src="{{ asset('public/assets/js/clipboard/clipboard.min.js') }}"></script>
<script src="{{ asset('public/assets/js/counter/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('public/assets/js/counter/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('public/assets/js/counter/counter-custom.js') }}"></script>
<script src="{{ asset('public/assets/js/custom-card/custom-card.js') }}"></script>
<!-- calendar js-->
<script src="{{ asset('public/assets/js/calendar/fullcalender.js') }}"></script>
<script src="{{ asset('public/assets/js/calendar/custom-calendar.js') }}"></script>
<script src="{{ asset('public/assets/js/dashboard/dashboard_2.js') }}"></script>
<script src="{{ asset('public/assets/js/animation/wow/wow.min.js') }}"></script>
<script>
    new WOW().init();
</script>
@endsection