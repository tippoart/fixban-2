<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk</title>

    <link rel="stylesheet" href="<?php echo base_url('css/login.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>


    <div id="form-login" class="container d-flex justify-content-center align-items-center">

        <img id="gambar-admin" src="<?php echo base_url('asset/image/257.jpg') ?>">
        <div class="p-2">
            <h3 class="text-center mb-lg-3">Hai Kembali Lagi!</h3>

            <p class="text-center mt-lg-5 fw-bold">Masuk dengan akun anda</p>
            <form method="post">
                <div class="mb-4">
                    <label class="mb-2">Surel Pengguna</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon1"> <i class='bx bx-envelope'></i></span>
                        <input value="<?php echo set_value('email_pelanggan'); ?>" type="email" name="email_pelanggan" class="form-control" placeholder="contoh: tipo@gmail.com" aria-label="email_pelanggan" aria-describedby="basic-addon1">
                    </div>
                    <small class="text-danger small">
                        <?php echo form_error('email_pelanggan'); ?>
                    </small>
                </div>
                <div class="mb-3">
                    <label class="mb-2">Kata Sandi</label>
                    <div class="input-group mb-3 position-relative">
                        <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                            <img id="hideIcon"
                                src="<?php echo base_url('asset/image/icon/hide.png') ?>"
                                alt="Hide Password"
                                style="display: block; width: 20px;">
                            <img id="viewIcon"
                                src="<?php echo base_url('asset/image/icon/view.png') ?>"
                                alt="Show Password"
                                style="display: none; width: 20px;">
                        </span>
                        <input value="<?php echo set_value('password_pelanggan'); ?>"
                            type="password"
                            id="passwordInput"
                            name="password_pelanggan"
                            class="form-control"
                            aria-label="password"
                            aria-describedby="basic-addon1"
                            placeholder="********">

                    </div>
                    <small class="text-danger small">
                        <?php echo form_error('password_pelanggan'); ?>
                    </small>

                </div>



                <div ontouchstart="">
                    <div class="button">
                        <button>Masuk</button>
                    </div>
                </div>
            </form>

            <p class="text-center mt-4">Belum punya akun? <a href="<?php echo base_url('welcome/daftar') ?>" class="fw-bold text-decoration-none  text-dark">Daftar</a></p>
        </div>

    </div>

    <!-- Footer Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert for Success -->
    <?php if ($this->session->flashdata('success')): ?>
        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Berhasil!',
                    text: '<?php echo $this->session->flashdata('success'); ?>',
                    icon: 'success',
                    confirmButtonText: 'Tutup'
                });
            });
        </script>
    <?php endif; ?>

    <!-- SweetAlert for Error -->
    <?php if ($this->session->flashdata('pesan_gagal')): ?>
        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Gagal!',
                    text: '<?php echo $this->session->flashdata('pesan_gagal'); ?>',
                    icon: 'error',
                    confirmButtonText: 'Coba Lagi'
                });
            });
        </script>
    <?php endif; ?>




    <script>
        const passwordInput = document.querySelector('#passwordInput');
        const togglePassword = document.querySelector('#togglePassword');
        const hideIcon = document.querySelector('#hideIcon');
        const viewIcon = document.querySelector('#viewIcon');

        togglePassword.addEventListener('click', () => {

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                hideIcon.style.display = 'none';
                viewIcon.style.display = 'block';
            } else {
                passwordInput.type = 'password';
                hideIcon.style.display = 'block';
                viewIcon.style.display = 'none';
            }
        });
    </script>



</body>

</html>