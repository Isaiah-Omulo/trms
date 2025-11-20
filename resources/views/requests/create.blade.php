@extends('layouts.default')
@section('title', 'New Request')

@php
    use Illuminate\Support\Facades\Auth;
@endphp

@push('styles')
{{-- Enhanced CSS for a professional and beautiful form layout --}}
<style>
    .form-panel-body {
        background-color: #ffffff;
        padding: 2.5rem 3rem; /* More horizontal padding */
    }

    /* Section Heading Styling */
    .form-section-heading {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--bs-primary); /* Use theme primary color */
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
    }
    .form-section-heading i {
        font-size: 1.2rem;
        margin-right: 0.75rem;
    }

    /* Refined Label Styling */
    .form-label {
        font-size: 0.875rem;
        color: #495057;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    /* Universal Input Styling for a consistent feel */
    .form-control, .form-select, .select2-selection {
        border-radius: 0.375rem;
        border-color: #ced4da;
        padding: 0.65rem 1rem; /* A bit more spacious */
        transition: all 0.2s ease-in-out;
    }
    .form-control::placeholder, .select2-selection__placeholder {
        color: #adb5bd !important;
        opacity: 1;
    }

    /* Enhanced Focus State */
    .form-control:focus, .form-select:focus,
    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.2);
    }
    
    /* Styling for the final action area */
    .form-action-area {
        padding-top: 1.5rem;
        margin-top: 1rem;
        border-top: 1px solid #e9ecef;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-5">
    {{-- Using a wider column for a more spacious layout --}}
    <div class="row d-flex align-items-center justify-content-center" style="min-height: 80vh;">
        <div class="col-xl-9 col-lg-11">
            <div class="panel panel-inverse shadow-lg rounded-4 overflow-hidden">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title"><i class="fa fa-edit me-2"></i> New Request Form</h4>
                    <a href="{{ route('requests.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>

                <div class="panel-body form-panel-body">
                    <form action="{{ route('requests.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- SECTION 1: Request Details -->
                        <div class="mb-5">
                            <h5 class="form-section-heading"><i class="fa fa-info-circle"></i>Request Details</h5>
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <label for="title" class="form-label">Request Title / Function <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" placeholder="e.g., Annual Departmental Meeting" required>
                                    @error('title') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="description" class="form-label">Description / Details</label>
                                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Provide a brief overview of the event or request">{{ old('description') }}</textarea>
                                    @error('description') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: Applicant Information -->
                        <div class="mb-5">
                            <h5 class="form-section-heading"><i class="fa fa-user-check"></i>Applicant Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="applying_as" class="form-label">Applying As <span class="text-danger">*</span></label>
                                    <select name="applying_as" id="applying_as" class="form-select" required>
                                        <option value="" selected disabled>-- Select Your Role --</option>
                                        @foreach($applyingAsOptions as $option)
                                            <option value="{{ $option }}" {{ old('applying_as') == $option ? 'selected' : '' }}>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    @error('applying_as') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-6 mb-4" id="applying_as_other_div" style="display: none;">
                                    <label for="applying_as_other" class="form-label">Please Specify <span class="text-danger">*</span></label>
                                    <input type="text" name="applying_as_other" id="applying_as_other" value="{{ old('applying_as_other') }}" class="form-control" placeholder="e.g., Club Patron">
                                    @error('applying_as_other') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-12" id="supporting_document_div" style="display: none;">
                                    <label for="supporting_document" class="form-label">Supporting Document <span class="text-danger">*</span></label>
                                    <input type="file" name="supporting_document" id="supporting_document" class="form-control">
                                    <small class="form-text text-muted">Required for students. (PDF, JPG, PNG files, max 2MB)</small>
                                    @error('supporting_document') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: Event Logistics -->
                        <div class="mb-5">
                            <h5 class="form-section-heading"><i class="fa fa-calendar-alt"></i>Event Logistics</h5>
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <label for="venue" class="form-label">Venue / Location <span class="text-danger">*</span></label>
                                    <input type="text" name="venue" id="venue" value="{{ old('venue') }}" class="form-control" placeholder="e.g., Science Complex Hall 1" required>
                                    @error('venue') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="event_date" class="form-label">Event Date <span class="text-danger">*</span></label>
                                    <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}" class="form-control" required>
                                    @error('event_date') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="event_time" class="form-label">Event Time <span class="text-danger">*</span></label>
                                    <input type="time" name="event_time" id="event_time" value="{{ old('event_time') }}" class="form-control" required>
                                    @error('event_time') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>

                                 <div class="col-md-4">
                                    <label for="expected_return_date" class="form-label">Expected Return Date</label>
                                    <input type="date" name="expected_return_date" id="expected_return_date" value="{{ old('expected_return_date') }}" class="form-control">
                                    <small class="form-text text-muted">Required for physical items. Leave blank for services.</small>
                                    @error('expected_return_date') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 4: Services & Notes -->
                        
                        <div class="mb-4">
                             <h5 class="form-section-heading"><i class="fa fa-concierge-bell"></i>Services & Notes</h5>
                             <div class="row">
                                <div class="col-md-12 mb-4">
                                    <label for="items" class="form-label">Select Required Services / Items <span class="text-danger">*</span></label>
                                    {{-- ========================================================= --}}
                                    {{-- ✅ START: THE CRITICAL CHANGE                           --}}
                                    {{-- ========================================================= --}}
                                    <select name="items[]" id="items" class="form-select select2" multiple="multiple" required>
                                        {{-- Use the new variable from the controller --}}
                                        @foreach($requestableItems as $item)
                                            {{-- Use the 'name' property from the ServiceCatalog model --}}
                                            <option value="{{ $item->id }}" {{ (collect(old('items'))->contains($item->id)) ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- ========================================================= --}}
                                    {{-- ✅ END: THE CRITICAL CHANGE                             --}}
                                    {{-- ========================================================= --}}
                                    @error('items') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="remarks" class="form-label">Additional Remarks</label>
                                    <textarea name="remarks" id="remarks" class="form-control" rows="3" placeholder="Any special instructions or notes for the service team">{{ old('remarks') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- SUBMIT ACTIONS -->
                        <div class="row">
                            <div class="col-12 text-end form-action-area">
                                <button type="reset" class="btn btn-outline-secondary me-2">
                                    <i class="fa fa-undo me-1"></i> Reset Form
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fa fa-paper-plane me-2"></i> Submit Request
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: "Click here to select one or more services",
        allowClear: true,
        width: '100%',
    });

    // --- Logic for Conditional Fields ---
    const applyingAsSelect = document.getElementById('applying_as');
    const otherDiv = document.getElementById('applying_as_other_div');
    const otherInput = document.getElementById('applying_as_other');
    const studentDiv = document.getElementById('supporting_document_div');
    const studentInput = document.getElementById('supporting_document');

    function toggleConditionalFields() {
        const selectedValue = applyingAsSelect.value;

        // 'Other' field logic
        otherDiv.style.display = selectedValue === 'Other' ? 'block' : 'none';
        selectedValue === 'Other' ? otherInput.setAttribute('required', 'required') : otherInput.removeAttribute('required');

        // 'Student' field logic
        studentDiv.style.display = selectedValue === 'Student' ? 'block' : 'none';
        selectedValue === 'Student' ? studentInput.setAttribute('required', 'required') : studentInput.removeAttribute('required');
    }

    toggleConditionalFields(); // Run on page load
    applyingAsSelect.addEventListener('change', toggleConditionalFields);
});
</script>
@endpush