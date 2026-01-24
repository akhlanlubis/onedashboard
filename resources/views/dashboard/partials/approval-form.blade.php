<hr>
<div class="approval-form">
    <div class="col-lg-12">
        <label class="form-label">{{ $label }}</label>
        <textarea name="catatan" class="form-control" rows="4" placeholder="Tulis catatan atau alasan..."></textarea>
    </div>

    <div class="col-lg-12 mt-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="">-- Pilih Status --</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    <div class="col-lg-12 d-flex justify-content-end gap-2 mt-4">
        <button type="submit" class="btn btn-secondary px-4 py-2">Simpan</button>
    </div>
</div>
