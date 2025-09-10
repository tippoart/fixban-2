<style>
    #layoutSidenav_content {
        background-color: #F4F4F4;
    }

    .kelola-layanan {
        width: 60rem;
    }


    .table thead {
        background-color: #6A9C89;
        color: white;

    }

    .table tbody tr:nth-child(odd) {
        background-color: #f8f9fa;

    }

    .table tbody tr:nth-child(even) {
        background-color: white;

    }


    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;



    }

    .tambah-layanan {
        position: relative;
        left: 45%;
        width: 5rem;
    }
</style>


<div id="layoutSidenav_content" class="body-all d-flex justify-content-center ">
    <div class="kelola-layanan container-fluid rounded-5 p-5  bg-white d-flex justify-content-center align-items-center flex-column">
        <h5 class="text-center mb-5">Kelola Ulasan</h5>


        <table class="table table-bordered ">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Ulasan Pelanggan</th>
                    <th>Balasan</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ulasan as $k => $v): ?>
                    <tr>
                        <td><?php echo $k + 1 ?></td>
                        <td>
                            <?php if (!empty($v['nama_pelanggan'])): ?>
                                <?php echo $v['nama_pelanggan']; ?>
                            <?php else: ?>
                                <span style="color: #FCAEAE;">! Data pelanggan telah dihapus</span>
                            <?php endif; ?>
                        </td>

                        <td><?php echo $v['ulasan_pelanggan']; ?></td>
                        <td>
                            <!-- Menampilkan balasan atau 'belum dibalas' -->
                            <?php if (empty($v['balasan_ulasan'])): ?>
                                <span class="text-secondary">Belum Dibalas!</span>
                            <?php else: ?>
                                <?= $v['balasan_ulasan'] ?>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <a href="<?php echo base_url("Ulasan/balas/" . $v["id_ulasan"]) ?>" class="btn btn-sm btn-warning">
                                <i class='bx bxs-comment-add'></i>
                            </a>

                            <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="hapusUlasan(<?= $v['id_ulasan'] ?>)">
                                <i class="bi bi-trash3"></i><i class='bx bx-trash'></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

    </div>
</div>