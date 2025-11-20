@extends('layouts.default')
@section('title', 'Add Request Item')

@section('content')
<div class="container-fluid mt-5">
    <div class="row d-flex align-items-center justify-content-center" style="min-height: 70vh;">
        <div class="col-xl-7 col-lg-8">
            <!-- begin panel -->
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title">
                        <i class="fa fa-plus-circle me-2"></i> Add Request Item
                    </h4>
                    <a href="{{ route('request-items.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Items
                    </a>
                </div>

                <div class="panel-body">
                    <form action="{{ route('request-items.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Request Selection -->
                            <div class="col-md-12">
                                <label for="request_id" class="form-label fw-semibold">Select Request <span class="text-danger">*</span></label>
                                <select name="request_id" id="request_id" class="form-select form-select-lg" required>
                                    <option value="">-- Choose Request --</option>
                                    @foreach($requests as $request)
                                        <option value="{{ $request->id }}" {{ old('request_id') == $request->id ? 'selected' : '' }}>
                                            {{ $request->request_code }} — {{ $request->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('request_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Item Name -->
                            <div class="col-md-12">
                                <label for="item_name" class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" id="item_name" value="{{ old('item_name') }}" class="form-control form-control-lg" placeholder="e.g. Podium, Whiteboard, Chairs..." required>
                                @error('item_name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-6">
                                <label for="quantity" class="form-label fw-semibold">Quantity</label>
                                <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" min="1" class="form-control form-control-lg" placeholder="Enter quantity">
                                @error('quantity') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select form-select-lg" required>
                                    <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Provided" {{ old('status') == 'Provided' ? 'selected' : '' }}>Provided</option>
                                    <option value="Not Available" {{ old('status') == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                                </select>
                                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Remarks -->
                            <div class="col-md-12">
                                <label for="remarks" class="form-label fw-semibold">Remarks</label>
                                <textarea name="remarks" id="remarks" class="form-control form-control-lg" rows="3" placeholder="Optional notes about this item">{{ old('remarks') }}</textarea>
                                @error('remarks') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12 mt-4 text-end">
                                <button type="reset" class="btn btn-light btn-lg border">
                                    <i class="fa fa-undo me-1"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fa fa-save me-1"></i> Save Item
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- end panel -->
        </div>
    </div>
</div>
@endsection
