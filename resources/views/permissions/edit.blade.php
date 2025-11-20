@extends('layouts.default')
@section('title', 'Edit Permissions')

@push('styles')
{{-- Enhanced CSS for a professional and beautiful permissions layout --}}
<style>
    /* Main container styling for better spacing */
    .permissions-container {
        max-width: 1200px;
        margin: auto;
    }

    /* Page Header Styling */
    .page-header {
        padding: 1rem 0;
        border-bottom: 1px solid #e9ecef;
        margin-bottom: 2rem;
    }
    .page-header .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 0.75rem;
    }

    /* Module Card Styling */
    .permission-card {
        background-color: #fff;
        border: 1px solid #e7eaf3;
        border-radius: 0.75rem; /* Softer corners */
        margin-bottom: 1.75rem;
        transition: box-shadow 0.2s ease-in-out;
    }
    .permission-card:hover {
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.07);
    }
    
    /* Card Header Styling */
    .permission-card-header {
        background-color: #f8f9fc;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e7eaf3;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .permission-card-header .module-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #343a40;
    }
    .permission-card-header .module-title i {
        color: var(--bs-primary);
    }

    /* Card Body Styling */
    .permission-card-body {
        padding: 1.5rem;
    }

    /* Custom Toggle Switch Styling */
    .form-switch .form-check-input {
        width: 2.5em;
        height: 1.25em;
        cursor: pointer;
    }
    .form-check-label {
        padding-left: 0.5em;
        font-weight: 500;
    }
    .permission-description {
        font-size: 0.85rem;
        color: #6c757d;
        padding-left: 3.0em; /* Aligns with the toggle */
        margin-top: -4px;
    }
    
    /* Sticky Save Button Bar */
    .save-bar {
        position: sticky;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        padding: 1rem 0;
        border-top: 1px solid #e9ecef;
        z-index: 100;
    }
</style>
@endpush

@section('content')
<div class="permissions-container mt-4">

    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <h3 class="fw-bold mb-0 d-flex align-items-center">
            <i class="fa fa-user-shield me-2 text-primary"></i>
            Manage Permissions: <span class="text-muted ms-2">{{ $user->name }}</span>
        </h3>
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-1"></i> Back to User List
        </a>
    </div>

    <form action="{{ route('permissions.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        @foreach($permissions as $module => $perms)
            <div class="card permission-card shadow-sm">
                <div class="permission-card-header">
                    <h5 class="module-title mb-0">
                        <i class="fa fa-folder-open me-2"></i> {{ $module }}
                    </h5>
                    {{-- "Select All" toggle for the module --}}
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="selectAll_{{ Str::slug($module) }}">
                        <label class="form-check-label" for="selectAll_{{ Str::slug($module) }}">Select All</label>
                    </div>
                </div>
                <div class="permission-card-body">
                    <div class="row">
                        @foreach($perms as $perm)
                            <div class="col-md-4 col-sm-6 mb-4">
                                <div class="form-check form-switch form-switch-lg">
                                    <input class="form-check-input" type="checkbox"
                                        name="permissions[]" value="{{ $perm->id }}"
                                        id="perm_{{ $perm->id }}"
                                        data-module="{{ Str::slug($module) }}"
                                        {{ in_array($perm->id, $userPermissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $perm->id }}">
                                        {{ ucfirst($perm->action) }}
                                    </label>
                                </div>
                                <div class="permission-description">
                                    {{ $perm->description }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Sticky Save Bar -->
        <div class="save-bar text-end">
            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                <i class="fa fa-save me-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Logic for "Select All" toggles
    document.querySelectorAll('[id^="selectAll_"]').forEach(selectAllCheckbox => {
        const moduleSlug = selectAllCheckbox.id.replace('selectAll_', '');
        const permissionCheckboxes = document.querySelectorAll(`[data-module="${moduleSlug}"]`);

        // Function to check if all permissions in a module are checked
        function checkAllState() {
            const allChecked = Array.from(permissionCheckboxes).every(checkbox => checkbox.checked);
            selectAllCheckbox.checked = allChecked;
        }

        // Event listener for the "Select All" checkbox
        selectAllCheckbox.addEventListener('change', function () {
            permissionCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Event listeners for individual permission checkboxes
        permissionCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', checkAllState);
        });
        
        // Initial check on page load
        checkAllState();
    });
});
</script>
@endpush