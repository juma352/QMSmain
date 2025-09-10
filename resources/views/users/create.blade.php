@extends('layouts.dashboard')

@section('title', 'Create User')

@section('content')
<div class="card shadow-sm border-0 rounded-3 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white p-3">
        <h2 class="h5 mb-0 fw-semibold">Create New User</h2>
    </div>
    <div class="card-body p-4">
        @if (session('error'))
            <div class="alert alert-danger mb-3">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="mb-3">
                <label for="staff_id" class="form-label">Staff Member <span class="text-danger">*</span></label>
                <select id="staff_id" name="staff_id" class="form-select" required>
                    <option value="" disabled selected>Select a staff member</option>
                    @foreach ($staff as $staffMember)
                        <option value="{{ $staffMember->id }}">{{ $staffMember->first_name }} {{ $staffMember->last_name }} ({{ $staffMember->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="role" class="form-label">User Role <span class="text-danger">*</span></label>
                <select name="role" id="role" class="form-select" required>
                    <option value="Staff" selected>Staff</option>
                    <option value="HOD">HOD</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                An OTP will be sent to the staff member's email address upon creation. They will use this to set their password.
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>
@endsection
