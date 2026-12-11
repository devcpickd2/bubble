<?php
$shift_now = (string) ($data->shift ?? '');
$bukti_ada = !empty($data->bukti) && is_file(FCPATH . 'uploads/bukti/' . basename($data->bukti));
$bukti_url = $bukti_ada ? base_url('uploads/bukti/' . rawurlencode(basename($data->bukti))) : '';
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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT KONTAMINASI BENDA ASING' : 'UPDATE KONTAMINASI BENDA ASING' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'kon_asing/audit' : 'kon_asing') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('kon_asing/update') ?>" method="post" enctype="multipart/form-data">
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
                            <label for="produk">Nama Produk</label>
                            <input type="text" id="produk" name="produk" class="form-control"
                            value="<?= html_escape($data->produk ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
                            value="<?= html_escape($data->kode_produksi ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="jenis_kontaminan">Jenis Kontaminan</label>
                            <input type="text" id="jenis_kontaminan" name="jenis_kontaminan" class="form-control"
                            value="<?= html_escape($data->jenis_kontaminan ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="bukti">Bukti</label>
                            <?php if ($bukti_ada): ?>
                                <a href="<?= html_escape($bukti_url) ?>" target="_blank" style="display:inline-block;margin-bottom:6px;">
                                    <img src="<?= html_escape($bukti_url) ?>" alt="Bukti sebelumnya" style="max-width:120px;height:auto;border-radius:6px;">
                                </a>
                            <?php endif; ?>
                            <input type="file" id="bukti" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                            <small class="form-text text-muted">Gambar jpg / jpeg / png, maksimal 3 MB (otomatis dikompres)</small>
                        </div>


                        <div class="app-form-group">
                            <label for="tahapan">Tahapan</label>
                            <input type="text" id="tahapan" name="tahapan" class="form-control"
                            value="<?= html_escape($data->tahapan ?? '') ?>">
                        </div>

                        <div class="app-form-group" style="grid-column:1 / -1;">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" class="form-control" rows="2"
                            placeholder="Isi tanda - jika tidak ada"><?= html_escape($data->keterangan ?? '') ?></textarea>
                        </div>

                        <div class="app-form-group" style="grid-column:1 / -1;">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" rows="2"
                            placeholder="Isi tanda - jika tidak ada"><?= html_escape($data->catatan ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'kon_asing/audit' : 'kon_asing') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>