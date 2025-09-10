<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Montir Fixban</title>

    <link rel="stylesheet" href="<?php echo base_url('css/montir.css') ?>">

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
                <?php if (!$this->session->userdata("id_montir")): ?>
                    <a href="<?php echo base_url('Welcome/login') ?>" id="login" class=" text-white d-flex align-items-center flex-column text-decoration-none"><img id="logoMasuk" src="<?= base_url('asset/image/icon/login.png') ?>" alt="Logo"><span class="fw-bold" style="font-size: 10px;">Masuk</span></a>
                <?php else: ?>
                    <!-- Profil User -->
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle text-decoration-none" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-user text-white fs-4"></i>
                        </a>
                        <ul id="dropdown-user" class="dropdown-menu  dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item text-dark" href="<?php echo base_url('Akun/profil') ?>">Profil</a></li>
                            <li><a class="dropdown-item text-dark" href="<?php echo base_url('Logout') ?>">Keluar</a></li>
                        </ul>
                    </div>
                <?php endif ?>
            </div>
            <div class="shadow-sm" id="chatting" onclick="toggleChatPopup()">
                <i class='bx bx-message-square-dots'></i>
            </div>

            <!-- Chat Popup -->
            <div id="chatPopup" class="chat-popup">
                <div class="chat-popup-header">
                    <span class="text-center">Layanan Chat</span>
                    <button class="close-btn text-dark" onclick="toggleChatPopup()">&#10005;</button>
                </div>
                <div class="chat-popup-body">
                    <!-- Dropdown untuk memilih pelanggan -->
                    <div class="mb-3">
                        <label for="selectPelanggan" class="form-label">Pelanggan</label>
                        <select id="selectPelanggan" class="form-select" onchange="loadChatMessages(this.value)">
                            <option value="" disabled selected>Pilih pelanggan...</option>
                            <?php if (!empty($transaksi)): ?>
                                <?php foreach ($transaksi as $item): ?>
                                    <option value="<?= htmlspecialchars($item['id_pelanggan']); ?>" <?= $selected_pelanggan == $item['id_pelanggan'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($item['nama_pelanggan']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option disabled>Tidak ada pelanggan.</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Daftar Pesan -->
                    <div class="chat-messages" id="chatMessages">
                        <?php if (!empty($chats)): ?>
                            <?php foreach ($chats as $chat): ?>
                                <?php $isMontir = $chat['id_montir'] === $this->session->userdata('id_montir'); ?>
                                <div class="pesan <?= $isMontir ? 'bg-montir' : 'bg-pelanggan' ?>">
                                    <p class="<?= $isMontir ? '' : 'text-end' ?>">
                                        <?= htmlspecialchars($chat['pesan']); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Pilih pelanggan untuk melihat pesan.</p>
                        <?php endif; ?>

                    </div>

                    <!-- Form Chat -->
                    <form id="chatForm" method="post" onsubmit="return sendChatMessage(event)">
                        <div class="d-flex justify-content-between align-items-center chat-input-container position-relative">
                            <textarea name="pesan" id="chatInput" placeholder="Ketik pesan Anda..." required></textarea>
                            <button type="submit" class="send-btn position-absolute">
                                <i class='bx bxs-send'></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <div class="section-1">
        <h1 class="dash">Dashboard Montir</h1>
        <div class="transaction-list mt-5">
            <h2>Daftar Transaksi Yang Dikirim Ke Anda</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Chat Via WA</th>
                            <th>Tanggal</th>
                            <th class="text-center">Lokasi Pelanggan</th>
                            <th class="total">Total</th>
                            <th>Status</th>
                            <th>Progres</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($transaksi)):
                            $no = 1;
                            foreach ($transaksi as $item):
                                $nomorWA = htmlspecialchars($item['nomor_wa_pelanggan']);
                                $lokasi = urlencode(htmlspecialchars($item['lokasi_pelanggan']));
                        ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td><?= htmlspecialchars($item['nama_pelanggan']); ?></td>
                                    <!-- Link ke WhatsApp -->
                                    <td class="text-center"><a href="https://wa.me/<?= $nomorWA ?>" target="_blank" class="text-decoration-none btn btn-success text-center"><i class='bx bxl-whatsapp fs-4'></i></a></td>
                                    <td><?= date('d-m-Y', strtotime($item['tanggal_transaksi'])); ?></td>
                                    <!-- Link ke Google Maps -->
                                    <td class="text-center p-4">
                                        <a href="https://www.google.com/maps?q=<?= $lokasi ?>" target="_blank" class="lokasi-pelanggan  text-decoration-none text-light text-center"><img class="logo-motor " src="<?= base_url('asset/image/icon/logo-motor.png') ?>" alt=""><span class="go">Go</span></a>
                                    </td>
                                    <td class="total">Rp <?= number_format(htmlspecialchars($item['total_transaksi']), 0, ',', '.'); ?></td>
                                    <td class="status-transaksi" style="color: <?= $item['status_transaksi'] === 'pesan' ? '#F9D689' : '#A8CD89'; ?>;">
                                        <?= $item['status_transaksi'] === 'pesan' ? 'Pesan' : 'Lunas'; ?>
                                    </td>
                                    <td>
                                        <p style="color:<?php echo $item['pogres_pengerjaan_layanan'] == 'selesai' ? '#F9D689' : '#FA9494'; ?>">
                                            <?php echo $item['pogres_pengerjaan_layanan']; ?>
                                        </p>

                                        <?php if ($item['pogres_pengerjaan_layanan'] !== 'selesai'): ?>
                                            <a class="btn btn-light" href="<?php echo base_url('Transaksi/selesaikan_transaksi/' . $item['id_transaksi']); ?>">selesaikan</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">Tidak ada transaksi yang dikirim ke Anda.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




    <!-- fitur chatting -->

    <script>
        let currentPelangganId = null;
        let chatInterval = null;

        function loadChatMessages(pelangganId) {
            currentPelangganId = pelangganId;

            if (pelangganId) {
                if (chatInterval) clearInterval(chatInterval);

                fetchChatMessages(pelangganId);

                chatInterval = setInterval(function() {
                    fetchChatMessages(pelangganId);
                }, 3000);
            } else {
                clearInterval(chatInterval);
                $('#chatMessages').html('<p class="text-muted">Pilih pelanggan untuk melihat pesan.</p>');
            }
        }

        function fetchChatMessages(pelangganId) {
            if (!pelangganId) return;

            $.post("<?= base_url('Home/getChatMessages'); ?>", {
                id_pelanggan: pelangganId
            }, function(data) {
                $('#chatMessages').html(data);
            });
        }
    </script>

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
    </script>
    <script>
        function sendChatMessage(event) {
            event.preventDefault(); // Mencegah refresh halaman

            var pesan = document.getElementById("chatInput").value;
            var idPelanggan = document.getElementById("selectPelanggan").value;

            if (!idPelanggan) {
                alert("Pilih pelanggan terlebih dahulu!");
                return;
            }

            if (pesan.trim() !== "") {
                // Kirim data ke server menggunakan AJAX
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "<?= base_url('Pesan/kirim_pesan') ?>", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                xhr.onload = function() {
                    if (xhr.status == 200) {
                        // Tambahkan pesan ke chat
                        var newMessage = document.createElement("p");
                        newMessage.classList.add("user-message");
                        newMessage.textContent = pesan;
                        document.getElementById("chatMessages").appendChild(newMessage);

                        // Clear input textarea setelah pesan dikirim
                        document.getElementById("chatInput").value = '';
                    }
                };

                xhr.send("pesan=" + encodeURIComponent(pesan) + "&id_pelanggan=" + encodeURIComponent(idPelanggan));
            }
        }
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