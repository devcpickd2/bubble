<?php
$total = count($produk);
$aktif = 0;
foreach ($produk as $p) { if ($p->is_active) $aktif++; }
?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">MASTER PRODUK CRISPY BUBBLE</h5>
                <div class="app-actions">
                    <!-- <a href="<?= base_url('ver_crispy_bubble') ?>" class="btn btn-secondary btn-sm">Kembali</a> -->
                    <a href="<?= base_url('master_produk_cb/form') ?>" class="btn btn-primary btn-sm">+ Tambah Produk</a>
                </div>
            </div>
            <div class="app-card-body">
                <?php foreach (array('success_msg' => array('success', 'bx-check-circle'), 'error_msg' => array('danger', 'bx-error-circle')) as $key => $cfg): ?>
                <?php if ($this->session->flashdata($key)): ?>
                    <div class="alert alert-<?= $cfg[0] ?> flash-alert">
                        <i class="bx <?= $cfg[1] ?>"></i><?= html_escape($this->session->flashdata($key)) ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="app-summary">
                <span class="summary-item">Total produk <b><?= $total ?></b></span>
                <span class="summary-item">Aktif <b><?= $aktif ?></b></span>
                <span class="summary-item">Nonaktif <b><?= $total - $aktif ?></b></span>
            </div>

            <div class="table-responsive">
                <table class="app-table">
                    <thead>
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nama Produk</th>
                            <th style="width:120px">Status</th>
                            <th>Diubah oleh</th>
                            <th style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$produk): ?>
                            <tr><td colspan="5" class="app-table-empty">Belum ada produk</td></tr>
                        <?php endif; ?>
                        <?php $no = 1; foreach ($produk as $p): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="fw-bold"><?= html_escape($p->nama_produk) ?></td>
                            <td class="text-center">
                                <span class="status-badge static <?= $p->is_active ? 'status-1' : 'status-0' ?>">
                                    <?= $p->is_active ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="text-center"><?= html_escape((string) $p->modified_by) ?: '-' ?></td>
                            <td class="text-center">
                                <div class="action-group">
                                    <a class="btn btn-warning btn-icon" title="Edit" href="<?= base_url('master_produk_cb/form/' . $p->id) ?>"><i class="bx bx-edit"></i></a>
                                    <form method="post" action="<?= base_url('master_produk_cb/status/' . $p->id) ?>" class="ma-inline">
                                        <button class="btn btn-icon <?= $p->is_active ? 'btn-secondary' : 'btn-success' ?>"
                                            title="<?= $p->is_active ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                            <i class="bx <?= $p->is_active ? 'bx-power-off' : 'bx-check' ?>"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>