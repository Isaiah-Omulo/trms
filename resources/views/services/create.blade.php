@extends('layouts.default')
@section('title', 'Add New Catalog Item')

@section('content')
<div class="container-fluid mt-5">
    <div class="row d-flex align-items-center justify-content-center" style="min-height: 70vh;">
        <div class="col-xl-7 col-lg-8">
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title">
                        <i class="fa fa-plus-circle me-2"></i> Add New Item to Catalog
                    </h4>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Catalog
                    </a>
                </div>
                <div class="panel-body">
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <!-- Item Name -->
                            <div class="col-md-12">
                                {{-- Changed label and name attribute --}}
                                <label for="name" class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control form-control-lg" placeholder="e.g., Projector, Cleaning Service, etc." required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-12">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control form-control-lg" placeholder="Short description of the item or service">{{ old('description') }}</textarea>
                                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            {{-- ========================================================= --}}
                            {{-- ✅ START: THE CRITICAL CHANGE - REPLACING 'STATUS'       --}}
                            {{-- ========================================================= --}}
                            <!-- Item Type -->
                            <div class="col-md-6">
                                <label for="type" class="form-label fw-semibold">Item Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select form-select-lg" required>
                                    <option value="" disabled selected>-- Select a type --</option>
                                    <option value="Asset" {{ old('type') == 'Asset' ? 'selected' : '' }}>Asset (A physical, trackable item)</option>
                                    <option value="Service" {{ old('type') == 'Service' ? 'selected' : '' }}>Service (A task or action)</option>
                                </select>
                                <small class="form-text text-muted">Is this a physical item you lend out, or a task your team performs?</small>
                                @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            {{-- ========================================================= --}}
                            {{-- ✅ END: THE CRITICAL CHANGE                               --}}
                            {{-- ========================================================= --}}


                            <!-- Submit Buttons -->
                            <div class="col-12 mt-4 text-end">
                                <button type="reset" class="btn btn-info btn-lg border">
                                    <i class="fa fa-undo me-1"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fa fa-save me-1"></i> Save to Catalog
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