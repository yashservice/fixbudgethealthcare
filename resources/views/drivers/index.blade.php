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
                <h4>Manage Drivers</h4>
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
                    <li class="breadcrumb-item">Drivers</li>
                    <li class="breadcrumb-item active">Manage Drivers</li>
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
                <div class="card-header text-end">
                    <a href="{{ route('drivers.create') }}" class="btn btn-primary">{{ __('Create Driver') }}</a>
                </div>
                <div class="card-block row">
                    <div class="role-table">
                        <div class="table-responsive p-3">
                            <table class="table table-bordered table-striped mt-4 data-table nowrap">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Name</th>
                                        <th>Father&nbsp;Name</th>
                                        <th>Mobile&nbsp;Number</th>
                                        <th>Aadhar&nbsp;Number</th>
                                        <th>Address</th>
                                        <th>Experience</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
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
            ajax: "{{ route('drivers.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'father_name',
                    name: 'father_name'
                },
                {
                    data: 'mobile_number',
                    name: 'mobile_number'
                },
                {
                    data: 'aadhar_card_number',
                    name: 'aadhar_card_number'
                },
                {
                    data: 'address',
                    name: 'address'
                },
                {
                    data: 'experience',
                    name: 'experience'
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