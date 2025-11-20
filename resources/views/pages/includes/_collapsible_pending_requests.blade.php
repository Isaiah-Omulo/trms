<div class="panel panel-primary mb-4">
    <div class="panel-heading"><h4 class="panel-title">Latest Pending Requests</h4></div>
    <div class="panel-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Request Code</th><th>Requested By</th><th>Title</th><th>Submitted</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($latestPendingRequests as $request)
                <tr>
                    <td>{{ $request->request_code }}</td>
                    <td>{{ $request->user->name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($request->title, 40) }}</td>
                    <td>{{ $request->created_at->diffForHumans() }}</td>
                    <td><a href="{{ route('requests.show', $request->id) }}" class="btn btn-sm btn-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted p-4">No pending requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>