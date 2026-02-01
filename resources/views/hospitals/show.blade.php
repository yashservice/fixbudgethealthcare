@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Hospital</h4>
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
                    <li class="breadcrumb-item">Hospitals</li>
                    <li class="breadcrumb-item active">Show Hospital</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <a class="btn btn-primary btn-sm" href="{{ route('hospitals.index') }}">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                    <div>
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#doctorModal">
                            <i class="fa fa-user-md"></i> Add Doctor
                        </button>

                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Hospital Name<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->name }}" id="name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="registration_number">Registration Number<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->registration_number }}" id="registration_number" readonly>
                        </div>
                    </div>

                    <!-- Hidden fields -->
                    <div class="row g-3 mt-2 d-none" id="moreFields">
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email <small>(using panel access)</small><span> *</span></label>
                            <input class="form-control" type="email" value="{{ $hospital->email }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->mobile_number }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="contact_person">Contact Person<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->contact_person }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="contact_person_number">Contact Person Number<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->contact_person_number }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="address">Address<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->address }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">City<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->city }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="state">State<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->state }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="pin_code">Pin Code<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $hospital->pin_code }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="country">Country<span> *</span></label>
                            <input class="form-control" type="text" value="India" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="hospital_logo">Hospital Logo<span> *</span></label>
                            @if($hospital->logo)
                            <br>
                            <center><a href="{{ asset('public/hospital_logo/'.$hospital->logo) }}" class="btn btn-info" target="_blank"><b>View Logo</b></a></center>
                            @endif
                        </div>
                    </div>

                    <!-- Toggle Button -->
                    <div class="text-end mt-1">
                        <button type="button" class="btn btn-secondary btn-sm" id="toggleMoreBtn">
                            Show More
                        </button>
                    </div>

                    <div class="row g-3 p-2">
                        <ul class="nav nav-tabs" id="icon-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link txt-secondary active" id="doctors-tab" data-bs-toggle="tab" data-bs-target="#doctors" role="tab" aria-controls="icon-home" aria-selected="true"> <i class="fa fa-user-md"></i>Doctors</a>
                            </li>
                        </ul>
                        <!-- Tab Content -->
                        <div class="tab-content mt-3">
                            <div class="tab-pane fade show active" id="doctors" role="tabpanel">
                                <div id="doctorListContainer">
                                    Loading Doctors....
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="doctorModal" tabindex="-1" aria-labelledby="doctorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="doctorModalLabel">Add Doctor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="doctorForm">
                    @csrf
                    <div class="row g-3">
                        <input type="hidden" class="form-control" id="hospital_id" name="hospital_id" required value="{{ $hospital->id }}">
                        <input type="hidden" name="doctor-id" id="doctor-id">
                        <div class="col-md-6">
                            <label class="form-label" for="department_id">Department<span> *</span></label>
                            <select class="form-control" id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                <option value="{{ $department->id }}" @if(old('department_id')==$department->id) selected @endif>{{ $department->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name<span> *</span></label>
                            <input class="form-control" type="text" value="{{ old('name') }}" placeholder="Enter Name" id="name" name="name" required>
                            @error('name')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                            <input class="form-control" type="text" value="{{ old('mobile_number') }}" placeholder="(xxx)xxx-xxxx" id="mobile_number" name="mobile_number" required>
                            @error('mobile_number')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="designation_id">Designation<span> *</span></label>
                            <select class="form-control" id="designation_id" name="designation_id" required>
                                <option value="">Select Designation</option>
                                @foreach($designations as $designation)
                                <option value="{{ $designation->id }}" @if(old('designation_id')==$designation->id) selected @endif>{{ $designation->name }}</option>
                                @endforeach
                            </select>
                            @error('designation_id')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="specialty">Specialty<span> *</span></label>
                            <input class="form-control" type="text" value="{{ old('specialty') }}" placeholder="Enter Specialty" id="specialty" name="specialty" required>
                            @error('specialty')
                            <span class="text-danger">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="col-12 mt-3 text-center">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
                <div id="doctorFormSuccess" class="alert alert-success mt-3 d-none">Doctor saved successfully!</div>
                <div id="doctorFormError" class="alert alert-danger mt-3 d-none">Error saving doctor. Please try again.</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const moreFields = document.getElementById('moreFields');
        const toggleBtn = document.getElementById('toggleMoreBtn');

        toggleBtn.addEventListener('click', function() {
            moreFields.classList.toggle('d-none');
            toggleBtn.textContent = moreFields.classList.contains('d-none') ? 'Show More' : 'Show Less';
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        $('#doctorForm').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const id = $('#doctor-id').val();
            const isEdit = !!id;

            let url = isEdit ?
                `/doctors/modal-update/${id}` :
                "{{ route('doctors.store') }}";

            // If your store route uses AJAX, it's POST anyway
            const formData = form.serialize();

            $.ajax({
                url,
                type: "POST",
                data: formData,
                success: function(response) {
                    $('#doctorFormSuccess')
                        .removeClass('d-none')
                        .text(response.message || 'Success!');
                    $('#doctorFormError').addClass('d-none');
                    form[0].reset();

                    setTimeout(() => {
                        $('#doctorModal').modal('hide');
                        $('#doctorFormSuccess').addClass('d-none');
                        // Optionally reload or refresh data
                        location.reload();
                    }, 1500);
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Error occurred. Please check inputs.';
                    $('#doctorFormError')
                        .removeClass('d-none')
                        .text('Error: ' + msg);
                    $('#doctorFormSuccess').addClass('d-none');
                }
            });
        });
    });

    $(document).ready(function() {
        function getSelectedHospital() {
            return $('#hospital_id').val();
        }

        function loadDoctors() {
            let hospitalId = getSelectedHospital();
            $.ajax({
                url: "{{ route('doctors.list') }}",
                data: {
                    hospital_id: hospitalId
                },
                success: function(data) {
                    $('#doctorListContainer').html(data);
                },
                error: function() {
                    $('#doctorListContainer').html('Failed to load doctor list.');
                }
            });
        }

        // Tab click
        $('#doctors-tab').click(function() {
            loadDoctors();
            $(this).addClass('active');
        });

        // Load default
        loadDoctors();
        $('#doctors-tab').on('click', loadDoctors);

        $('#doctorModal').on('shown.bs.modal', function(e) {
            $('#doctorForm [name="doctor-id"]').val("");
            $('#doctorForm [name="department_id"]').val("");
            $('#doctorForm [name="name"]').val("");
            $('#doctorForm [name="mobile_number"]').val("");
            $('#doctorForm [name="designation_id"]').val("");
            $('#doctorForm [name="specialty"]').val("");
        });
    });

    // ========= EDIT DOCTOR ==========
    $(document).on('click', '.edit-doctor', function() {
        const id = $(this).data('id');

        $.get("{{ route('doctors.edit', ':id') }}".replace(':id', id), function(data) {
            $('#doctorForm').attr('action', `/doctors/${id}`);
            const form = $('#doctorForm');

            form.attr('action', `/doctors/${id}`); // Sets action to /doctors/5, for example
            // form.find('input[name="_method"]').remove();
            // form.append('<input type="hidden" name="_method" value="PUT">');

            $('#doctorModal').modal('show');
            $('#doctorForm [name="doctor-id"]').val(data.id);
            $('#doctorForm [name="hospital_id"]').val(data.hospital_id);
            $('#doctorForm [name="department_id"]').val(data.department_id);
            $('#doctorForm [name="name"]').val(data.name);
            $('#doctorForm [name="mobile_number"]').val(data.mobile_number);
            $('#doctorForm [name="designation_id"]').val(data.designation_id);
            $('#doctorForm [name="specialty"]').val(data.specialty);
        });
    });
</script>
@endsection