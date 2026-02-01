@extends('layouts.panel.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/datatables.css') }}">
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6">
                <h4>Manage Doctors</h4>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('public/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item">Doctors</li>
                    <li class="breadcrumb-item active">Manage Doctors</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid basic_table">
    <div class="row">
        <div class="col-sm-12">
            @session('success')
            <div class="alert alert-success alert-dismissible" role="alert"> <strong>Success!</strong> {{ $value }} </div>
            @endsession
            <div class="card">
                @if (Auth::user()->type == 'Admin')
                <div class="card-header text-end">
                    <a href="{{ route('doctors.create') }}" class="btn btn-primary">{{ __('Create Doctor') }}</a>
                </div>
                @endif
                <div class="card-block row">
                    <div class="role-table">
                        <div class="table-responsive p-3">
                            <table class="table table-bordered table-striped mt-4 data-table nowrap">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Hospital</th>
                                        <th>Department</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Mobile Number</th>
                                        <th>Appointment Fees</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No.</th>
                                        <th>Hospital</th>
                                        <th>Department</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Mobile Number</th>
                                        <th>Appointment Fees</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('public/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/assets/js/datatable/datatables/datatable.custom.js') }}"></script>

<script type="text/javascript">
    $(function() {
        var table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('doctors.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'hospital_name',
                    name: 'hospitals.name'
                },
                {
                    data: 'department_name',
                    name: 'departments.name'
                },
                {
                    data: 'name',
                    name: 'doctors.name'
                },
                {
                    data: 'designation_name',
                    name: 'designations.name'
                },
                {
                    data: 'mobile_number',
                    name: 'doctors.mobile_number'
                },
                {
                    data: 'appointment_fees',
                    name: 'doctors.appointment_fees'
                },
                {
                    data: 'action',
                    name: 'action',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
</script>
@endsection