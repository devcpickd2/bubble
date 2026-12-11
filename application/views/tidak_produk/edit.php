<?php
$shift_now = (string) ($data->shift ?? '');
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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT KETIDAKSESUAIAN PRODUK' : 'UPDATE KETIDAKSESUAIAN PRODUK' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'tidak_produk/audit' : 'tidak_produk') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('tidak_produk/update') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= html_escape($data->uuid) ?>">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control"
                            value="<?= html_escape($data->tanggal ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="shift">Shift</label>
                            <select id="shift" name="shift" class="form-select" required>
                                <?php foreach (array('1', '2', '3') as $s): ?>
                                    <option value="<?= $s ?>" <?= $shift_now === $s ? 'selected' : '' ?>>Shift <?= $s ?></option>
                                <?php endforeach; ?>
                                <?php if ($shift_now !== '' && !in_array($shift_now, array('1', '2', '3'), true)): ?>
                                    <option value="<?= html_escape($shift_now) ?>" selected><?= html_escape($shift_now) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="jam">Jam</label>
                            <input type="time" id="jam" name="jam" class="form-control"
                            value="<?= html_escape(!empty($data->jam) ? substr($data->jam, 0, 5) : '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="produk">Produk</label>
                            <input type="text" id="produk" name="produk" class="form-control"
                            value="<?= html_escape($data->produk ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="uraian_ketidaksesuaian">Uraian Ketidaksesuaian</label>
                            <textarea id="uraian_ketidaksesuaian" name="uraian_ketidaksesuaian" class="form-control" rows="2" required><?= html_escape($data->uraian_ketidaksesuaian ?? '') ?></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="analisis_penyebab">Analisis Penyebab</label>
                            <textarea id="analisis_penyebab" name="analisis_penyebab" class="form-control" rows="2"><?= html_escape($data->analisis_penyebab ?? '') ?></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="tindakan">Tindakan</label>
                            <textarea id="tindakan" name="tindakan" class="form-control" rows="2"><?= html_escape($data->tindakan ?? '') ?></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="verifikasi">Verifikasi</label>
                            <textarea id="verifikasi" name="verifikasi" class="form-control" rows="2"><?= html_escape($data->verifikasi ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'tidak_produk/audit' : 'tidak_produk') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>