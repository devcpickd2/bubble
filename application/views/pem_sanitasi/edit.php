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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT PEMERIKSAAN SANITASI' : 'UPDATE PEMERIKSAAN SANITASI' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'pem_sanitasi/audit' : 'pem_sanitasi') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" method="POST" action="<?= site_url('pem_sanitasi/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>">

                    <div class="app-form-grid">

                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control"
                            value="<?= isset($data->tanggal) ? $data->tanggal : ''; ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="shift">Shift</label>
                            <select id="shift" name="shift" class="form-select">
                                <?php foreach (['1', '2', '3'] as $s): ?>
                                    <option value="<?= $s ?>" <?= isset($data->shift) && $data->shift == $s ? 'selected' : ''; ?>>Shift <?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="app-form-group">
                            <label for="pukul">Pukul</label>
                            <input type="time" id="pukul" name="pukul" class="form-control"
                            value="<?= isset($data->pukul) ? $data->pukul : ''; ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="std_handbasin">Standar (50 ppm)</label>
                            <select id="std_handbasin" name="std_handbasin" class="form-select">
                                <option value="Sesuai" <?= isset($data->std_handbasin) && in_array($data->std_handbasin, ['✔', 'Sesuai']) ? 'selected' : ''; ?>>Sesuai</option>
                                <option value="Tidak Sesuai" <?= isset($data->std_handbasin) && in_array($data->std_handbasin, ['✘', 'Tidak Sesuai']) ? 'selected' : ''; ?>>Tidak Sesuai</option>
                            </select>
                            <?php if (!empty($audit_diubah['std_handbasin'])): ?>
                                <div class="app-hint text-warning">
                                    <i class="bx bx-info-circle"></i>
                                    Nilai diubah dari <b><?= html_escape($audit_diubah['std_handbasin']['dari']) ?></b>
                                    menjadi <b><?= html_escape($audit_diubah['std_handbasin']['ke']) ?></b>
                                    sesuai standar Master Audit.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="app-form-group span-2">
                            <label for="hand_basin">Aktual Hand Basin</label>
                            <input type="file" id="hand_basin" name="hand_basin" class="form-control" accept=".jpg,.jpeg,.png,image/*">
                            <input type="hidden" name="old_hand_basin" value="<?= isset($data->hand_basin) ? $data->hand_basin : '' ?>">
                            <div class="app-hint">Format: .jpg, .jpeg, .png, maksimal 3 MB — biarkan kosong jika tidak ganti gambar</div>

                            <?php if (!empty($data->hand_basin)): ?>
                                <div class="app-preview show">
                                    <a href="<?= base_url($data->hand_basin); ?>" target="_blank" title="Buka gambar">
                                        <img src="<?= base_url($data->hand_basin); ?>" alt="Gambar sebelumnya">
                                    </a>
                                    <div class="app-preview-info">
                                        <div class="app-preview-title">Gambar saat ini</div>
                                        <a href="<?= base_url($data->hand_basin); ?>" target="_blank">Buka gambar</a>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="app-preview" id="previewNew">
                                <img src="" alt="Preview">
                                <div class="app-preview-info">
                                    <div class="app-preview-title">Gambar baru (menggantikan yang lama)</div>
                                    <div class="app-preview-name"></div>
                                </div>
                            </div>
                        </div>

                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" class="form-control"><?= isset($data->keterangan) ? $data->keterangan : ''; ?></textarea>
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control"><?= isset($data->catatan) ? $data->catatan : ''; ?></textarea>
                        </div>

                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'pem_sanitasi/audit' : 'pem_sanitasi') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('hand_basin');
        var box   = document.getElementById('previewNew');
        if (!input || !box) return;

        input.addEventListener('change', function () {
            var f = this.files[0];
            if (!f || f.type.indexOf('image/') !== 0) { box.classList.remove('show'); return; }
            box.querySelector('img').src = URL.createObjectURL(f);
            box.querySelector('.app-preview-name').textContent = f.name + ' (' + Math.round(f.size / 1024) + ' KB)';
            box.classList.add('show');
        });
    });
</script>