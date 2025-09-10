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
        right: 42%;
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
        <div class="container">
            <div class="d-flex justify-content-center align-items-center w-100 ">
                <a id="back" href="<?php echo base_url("Layanan") ?>"><i class='bx bx-chevron-left'></i></a>
                <h5>Ubah Data Layanan</h5>
            </div>
            <form method="post" enctype="multipart/form-data" action="<?= base_url('layanan/ubah/' . $layanan['id_layanan']) ?>">
                <div class="mb-3">
                    <label for=""> Layanan</label>
                    <input type="text" name="judul_layanan" value="<?= $layanan['judul_layanan'] ?? '' ?>" class="form-control">
                    <small class="text-danger"><?= form_error('judul_layanan') ?></small>
                </div>
                <div class="mb-3">
                    <label for="">Deskripsi</label><br>
                    <textarea name="deskripsi" class="form-control"><?= $layanan['deskripsi'] ?? '' ?></textarea>
                    <small class="text-danger"><?= form_error('deskripsi') ?></small>
                </div>
                <div class="mb-3">
                    <label for="">Harga</label><br>
                    <input type="text" name="harga" value="<?= $layanan['harga'] ?? '' ?>" class="form-control">
                    <small class="text-danger"><?= form_error('harga') ?></small>
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </form>
        </div>
    </div>
</div>