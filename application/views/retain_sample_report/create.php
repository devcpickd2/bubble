<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">TAMBAH RETAIN SAMPLE REPORT</h5>
                <div class="app-actions">
                    <a href="<?= base_url('retain_sample_report') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('retain_sample_report/tambah') ?>" method="post">
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="sample_type">Sample Type</label>
                            <input type="text" id="sample_type" name="sample_type" class="form-control" required>
                        </div>

                        <div class="app-form-group">
                            <label for="collection_date">Collection Date</label>
                            <input type="date" id="collection_date" name="collection_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="storage">Sample Storage</label>
                            <select id="storage" name="storage" class="form-select" required>
                                <option value="" selected disabled>Pilih</option>
                                <option value="dry">Dry</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="description">Description</label>
                            <input type="text" id="description" name="description" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="production_code">Production Code</label>
                            <input type="text" id="production_code" name="production_code" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="best_before">Best Before</label>
                            <input type="date" id="best_before" name="best_before" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="quantity_g">Quantity (g)</label>
                            <input type="number" id="quantity_g" name="quantity_g" class="form-control" min="0">
                        </div>

                        <div class="app-form-group">
                            <label for="remarks">Remarks</label>
                            <input type="text" id="remarks" name="remarks" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label for="note">Note</label>
                            <input type="text" id="note" name="note" class="form-control">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('retain_sample_report') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>