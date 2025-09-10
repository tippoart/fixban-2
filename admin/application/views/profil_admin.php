<style>
    #layoutSidenav_content {
        background-color: #F4F4F4;
        padding-top: 2rem;
        padding-bottom: 2rem;

    }

    #back {
        background-color: #F4F4F4;
        border-radius: 150%;
        width: 2.5rem;
        padding: 0.4rem;
        color: black;
        position: relative;
        right: 48%;
        bottom: 0.3rem;
        text-align: center;
    }

    #back i {
        font-size: 1.5rem;
        line-height: -1rem;
    }

    img {
        object-fit: cover;
    }

    #content {
        width: 90%;
        padding: 1rem;

    }

    #profil-admin {
        width: 40rem;

        background-color: rgba(157, 204, 179, 0.773);
        backdrop-filter: blur(10px);
        border-radius: 15px;

        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1;
    }


    .profil-img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;

    }

    .info-item {
        margin-bottom: 10px;
    }

    .info-label {
        font-weight: 600;
        min-width: 100px;

    }

    .info-value {
        margin: 0;
        font-weight: 400;
        color: #333;
        position: relative;
        bottom: 6px;
    }

    #title-profil {
        position: relative;
        bottom: 2rem;
    }
</style>


<div id="layoutSidenav_content" class="d-flex justify-content-center align-items-center  ">
    <div id="content" class="container  bg-white  rounded-5 ">
        <div class="d-flex justify-content-center align-items-center w-100 flex-column ">
            <a id="back" href="<?php echo base_url("Home") ?>"><i class='bx bx-chevron-left'></i></a>
            <h4 id="title-profil">Profil Anda</h4>

            <div id="profil-admin" class="profil-container  p-4">
                <img src="<?= base_url('assets/img/icon/man 1.png') ?>" alt="Profil Admin" class="profil-img mb-3">
                <form action="<?= base_url('Akun/profil_admin') ?>" method="POST">
                    <div class="info-item mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="<?= $this->session->userdata('nama'); ?>">
                        <small class="text-danger"><?= form_error('nama'); ?></small>
                    </div>

                    <div class="info-item mb-3">
                        <label for="email" class="form-label">Surel</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= $this->session->userdata('email'); ?>">
                        <small class="text-danger"><?= form_error('email'); ?></small>
                    </div>

                    <div class="info-item mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="********">
                        <small class="text-danger"><?= form_error('password'); ?></small>
                        <small class="text-muted">Isi hanya jika ingin mengubah kata sandi</small>
                    </div>

                    <div class="">
                        <button type="submit" class="btn btn-dark"><i class='bx bx-message-square-edit'></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>