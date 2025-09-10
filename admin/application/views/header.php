<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Admin</title>




    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        .img {
            width: 25px;
        }

        .nav-link:hover {
            color: black !important;

        }

        .img-profile {
            width: 40px;
            object-fit: cover;
            position: relative;
        }

        .nav-man {
            color: black;
        }

        .nav-icon1 {
            width: 20px;
            height: 20px;
            margin: 15px auto;
            transform: rotate(0deg);
            transition: transform 0.5s ease-in-out;
            cursor: pointer;
            position: relative;
            right: 26%;
        }

        .nav-icon1 span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: rgb(103, 105, 105);
            border-radius: 4px;
            left: 0;
            transition: all 0.3s ease-in-out;
        }

        .nav-icon1 span:nth-child(1) {
            top: 0px;
        }

        .nav-icon1 span:nth-child(2) {
            top: 8px;
        }

        .nav-icon1 span:nth-child(3) {
            top: 16px;
        }


        .nav-icon1.open span:nth-child(1) {
            top: 10px;
            transform: rotate(-25deg);
            transform-origin: right center;
        }

        .nav-icon1.open span:nth-child(2) {
            opacity: 0;
        }

        .nav-icon1.open span:nth-child(3) {
            top: 10px;
            transform: rotate(25deg);
            transform-origin: right center;
        }

        .sb-topnav {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
            background-color: white;


        }
    </style>




</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-light">
        <p class="navbar-brand ps-3 ">Fixban</p>



        <div id="sidebarToggle" class="nav-icon1 ">
            <span></span>
            <span></span>
            <span></span>
        </div>



        <ul class="d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <li class="nav-item dropdown nav-man" style="list-style-type: none;">
                <a class="nav-link dropdown-toggle " id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><img class="img-profile" src="<?= base_url('assets/img/icon/man 1.png') ?>" alt=""></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                    <li><a class="dropdown-item" href="<?php echo base_url('Akun/profil_admin') ?>">Profil</a></li>
                    <li><a class="dropdown-item" href="<?php echo base_url('Logout') ?>">Keluar</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-light bg-white" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav mt-4">
                        <a class="nav-link" href="<?php echo base_url('Home') ?>">
                            <img class="img sb-nav-link-icon" src="<?= base_url('assets/img/icon/apps 1.png') ?>" alt="">
                            Beranda
                        </a>
                        <a class="nav-link" href="<?php echo base_url('Admin/kelola_pelanggan') ?>">

                            <img class="img sb-nav-link-icon" src="<?= base_url('assets/img/icon/team 1.png') ?>" alt="">

                            Pelanggan
                        </a>
                        <a class="nav-link" href="<?php echo base_url('Montir/kelola_montir') ?>">

                            <img class="img sb-nav-link-icon" src="<?= base_url('assets/img/icon/management 1.png') ?>" alt="">

                            Montir
                        </a>
                        <a class="nav-link" href="<?php echo base_url('Transaksi') ?>">
                            <img class="img sb-nav-link-icon" src="<?= base_url('assets/img/icon/cash-flow 1.png') ?>" alt="">
                            Transaksi
                        </a>
                        <a class="nav-link" href="<?php echo base_url('Layanan') ?>">
                            <img class="img sb-nav-link-icon" id="layanan" src="<?= base_url('assets/img/icon/customer-service.png') ?>" alt="">
                            Layanan
                        </a>
                        <a class="nav-link" href="<?php echo base_url('Ulasan') ?>">
                            <img class="img sb-nav-link-icon" src="<?= base_url('assets/img/icon/customer-review 1.png') ?>" alt="">
                            Ulasan
                        </a>
                    </div>
                </div>

            </nav>
        </div>