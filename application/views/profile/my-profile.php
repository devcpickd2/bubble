<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card app-card profile-card">
            <div class="app-card-header">
                <h3 class="app-title">PROFIL SAYA</h3>
            </div>

            <div class="app-card-body">
                <?php if (isset($pegawai)): ?>
                    <?php
                    $tipe_user_mapping   = [
                      0 => 'Admin', 
                      1 => 'Manager', 
                      2 => 'Supervisor QC', 
                      3 => 'Foreman/Forelady QC',
                      4 => 'Enginer', 
                      5 => 'QC Inspector', 
                      6 => 'Auditor', 
                      7 => 'Foreman/Forelady Produksi', 
                      9 => 'Superadmin',
                  ];

                  $role = $tipe_user_mapping[$pegawai->tipe_user] ?? '-';
                  $email = !empty($pegawai->email) ? $pegawai->email : '-';
                  ?>

                  <div class="profile-head">
                    <img src="<?= base_url('assets/img/avatars/user.png') ?>" alt="Avatar" class="profile-avatar">
                    <div class="profile-name">
                        <?= html_escape($pegawai->nama) ?>
                    </div>
                </div>

                <table class="detail-table">
                    <tbody>
                        <tr>
                            <th>Username</th>
                            <td><?= html_escape($pegawai->username) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= html_escape($email) ?></td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td><?= html_escape($role) ?></td>
                        </tr>
                    </tbody>
                </table>

            <?php else: ?>
                <div class="alert alert-danger mb-0" role="alert">
                    Data tidak ditemukan.
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
</div>