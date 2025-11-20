@extends('layouts.default')
@section('title', 'Edit Catalog Item')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title">
                        <i class="fa fa-pencil-alt me-2"></i> Edit Catalog Item
                    </h4>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Catalog
                    </a>
                </div>

                <div class="panel-body p-4">
                    {{-- Edit Form --}}
                    {{-- The route name 'services.update' is correct as defined in web.php --}}
                    <form action="{{ route('services.update', $catalogItem->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Item Name --}}
                        <div class="form-group mb-3">
                            <label for="name" class="form-label fw-bold">Item Name</label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name"
                                value="{{ old('name', $catalogItem->name) }}" {{-- 👈 Use new variable/property --}}
                                class="form-control form-control-lg" 
                                placeholder="Enter item name" 
                                required>
                            @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        {{-- Description --}}
                        <div class="form-group mb-3">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea 
                                name="description" 
                                id="description"
                                class="form-control form-control-lg" 
                                rows="3" 
                                placeholder="Enter short description (optional)">{{ old('description', $catalogItem->description) }}</textarea> {{-- 👈 Use new variable/property --}}
                            @error('description') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        {{-- ========================================================= --}}
                        {{-- ✅ START: THE CRITICAL CHANGE - REPLACING 'STATUS'       --}}
                        {{-- ========================================================= --}}
                        <div class="form-group mb-3">
                            <label for="type" class="form-label fw-bold">Item Type</label>
                            <select name="type" id="type" class="form-select form-select-lg" required>
                                <option value="Asset" {{ old('type', $catalogItem->type) === 'Asset' ? 'selected' : '' }}>
                                    Asset (A physical, trackable item)
                                </option>
                                <option value="Service" {{ old('type', $catalogItem->type) === 'Service' ? 'selected' : '' }}>
                                    Service (A task or action)
                                </option>
                            </select>
                            <small class="form-text text-muted">This selection is critical and determines how the item is managed.</small>
                             @error('type') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>
                        {{-- ========================================================= --}}
                        {{-- ✅ END: THE CRITICAL CHANGE                               --}}
                        {{-- ========================================================= --}}


                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                                <i class="fa fa-save me-2"></i> Update Item
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection