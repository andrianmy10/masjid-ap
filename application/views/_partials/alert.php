<!-- Load SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
<?php if ($this->session->flashdata('success')): ?>
Swal.fire({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 2500,
    icon: 'success',
    title: '<?= $this->session->flashdata('success'); ?>'
});
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
Swal.fire({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 3000,
    icon: 'error',
    title: '<?= $this->session->flashdata('error'); ?>'
});
<?php endif; ?>

<?php if ($this->session->flashdata('warning')): ?>
Swal.fire({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 3000,
    icon: 'warning',
    title: '<?= $this->session->flashdata('warning'); ?>'
});
<?php endif; ?>

<?php if ($this->session->flashdata('info')): ?>
Swal.fire({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 3000,
    icon: 'info',
    title: '<?= $this->session->flashdata('info'); ?>'
});
<?php endif; ?>
</script>
