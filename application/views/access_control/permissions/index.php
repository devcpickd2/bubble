<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <?php $this->load->view('access_control/_flash'); ?>

    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title">ACCESS CONTROL - PERMISSION</h5>

        <div class="app-actions">
          <a href="<?= base_url('access_roles') ?>" class="btn btn-secondary btn-sm">
            <i class="bx bx-user-check"></i> Role
          </a>
          <a href="<?= base_url('access_permissions/create') ?>" class="btn btn-primary btn-sm">
            <i class="bx bx-plus-circle"></i> Tambah
          </a>
        </div>
      </div>

      <div class="app-card-body">

        <div class="app-toolbar">
          <div class="app-toolbar-left">
            <span class="text-muted">
              <i class="bx bx-key"></i> Hak akses yang dipakai pada view dan controller
            </span>
          </div>

          <div class="app-toolbar-right">
            <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari modul, nama, atau key...">
          </div>
        </div>

        <div class="app-table-area">
          <table class="table" id="dataTable">
            <thead>
              <tr>
                <th>No</th>
                <th>Modul</th>
                <th>Nama Permission</th>
                <th>Permission Key</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($permissions as $p): ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= html_escape($p->modul) ?></td>
                <td><?= html_escape($p->nama_permission) ?></td>
                <td><code><?= html_escape($p->permission_key) ?></code></td>
                <td><?= html_escape($p->deskripsi ?: '-') ?></td>
                <td class="text-center">
                  <a href="<?= base_url('access_permissions/edit/' . (int) $p->id) ?>" class="btn btn-warning btn-sm">
                    <i class="bx bx-edit"></i> Edit
                  </a>
                  <?= form_open('access_permissions/delete/' . (int) $p->id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Hapus permission ini? Assignment pada semua role juga akan dihapus.');")) ?>
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bx bx-trash"></i> Hapus
                  </button>
                  <?= form_close() ?>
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

<script>
  $(document).ready(function () {
    var table = $('#dataTable').DataTable({
      dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
      pageLength: 25,
      lengthMenu: [10, 25, 50, 100],
      ordering: true,
      searching: true,
      language: {
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Tidak ada data",
        emptyTable: "Belum ada permission",
        zeroRecords: "Data tidak ditemukan",
        paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
      },
      columnDefs: [
        { orderable: false, targets: [0, 5] },
        { className: 'text-center', targets: [0, 1, 5] }
      ]
    });

    $('#searchBox').on('input', function () {
      table.search(this.value).draw();
    });
  });
</script>