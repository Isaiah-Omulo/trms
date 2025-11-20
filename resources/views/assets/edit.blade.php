@extends('layouts.default')
@section('title', 'Edit Asset')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title"><i class="fa fa-edit me-2"></i> Edit Asset: {{ $asset->asset_tag }}</h4>
                    {{-- This should point to the new route name as well --}}
                    <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left me-1"></i> Back to Inventory</a>
                </div>
                <div class="panel-body p-4">

                    {{-- ========================================================= --}}
                    {{-- ✅ START: THE FINAL FIX IS HERE                          --}}
                    {{-- ========================================================= --}}
                    {{-- We must explicitly name the parameter that the route expects. --}}
                    <form action="{{ route('inventory.update', ['asset' => $asset->id]) }}" method="POST">
                    {{-- ========================================================= --}}
                    {{-- ✅ END: THE FINAL FIX                                    --}}
                    {{-- ========================================================= --}}
                        @csrf
                        @method('PUT')

                        {{-- The rest of your form is correct --}}
                        <div class="form-group mb-3">
                            <label for="service_catalog_id" class="form-label fw-bold">Asset Type <span class="text-danger">*</span></label>
                            <select name="service_catalog_id" id="service_catalog_id" class="form-select form-select-lg" required>
                                @foreach($catalogAssetTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('service_catalog_id', $asset->service_catalog_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="asset_tag" class="form-label fw-bold">Asset Tag / Serial Number <span class="text-danger">*</span></label>
                            <input type="text" name="asset_tag" id="asset_tag" value="{{ old('asset_tag', $asset->asset_tag) }}" class="form-control form-control-lg" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select form-select-lg" required>
                                <option value="Available" {{ old('status', $asset->status) == 'Available' ? 'selected' : '' }}>Available</option>
                                <option value="In Use" {{ old('status', $asset->status) == 'In Use' ? 'selected' : '' }}>In Use</option>
                                <option value="Damaged" {{ old('status', $asset->status) == 'Damaged' ? 'selected' : '' }}>Damaged</option>
                                <option value="Lost" {{ old('status', $asset->status) == 'Lost' ? 'selected' : '' }}>Lost</option>
                                <option value="Under Maintenance" {{ old('status', $asset->status) == 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes" class="form-label fw-bold">Notes</label>
                            <textarea name="notes" id="notes" class="form-control form-control-lg" rows="3">{{ old('notes', $asset->notes) }}</textarea>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm"><i class="fa fa-save me-2"></i> Update Asset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection