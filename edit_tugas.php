<?php
/**
 * ============================================
 * FILE: edit_tugas.php
 * DESKRIPSI: Modal/Formulir untuk mengedit tugas yang sudah ada
 * ============================================
 */
?>

<div class="modal fade" id="editTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Tugas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit-id"> <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit-judul" class="form-label">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-judul" name="judul" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="edit-deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit-deskripsi" name="deskripsi" rows="3" maxlength="500"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit-status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit-status" name="status" required>
                                <option value="<?php echo STATUS_BELUM; ?>">Belum Dikerjakan</option>
                                <option value="<?php echo STATUS_PROSES; ?>">Sedang Proses</option>
                                <option value="<?php echo STATUS_SELESAI; ?>">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit-tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="edit-tanggal" name="tanggal" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>