<?php
if (($data->sample_storage_dry ?? '') === '✔') {
    $storage_now = 'dry';
} elseif (($data->sample_storage_other ?? '') === '✔') {
    $storage_now = 'other';
} else {
    $storage_now = '';
}
?>
<?php $is_audit = (int) $data->is_audit === 1; ?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <?php if ($is_audit): ?>
            <div class="audit-banner" role="note" aria-label="Informasi mode edit audit">
                <div class="audit-banner__main">
                    <div class="audit-banner__icon"><i class="bx bx-user-check"></i></div>
                    <div>
                        <h5 class="audit-banner__title"><i class="bx bx-edit"></i> MODE EDIT DATA AUDIT</h5>
                        <p class="audit-banner__text">
                            Anda sedang mengedit salinan data khusus untuk keperluan <strong>Audit QC System</strong>. Data operasional utama tidak terpengaruh.
                        </p>
                    </div>
                </div>
                <span class="audit-banner__badge"><i class="bx bx-check-double"></i> AUDIT PERSISTENCE ACTIVE</span>
            </div>
        <?php endif; ?>

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT RETAIN SAMPLE REPORT' : 'UPDATE RETAIN SAMPLE REPORT' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'retain_sample_report/audit' : 'retain_sample_report') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>


            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('retain_sample_report/update') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= html_escape($data->uuid) ?>">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="sample_type">Sample Type</label>
                            <input type="text" id="sample_type" name="sample_type" class="form-control"
                            value="<?= html_escape($data->sample_type ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="collection_date">Collection Date</label>
                            <input type="date" id="collection_date" name="collection_date" class="form-control"
                            value="<?= html_escape($data->collection_date ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="storage">Sample Storage</label>
                            <select id="storage" name="storage" class="form-select" required>
                                <option value="" disabled <?= $storage_now === '' ? 'selected' : '' ?>>Pilih</option>
                                <option value="dry" <?= $storage_now === 'dry' ? 'selected' : '' ?>>Dry</option>
                                <option value="other" <?= $storage_now === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="description">Description</label>
                            <input type="text" id="description" name="description" class="form-control"
                            value="<?= html_escape($data->description ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="production_code">Production Code</label>
                            <input type="text" id="production_code" name="production_code" class="form-control"
                            value="<?= html_escape($data->production_code ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="best_before">Best Before</label>
                            <input type="date" id="best_before" name="best_before" class="form-control"
                            value="<?= html_escape($data->best_before ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="quantity_g">Quantity (g)</label>
                            <input type="number" id="quantity_g" name="quantity_g" class="form-control" min="0"
                            value="<?= html_escape($data->quantity_g ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="remarks">Remarks</label>
                            <input type="text" id="remarks" name="remarks" class="form-control"
                            value="<?= html_escape($data->remarks ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="note">Note</label>
                            <input type="text" id="note" name="note" class="form-control"
                            value="<?= html_escape($data->note ?? '') ?>">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'retain_sample_report/audit' : 'retain_sample_report') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>