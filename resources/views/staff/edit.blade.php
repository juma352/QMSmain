@extends('layouts.dashboard')

@section('title', 'Edit Staff Member')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-primary text-white p-3">
        <h2 class="h5 mb-0 fw-semibold">Edit Staff Member: {{ $staff->first_name }} {{ $staff->last_name }}</h2>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('staff.update', $staff->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                           value="{{ old('first_name', $staff->first_name) }}" required>
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                           value="{{ old('last_name', $staff->last_name) }}" required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="staff_number" class="form-label">Staff Number <span class="text-danger">*</span></label>
                    <input type="text" name="staff_number" id="staff_number" class="form-control @error('staff_number') is-invalid @enderror" 
                           value="{{ old('staff_number', $staff->staff_number) }}" required>
                    @error('staff_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $staff->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" name="department" id="department" class="form-control @error('department') is-invalid @enderror" 
                           value="{{ old('department', $staff->department) }}">
                    @error('department')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                           value="{{ old('start_date', $staff->start_date) }}">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="license_number" class="form-label">License Number</label>
                    <input type="text" name="license_number" id="license_number" class="form-control @error('license_number') is-invalid @enderror" 
                           value="{{ old('license_number', $staff->license_number) }}">
                    @error('license_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="license_renewal_date" class="form-label">License Renewal Date</label>
                    <input type="date" name="license_renewal_date" id="license_renewal_date" class="form-control @error('license_renewal_date') is-invalid @enderror" 
                           value="{{ old('license_renewal_date', $staff->license_renewal_date) }}">
                    @error('license_renewal_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="experience" class="form-label">Experience</label>
                    <textarea name="experience" id="experience" class="form-control @error('experience') is-invalid @enderror" 
                              rows="3">{{ old('experience', $staff->experience) }}</textarea>
                    @error('experience')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Document Upload Fields -->
                <div class="col-md-6">
                    <label for="license_document" class="form-label">License Document</label>
                    <input type="file" name="license_document" id="license_document" class="form-control @error('license_document') is-invalid @enderror">
                    @if($staff->license_document)
                        <small class="text-muted">Current file: {{ basename($staff->license_document) }}</small>
                    @endif
                    @error('license_document')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="appointment_letter" class="form-label">Appointment Letter</label>
                    <input type="file" name="appointment_letter" id="appointment_letter" class="form-control @error('appointment_letter') is-invalid @enderror">
                    @if($staff->appointment_letter)
                        <small class="text-muted">Current file: {{ basename($staff->appointment_letter) }}</small>
                    @endif
                    @error('appointment_letter')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="cv" class="form-label">CV</label>
                    <input type="file" name="cv" id="cv" class="form-control @error('cv') is-invalid @enderror">
                    @if($staff->cv)
                        <small class="text-muted">Current file: {{ basename($staff->cv) }}</small>
                    @endif
                    @error('cv')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="short_course_certificate" class="form-label">Short Course Certificate</label>
                    <input type="file" name="short_course_certificate" id="short_course_certificate" class="form-control @error('short_course_certificate') is-invalid @enderror">
                    @if($staff->short_course_certificate)
                        <small class="text-muted">Current file: {{ basename($staff->short_course_certificate) }}</small>
                    @endif
                    @error('short_course_certificate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="other_certificate" class="form-label">Other Certificate</label>
                    <input type="file" name="other_certificate" id="other_certificate" class="form-control @error('other_certificate') is-invalid @enderror">
                    @if($staff->other_certificate)
                        <small class="text-muted">Current file: {{ basename($staff->other_certificate) }}</small>
                    @endif
                    @error('other_certificate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('staff.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Staff Member</button>
            </div>
        </form>
    </div>
</div>
@endsection
