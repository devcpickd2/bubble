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
                <h5 class="app-title"><?= $is_audit ? 'EDIT DATA AUDIT DATA RELEASE PACKING' : 'UPDATE DATA RELEASE PACKING' ?></h5>
                <div class="app-actions">
                    <a href="<?= base_url($is_audit ? 'data_release/audit' : 'data_release') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" action="<?= base_url('data_release/update') ?>" method="post">
                    <input type="hidden" name="uuid" value="<?= html_escape($data->uuid) ?>">

                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control"
                            value="<?= html_escape($data->tanggal ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="nama_produk">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control"
                            value="<?= html_escape($data->nama_produk ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="kode_produksi">Kode Produksi</label>
                            <input type="text" id="kode_produksi" name="kode_produksi" class="form-control"
                            value="<?= html_escape($data->kode_produksi ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="best_before">Best Before</label>
                            <input type="date" id="best_before" name="best_before" class="form-control"
                            value="<?= html_escape($data->best_before ?? '') ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" id="jumlah" name="jumlah" class="form-control" min="0"
                            value="<?= html_escape($data->jumlah ?? '') ?>" required>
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
                        <a href="<?= base_url($is_audit ? 'data_release/audit' : 'data_release') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>