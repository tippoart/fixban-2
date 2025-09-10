<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=3, user-scalable=yes" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Fixban</title>

    <link rel="stylesheet" href="<?php echo base_url('css/pelanggan.css') ?>">
    <link rel="stylesheet" href="<?php echo base_url('css/mobile.css') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        #map {
            width: 95%;
            height: 450px;
            background: grey;
        }
    </style>
</head>

<body>


    <header>
        <nav class=" navbar navbar-light ">
            <div class=" container-fluid d-flex justify-content-between align-items-center">
                <!-- Logo Brand -->
                <a class="navbar-brand" href="#">
                    <img id="logo-brand" src="<?= base_url('asset/image/fixban-logo-putih.png') ?>" alt="Logo">
                </a>

                <a href="#pesanan" id="pesanlayanan" class="btn text-white"><i class='bx bx-cart-add fs-5'></i><span class="pesan-layanan-span">Pesan Layanan</span> </a>


                <?php if (!$this->session->userdata("id_pelanggan")): ?>
                    <a href="<?php echo base_url('Welcome/login') ?>" id="login" class=" text-white d-flex align-items-center flex-column text-decoration-none"><img id="logoMasuk" src="<?= base_url('asset/image/icon/login.png') ?>" alt="Logo"><span class="fw-bold" style="font-size: 10px;">Masuk</span></a>
                <?php else: ?>
                    <!-- Profil User -->
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle text-decoration-none" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-user text-white fs-4"></i>
                        </a>
                        <ul id="dropdown-user" class="dropdown-menu  dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item text-dark" href="<?php echo base_url('Akun/profil') ?>">Profil</a></li>
                            <li><a class="dropdown-item text-dark d-flex align-items-center gap-1" href="<?php echo base_url('Transaksi/lihat_transaksi') ?>"><i class='bx bx-shopping-bag'></i> Transaksi</a></li>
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
                    <span class="text-center">Layanan Chat Ke Montir</span>
                    <button class="close-btn text-dark" onclick="toggleChatPopup()">&#10005;</button>
                </div>
                <div class="chat-popup-body">
                    <div class="chat-messages" id="chatMessages">
                        <div class="chat-container">
                            <!-- Pesan akan ditampilkan di sini -->
                        </div>
                    </div>

                    <!-- Form untuk kirim pesan -->
                    <form id="chatForm" method="post" onsubmit="return sendChatMessage(event)">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <select class="form-select" id="selectedMontir" name="id_montir" required>
                                <option value="">Daftar Montir</option>
                                <!-- Montir List akan diisi menggunakan PHP -->
                                <?php foreach ($montir_list as $montir): ?>
                                    <option value="<?= $montir['id_montir'] ?>">
                                        <?= htmlspecialchars($montir['nama_montir']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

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

    <div class="section-1 d-flex justify-content-center align-items-center  flex-column">
        <div class="sec-1-content">
            <h1 class="text-white">LAYANAN BENGKEL KHUSUS JOGJA</h1>
            <h2 class="text-2">jika permasalahan ini terjadi pada anda</h2>

            <p class="text-white mt-5">Ban bocor dijalan? Aki kendaraan tiba tiba soak? Atau mau ganti oli kendaraan.</p>

            <p class="text-white mt-3">Serahkan saja pada Fix Ban, kami melayani ganti/tambal
                ban keliling siap membantu anda di rumah maupun di jalan </p>
        </div>
        <div id="urgent-call" class="d-flex align-items-center gap-2  justify-content-center">
            <i class='bx bx-phone fs-4'></i> <a clas="" href="#">Panggilan Mendesak : 0812 2323 4567</a>
        </div>
    </div>
    <div class="section-2 p-5">
        <div>
            <div class="d-flex gap-3  align-items-center gap-4 flex-column mt-4">
                <img class="brand-fxban" src="<?= base_url('asset/image/logo-polos.png') ?>" alt="">
                <p class="text-white fw-bold">Selamat Datang di FixBan</p>

                <h1 class="text-white fw-bold mt-5">MELAYANI <span class="on-call">ON CALL</span> </h1>

                <p class="text-white mt-3">Menerima Panggilan On Call Tambal & Ganti Ban, Ganti oli & Ganti Accu. Siap Antar Sampai di Rumah</p>
            </div>

            <div id="card-sec2" class="d-flex  justify-content-between ">

                <div class="d-flex gap-3 align-items-center flex-column">
                    <img class=" dompet" src="<?= base_url('asset/image/icon/dompet.png') ?>" alt="">
                    <h2 class="text-white fw-bold ">Ramah di Kantong</h2>
                    <img class="ramah-dikantong" src="<?php echo base_url('asset/image/ramah-dikantong.png') ?>" alt="">
                </div>
                <div class="d-flex gap-3 align-items-center flex-column">
                    <img class=" dompet" src="<?= base_url('asset/image/icon/like 1.png') ?>" alt="">
                    <h2 class="text-white fw-bold ">Layanan Memuaskan</h2>
                    <img class="ramah-dikantong" src="<?php echo base_url('asset/image/layanan.png') ?>" alt="">
                </div>
                <div class="d-flex gap-3 align-items-center flex-column">
                    <img class=" dompet" src="<?= base_url('asset/image/icon/car 1.png') ?>" alt="">
                    <h2 class="text-white fw-bold ">Kualitas Barang Terjamin</h2>
                    <img class="ramah-dikantong" src="<?php echo base_url('asset/image/kualitas.png') ?>" alt="">
                </div>
            </div>
        </div>
    </div>

    <div class="section-3">
       
            <img class="brand-fxban" src="<?= base_url('asset/image/logo-polos.png') ?>" alt="">

            <p class="tentang-p fw-bold">Tentang FixBan</p>
            <p class="text-white  mt-4 tentang">Fixban berdiri sejak 1998,
                melayani panggilan tambal ban keliling khusus Yogyakarta. Kami juga melayani permintaan ganti
                ganti oli & ganti Accu di rumah.

                Sehingga Anda tidak perlu repot datang ke
                bengkel. Cukup hubungi kami, mekanik
                andalan kami akan datng ke tempat anda.</p>
            <a href="" class="chat-kami"><i class='bx bxl-whatsapp fs-3'></i>Chat Kami</a>
        <div id="card-sec3" class="mt-5 d-flex  justify-content-center">

            <div class="d-flex flex-column justify-content-center align-items-center pengalaman">
                <p class="angka">215 <span class="tambah">+</span></p>
                <p class="text-white ">Produk Pilihan</p>
            </div>
            <div class="d-flex flex-column justify-content-center align-items-center">
                <p class="angka">12 <span class="tambah">+</span></p>
                <p class="text-white  w-50 text-center">Tahun
                    Pengalaman</p>
            </div>
        </div>

        <div id="bar-item" class="">
            <div class="d-flex gap-2 align-items-center flex-column">
                <div id="bar-content" class="d-flex gap-5 align-items-center ">
                    <p class="text-white fs-3">Kualitas Layanan</p>
                    <p class="text-white fs-3">95 %</p>
                </div>
                <img class="bar" src="<?php echo base_url('asset/image/icon/bar2.png') ?>" alt="">

            </div>
            <div class="d-flex gap-2 align-items-center flex-column mt-5">
                <div id="bar-content" class="d-flex gap-5 align-items-center ">
                    <p class="text-white fs-3">Kualitas Produk</p>
                    <p class="text-white fs-3 persen90">90 %</p>
                </div>
                <img class="bar" src="<?php echo base_url('asset/image/icon/bar1.png') ?>" alt="">
                <img class=" dompet2" src="<?= base_url('asset/image/icon/car 1.png') ?>" alt="">
            </div>
        </div>
    </div>

    <div class="section-4 ">
        <h2 class="jasa-fixban fw-normal mb-4 fw-bold">Jasa Fixban</h2>
        <div class="d-flex gap-4 sec-4-card-mobile">

            <div class="card-sec4 flex ">
                <div class="card-sec4-content ">
                    <h4 class="text-white">TAMBAL / GANTI BAN</h4>
                    <p class="text-white">Melayani Tambal/Ganti Ban Motor Dan Mobil</p>


                </div>
            </div>
            <div class="card-sec4-1 flex ">
                <div class="card-sec4-content ">
                    <h4 class="text-white">GANTI AKI / ACCU</h4>
                    <p class="text-white">Melayani Ganti Accu Motor Dan Mobil</p>


                </div>
            </div>
            <div class="card-sec4-2 flex ">
                <div class="card-sec4-content ">
                    <h4 class="text-white">GANTI OLI
                    </h4>
                    <p class="text-white">Melayani Ganti Oli Motor Dan Mobil</p>
                </div>
            </div>
            <div class="card-sec4-10 flex ">
                <div class="card-sec4-content ">
                    <h4 class="text-white">SERVIS MOTOR</h4>
                    <p class="text-white">Melayani Servis Motor</p>

                </div>
            </div>

        </div>


        <?php if (!$this->session->userdata("id_pelanggan")): ?>

            <a href="<?php echo base_url('Welcome/login'); ?>" id="pesanan" class="btn text-center">Pesan</a>
        <?php else: ?>

            <a href="#" id="pesanan" class="btn text-center" data-bs-toggle="modal" data-bs-target="#pesanModal">Pesan</a>
    </div>

    <div class="modal fade" id="pesanModal" tabindex="-1" aria-labelledby="pesanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pesanModalLabel">Pemesanan Layanan</h5>

                </div>
                <form id="markers-on-the-map" action="<?php echo base_url('Transaksi/createTransaction'); ?>" method="post">
                    <div class="modal-body">
                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="nama_pelanggan" placeholder="Masukkan nama lengkap" required>
                            <small class="text-danger"><?= form_error('nama_pelanggan'); ?></small>
                        </div>

                        <!-- Nomor Whatsapp -->
                        <div class="form-group mt-4">
                            <label for="whatsapp">Nomor Whatsapp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="whatsapp" name="whatsapp" placeholder="Masukkan whatsapp aktif" required>
                            <small class="text-danger"><?= form_error('whatsapp'); ?></small>
                        </div>

                        <!-- Lokasi -->
                        <div class="form-group mt-4 page-header">
                            <label for="lokasi">Lokasi Anda <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="searchBox" name="lokasi"></textarea>
                            <span style="font-size: 13px;" class="text-danger">
                                Jika titik lokasi tidak sesuai, silahkan geser icon map atau cari lokasi/alamat anda
                            </span>
                            <small class="text-danger"><?= form_error('lokasi'); ?></small>

                            <div class="d-flex gap-1 align-items-center">
                                <input id="searchInput" class="form-control mt-3" type="text" placeholder="Cari lokasi/alamat">
                                <button style="position: relative; top:5px" class="btn btn-dark mt-2" id="searchButton">Cari</button>
                            </div>

                            <div id="map" class="rounded-2 shadow" style="height: 500px; margin-top: 20px"></div>
                        </div>

                        <!-- Total Harga -->
                        <div class="form-group mt-4">
                            <label for="harga">Total Transaksi</label>
                            <input type="text" class="form-control" id="harga" name="harga" placeholder="Rp 0" readonly>
                            <input type="hidden" id="harga_asli" name="harga_asli">
                        </div>

                        <!-- Pilihan Layanan -->
                        <div class="form-group mt-4">
                            <label for="layanan">Pilih Layanan Anda <span class="text-danger">*</span></label>
                            <select class="form-select" id="layanan" name="layanan" aria-label="Pilih Layanan" required>
                                <option value="0" data-harga="0" data-deskripsi="">Pilih Layanan</option>
                                <?php foreach ($layanan as $l): ?>
                                    <option value="<?= $l['id_layanan']; ?>" data-harga="<?= $l['harga']; ?>" data-deskripsi="<?= $l['deskripsi']; ?>">
                                        <?= $l['judul_layanan']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small id="deskripsi-layanan" class="text-danger"></small>
                            <small class="text-danger"><?= form_error('layanan'); ?></small>
                        </div>
                    </div>

                    <div class="modal-footer">

                        <button type="submit" id="pay-button" class="btn btn-success">Pesan Sekarang</button>
                    </div>
                </form>


            </div>
        </div>
    <?php endif; ?>


    </div>



    <div class="sec-5 d-flex flex-column align-items-center ">
        <img class="dompet" src="<?= base_url('asset/image/icon/car 1.png') ?>" alt="">
        <div class="mt-4">
            <h4 class="text-center sec-5-title">Area Layanan Konvergen</h4>

            <p class="text-light mt-4 fs-5">
                Fixban melayani penggantian ban motor/mobil serta layanan lain. Bisa dipanggil melalui
                <a href="tel:08123456789" class="nomor-wa text-decoration-none">08123456789.</a> Kami melayani area Yogyakarta khususnya Sleman (sampai radius 20 Km dari lokasi bengkel kami).
            </p>

            <div class="d-flex justify-content-center flex-column align-items-center gap-2">
                <h4 class="text-center sec-5-title lokasi-bengkel">Lokasi</h4>
                <p class="text-light mt-4 fs-5">
                    Jl. Anggajaya 2 No.300, Sanggrahan, Condongcatur, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281
                </p>

                <div class="card-lokasi d-flex mt-4 w-100 gap-4 align-items-center justify-content-center">
                    <iframe class="maps-loction" src="https://www.google.com/maps/embed?pb=!3m2!1sid!2sid!4v1735112237075!5m2!1sid!2sid!6m8!1m7!1smn6aLPcuqkGO_eUIP_X9iQ!2m2!1d-7.757315872689147!2d110.3969413141351!3f158.07404093838466!4f-0.12502686657789752!5f0.7820865974627469" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <div class="position-relative">
                        <div class="tesnih">
                            <img class="gambar-lokasi" src="<?php echo base_url('asset/image/image 2.png') ?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sec-5-testimonial">
            <h4 class="text-light text-center mt-5">Testimonial</h4>
            <p class="text-light text-center">CERITA <span class="sec-4-testimonial">CUSTOMER</span> KAMI</p>
            <div id="carouselExampleIndicators" class="carousel slide position-relative  " data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <?php foreach ($ulasan as $index => $ulasan_item): ?>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?php echo $index; ?>"
                            class="<?php echo $index == 0 ? 'active' : ''; ?>" aria-label="Slide <?php echo $index + 1; ?>"></button>
                    <?php endforeach; ?>
                </div>

                <div class="carousel-inner ">
                    <?php foreach ($ulasan as $index => $ulasan_item): ?>
                        <div class="carousel-item <?php echo $index == 0 ? 'active' : ''; ?>">
                            <div class="card-sec5 text-center mb-4 d-flex flex-column align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <i class='bx bx-user-voice text-light fs-3'></i>
                                    <h5 class="text-light"><?php echo $ulasan_item->nama_pelanggan; ?></h5>
                                </div>
                                <p class="text-light"><span>"</span> <?php echo $ulasan_item->ulasan_pelanggan; ?> <span>"</span></p>

                                <h5 class="text-light mt-3">Admin</h5>
                                <p class="text-light"> " <?php echo $ulasan_item->balasan_ulasan; ?> " </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button class="carousel-control-prev position-absolute top-50 translate-middle-y" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev" style="left: -2rem;">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next position-absolute top-50 translate-middle-y" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next" style="right: -2rem;">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <?php if ($this->session->userdata('id_pelanggan')): ?>
            <form id="form_ulasan" action="<?php echo base_url('Ulasan/kirim'); ?>" method="post" class="mt-5 form-komen">
                <div class="form-group">
                    <label for="exampleFormControlInput1" class="text-light">Komen</label>
                    <textarea name="Ulasan" placeholder="Berikan pengalaman kamu sekarang" class="form-control mt-3" required><?php echo set_value('Ulasan'); ?></textarea>
                    <!-- Tampilkan error jika ada -->
                    <small class="text-danger"><?php echo form_error('Ulasan'); ?></small>
                    <button type="submit" class="btn btn-dark mt-3"><i class='bx bxs-send'></i></button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <footer>
        <p class="text-center text-light">&copy; 2024 Fixban. All Rights Reserved.</p>
    </footer>








    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-SB-Mid-client-3OzW82CdKiD8cThw"></script>

    <!--  -->
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyByF-g4aDVEn6vbQvcoVpkZL2Yk5qR1VoE&libraries=places"></script>

    <script>
        <?php if (!$this->session->userdata("id_pelanggan")): ?>
            document.getElementById("chatForm").addEventListener("submit", function(event) {
                event.preventDefault();
                window.location.href = "<?= site_url('Welcome/login') ?>";
            });
        <?php endif; ?>
    </script>
    <script>
        let map, userMarker, userLocation;

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: {
                    lat: -7.7956,
                    lng: 110.3695
                },
                zoom: 14,
            });

            moveToUserLocation();
        }

        function moveToUserLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        };
                        map.setCenter(userLocation);
                        map.setZoom(15);

                        addDraggableMarker(userLocation, "Lokasi Anda");
                    },
                    () => {
                        alert("Geolokasi tidak diizinkan. Menampilkan lokasi default.");
                        map.setCenter({
                            lat: -7.7956,
                            lng: 110.3695
                        });
                    }
                );
            } else {
                alert("Browser Anda tidak mendukung geolokasi.");
            }
        }

        function searchLocation() {
            const searchInput = document.getElementById("searchInput").value;
            const geocoder = new google.maps.Geocoder();

            if (searchInput) {
                geocoder.geocode({
                    address: searchInput
                }, (results, status) => {
                    if (status === "OK" && results[0]) {
                        const location = {
                            lat: results[0].geometry.location.lat(),
                            lng: results[0].geometry.location.lng(),
                        };

                        map.setCenter(location);
                        map.setZoom(15);

                        addDraggableMarker(location, "Lokasi yang Anda cari");
                        document.getElementById("searchBox").value = results[0].formatted_address;
                    } else {
                        alert("Lokasi tidak ditemukan: " + status);
                    }
                });
            } else {
                alert("Masukkan lokasi yang ingin dicari.");
            }
        }

        function addDraggableMarker(location, title) {
            const geocoder = new google.maps.Geocoder();

            if (userMarker) userMarker.setMap(null);

            userMarker = new google.maps.Marker({
                position: location,
                map: map,
                title: title,
                draggable: true,
                icon: {
                    url: "asset/image/icon/lokasi.png",
                    scaledSize: new google.maps.Size(40, 40),
                },
                animation: google.maps.Animation.BOUNCE,
            });

            userMarker.addListener("dragend", (event) => {
                const newPosition = {
                    lat: event.latLng.lat(),
                    lng: event.latLng.lng(),
                };

                geocoder.geocode({
                    location: newPosition
                }, (results, status) => {
                    if (status === "OK" && results[0]) {
                        document.getElementById("searchBox").value = results[0].formatted_address;
                    } else {
                        console.warn("Gagal mendapatkan alamat: " + status);
                    }
                });
            });

            geocoder.geocode({
                location: location
            }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById("searchBox").value = results[0].formatted_address;
                } else {
                    console.warn("Gagal mendapatkan alamat: " + status);
                }
            });
        }

        document.getElementById("searchButton").addEventListener("click", (event) => {
            event.preventDefault();
            searchLocation();
        });

        window.onload = initMap;
    </script>

    <!-- fitur chatting -->
    <script>
        let selectedMontir = null;

        document.getElementById('selectedMontir').addEventListener('change', function() {
            selectedMontir = this.value;

            if (selectedMontir) {
                fetchMessages(selectedMontir); // Panggil fetchMessages saat montir dipilih
            } else {
                document.querySelector('.chat-container').innerHTML = ''; // Kosongkan chat jika montir tidak dipilih
            }
        });

        function fetchMessages(idMontir) {
            if (!idMontir) return;

            fetch(`<?= base_url('Home/get_messages_by_montir') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id_montir: idMontir,
                    }),
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    const chatContainer = document.querySelector('.chat-container');
                    chatContainer.innerHTML = ''; // Bersihkan pesan sebelumnya

                    const idPelanggan = <?= json_encode($this->session->userdata('id_pelanggan')) ?>;

                    // Loop untuk menampilkan pesan-pesan
                    data.forEach((message) => {
                        const messageWrapper = document.createElement('div');
                        const messageElement = document.createElement('p'); // Elemen untuk menampilkan pesan

                        // Tambahkan teks pesan
                        messageElement.textContent = message.pesan;

                        // Tentukan gaya berdasarkan ID pelanggan atau montir
                        if (message.id_pelanggan == idPelanggan) {
                            // Pesan pelanggan
                            messageElement.style.textAlign = 'right';
                            messageElement.style.backgroundColor = '#f1f1f1';
                            messageElement.style.color = '#000';
                            messageElement.style.padding = '10px';
                            messageElement.style.borderRadius = '10px';
                            messageWrapper.style.display = 'flex';
                            messageWrapper.style.justifyContent = 'flex-end';
                        } else if (message.id_montir == selectedMontir) {
                            // Pesan montir
                            messageElement.style.textAlign = 'left';
                            messageElement.style.backgroundColor = '#4caf50';
                            messageElement.style.color = '#fff';
                            messageElement.style.padding = '10px';
                            messageElement.style.borderRadius = '10px';
                            messageWrapper.style.display = 'flex';
                            messageWrapper.style.justifyContent = 'flex-start';
                        }

                        // Tambahkan margin antar pesan
                        messageWrapper.style.marginBottom = '10px';

                        // Masukkan elemen pesan ke dalam wrapper
                        messageWrapper.appendChild(messageElement);

                        // Tambahkan elemen wrapper ke dalam kontainer chat
                        chatContainer.appendChild(messageWrapper);
                    });

                    scrollToBottom(); // Pastikan tampilan selalu scroll ke bawah setelah pesan baru
                })
                .catch(error => {
                    console.error('Error fetching messages:', error);
                });
        }

        function scrollToBottom() {
            const chatContainer = document.querySelector('.chat-container');
            chatContainer.scrollTop = chatContainer.scrollHeight; // Scroll ke bawah untuk menampilkan pesan terbaru
        }

        // Refresh pesan setiap 3 detik jika montir sudah dipilih
        setInterval(() => {
            if (selectedMontir) {
                fetchMessages(selectedMontir);
            }
        }, 3000);
    </script>



    <script>
        function toggleChatPopup() {
            const chatPopup = document.getElementById('chatPopup');
            chatPopup.style.display = chatPopup.style.display === 'block' ? 'none' : 'block';
        }
    </script>

    <script>
        function sendChatMessage(event) {
            event.preventDefault();

            var pesan = document.getElementById("chatInput").value.trim();
            var idMontir = document.getElementById("selectedMontir").value;

            if (pesan === "") {
                alert("Pesan tidak boleh kosong!");
                return false;
            }

            if (idMontir === "") {
                alert("Silakan pilih montir terlebih dahulu!");
                return false;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "<?php echo base_url('Pesan/kirim_pesan'); ?>", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.status === "success") {
                        var newMessage = document.createElement("p");
                        newMessage.classList.add("user-message");
                        newMessage.textContent = pesan;
                        document.getElementById("chatMessages").appendChild(newMessage);
                        document.getElementById("chatInput").value = ""; // Kosongkan input setelah mengirim
                    } else {
                        alert(response.message);
                    }
                } else {
                    alert("Terjadi kesalahan server. Status: " + xhr.status);
                }
            };

            xhr.onerror = function() {
                alert("Gagal mengirim permintaan ke server.");
            };

            // Kirim pesan
            xhr.send("pesan=" + encodeURIComponent(pesan) + "&id_montir=" + encodeURIComponent(idMontir));
        }
    </script>


    <script>
        //  fitur pembayaran
        document
            .getElementById("pay-button")
            .addEventListener("click", function(event) {
                event.preventDefault();

                // Ambil data dari form
                const form = document.getElementById("markers-on-the-map");
                const formData = new FormData(form);

                // Kirim data ke server untuk membuat transaksi
                fetch("<?php echo base_url('Transaksi/createTransaction'); ?>", {
                        method: "POST",
                        body: formData,
                    })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error("Gagal mendapatkan respons dari server.");
                        }
                        return response.json();
                    })
                    .then((data) => {
                        if (data.snapToken) {
                            snap.pay(data.snapToken, {
                                onSuccess: function(result) {

                                    fetch("<?php echo base_url('Transaksi/updateStatusHome'); ?>", {
                                            method: "POST",
                                            headers: {
                                                "Content-Type": "application/json",
                                            },
                                            body: JSON.stringify({
                                                status: "lunas",
                                            }),
                                        })
                                        .then((response) => response.json())
                                        .then((data) => {
                                            if (data.success) {
                                                Swal.fire({
                                                    icon: "success",
                                                    title: "Pembayaran Berhasil!",
                                                    text: "Pembayaran Anda telah berhasil diproses. Montir kami akan memberikan pemberitahuan selanjutnya 😊",
                                                    confirmButtonText: "OK",
                                                }).then(() => {

                                                    window.location.href = '<?php echo base_url("Welcome"); ?>';
                                                });
                                            } else {
                                                Swal.fire({
                                                    icon: "error",
                                                    title: "Gagal Memperbarui Status",
                                                    text: data.message || "Terjadi kesalahan saat memperbarui status transaksi.",
                                                    confirmButtonText: "OK",
                                                });
                                            }
                                        })
                                        .catch((error) => {
                                            console.error("Error:", error);
                                            Swal.fire({
                                                icon: "error",
                                                title: "Terjadi Kesalahan",
                                                text: "Terjadi kesalahan saat memperbarui status transaksi.",
                                                confirmButtonText: "OK",
                                            });
                                        });
                                },
                                onPending: function(result) {
                                    Swal.fire({
                                        icon: "info",
                                        title: "Transaksi Tertunda",
                                        text: "Silakan selesaikan pembayaran Anda.",
                                        confirmButtonText: "OK",
                                    }).then(() => {
                                        window.location.href = '<?php echo base_url("Transaksi/lihat_transaksi"); ?>';
                                    });
                                },
                                onError: function(result) {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Terjadi Kesalahan",
                                        text: "Terjadi kesalahan dalam proses pembayaran. Silakan coba lagi nanti.",
                                        confirmButtonText: "OK",
                                    });
                                },
                                onClose: function() {
                                    Swal.fire({
                                        icon: "warning",
                                        title: "Pembayaran Ditutup",
                                        text: "Anda menutup pop-up pembayaran. Silakan lakukan pembayaran ulang di menu transaksi.",
                                        confirmButtonText: "OK",
                                    }).then(() => {
                                        window.location.href = '<?php echo base_url("Transaksi/lihat_transaksi"); ?>';
                                    });
                                },
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Gagal Memulai Pembayaran",
                                text: data.error || "Tidak dapat memproses pembayaran. Silakan coba lagi nanti.",
                                confirmButtonText: "OK",
                            });
                        }
                    })
                    .catch((error) => {
                        console.error("Error:", error);
                        Swal.fire({
                            icon: "warning",
                            title: "Upsss",
                            text: "Harap mengisi semua field pemesanan anda",
                            confirmButtonText: "OK",
                        });
                    });
            });



        // Fungsi untuk memformat angka ke format Rupiah
        function formatRupiah(angka) {
            const formatter = new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                minimumFractionDigits: 0,
            });
            return formatter.format(angka);
        }

        document.getElementById("layanan").addEventListener("change", function() {
            const selectedOption = this.options[this.selectedIndex];

            const harga = selectedOption.getAttribute("data-harga") || 0;
            const deskripsi = selectedOption.getAttribute("data-deskripsi") || "";
            const hargaParsed = parseInt(harga, 10) || 0;
            const hargaFormatted = formatRupiah(hargaParsed);
            document.getElementById("harga").value = hargaFormatted;
            document.getElementById("harga_asli").value = hargaParsed;
            document.getElementById("deskripsi-layanan").textContent = deskripsi;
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

    <?php if ($this->session->flashdata('error')): ?>
        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Gagal!',
                    text: '<?php echo $this->session->flashdata('error'); ?>',
                    icon: 'error',
                    confirmButtonText: 'Tutup'
                });
            });
        </script>
    <?php endif; ?>

    <?php if ($this->session->flashdata('warning')): ?>
        <script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'Gagal!',
                    text: '<?php echo $this->session->flashdata('warning'); ?>',
                    icon: 'warning',
                    confirmButtonText: 'Tutup'
                });
            });
        </script>
    <?php endif; ?>
</body>

</html>