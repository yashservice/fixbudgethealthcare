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
</div>

<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @session('success')
        <div class="alert alert-success alert-dismissible" role="alert"> <strong>Success!</strong> {{ $value }} </div>
        @endsession
        <!-- Left: Package Billing -->
        <div class="col-md-8 mb-1">
            <div class="card shadow">
                <div class="card-header bg-default text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Package Billing</h5>
                    @if(in_array($patient->stage_status, ['OPD', 'IPD']))
                    <button class="btn btn-sm btn-success trigger_add_package" data-id="{{ $patient->id }}">
                        <i class="fa fa-plus"></i> Add Package
                    </button>
                    @endif
                </div>

                <div class="card-body">
                    <p><b>Patient Name:</b> {{ $patient->patient_name }}</p>
                    <p><b>Doctor:</b> {{ $patient->doctor_name }}</p>
                    <p><b>Hospital:</b> {{ $patient->hospital_name }}</p>
                    <p><b>Appointment Date:</b> 
                        {{ $patient->appointment_datetime 
                            ? \Carbon\Carbon::parse(trim(preg_replace('/\s(AM|PM)$/i', '', $patient->appointment_datetime)))
                                ->format('d M Y h:i A') 
                            : '-' 
                        }}
                    </p>  
                </div>
            </div>
        </div>

        <!-- Right: Balance Overview -->
        <div class="col-md-4 mb-1">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">Balance Overview</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5>Receipts</h5> 
                        @if((string)$patient->stage_status != 'Final')
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddReceipt">
                            <i class="fa fa-plus"></i> Add Receipt
                        </button> 
                        @endif
                    </div> 
                </div>
                <div class="card-body">
                    <p><b>Total Fees:</b> ₹{{ number_format($total_fees, 2) }}</p>
                    <p><b>Paid:</b> ₹ {{ number_format($total_receipt, 2) }}</p>
                    <p><b>Balance:</b> ₹ {{ number_format($total_fees-$total_receipt, 2) }}</p>

                    @php
                        $balance = $total_fees - $total_receipt;
                    @endphp
                </div>
                <div class="card-footer">
                    @if($patient->stage_status === 'IPD')
                        <form action="{{ route('patient.discharge') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                            <button type="submit" 
                                    class="btn btn-warning btn-sm"
                                    onclick="return confirm('Are you sure you want to discharge this patient?')">
                                Discharge
                            </button>
                        </form>
                    @endif

                    @if($patient->stage_status === 'Discharge')
                        <span class="badge bg-success">Discharged</span>
                    @endif

                    @if($patient->stage_status === 'Final')
                        <span class="badge bg-success">Final</span>

                        <a href="{{ route('patient.final.bill.print', $patient->id) }}"
                           target="_blank"
                           class="btn btn-sm btn-primary ms-2">
                            <i class="fa fa-print"></i> Print Bill
                        </a>
                    @endif

                    @if(trim($patient->stage_status) === 'Discharge' && $balance == 0)
                        <form action="{{ route('patient.final') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to FINAL this patient?')">
                                Final
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        <!-- Patient Billing List -->
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header bg-default text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Assigned Packages</h5>
                    <span><b>Total Fees:</b> ₹{{ number_format($total_fees, 2) }}</span>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Package Name</th>
                                <th>Description</th>
                                <th>Amount (₹)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($billing_list as $index => $bill)
                                <tr @if($bill->is_cancel) class="text-muted" @endif>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $bill->package_name }}</td>
                                    <td>{{ $bill->description }}</td>
                                    <td>{{ number_format($bill->amount, 2) }}</td>
                                    <td>
                                        @if($bill->is_cancel)
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-success">Active</span>
                                        @endif
                                    </td>
                                    <td> 
                                        @if(!$bill->is_cancel && $patient->stage_status != 'Final')
                                            <form method="POST" action="{{ route('patient.cancel.package', $bill->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this package?')">
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No packages assigned yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 mb-1">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Receipts</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Mode</th>
                                <th>Type</th>
                                <th>Amount (₹)</th>
                                <th>Remark</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($receipts as $index => $receipt)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ ucfirst($receipt->mode) }}</td>
                                    <td>{{ ucfirst($receipt->type) }}</td>
                                    <td>{{ number_format($receipt->amount, 2) }}</td>
                                    <td>{{ $receipt->remark }}</td>
                                    <td>{{ \Carbon\Carbon::parse($receipt->created_at)->format('d M Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No receipts added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>  
    </div>
</div> 
<div class="modal fade" id="modalAddPackage" tabindex="-1" aria-labelledby="labelAddPackage" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="labelAddPackage">Assign Package</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('patient.add.package') }}">
                    @csrf
                    <input type="hidden" id="modal_patient_id" name="patient_id">

                    <div class="mb-3">
                        <label for="package_id" class="form-label">Select Package <span>*</span></label>
                        <select class="form-control" id="package_id" name="package_id" required>
                            <option value="">-- Select Package --</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}"
                                        data-rate="{{ $package->rate }}"
                                        data-desc="{{ $package->description }}">
                                    {{ $package->name }} ||| {{ $package->description }} ||| ₹{{ number_format($package->rate, 2) }}
                                </option>
                            @endforeach
                        </select> 
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Fees</label>
                        <input type="text" class="form-control" id="amount" name="amount" readonly>
                    </div>

                    <div class="col-12 mt-3 text-center">
                        <button type="submit" class="btn btn-success">Save Package</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAddReceipt" tabindex="-1" aria-labelledby="labelAddReceipt" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="labelAddReceipt">Add Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('patient.add.receipt') }}">
                    @csrf
                    <input type="hidden" name="patient_id" value="{{ $patient->id }}">

                    <div class="mb-3">
                        <label for="mode" class="form-label">Payment Mode</label>
                        <select class="form-control" name="mode" required>
                            <option value="">-- Select Mode --</option>
                            <option value="cash">Cash</option>
                            <option value="upi">UPI</option>
                            <option value="card">Card</option>
                            <option value="tpa">TPA</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Receipt Type</label>
                        <select class="form-control" name="type" required>
                            <option value="">-- Select Type --</option>
                            <option value="advance">Advance</option>
                            <option value="billing">Billing</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" class="form-control" name="amount" required step="0.01" min="0">
                    </div>

                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark</label>
                        <textarea class="form-control" name="remark" rows="2"></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Save Receipt</button>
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
        // Open package modal
        $(document).on('click', '.trigger_add_package', function() {
            var patient_id = $(this).data('id');
            $('#modal_patient_id').val(patient_id);
            $('#package_id').val('');
            $('#amount').val('');
            $('#modalAddPackage').modal('show');
        });

        // Auto-fill fees when package selected
        $(document).on('change', '#package_id', function() {
            var fees = $(this).find(':selected').data('rate');
            $('#amount').val(fees);
        });
    });

    $(document).ready(function() {
        function formatPackage(option) {
            if (!option.id) return option.text;

            let parts = option.text.split("|||");
            return $(
                `<div>
                    <div><b>${parts[0].trim()}</b></div>
                    <small class="text-muted">${parts[1]?.trim()}</small><br>
                    <span class="text-success fw-bold">${parts[2]?.trim()}</span>
                </div>`
            );
        }

        function formatSelected(option) {
            if (!option.id) return option.text;
            let parts = option.text.split("|||");
            return parts[0].trim(); // only show name in the box after select
        }

        console.log('jQuery loaded:', typeof $ !== 'undefined');
        console.log('Select2 loaded:', typeof $.fn.select2 !== 'undefined');

        // $('#package_id').select2({
        //     templateResult: formatPackage,
        //     templateSelection: formatSelected,
        //     width: '100%',
        //     matcher: function(params, data) {
        //         if ($.trim(params.term) === '') return data;

        //         let term = params.term.toLowerCase();
        //         let text = data.text.toLowerCase();

        //         return text.includes(term) ? data : null;
        //     }
        // });

        $('#package_id').select2({
            dropdownParent: $('#modalAddPackage'),
            templateResult: formatPackage,
            templateSelection: formatSelected,
            width: '100%'
        });
    });

</script>
@endsection