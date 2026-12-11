<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">EDIT TONASE PRODUKSI</h5>

                <div class="app-actions">
                    <a href="<?= base_url('tonase') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form class="app-form" method="post" action="<?= base_url('tonase/edit/' . $tonase->uuid); ?>">

                    <!-- ================= DATA TONASE ================= -->
                    <div class="form-section">
                        <div class="form-section__title">
                            <i class="bx bx-line-chart"></i> Data Tonase
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="app-form-group">
                                    <label for="bulan">Bulan</label>
                                    <input type="month" id="bulan" name="bulan" class="form-control <?= form_error('bulan') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('bulan', substr($tonase->bulan, 0, 7))); ?>">
                                    <div class="invalid-feedback <?= form_error('bulan') ? 'd-block' : '' ?>">
                                        <?= form_error('bulan') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="app-form-group">
                                    <label for="hk">Hari Kerja (HK)</label>
                                    <input type="number" id="hk" name="hk" class="form-control <?= form_error('hk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('hk', $tonase->hk)); ?>">
                                    <div class="invalid-feedback <?= form_error('hk') ? 'd-block' : '' ?>">
                                        <?= form_error('hk') ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="app-form-group">
                                    <label for="jumlah_tonase">Jumlah Tonase (Ton)</label>
                                    <input type="number" id="jumlah_tonase" name="jumlah_tonase" step="0.01" class="form-control <?= form_error('jumlah_tonase') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('jumlah_tonase', $tonase->jumlah_tonase)); ?>">
                                    <div class="invalid-feedback <?= form_error('jumlah_tonase') ? 'd-block' : '' ?>">
                                        <?= form_error('jumlah_tonase') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= KETERANGAN ================= -->
                    <div class="form-section">
                        <div class="app-form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea id="keterangan" class="form-control" name="keterangan" rows="4" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $tonase->keterangan)); ?></textarea>
                            <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>">
                                <?= form_error('keterangan') ?>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TOMBOL ================= -->
                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update
                        </button>

                        <a href="<?= base_url('tonase') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>