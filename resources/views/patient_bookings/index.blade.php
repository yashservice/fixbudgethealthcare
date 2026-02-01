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
                <h4>Patient Bookings</h4>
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
                    <li class="breadcrumb-item active">Patient Bookings</li>
                </ol>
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
                    @if (Auth::user()->type == 'Agent')
                    <div class="card-header text-end">
                        <a href="{{ route('patient-bookings.create') }}" class="btn btn-primary">{{ __('Create Patient Booking') }}</a>
                    </div>
                    @endif
                    <div class="card-block row">
                        <div class="role-table">
                            <div class="table-responsive p-3">
                                <table class="table table-bordered table-striped mt-4 data-table nowrap">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Registration&nbsp;No.</th>
                                            <th>Hospital&nbsp;Name</th>
                                            <th>Doctor&nbsp;Name</th>
                                            <th>Patient&nbsp;Name</th>
                                            <th>Agent&nbsp;Name</th>
                                            <th>Appointment&nbsp;Fees</th>
                                            <th>Appointment</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Registration&nbsp;No.</th>
                                            <th>Hospital&nbsp;Name</th>
                                            <th>Doctor&nbsp;Name</th>
                                            <th>Patient&nbsp;Name</th>
                                            <th>Agent&nbsp;Name</th>
                                            <th>Appointment&nbsp;Fees</th>
                                            <th>Appointment</th>
                                            <th>Status</th>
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
</div>

<div class="modal fade" id="modalChangeStatus" tabindex="-1" aria-labelledby="labelChangeStatus" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="labelChangeStatus">Registration No.: <span id="serial_number"></span> (<span id="old_status"></span>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('add-patient-booking-log') }}">
                    @csrf
                    <div class="row g-3">
                        <input type="hidden" id="patient_booking_id" name="patient_booking_id" value="">
                        <div class="col-md-12">
                            <label class="form-label" for="new_status">New Status <span>*</span></label>
                            <select class="form-control" id="new_status" name="new_status" required>
                                <option value="">Select Status</option>
                                <option value="Appointment Request">Appointment Request</option>
                                <option value="Appointment Confirm">Appointment Confirm</option>
                                <option value="Payment Completed">Payment Completed</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label" for="remarks">Remarks <span>*</span></label>
                            <textarea class="form-control" type="text" placeholder="Enter Remarks" id="remarks" name="remarks" required></textarea>
                        </div>

                        <div class="col-12 mt-3 text-center">
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </div>
                    </div>
                </form>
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
            ajax: "{{ route('patient-bookings.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'serial_number',
                    name: 'serial_number'
                },
                {
                    data: 'hospital_name',
                    name: 'hospital_name'
                },
                {
                    data: 'doctor_name',
                    name: 'doctor_name'
                },
                {
                    data: 'patient_name',
                    name: 'patient_name'
                },
                {
                    data: 'agent_name',
                    name: 'agent_name'
                },
                {
                    data: 'appointment_fees',
                    name: 'appointment_fees'
                },
                {
                    data: 'appointment_datetime',
                    name: 'appointment_datetime'
                },
                {
                    data: 'status',
                    name: 'status'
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

        $(document).on('click', '.trigger_change_status', function() {
            var patient_booking_id = $(this).data('id');
            var serial_number = $(this).data('serial_number');
            var old_status = $(this).data('old_status');

            $('#serial_number').html(serial_number);
            $('#old_status').html(old_status);
            $('#patient_booking_id').val(patient_booking_id);
            $('#new_status').val('');
            $('#remarks').val('');
            $('#modalChangeStatus').modal('show');
        });

    });
</script>
@endsection