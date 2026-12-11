<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <!--<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Peneraan Termo /</span> Edit</h4>-->
        <div class="card">
            <h5 class="card-header">Approval Peneraan Thermometer</h5>
            <div class="card-body">
                <form method="POST" action="<?= site_url('peneraan_termo_spv/update'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="uuid" value="<?= $data->uuid ?>">

                  <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-12">

                            <div class="mb-3">
                                <label for="diketahui_spv" class="form-label">Supervisor</label>
                                <select class="form-select" id="diketahui_spv" name="diketahui_spv">
                                    <option value="Yonada Khairunnisa" <?= isset($data->diketahui_spv) && $data->diketahui_spv == 'Yonada Khairunnisa' ? 'selected' : ''; ?>>Yonada Khairunnisa
                                    </option>
                                    <!--<option value="Bagus Suyono" <?= isset($data->diketahui_spv) && $data->diketahui_spv == 'Bagus Suyono' ? 'selected' : ''; ?>>Bagus Suyono</option>-->
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="paraf_supervisor" class="form-label">Paraf Supervisor</label>
                                <select class="form-select" id="paraf_supervisor" name="paraf_supervisor">
                                    <option value="✔" <?= isset($data->paraf_supervisor) && $data->paraf_supervisor == '✔' ? 'selected' : ''; ?>>✔ (Sudah Paraf)</option>
                                    <option value="✘" <?= isset($data->paraf_supervisor) && $data->paraf_supervisor == '✘' ? 'selected' : ''; ?>>✘ (Belum Paraf)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Update</button>
                        <a href="<?= base_url('peneraan_termo_spv') ?>" class="btn btn-danger"><i class="bx bx-x"></i>
                            Cancel</a>
                    </di>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let inputs = document.querySelectorAll("input");
        let selects = document.querySelectorAll("select");

        // Update preview when input values change
        inputs.forEach(input => {
            input.addEventListener("input", function () {
                let targetId = "preview_" + input.name;
                let targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.innerText = input.value;
                }
            });
        });

        // Update preview when select options change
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