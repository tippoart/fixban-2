<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin</title>

    <link rel="stylesheet" href="<?php echo base_url('css/login.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>


    <div id="form-login" class="container d-flex justify-content-center align-items-center">

        <img id="gambar-admin" src="<?php echo base_url('assets/img/Group 14.svg') ?>" alt="">
        <div class="p-2">
            <h3 class="text-center mb-lg-3">Hai Admin!</h3>
            <!-- <p class="fw-bolder">Masuk dengan</p>

            <a id="login-google" href="" class="btn btn-light w-100">
                <img class="google-icon" src="<?php echo base_url('assets/img/icon/google.png') ?>" alt="">
                Google</a> -->


            <p class="text-center mt-lg-5 fw-bold">Masuk dengan akun anda</p>

            <form method="post">
                <div class="mb-4">
                    <label class="mb-2">Surel Pengguna</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon1"> <i class='bx bx-envelope'></i></span>
                        <input value="<?php echo set_value('surel'); ?>" type="email" name="surel" class="form-control" placeholder="contoh: tipo@gmail.com" aria-label="Surel" aria-describedby="basic-addon1">
                    </div>
                    <div class="text-danger small">
                        <?php echo form_error('surel'); ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="mb-2">Kata Sandi</label>
                    <div class="input-group mb-3 position-relative">
                        <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                            <img id="hideIcon"
                                src="<?php echo base_url('assets/img/icon/hide.png') ?>"
                                alt="Hide Password"
                                style="display: block; width: 20px;">
                            <img id="viewIcon"
                                src="<?php echo base_url('assets/img/icon/view.png') ?>"
                                alt="Show Password"
                                style="display: none; width: 20px;">
                        </span>
                        <input value="<?php echo set_value('password'); ?>"
                            type="password"
                            id="passwordInput"
                            name="password"
                            class="form-control"
                            aria-label="password"
                            aria-describedby="basic-addon1"
                            placeholder="********">

                    </div>
                    <div class="text-danger small">
                        <?php echo form_error('password'); ?>
                    </div>
                </div>

    

                <div ontouchstart="">
                    <div class="button">
                        <button >Masuk</button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
        <script>
            swal("Sukses!", "<?php echo $this->session->flashdata('pesan_sukses'); ?>", "success");
        </script>
    <?php endif; ?>

    <?php if ($this->session->flashdata('pesan_gagal')): ?>
        <script>
            swal("Gagal!", "<?php echo $this->session->flashdata('pesan_gagal'); ?>", "error");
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