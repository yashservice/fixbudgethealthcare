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
                <h4>Packages</h4>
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
                    <li class="breadcrumb-item active">Packages</li>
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
                    <a href="{{ route('packages.create') }}" class="btn btn-primary">{{ __('Create Package') }}</a>
                </div>
                @endif
                <div class="card-block row">
                    <div class="role-table">
                        <div class="table-responsive p-3">
                            <table class="table table-bordered table-striped mt-4 data-table nowrap">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Department&nbsp;Name</th>
                                        <th>Package&nbsp;Name</th>
                                        <th>Description</th>
                                        <th>Rate</th>
                                        <th>Commission&nbsp;Type</th>
                                        <th>Commission&nbsp;Value</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Department&nbsp;Name</th>
                                        <th>Package&nbsp;Name</th>
                                        <th>Description</th>
                                        <th>Rate</th>
                                        <th>Commission&nbsp;Type</th>
                                        <th>Commission&nbsp;Value</th>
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
            ajax: "{{ route('packages.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'department_name',
                    name: 'department_name'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'description',
                    name: 'description'
                },
                {
                    data: 'rate',
                    name: 'rate'
                },
                {
                    data: 'commission_type',
                    name: 'commission_type'
                },
                {
                    data: 'commission_value',
                    name: 'commission_value'
                },
                {
                    data: 'action',
                    name: 'action',
                    class: 'text-center',
                    width: '120px',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
</script>
@endsection