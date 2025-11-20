@extends('layouts.default')
@section('title', '403 Unauthorized')

@section('content')
<div class="container-fluid mt-5">
    <div class="row d-flex align-items-center justify-content-center" style="min-height: 70vh;">
        <div class="col-xl-7 col-lg-8">
            <div class="panel panel-inverse shadow-sm rounded-3">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h4 class="panel-title">
                        <i class="fa fa-exclamation-triangle me-2"></i> 403 Unauthorized Access
                    </h4>
                </div>
                <div class="panel-body">
                    <div class="text-center">
                        <h1 class="mb-3" style="font-size: 4rem;">
                            <i class="fa fa-ban text-danger"></i>
                        </h1>
                        <h2 class="fw-bold mb-3">Access Denied</h2>
                        <p class="fs-5 text-muted mb-4">
                            You do not have the necessary permissions to access this page.
                        </p>
                        <a href="{{ url()->previous() }}" class="btn btn-primary btn-lg">
                            <i class="fa fa-arrow-left me-2"></i> Go Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection