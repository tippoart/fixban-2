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
    <link rel="stylesheet" href="<?php echo base_url('css/transaksi.css') ?>">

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

                <?php if (!$this->session->userdata("id_pelanggan")): ?>
                    <a href="<?php echo base_url('Welcome/login') ?>" id="login" class=" text-white d-flex align-items-center flex-column text-decoration-none"><img id="logoMasuk" src="<?= base_url('asset/image/icon/login.png') ?>" alt="Logo"><span class="fw-bold" style="font-size: 10px;">Masuk</span></a>
                <?php else: ?>
                    <!-- Profil User -->
                    <div class="dropdown">

                        <div class="d-flex align-items-center gap-2">
                            <a id="back" class="text-decoration-none text-white " href="<?php echo base_url('Welcome') ?>"><i class='bx bx-chevron-left'></i></a>

                            <a class="nav-link dropdown-toggle text-decoration-none" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-user text-white fs-4"></i>
                            </a>
                        </div>
                        <ul id="dropdown-user" class="dropdown-menu  dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item text-dark" href="#">Profil</a></li>
                            <li><a class="dropdown-item text-dark d-flex align-items-center gap-1" href="<?php echo base_url('Transaksi/lihat_transaksi') ?>"><i class='bx bx-shopping-bag'></i> Transaksi</a></li>
                            <li><a class="dropdown-item text-dark" href="<?php echo base_url('Logout') ?>">Keluar</a></li>
                        </ul>
                    </div>
                <?php endif ?>

            </div>

            <div class="shadow-sm" id="chatting" onclick="toggleChatPopup()">
                <i class='bx bx-message-square-dots'></i>
            </div>


            <!-- Pop-up chatting -->
            <div id="chatPopup" class="chat-popup">

                <div class="chat-popup-header">
                    <span class="text-center">Layanan Chat Ke Montir</span>
                    <button class="close-btn text-dark" onclick="toggleChatPopup()">&#10005;</button>
                </div>
                <div class="chat-popup-body">
                    <div class="chat-messages">
                        <!-- Pesan chatting akan muncul di sini -->
                        <p class="text-muted"> Tunggu pesan dari montir untuk pemberitahuan selanjutnya</p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center chat-input-container position-relative">
                        <textarea id="chatInput" placeholder="Ketik pesan Anda..." oninput="adjustHeight(this)"></textarea>
                        <button class="send-btn position-absolute" onclick="sendMessage()">
                            <i class='bx bxs-send'></i>
                        </button>
                    </div>


                </div>
            </div>
        </nav>
    </header>


    <div class="d-flex align-items-center flex-column p-4">
        <div class="transaksi-body  ">

            <h1 class="text-white">TRANSAKSI ANDA</h1>

            <?php if (!empty($transaksi)) : ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Lihat detail</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $index => $item): ?>
                            <tr>
                                <td class="text-light"><?= $index + 1; ?></td>
                                <td class="text-light"><?= $item->tanggal_transaksi; ?></td>
                                <td class="text-light">Rp <?= number_format($item->total_transaksi, 0, ',', '.'); ?></td>
                                <td class="status-transaksi" style="color: <?= $item->status_transaksi === 'pesan' ? '#F9D689' : '#A8CD89'; ?>;">
                                    <?= $item->status_transaksi === 'pesan' ? 'Pesan' : 'Lunas'; ?>
                                </td>
                                <td class="text-center">
                                    <a href="#"
                                        class="text-light fs-5 detail-button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-total="<?= $item->total_transaksi; ?>"
                                        data-nama="<?= $item->nama_pelanggan; ?>"
                                        data-wa="<?= $item->nomor_wa_pelanggan; ?>"
                                        data-lokasi="<?= $item->lokasi_pelanggan; ?>"
                                        data-layanan="<?= $item->jenis_layanan; ?>">
                                        <i class='bx bx-detail'></i>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <?php if ($item->status_transaksi === 'pesan'): ?>
                                        <button
                                            style="background-color:rgb(139, 180, 105);"
                                            type="button"
                                            class="btn text-light pay-button"
                                            data-id="<?= $item->id_transaksi; ?>"
                                            data-total="<?= $item->total_transaksi; ?>">
                                            Bayar <i class='bx bx-wallet'></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn text-light" disabled><i class='bx bx-badge-check fs-4'></i></button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p class="text-white">Belum ada transaksi.</p>
            <?php endif; ?>




        </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div id="detailModalContent" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel">Detail Transaksi</h5>

                </div>
                <div class="modal-body">

                    <p class="d-flex gap-5  justify-content-between"><span>Nama Pelanggan</span> <strong id="modal-nama"></strong></p>
                    <hr>
                    <p class="d-flex gap-5  justify-content-between"><span>Nomor <i class='bx bxl-whatsapp icon-modal '></i></span> <strong id="modal-wa"></strong></p>
                    <hr>
                    <p class="d-flex gap-5  justify-content-between"><span>Lokasi <i class='bx bx-map-pin icon-modal'></i></span> <strong class="w-50  text-end" id="modal-lokasi"></strong></p>
                    <hr>
                    <p class="d-flex gap-5  justify-content-between"><span>Jenis Layanan</span> <strong id="modal-layanan"></strong></p>

                    <hr>
                    <p class="d-flex gap-5  justify-content-between"><span>Total Transaksi</span> <strong id="modal-total"></strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>






    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-SB-Mid-client-3OzW82CdKiD8cThw"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const detailButtons = document.querySelectorAll('.detail-button');
            const modalTotal = document.getElementById('modal-total');
            const modalNama = document.getElementById('modal-nama');
            const modalWA = document.getElementById('modal-wa');
            const modalLokasi = document.getElementById('modal-lokasi');
            const modalLayanan = document.getElementById('modal-layanan');

            function formatRupiah(angka) {
                return 'Rp ' + parseInt(angka).toLocaleString('id-ID', {
                    style: 'decimal',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                });
            }

            detailButtons.forEach(button => {
                button.addEventListener('click', function() {
                    modalTotal.textContent = formatRupiah(this.dataset.total);
                    modalNama.textContent = this.dataset.nama;
                    modalWA.textContent = this.dataset.wa;
                    modalLokasi.textContent = this.dataset.lokasi;
                    modalLayanan.textContent = this.dataset.layanan;
                });
            });
        });
    </script>



    <!-- fitur chatting -->

    <script>
        function adjustHeight(textarea) {
            textarea.style.height = "auto";
            textarea.style.height = `${textarea.scrollHeight}px`;
        }
    </script>


    <script>
        function toggleChatPopup() {
            const chatPopup = document.getElementById('chatPopup');
            chatPopup.style.display = chatPopup.style.display === 'block' ? 'none' : 'block';
        }

        function sendMessage() {
            const chatInput = document.getElementById('chatInput');
            const chatMessages = document.querySelector('.chat-messages');

            if (chatInput.value.trim() !== "") {
                const userMessage = document.createElement('p');
                userMessage.innerHTML = `<strong>You:</strong> ${chatInput.value}`;
                chatMessages.appendChild(userMessage);

                chatInput.value = "";
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }
    </script>


    <script>
        const buttons = document.querySelectorAll('.pay-button');
        buttons.forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();


                const idTransaksi = this.dataset.id;
                const totalTransaksi = this.dataset.total;

                // Panggil API pembayaran
                fetch("<?php echo base_url('Transaksi/createPayment/'); ?>" + idTransaksi)
                    .then(response => response.json())
                    .then(data => {
                        if (data.snap_token) {
                            snap.pay(data.snap_token, {
                                onSuccess: function(result) {
                                    console.log(result);

                                    // Panggil API untuk memperbarui status transaksi di database
                                    fetch("<?php echo base_url('Transaksi/updateStatus/'); ?>" + idTransaksi, {
                                            method: "POST",
                                            headers: {
                                                "Content-Type": "application/json"
                                            },
                                            body: JSON.stringify({
                                                status: "lunas"
                                            }) // Kirim status transaksi baru
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                Swal.fire('Berhasil', 'Pembayaran berhasil dan status transaksi diperbarui!', 'success').then(() => {
                                                    window.location.href = '<?php echo base_url('Transaksi/lihat_transaksi'); ?>'; // Alihkan ke halaman daftar transaksi
                                                });
                                            } else {
                                                Swal.fire('Error', 'Pembayaran berhasil, tetapi gagal memperbarui status transaksi.', 'error');
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            Swal.fire('Error', 'Terjadi kesalahan saat memperbarui status transaksi.', 'error');
                                        });
                                },

                                onPending: function(result) {
                                    console.log(result);
                                    Swal.fire('Tertunda', 'Pembayaran sedang diproses!', 'info');
                                },
                                onError: function(result) {
                                    console.log(result);
                                    Swal.fire('Gagal', 'Pembayaran gagal!', 'error');
                                },
                            });
                        } else {
                            Swal.fire('Error', data.error, 'error');
                            console.log(data.error);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Terjadi kesalahan dalam proses pembayaran.', 'error');
                    });
            });
        });
    </script>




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