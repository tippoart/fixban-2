<style>
    #layoutSidenav_content {
        background-color: #F4F4F4;
    }

    .kelola-layanan {
        width: 63rem;
        height: auto;
        /* Sesuaikan tinggi secara otomatis dengan konten */
    }

    .table {
        width: 100%;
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

    .table-bordered th {
        font-size: 15px;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;

    }

    .table-bordered td{
        font-size: 12px
    }
</style>


<div id="layoutSidenav_content" class="body-all d-flex justify-content-center pt-3 pb-3">
    <div class="kelola-layanan container-fluid rounded-5 p-5 bg-white d-flex justify-content-center align-items-center flex-column">
        <h5 class="text-center mb-5">Kelola Transaksi</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Wa Pelanggan</th>
                    <th>Lokasi</th>
                    <th>Layanan</th>
                    <th>Tota</th>
                    <th>Tanggal</th>
                    <th>Status Transaksi</th>
                    <th> Kirim Ke Montir</th>
                    <th> Progres pengerjaan</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transaksi)) : ?>
                    <?php foreach ($transaksi as $key => $row) : ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><?= $row['nama_pelanggan'] ?></td>
                            <td><?= $row['nomor_wa_pelanggan'] ?></td>
                            <td><?= $row['lokasi_pelanggan'] ?></td>
                            <td><?= $row['jenis_layanan'] ?></td>
                            <td>Rp <?= number_format($row['total_transaksi'], 0, ',', '.') ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_transaksi'])) ?></td>
                            <td class="status-transaksi" style="color: <?= $row['status_transaksi'] === 'pesan' ? '#FFBF78' : '#47663B'; ?>;">
                                <?= $row['status_transaksi'] === 'pesan' ? 'Pesan' : 'Lunas'; ?>
                            </td>

                            <td>
                                <?php if ($row['status_transaksi_kirim_ke_montir'] == 'dikirim ke montir') : ?>
                                    <span class="text-success">Terkirim</span>
                                <?php else : ?>
                                    <span class="text-danger">Belum dikirim </span>
                                <?php endif; ?>
                            </td>

                            <td> <?php if ($row['pogres_pengerjaan_layanan'] == 'selesai') : ?>
                                    <span class="text-success">Selesai</span>
                                <?php else : ?>
                                    <span class="text-danger">Belum diselesaikan</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center  ">
                                <a href="javascript:void(0);" class="btn btn-sm btn-warning mb-1" data-bs-toggle="modal" data-bs-target="#modalKirimMontir" onclick="setTransaksiId(<?= $row['id_transaksi'] ?>)">
                                    <i class='bx bx-send'></i>
                                </a>

                                <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="hapusTransaksi(<?= $row['id_transaksi'] ?>)">
                                    <i class="bi bi-trash3"></i><i class='bx bx-trash'></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="modalKirimMontir" tabindex="-1" aria-labelledby="modalKirimMontirLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKirimMontirLabel">Kirim Transaksi ke Montir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formKirimMontir" action="<?= base_url('Transaksi/kirim_ke_montir') ?>" method="POST">
                    <input type="hidden" name="id_transaksi" id="idTransaksi">
                    <div class="mb-3">
                        <label for="namaMontir" class="form-label">Pilih Montir</label>
                        <select class="form-select" name="montir_id" id="namaMontir" required>
                            <option value="" disabled selected>-- Pilih Montir --</option>
                            <?php foreach ($montir as $m) : ?>
                                <option value="<?= $m['id_montir'] ?>"><?= $m['nama_montir'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" form="formKirimMontir">Kirim</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>


<script>
    function setTransaksiId(id) {
        document.getElementById('idTransaksi').value = id;
    }
</script>