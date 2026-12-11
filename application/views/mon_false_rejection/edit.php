<?php $shift_now = (string) ($data->shift ?? ''); ?>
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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT MONITORING FALSE REJECTION' : 'UPDATE MONITORING FALSE REJECTION' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'mon_false_rejection/audit' : 'mon_false_rejection') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('mon_false_rejection/update') ?>" method="post">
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
                            <label for="mesin">Mesin</label>
                            <input type="text" id="mesin" name="mesin" class="form-control"
                            value="<?= html_escape($data->mesin ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="nama_produk">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control"
                            value="<?= html_escape($data->nama_produk ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
                            value="<?= html_escape($data->kode_produksi ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah_pack_bag_tidak_lolos">Jumlah Pack/Bag Tidak Lolos</label>
                            <input type="number" id="jumlah_pack_bag_tidak_lolos" name="jumlah_pack_bag_tidak_lolos" class="form-control" min="0"
                            value="<?= html_escape($data->jumlah_pack_bag_tidak_lolos ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah_pack_bag_terdapat_kontaminan">Jumlah Pack/Bag Terdapat Kontaminan</label>
                            <input type="number" id="jumlah_pack_bag_terdapat_kontaminan" name="jumlah_pack_bag_terdapat_kontaminan" class="form-control" min="0"
                            value="<?= html_escape($data->jumlah_pack_bag_terdapat_kontaminan ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="jenis_kontaminan">Jenis Kontaminan</label>
                            <input type="text" id="jenis_kontaminan" name="jenis_kontaminan" class="form-control"
                            value="<?= html_escape($data->jenis_kontaminan ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="posisi_kontaminan">Posisi Kontaminan</label>
                            <input type="text" id="posisi_kontaminan" name="posisi_kontaminan" class="form-control"
                            value="<?= html_escape($data->posisi_kontaminan ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="false_rejections">False Rejections</label>
                            <input type="text" id="false_rejections" name="false_rejections" class="form-control"
                            value="<?= html_escape($data->false_rejections ?? '') ?>">
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <textarea id="catatan" name="catatan" class="form-control" rows="2"><?= html_escape($data->catatan ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'mon_false_rejection/audit' : 'mon_false_rejection') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>