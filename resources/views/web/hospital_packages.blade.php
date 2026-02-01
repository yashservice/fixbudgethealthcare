@include('layouts.web.header')


@section('content')
<div>
    <section id="title-bar">
        <div class="container text-center py-5 text-white">
            <div class="row">
                <h1> {{ $hospital->name }} Hospital Packages</h1>
                <p class="mb-0">Home >> Hospitals >> {{ $hospital->name }} Hospital</p>
            </div>
        </div>
    </section>
    <section id="reviews-list" class="py-5 bg-sec">
        <div class="container">
            <p class="sub-title mt-md-0">Hospital List</p>
            <h2 class="text-center">Choose the Hospital Package That Fits You</h2>
            <!-- Actual Product List -->
            <div id="productList">
                <div class="row mt-5 gx-4">
                    @foreach ($packages as $package)
                    <div class="col-md-6">
                        <div class="blog-content text-start bg-white rounded p-4 mb-3 mb-md-4">
                            <div class="row gx-5">
                                <div class="col-lg-8 col-md-7 rev-2 right-border">
                                    <div class="h-100">
                                        <h4>{{ $package->name }}</h4>
                                        <p class="p-14">Get comprehensive coverage with Aditya Birla Activ Health - Platinum Enhanced Plan. Enjoy wellness rewards, OPD benefits, cashless hospitalization, and more.</p>
                                        <a href="{{ route('web.select.package') }}?package_id={{ $package->id }}" class="btn btn-primary  mt-lg-4 btn-orange">Select Package</a>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-5 rev-1 right-border">
                                    <div class="h-100">
                                        <div class="rev-logo p-3 rounded mb-3 border">
                                            Price: {{ $package->rate }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@include('layouts.web.footer')
