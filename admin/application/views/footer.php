<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url('js/scripts.js') ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url('assets/demo/chart-area-demo.js') ?>"></script>
<script src="<?= base_url('assets/demo/chart-bar-demo.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url('js/datatables-simple-demo.js') ?>"></script>

<!-- Footer Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('success')): ?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'Berhasil!',
                text: '<?= $this->session->flashdata('success') ?>',
                icon: 'success',
                confirmButtonText: 'Tutup'
            });
        });
    </script>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'Gagal!',
                text: '<?= $this->session->flashdata('error') ?>',
                icon: 'error',
                confirmButtonText: 'Tutup'
            });
        });
    </script>
<?php endif; ?>

<script>
    function hapusMontir(id_montir) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data montir ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("Montir/hapus/") ?>' + id_montir;
            }
        });
    }
</script>

<script>
    function hapusLayanan(id) {
        // SweetAlert konfirmasi
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data layanan ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("Layanan/hapus/") ?>' + id;
            }
        });
    }
</script>
<script>
    function hapusUlasan(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data ulasan ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("Ulasan/hapus/") ?>' + id;
            }
        });
    }
</script>

<script>
    function hapusPelanggan(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pelanggan ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("Admin/hapus_pelanggan/") ?>' + id;
            }
        });
    }
</script>

<script>
    function hapusTransaksi(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data transaksi ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("Transaksi/hapus_transaksi/") ?>' + id;
            }
        });
    }
</script>


<script>
    $(document).ready(function() {
        $('.nav-icon1').click(function() {
            $(this).toggleClass('open');
        });
    });
</script>


</body>

</html>