<div class="col-12">
    <form action="{{ route('employee_requests.approval', $employee_request->id) }}" method="POST" class="approval-form">
        @csrf
        <h4 class="mb-4"><i class="fas fa-tasks me-2"></i>Persetujuan Kepala Departemen</h4>

        <div class="row">
            <div class="col-lg-12 mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" rows="4" placeholder="Tulis catatan atau alasan...">{{ $employee_request->catatan_kadept }}</textarea>
            </div>

            <input type="hidden" name="nama_kadept" value="{{ Auth::user()->name }}">

            <div class="col-lg-12 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-danger" value="rejected" name="status"
                    onclick="return confirm('Anda yakin?')">
                    <i class="fas fa-times-circle me-2"></i>Tolak
                </button>

                <button type="submit" class="btn btn-warning" value="revision" name="status"
                    onclick="return confirm('Anda yakin?')">
                    <i class="fas fa-pencil-alt me-2"></i>Revisi
                </button>

                <button type="submit" class="btn btn-secondary" value="check" name="status"
                    onclick="return confirm('Anda yakin?')">
                    <i class="fas fa-search me-2"></i>Periksa
                </button>
            </div>
        </div>
    </form>
</div>
