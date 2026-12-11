<?php
$shift_now = (string) ($data->shift ?? '');
$kondisi   = (string) ($data->kondisi_screen_ayakan ?? '');
$audit_diubah = $audit_diubah ?? [];
$hint = function ($f) use ($audit_diubah) {
    if (empty($audit_diubah[$f])) {
        return '';
    }
    return '<div class="app-hint text-warning"><i class="bx bx-info-circle"></i> Diubah dari <b>'
    . html_escape($audit_diubah[$f]['dari']) . '</b> menjadi <b>'
    . html_escape($audit_diubah[$f]['ke']) . '</b> sesuai standar Master Audit.</div>';
};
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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT PEMERIKSAAN PENGAYAKAN' : 'UPDATE PEMERIKSAAN PENGAYAKAN' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'pem_pengayakan/audit' : 'pem_pengayakan') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('pem_pengayakan/update') ?>" method="post">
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
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="form-control"
                            value="<?= html_escape($data->nama_barang ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
                            value="<?= html_escape($data->kode_produksi ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="exp_date">Exp. Date</label>
                            <input type="date" id="exp_date" name="exp_date" class="form-control"
                            value="<?= html_escape($data->exp_date ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah_barang">Jumlah Barang</label>
                            <input type="number" id="jumlah_barang" name="jumlah_barang" class="form-control" min="0"
                            value="<?= html_escape($data->jumlah_barang ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="screen_mess">Screen Mess</label>
                            <input type="number" id="screen_mess" name="screen_mess" class="form-control"
                            value="<?= html_escape($data->screen_mess ?? '') ?>" required>
                            <?= $hint('screen_mess') ?>
                        </div>

                        <div class="app-form-group">
                            <label for="kerikil">Kerikil</label>
                            <input type="number" id="kerikil" name="kerikil" class="form-control"
                            value="<?= html_escape($data->kerikil ?? '') ?>">
                            <?= $hint('kerikil') ?>
                        </div>

                        <div class="app-form-group">
                            <label for="benang">Benang</label>
                            <input type="number" id="benang" name="benang" class="form-control"
                            value="<?= html_escape($data->benang ?? '') ?>">
                            <?= $hint('benang') ?>
                        </div>

                        <div class="app-form-group">
                            <label for="kondisi_screen_ayakan">Kondisi Screen Ayakan</label>
                            <select id="kondisi_screen_ayakan" name="kondisi_screen_ayakan" class="form-select" required>
                                <option value="">Pilih Kondisi</option>
                                <option value="Oke"
                                <?= in_array($data->kondisi_screen_ayakan, ['Oke', '✔'], true) ? 'selected' : '' ?>>Oke</option>
                                <option value="Tidak Oke"
                                <?= in_array($data->kondisi_screen_ayakan, ['Tidak Oke', '✘'], true) ? 'selected' : '' ?>>Tidak Oke</option>
                            </select>
                            <?= $hint('kondisi_screen_ayakan') ?>
                        </div>

                        <div class="app-form-group">
                            <label for="catatan">Catatan</label>
                            <input type="text" id="catatan" name="catatan" class="form-control"
                            value="<?= html_escape($data->catatan ?? '') ?>" placeholder="Isi tanda - jika tidak ada">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>
                        <a href="<?= base_url($is_audit ? 'pem_pengayakan/audit' : 'pem_pengayakan') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>