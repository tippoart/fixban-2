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
        <h5 class="text-center mb-5">Kelola Pelanggan</h5>


        <table class="table table-bordered ">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Email Pelanggan</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pelanggan as $k => $v): ?>
                    <tr>
                        <td><?php echo $k + 1 ?></td>
                        <td><?php echo $v['nama_pelanggan'] ?></td>
                        <td><?php echo $v['email_pelanggan'] ?></td>
        

                        <td class="text-center">
                            <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="hapusPelanggan(<?= $v['id_pelanggan'] ?>)">
                                <i class="bi bi-trash3"></i><i class='bx bx-trash'></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

    </div>
</div>