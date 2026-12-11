
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card app-card">
            <div class="app-card-header">
                <h5 class="app-title">PEMUSNAHAN BARANG/PRODUK</h5>
                <div class="app-actions">
                    <a href="<?= base_url('pem_barang') ?>" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="app-card-body">
                <form action="<?= base_url('pem_barang/tambah') ?>" method="post" enctype="multipart/form-data" class="app-form">
                    <div class="app-form-grid">
                        <div class="app-form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>

                        <div class="app-form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label>Kode Expired</label>
                            <input type="date" name="kode_exp" class="form-control" value="<?= date('Y-m-d'); ?>">
                        </div>

                        <div class="app-form-group">
                            <label>Analisa Masalah</label>
                            <input type="text" name="analisa_masalah" class="form-control">
                        </div>

                        <div class="app-form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control">
                        </div>
                    </div>

                    <div class="app-form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('pem_barang') ?>" class="btn btn-secondary">
                            <i class="bx bx-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let inputs = document.querySelectorAll("input");
        let selects = document.querySelectorAll("select");

        inputs.forEach(input => {
            input.addEventListener("input", function () {
                let targetId = "preview_" + input.name;
                let targetElement = document.getElementById(targetId);

                if (targetElement) {
                    targetElement.innerText = input.value;
                }
            });
        });

        selects.forEach(select => {
            select.addEventListener("change", function () {
                let targetId = "preview_" + select.name;
                let targetElement = document.getElementById(targetId);

                if (targetElement) {
                    targetElement.innerText = select.options[select.selectedIndex].text;
                }
            });
        });
    });
</script>
