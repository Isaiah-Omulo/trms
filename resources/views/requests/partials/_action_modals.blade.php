<!-- ====== Approve Modal ====== -->
<div class="modal fade" id="approveRequestModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('requests.approve', $request->id) }}" method="POST" class="modal-content">
      @csrf
      @method('PATCH')
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><i class="fa fa-check-circle me-1"></i> Approve Request</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-label">Remarks (optional)</label>
        <textarea name="remarks" class="form-control" rows="3" placeholder="Add remarks if needed..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Confirm Approval</button>
      </div>
    </form>
  </div>
</div>

<!-- ====== Reject Modal ====== -->
<div class="modal fade" id="rejectRequestModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('requests.reject', $request->id) }}" method="POST" class="modal-content">
      @csrf
      @method('PATCH')
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="fa fa-times-circle me-1"></i> Reject Request</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-label">Reason for Rejection</label>
        <textarea name="remarks" class="form-control" rows="3" required placeholder="Enter reason..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Reject Request</button>
      </div>
    </form>
  </div>
</div>