@extends('layouts.dashboard')

@section('title', 'User Permissions')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between p-3 rounded-top-3">
            <h2 class="h5 mb-0 fw-semibold">Manage User Permissions</h2>
        </div>

        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="mb-4">
                <label for="user_selector" class="form-label">Select User to Manage Permissions</label>
                <select id="user_selector" class="form-select">
                    <option value="">Select a user</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>

            @foreach($users as $user)
                <div id="user-permissions-{{ $user->id }}" class="user-permissions-form" style="display: none;">
                    <h3 class="h5 mb-3">Permissions for {{ $user->name }}</h3>
                    <form action="{{ route('settings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fw-semibold">Resource</th>
                                        <th class="text-center fw-semibold">View</th>
                                        <th class="text-center fw-semibold">Create</th>
                                        <th class="text-center fw-semibold">Edit</th>
                                        <th class="text-center fw-semibold">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($resources as $resource)
                                        <tr>
                                            <td>{{ ucfirst(str_replace('_', ' ', $resource)) }}</td>
                                            @php
                                                $userSettings = $settings->get($user->id);
                                                $permission = $userSettings ? $userSettings->firstWhere('resource', $resource) : null;
                                            @endphp
                                            <td class="text-center">
                                                <div class="form-check form-switch d-inline-block">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $resource }}][can_view]" {{ $permission && $permission->can_view ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="form-check form-switch d-inline-block">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $resource }}][can_create]" {{ $permission && $permission->can_create ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="form-check form-switch d-inline-block">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $resource }}][can_edit]" {{ $permission && $permission->can_edit ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="form-check form-switch d-inline-block">
                                                    <input class="form-check-input" type="checkbox" name="permissions[{{ $resource }}][can_delete]" {{ $permission && $permission->can_delete ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary">Save Permissions</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('user_selector').addEventListener('change', function () {
        var selectedUserId = this.value;
        var forms = document.querySelectorAll('.user-permissions-form');

        forms.forEach(function (form) {
            if (form.id === 'user-permissions-' + selectedUserId) {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection