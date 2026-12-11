<?php
$shift_now = (string) ($data->shift ?? '');
$periksa   = (string) ($data->pemeriksaan ?? '');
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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT PEMERIKSAAN TIMBANGAN' : 'UPDATE PEMERIKSAAN TIMBANGAN' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'pem_timbangan/audit' : 'pem_timbangan') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pem_timbangan/update') ?>" method="post">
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
                            <label for="pukul">Pukul</label>
                            <input type="time" id="pukul" name="pukul" class="form-control"
                            value="<?= html_escape(!empty($data->pukul) ? substr($data->pukul, 0, 5) : '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_timbangan">Kode Timbangan</label>
                            <input type="text" id="kode_timbangan" name="kode_timbangan" class="form-control"
                            value="<?= html_escape($data->kode_timbangan ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kapasitas_model_lokasi">Kapasitas</label>
                            <input type="text" id="kapasitas_model_lokasi" name="kapasitas_model_lokasi" class="form-control"
                            value="<?= html_escape($data->kapasitas_model_lokasi ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" class="form-control"
                            value="<?= html_escape($data->model ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="lokasi">Lokasi</label>
                            <input type="text" id="lokasi" name="lokasi" class="form-control"
                            value="<?= html_escape($data->lokasi ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="standar_g">Standar (gram)</label>
                            <input type="text" id="standar_g" name="standar_g" class="form-control"
                            value="<?= html_escape($data->standar_g ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="pemeriksaan">Hasil Pemeriksaan</label>
                            <select id="pemeriksaan" name="pemeriksaan" class="form-select" required>
                                <option value="" disabled <?= $periksa === '' ? 'selected' : '' ?>>Pilih</option>
                                <option value="OK" <?= $periksa === 'OK' ? 'selected' : '' ?>>OK</option>
                                <option value="TIDAK OK" <?= $periksa === 'TIDAK OK' ? 'selected' : '' ?>>TIDAK OK</option>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <input type="text" id="keterangan" name="keterangan" class="form-control"
                            value="<?= html_escape($data->keterangan ?? '') ?>" placeholder="Isi tanda - jika tidak ada">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'pem_timbangan/audit' : 'pem_timbangan') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>