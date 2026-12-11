<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success flash-alert">
    <i class="bx bx-check-circle"></i>
    <?= html_escape($this->session->flashdata('success')) ?>
  </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger flash-alert">
    <i class="bx bx-error-circle"></i>
    <?= html_escape($this->session->flashdata('error')) ?>
  </div>
<?php endif; ?>

<?php if ($this->session->flashdata('success') || $this->session->flashdata('error')): ?>
<script>
  setTimeout(function () { $('.flash-alert').fadeOut(); }, 3000);
</script>
<?php endif; ?>