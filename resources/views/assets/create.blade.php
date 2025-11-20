@extends('layouts.default')
@section('title', 'Add New Asset')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title"><i class="fa fa-plus-circle me-2"></i> Add New Asset to Inventory</h4>
                    <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left me-1"></i> Back to Inventory</a>
                </div>
                <div class="panel-body p-4">
                    <form action="{{ route('inventory.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="service_catalog_id" class="form-label fw-bold">Asset Type <span class="text-danger">*</span></label>
                            <select name="service_catalog_id" id="service_catalog_id" class="form-select form-select-lg" required>
                                <option value="" disabled selected>-- Select the type of asset --</option>
                                @foreach($catalogAssetTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('service_catalog_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                            @error('service_catalog_id') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="asset_tag" class="form-label fw-bold">Asset Tag / Serial Number <span class="text-danger">*</span></label>
                            <input type="text" name="asset_tag" id="asset_tag" value="{{ old('asset_tag') }}" class="form-control form-control-lg" placeholder="e.g., PROJ-001 or a serial number" required>
                            @error('asset_tag') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="status" class="form-label fw-bold">Initial Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select form-select-lg" required>
                                <option value="Available" {{ old('status') == 'Available' ? 'selected' : '' }}>Available</option>
                                <option value="Under Maintenance" {{ old('status') == 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                            </select>
                            @error('status') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes" class="form-label fw-bold">Notes</label>
                            <textarea name="notes" id="notes" class="form-control form-control-lg" rows="3" placeholder="e.g., Purchase date, warranty info, etc. (optional)">{{ old('notes') }}</textarea>
                            @error('notes') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm"><i class="fa fa-save me-2"></i> Save Asset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection