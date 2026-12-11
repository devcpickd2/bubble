<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <?php $this->load->view('access_control/_flash'); ?>

    <div class="card app-card">
      <div class="app-card-header">
        <h5 class="app-title">ACCESS CONTROL - ROLE</h5>

        <div class="app-actions">
          <a href="<?= base_url('access_permissions') ?>" class="btn btn-secondary btn-sm">
            <i class="bx bx-key"></i> Permission
          </a>
          <a href="<?= base_url('access_roles/create') ?>" class="btn btn-primary btn-sm">
            <i class="bx bx-plus-circle"></i> Tambah
          </a>
        </div>
      </div>

      <div class="app-card-body">
        <div class="app-toolbar">
          <div class="app-toolbar-left">
            <span class="text-muted">
              <i class="bx bx-shield-quarter"></i> Kelola role dan permission untuk setiap role
            </span>
          </div>

          <div class="app-toolbar-right">
            <input type="search" id="searchBox" class="app-input app-search" placeholder="Cari nama role...">
          </div>
        </div>

        <div class="app-table-area">
          <table class="table" id="dataTable">
            <thead>
              <tr>
                <th>No</th>
                <th>Tipe User</th>
                <th>Nama Role</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($roles as $role): ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= (int) $role->tipe_user ?></td>
                <td><strong><?= html_escape($role->nama_role) ?></strong></td>
                <td><?= html_escape($role->deskripsi) ?></td>
                <td class="text-center">
                  <a href="<?= base_url('access_roles/permissions/' . (int) $role->id) ?>" class="btn btn-info btn-sm">
                    <i class="bx bx-key"></i> Permission
                  </a>
                  <a href="<?= base_url('access_roles/edit/' . (int) $role->id) ?>" class="btn btn-warning btn-sm">
                    <i class="bx bx-edit"></i> Edit
                  </a>
                  <?php if (!in_array((int) $role->tipe_user, array(0, 9), true)): ?>
                  <?= form_open('access_roles/delete/' . (int) $role->id, array('class' => 'd-inline', 'onsubmit' => "return confirm('Yakin ingin menghapus role ini?');")) ?>
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bx bx-trash"></i> Hapus
                  </button>
                  <?= form_close() ?>
                <?php else: ?>
                  <span class="badge bg-secondary">Role sistem</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="alert alert-warning small py-2 mt-3 mb-0">
      Sebelum menghapus role, pastikan tidak ada akun yang masih memakai <code>tipe_user</code> tersebut.
      Role Admin (0) dan Superadmin (9) dilindungi.
    </div>
  </div>
</div>
</div>
</div>

<script>
  $(document).ready(function () {
    var table = $('#dataTable').DataTable({
      dom: 'r<"table-box"t><"dt-footer"<"dt-footer-left"li><"dt-footer-right"p>>',
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50, 100],
      ordering: true,
      searching: true,
      language: {
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        infoEmpty: "Tidak ada data",
        emptyTable: "Belum ada role",
        zeroRecords: "Data tidak ditemukan",
        paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
      },
      columnDefs: [
        { orderable: false, targets: [0, 4] },
        { className: 'text-center', targets: [0, 1, 4] }
      ]
    });

    $('#searchBox').on('input', function () {
      table.search(this.value).draw();
    });
  });
</script>