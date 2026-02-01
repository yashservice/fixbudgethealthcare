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
</style>
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Hospital Detail</h4>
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
                    <li class="breadcrumb-item active">Hospital Detail</li>
                </ol>
            </div>
        </div>
    </div> 
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row size-column"> 
        @foreach($data as $patient)
            <div class="col-md-4 col-sm-6 mb-1"> <!-- 3 cards per row -->
                <div class="card boost-up-card overflow-hidden card-zoom">
                    <div class="ribbon ribbon-warning ribbon-bookmark ribbon-right">{{ $patient->stage_status ?? 'OPD' }}</div>
                    <div class="p-4">
                        <div class="boostup-name row">
                            <h6 class="text-white f-22 f-w-700 mb-2 z-1">
                                {{ $patient->patient_name ?? 'No Name' }}
                            </h6>
                            <p class="text-white f-14 f-w-500 col-12 ">
                                <b>Mobile No:</b> {{ $patient->mobile_number ?? '-' }}<br>
                                <b>Hospital:</b> {{ $patient->hospital_name ?? '-' }}<br>
                                <b>Doctor:</b> {{ $patient->doctor_name ?? '-' }}<br>
                                @if($patient->agent_name) <b>Agent:</b> {{ $patient->agent_name ?? '-' }}<br> @endif
                                <b>Booking Date:</b> {{ $patient->appointment_datetime }}
                            </p>
                        </div>
                        <div class="img-boostup">
                            <!-- <img class="img-boostup-img-1" src="../assets/images/dashboard-3/boostup1.png" alt="boostup">
                            <img class="img-boostup-img-2" src="../assets/images/dashboard-3/boostup2.png" alt="boostup"> -->
                        </div>
                        <div class="btn-showcase text-start">
                            @if(Auth::user()->hospital_id>0)
                            <button class="btn btn-pill btn-outline-light-2x b-r-8" type="button">
                                    Fees - {{ $patient->appointment_fees }}
                            </button>  
                            @else 
                            <button class="btn btn-pill btn-outline-light-2x b-r-8" type="button">
                                    Fees - {{ $patient->appointment_fees }}
                            </button>  
                            <a href="{{ route('patient.patient_detail', $patient->id) }}">
                                <button class="btn btn-pill btn-outline-warning-2x b-r-8" type="button">
                                    View Details
                                </button>
                            </a>
                            @endif 
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>  
</div>
<!-- Container-fluid Ends-->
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