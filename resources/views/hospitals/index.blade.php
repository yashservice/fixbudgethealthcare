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
                <h4>Manage Hospitals/Diagnostics</h4>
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
                    <li class="breadcrumb-item">Hospitals/Diagnostics</li>
                    <li class="breadcrumb-item active">Manage Hospitals/Diagnostics</li>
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
                    <a href="{{ route('hospitals.create') }}" class="btn btn-primary">{{ __('Create Hospital/Diagnostic') }}</a>
                </div>
                <div class="card-block row">
                    <div class="role-table">
                        <div class="table-responsive p-3">
                            <table class="table table-bordered table-striped mt-4 data-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Hospital/Diagnostic&nbsp;Name</th>
                                        <th>Type</th>
                                        <th>Registration Number</th>
                                        <th>Contact Person</th>
                                        <th>Mobile Number</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Pin&nbsp;Code</th>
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
            ajax: "{{ route('hospitals.index') }}",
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
                    data: 'type',
                    name: 'type'
                },
                {
                    data: 'registration_number',
                    name: 'registration_number'
                },
                {
                    data: 'contact_person',
                    name: 'contact_person'
                },
                {
                    data: 'mobile_number',
                    name: 'mobile_number'
                },
                {
                    data: 'city',
                    name: 'city'
                },
                {
                    data: 'state',
                    name: 'state'
                },
                {
                    data: 'pin_code',
                    name: 'pin_code'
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