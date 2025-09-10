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
        <h5 class="text-center mb-5">Kelola Layanan</h5>
        <a href="tambahlayanan" class="btn btn-primary mb-2 tambah-layanan fs-5"><i class='bx bxs-file-plus'></i> </a>

        <table class="table table-bordered ">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Layanan</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kelola as $k => $v): ?>
                    <tr>
                        <td><?php echo $k + 1 ?></td>
                        <td><?php echo $v['judul_layanan']; ?></td>

                        <td>Rp<?php echo number_format($v['harga']) ?></td>
                        <td><?php echo ($v['deskripsi']) ?></td>

                        <td class="text-center">
                            <a href="<?php echo base_url("layanan/ubah/" . $v["id_layanan"]) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i><i class='bx bx-edit-alt'></i></a>
                           
                            <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="hapusLayanan(<?= $v['id_layanan'] ?>)">
                                <i class="bi bi-trash3"></i><i class='bx bx-trash'></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

    </div>
</div>