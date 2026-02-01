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
                <h4>Manage Advertisements</h4>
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
                    <li class="breadcrumb-item">Ads</li>
                    <li class="breadcrumb-item active">Manage Ads</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid basic_table">
    <div class="row">
        <div class="col-sm-12">
            @session('success')
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong>Success!</strong> {{ $value }}
            </div>
            @endsession

            <div class="card">
                <div class="card-header text-end">
                    <a href="{{ route('ads.create') }}" class="btn btn-primary">{{ __('Create Ad') }}</a>
                </div>
                <div class="card-block row">
                    <div class="role-table">
                        <div class="table-responsive p-3">
                            <table class="table table-bordered table-striped mt-4 data-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Ad Name</th>
                                        <th>Client</th>
                                        <th>Photo</th>
                                        <th>Start Date</th>
                                        <th>Expire Date</th>
                                        <th>Status</th>
                                        <th width="120px">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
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

<script>
    $(function () {
        $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('ads.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'ad_name', name: 'ad_name' },
                { data: 'client_name', name: 'client_name' },
                { data: 'photo', name: 'photo', orderable: false, searchable: false },
                { data: 'start_date', name: 'start_date' },
                { data: 'expire_date', name: 'expire_date' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', class: 'text-center', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endsection
