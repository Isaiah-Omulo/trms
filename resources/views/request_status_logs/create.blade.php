@extends('layouts.default')
@section('title', 'Add Request Status Log')

@section('content')
<div class="container-fluid mt-5">
    <div class="row d-flex align-items-center justify-content-center" style="min-height: 70vh;">
        <div class="col-xl-7 col-lg-8">
            <!-- begin panel -->
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title">
                        <i class="fa fa-plus-circle me-2"></i> Add Status Update
                    </h4>
                    <a href="{{ route('request-status-logs.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back to Logs
                    </a>
                </div>

                <div class="panel-body">
                    <form action="{{ route('request-status-logs.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <!-- Request -->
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

                            <!-- Old Status -->
                            <div class="col-md-6">
                                <label for="old_status" class="form-label fw-semibold">Previous Status</label>
                                <select name="old_status" id="old_status" class="form-select form-select-lg">
                                    <option value="">-- None --</option>
                                    @foreach(['Pending', 'Approved', 'Scheduled', 'Completed', 'Rejected'] as $status)
                                        <option value="{{ $status }}" {{ old('old_status') == $status ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('old_status') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- New Status -->
                            <div class="col-md-6">
                                <label for="new_status" class="form-label fw-semibold">New Status <span class="text-danger">*</span></label>
                                <select name="new_status" id="new_status" class="form-select form-select-lg" required>
                                    <option value="">-- Select Status --</option>
                                    @foreach(['Pending', 'Approved', 'Scheduled', 'Completed', 'Rejected'] as $status)
                                        <option value="{{ $status }}" {{ old('new_status') == $status ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('new_status') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Remarks -->
                            <div class="col-md-12">
                                <label for="remarks" class="form-label fw-semibold">Remarks / Comments</label>
                                <textarea name="remarks" id="remarks" class="form-control form-control-lg" rows="3" placeholder="Optional notes about this status change">{{ old('remarks') }}</textarea>
                                @error('remarks') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Changed By -->
                            <div class="col-md-12">
                                <label for="changed_by" class="form-label fw-semibold">Changed By <span class="text-danger">*</span></label>
                                <select name="changed_by" id="changed_by" class="form-select form-select-lg" required>
                                    <option value="">-- Select User --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('changed_by') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('changed_by') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12 mt-4 text-end">
                                <button type="reset" class="btn btn-light btn-lg border">
                                    <i class="fa fa-undo me-1"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fa fa-save me-1"></i> Save Status Update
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
