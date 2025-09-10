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
        right: 44%;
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
            <a id="back" href="<?php echo base_url("Ulasan") ?>"><i class='bx bx-chevron-left'></i></a>
            <h5>Balas Ulasan</h5>
        </div>
        <form method="post" enctype="multipart/form-data" action="<?= base_url('Ulasan/balas/' . $ulasan['id_ulasan']) ?>">

            <!-- Menampilkan Ulasan Pelanggan -->
            <div class="mb-3">
                <label for="ulasan_pelanggan" class="mb-2">Ulasan Pelanggan</label><br>
                <textarea disabled name="ulasan_pelanggan" class="form-control"><?= $ulasan['ulasan_pelanggan'] ?></textarea>
            </div>

            <!-- ID Ulasan -->
            <input type="hidden" name="id_ulasan" value="<?= $ulasan['id_ulasan'] ?>">

            <div class="mb-3">
                <label for="balasan_ulasan" class="mb-2">Balas Ulasan</label><br>
                <textarea name="balasan_ulasan" class="form-control"><?= set_value('balasan_ulasan') ?></textarea>
                <small class="text-danger"><?= form_error('balasan_ulasan') ?></small>
            </div>

            <button class="btn btn-primary" type="submit">Simpan</button>
        </form>
    </div>
</div>