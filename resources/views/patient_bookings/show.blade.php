@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Patient Booking</h4>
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
                    <li class="breadcrumb-item">Patient Bookings</li>
                    <li class="breadcrumb-item active">Show Patient Booking</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header text-end">
                        <a class="btn btn-primary btn-sm" href="{{ route('patient-bookings.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="serial_number">Registration No.</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->serial_number }}" id="serial_number" name="serial_number" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="status">Status</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->status }}" id="status" name="status" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hospital_name">Hospital Name</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->hospital_name }}" id="hospital_name" name="hospital_name" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="doctor_name">Doctor Name</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->doctor_name }}" id="doctor_name" name="doctor_name" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="appointment_fees">Appointment Fees</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->appointment_fees }}" id="appointment_fees" name="appointment_fees" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="appointment_datetime">Appointment DateTime</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->appointment_datetime }}" id="appointment_datetime" name="appointment_datetime" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="patient_name">Patient Name</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->patient_name }}" id="patient_name" name="patient_name" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mobile_number">Mobile Number</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->mobile_number }}" id="mobile_number" name="mobile_number" maxlength="10" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_person_name">Contact Person Name</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->contact_person_name }}" id="contact_person_name" name="contact_person_name" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_person_mobile_number">Contact Person Mobile Number</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->contact_person_mobile_number }}" maxlength="10" id="contact_person_mobile_number" name="contact_person_mobile_number" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="address">Address</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->address }}" id="address" name="address" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="city">City</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->city }}" id="city" name="city" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="state_id">State</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->state_name }}" id="state_name" name="state_name" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="country_name">Country</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->country_name }}" id="country_name" name="country_name" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="pin_code">Pin Code</label>
                                <input class="form-control" type="text" value="{{ $patient_booking->pin_code }}" id="pin_code" name="pin_code" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>History Logs</h4>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>New Status</th>
                                            <th>Remarks</th>
                                            <th>User Type</th>
                                            <th>User Name</th>
                                            <th>DateTime</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                        $counter = 1;
                                        @endphp

                                        @foreach ($patient_booking_logs as $patient_booking_log)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $patient_booking_log->new_status }}</td>
                                            <td>{{ $patient_booking_log->remarks }}</td>
                                            <td>{{ $patient_booking_log->user_type }}</td>
                                            <td>{{ $patient_booking_log->user_name }}</td>
                                            <td>{{ $patient_booking_log->created_at }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>#</th>
                                            <th>New Status</th>
                                            <th>Remarks</th>
                                            <th>User Type</th>
                                            <th>User Name</th>
                                            <th>DateTime</th>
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
@endsection