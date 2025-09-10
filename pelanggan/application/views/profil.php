<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Fixban</title>

    <link rel="stylesheet" href="<?php echo base_url('css/pelanggan.css') ?>">
    <link rel="stylesheet" href="<?php echo base_url('css/profil.css') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>


    <header>
        <nav class=" navbar navbar-light ">
            <div class=" container-fluid d-flex justify-content-between align-items-center">
                <!-- Logo Brand -->
                <a class="navbar-brand" href="#">
                    <img id="logo-brand" src="<?= base_url('asset/image/fixban-logo-putih.png') ?>" alt="Logo">
                </a>

                <a id="back2" class="text-decoration-none text-white " href="<?php echo base_url('Welcome') ?>"><i class='bx bx-chevron-left'></i></a>


                <?php if (!$this->session->userdata("id_pelanggan")): ?>
                    <a href="<?php echo base_url('Welcome/login') ?>" id="login" class=" text-white d-flex align-items-center flex-column text-decoration-none"><img id="logoMasuk" src="<?= base_url('asset/image/icon/login.png') ?>" alt="Logo"><span class="fw-bold" style="font-size: 10px;">Masuk</span></a>
                <?php else: ?>
                    <!-- Profil User -->
                    <div class="dropdown">

                        <a class="nav-link dropdown-toggle text-decoration-none" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-user text-white fs-4"></i>
                        </a>
                        <ul id="dropdown-user" class="dropdown-menu  dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item text-dark" href="<?php echo base_url('Akun/profil') ?>">Profil</a></li>
                            <li><a class="dropdown-item text-dark d-flex align-items-center gap-1" href="<?php echo base_url('Transaksi/lihat_transaksi') ?>"><i class='bx bx-shopping-bag'></i> Transaksi</a></li>
                            <li><a class="dropdown-item text-dark" href="<?php echo base_url('Logout') ?>">Keluar</a></li>
                        </ul>
                    </div>
                <?php endif ?>

            </div>

    
           
        </nav>
    </header>



    <div class="section-1 d-flex  align-items-center  flex-column">

        <div class="profile-card">
            <h2><i class='bx bxs-user-account'></i></h2>
            <h4><?php echo $this->session->userdata('nama_pelanggan'); ?></h4>
            <p><?php echo $this->session->userdata('email_pelanggan'); ?></p>

            <hr>
            <p>Transaksi yang telah lunas sebanyak <span id="jumlahTransaksi"><?= count($transaksi); ?></span> transaksi</p>
            <p>Total : <span class="fw-bold" id="totalLunas">Rp <?= number_format($totalLunas, 0, ',', '.'); ?></span></p>
            <button class=" edit-profil" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit Profil</button>
        </div>

    </div>



    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editProfileForm" method="post" action="<?php echo base_url('Akun/ubah_profil'); ?>">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProfileModalLabel">Edit Profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name" name="nama_pelanggan" value="<?php echo $this->session->userdata('nama_pelanggan'); ?>" required>
                            <small><?php echo form_error('nama_pelanggan'); ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email_pelanggan" value="<?php echo $this->session->userdata('email_pelanggan'); ?>" required>
                            <small><?php echo form_error('email_pelanggan'); ?></small>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">password</label>
                     
                            <input type="password" class="form-control" id="password" name="password_pelanggan" placeholder="Kosongkann jika tidak diubah">
                           
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>









    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- fitur chatting -->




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
</body>

</html>