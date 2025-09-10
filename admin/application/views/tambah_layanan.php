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
        right: 38%;
        bottom: 2rem;
        text-align: center;
    }

    #back i {
        font-size: 1.5rem;
        line-height: -1rem;
    }
</style>


<div id="layoutSidenav_content" class="d-flex justify-content-center align-items-center">
    <div class="container w-75 bg-white p-5 rounded-5 ">
        <div class="d-flex justify-content-center align-items-center w-100 ">
            <a id="back" href="<?php echo base_url("Layanan") ?>"><i class='bx bx-chevron-left'></i></a>
            <h5>Tambah Data Layanan</h5>
        </div>
        <form method="post" enctype="multipart/form-data" action="<?= base_url('layanan/tambah') ?>">

            <div class="mb-3">
                <label for="layanan" class="mb-2">Layanan</label>
              
                <input type="text" name="layanan" placeholder="Masukkan layanan" class="form-control" value="<?= set_value('layanan') ?>">
                <small class="text-danger"><?= form_error('layanan') ?></small>
            </div>
            <div class="mb-3">
                <label for="harga" class="mb-2">Harga</label><br>
                <input placeholder="Masukkan harga layanan" type="text" name="harga" class="form-control" value="<?= set_value('harga') ?>">
                <small class="text-danger"><?= form_error('harga') ?></small>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="mb-2">Deskripsi</label><br>
                <textarea name="deskripsi" class="form-control"><?= set_value('deskripsi') ?></textarea>
                <small class="text-danger"><?= form_error('deskripsi') ?></small>
            </div>
            <button class="btn btn-primary" type="submit">Simpan</button>
        </form>
    </div>
</div>