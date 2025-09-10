<style>
    #layoutSidenav_content {
        background-color: #F4F4F4;

    }

    #back {
        background-color: #F4F4F4;
        border-radius: 150%;
        width: 2.5rem;
        padding: 0.4rem;
        color: black;
        position: relative;
        right: 77%;
        bottom: 2rem;
        text-align: center;
    }

    #back i {
        font-size: 1.5rem;
        line-height: -1rem;
    }
</style>


<div id="layoutSidenav_content" class="body-all d-flex justify-content-center ">
    <div class="kelola-layanan container-fluid rounded-5 p-5 w-75  bg-white d-flex justify-content-center align-items-center flex-column">

        <div class="d-flex justify-content-center align-items-center w-50">
            <a id="back" href="<?php echo base_url("Montir/kelola_montir") ?>"><i class='bx bx-chevron-left'></i></a>
            <h5>Tambah Data Montir</h5>

        </div>



        <form method="post" enctype="multipart/form-data" class="w-100">
            <div class="mb-3">
                <label for="email" class="form-label">Surel Montir</label>
                <input
                    type="email"
                    id="email"
                    name="email_montir"
                    value="<?= set_value('email_montir') ?>"
                    placeholder="contoh: yanto@gmail.com"
                    class="form-control">
                <small class="text-danger"><?= form_error('email_montir') ?></small>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Montir</label>
                <input
                    type="text"
                    id="nama"
                    name="nama_montir"
                    value="<?= set_value('nama_montir') ?>"
                    placeholder="Masukkan nama montir"
                    class="form-control">
                <small class="text-danger"><?= form_error('nama_montir') ?></small>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi Montir</label>
                <input
                    type="password"
                    id="password"
                    name="password_montir"
                    placeholder="******"
                    class="form-control">
                <small class="text-danger"><?= form_error('password_montir') ?></small>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
        </form>

    </div>
</div>