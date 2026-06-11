<?php
// ===============================
// ðŸ”“ Halaman Publik - Cek Dokumen
// ===============================

// Hanya butuh koneksi database, tidak butuh autentikasi login
require_once __DIR__ . '/../includes/db.php';

// Jika kamu butuh beberapa fungsi dari auth.php (tanpa login check)
// kamu bisa include tapi jangan pakai is_logged_in()
//
// require_once __DIR__ . '/../includes/auth.php';

// Matikan pemeriksaan login agar publik bisa akses
// Jangan panggil is_logged_in() di halaman publik ini

// Opsional: jika kamu ingin tetap tahu siapa yang login (kalau admin buka halaman ini)
session_start();
$user = $_SESSION['user'] ?? null; // Tidak wajib login
?>




<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <title>Sistem Informasi Kesehatan Pelabuhan</title>
    <meta name="description" content="SINKARKES">
    <meta name="author" content="Ardi Soebrata">
    <meta name="keywords" content="Kesehatan Pelabuhan, Kementerian Kesehatan, Republik Indonesia">

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180"
        href="https://sinkarkes.kemkes.go.id/assets/img/favicons/apple-touch-icon.png?v=BGGrN6p0zJ">
    <link rel="icon" type="image/png"
        href="https://sinkarkes.kemkes.go.id/assets/img/favicons/favicon-32x32.png?v=BGGrN6p0zJ" sizes="32x32">
    <link rel="icon" type="image/png"
        href="https://sinkarkes.kemkes.go.id/assets/img/favicons/favicon-16x16.png?v=BGGrN6p0zJ" sizes="16x16">
    <link rel="manifest" href="https://sinkarkes.kemkes.go.id/assets/img/favicons/manifest.json?v=BGGrN6p0zJ">
    <link rel="mask-icon" href="https://sinkarkes.kemkes.go.id/assets/img/favicons/safari-pinned-tab.svg?v=BGGrN6p0zJ"
        color="#40ada6">
    <link rel="shortcut icon" href="https://sinkarkes.kemkes.go.id/assets/img/favicons/favicon.ico?v=BGGrN6p0zJ">
    <meta name="apple-mobile-web-app-title" content="Simkespel">
    <meta name="application-name" content="Simkespel">
    <meta name="msapplication-config"
        content="https://sinkarkes.kemkes.go.id/assets/img/favicons/browserconfig.xml?v=BGGrN6p0zJ">
    <meta name="theme-color" content="#40ada6">


    <!-- Web Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800%7CShadows+Into+Light"
        rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <!-- Vendor CSS -->
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet"
        href="https://sinkarkes.kemkes.go.id/assets/vendor/simple-line-icons/css/simple-line-icons.min.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/owl.carousel/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://sinkarkes.kemkes.go.id/assets/vendor/owl.carousel/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/magnific-popup/magnific-popup.min.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/rs-plugin/css/settings.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/rs-plugin/css/layers.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/vendor/rs-plugin/css/navigation.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/../vendor/select2/select2.css"
        media="screen">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/simple-lists.css" media="screen">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/theme.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/theme-elements.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/theme-blog.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/theme-shop.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/theme-animate.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/skin.css">
    <link rel="stylesheet" href="https://sinkarkes.kemkes.go.id/assets/css/portal/custom.css">

    <!-- Head Libs -->
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/modernizr/modernizr.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery/jquery.min.js"></script>


<!-- PRINT STYLES INJECTED BY ASSISTANT: ensure print output matches original site -->
<style>
/* Ensure background colors/images are printed */
html, body, .icv {
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}

/* Page size and margins for A4 */
@page { size: A4; margin: 10mm 12mm; }
@media print {
  /* Hide UI elements not needed in print */
  header, footer, .header, .header-body, .header-container, .header-row, .header-column,
  .header-nav, .header-search, .header-logo, .navbar, .header-btn-collapse-nav,
  .breadcrumb, form, input, select, button, .btn, .btn-primary, .col-md-offset-4, .row > .col-md-offset-4,
  .search, .site-footer, #footer, .footer, .main-header, .main-footer, .sidebar, .sidebar-menu,
  .container .input-group, .header-social-icons, .header-nav-main {
    display: none !important;
    visibility: hidden !important;
  }

  /* Make certificate area fill page nicely */
  body, html { background: white !important; margin: 0; padding: 0; }
  .main { padding: 0 !important; }
  .icv { 
    display: block !important;
    width: 100% !important;
    max-width: 794px !important; /* A4 width at 96dpi approximation */
    margin: 0 auto !important;
    box-shadow: none !important;
    background: linear-gradient(36deg, rgba(141,178,227,1) 1%, rgba(245,225,159,1) 15%) !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }

  /* Watermark visibility */
  .icv .watermark {
    opacity: 0.18 !important;
    display: block !important;
  }

  /* Ensure fonts and spacing look consistent */
  .icv * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
  .icv-header h3 { font-size: 20px !important; }
  .icv-table th, .icv-table td { font-size: 11px !important; }

  /* Avoid page breaks inside certificate */
  .icv, .icv * { page-break-inside: avoid !important; }

  /* Remove margins around printed page */
  body { margin: 0; padding: 0; }

  /* Force images to print */
  img { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }

  /* Hide result-block wrapper padding */
  #result-block { margin: 0 !important; padding: 0 !important; }
}


</style>


<!-- END PRINT STYLES -->
</head>

<body>
    <div class="body">
        <header id="header"
            data-plugin-options='{"stickyEnabled": true, "stickyEnableOnBoxed": true, "stickyEnableOnMobile": true, "stickyStartAt": 57, "stickySetTop": "-57px", "stickyChangeLogo": true}'>
            <div class="header-body">
                <div class="header-container container">
                    <div class="header-row">
                        <div class="header-column">
                            <div class="header-logo">
                                <a href="https://sinkarkes.kemkes.go.id/portal/welcome">
                                    <img src="https://sinkarkes.kemkes.go.id/assets/img/SINKARKES.png"
                                        alt="KEMENKES - SIMKESPEL" height="90" data-sticky-height="55"
                                        data-sticky-top="45">
                                </a>
                            </div>
                        </div>
                        <div class="header-column">
                            <div class="header-row">
                                <div class="header-search hidden-xs">
                                    <form id="searchForm" action="https://sinkarkes.kemkes.go.id/portal" method="get">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="q" id="q"
                                                placeholder="Search..." required>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="submit"><i
                                                        class="fa fa-search"></i></button>
                                            </span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="header-row">
                                <div class="header-nav">
                                    <button class="btn header-btn-collapse-nav" data-toggle="collapse"
                                        data-target=".header-nav-main">
                                        <i class="fa fa-bars"></i>
                                    </button>
                                    <ul class="header-social-icons social-icons hidden-xs">

                                    </ul>
                                    <div
                                        class="header-nav-main header-nav-main-effect-1 header-nav-main-sub-effect-1 collapse">
                                        <nav>
                                            <ul class="nav nav-pills" id="mainNav">
                                                <li class="dropdown active"><a
                                                        href="https://sinkarkes.kemkes.go.id/vaksinasi_int/vaksinasi_int_public/add"
                                                        class="dropdown-toggle">Pelayanan</a>
                                                    <ul class="dropdown-menu">
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/vaksinasi_int/vaksinasi_int_public/add">Registrasi
                                                                Vaksinasi Internasional</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/portal/welcome/pelayanan_kapal">Layanan
                                                                Kapal</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/portal/welcome/pelayanan_plbdn">Deklarasi
                                                                Pos Lintas Batas Negara</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/portal/layanan_penumpang/index">Layanan
                                                                Izin Sakit dan Laik Terbang</a></li>
                                                        <li class=" active"><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/check_document">Cek
                                                                Nomor Dokumen</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="https://sinkarkes.kemkes.go.id/#"
                                                        class="dropdown-toggle">IHR</a>
                                                    <ul class="dropdown-menu">
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/ihr/news_public">Berita</a>
                                                        </li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/ihr/ihr_public">Referensi</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a
                                                        href="https://sinkarkes.kemkes.go.id/news/news_public/index"
                                                        class="dropdown-toggle">Berita</a>
                                                    <ul class="dropdown-menu">
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/news/news_public/index">Berita
                                                                Nasional</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/news/news_public/index/beritadunia">Berita
                                                                Dunia</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/news/news_public/index/berita">Berita
                                                                Seputar Balai Karkes</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/pengumuman/pengumuman_public/index">Pengumuman</a>
                                                        </li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/events/events_public/index">Kegiatan</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a
                                                        href="https://sinkarkes.kemkes.go.id/reference/reference_public/index"
                                                        class="dropdown-toggle">Peraturan</a>
                                                    <ul class="dropdown-menu">
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/regulasipresiden">Regulasi
                                                                Presiden</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/pp">Peraturan
                                                                Pemerintah</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/regulasimenkes">Regulasi
                                                                Menteri Kesehatan</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/regulasilainnya">Regulasi
                                                                Menteri Lainnya</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/regulasip2pl">Regulasi
                                                                Dirjen P2P</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/regulasikemkes">Regulasi
                                                                Dirjen Kemkes Lainnya</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/regulasidirjen">Regulasi
                                                                Dirjen Lainnya</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/uu">UU
                                                                & Peraturan Lainnya</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/welcome/reference_public/kategori/referensi">Referensi
                                                                &amp; Peraturan</a></li>
                                                        <li class=""><a
                                                                href="https://sinkarkes.kemkes.go.id/ihr/ihr_public/index">International
                                                                Health Regulations</a></li>
                                                    </ul>
                                                </li>
                                                <li class=""><a
                                                        href="https://sinkarkes.kemkes.go.id/kkp/kkp_public">Profil
                                                        Balai Karkes</a></li>
                                                <li class=""><a
                                                        href="https://sinkarkes.kemkes.go.id/portal/profil/visi_misi">Visi
                                                        Misi</a></li>
                                                <li class=""><a
                                                        href="https://sinkarkes.kemkes.go.id/portal/rumah_sakit">Faskes</a>
                                                </li>
                                                <li class=""><a href="https://sinkarkes.kemkes.go.id/auth/login"><i
                                                            class="fa fa-user"></i> Login</a></li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div role="main" class="main">
            <section class="page-header page-header-custom-background mb-none" data-stellar-background-ratio="0"
                style="background-image: url(https://sinkarkes.kemkes.go.id/assets/img/slide-cek-dokumen.jpg);">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1><i class="fa fa-check-square-o"></i> Cek Dokumen</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section section-default mt-none">
                <div class="container">
                    <div class="heading heading-border heading-bottom-border heading-primary">
                        <h3 class="heading-primary">Apa Itu Cek Nomor Dokumen?</h3>
                    </div>
                    <p>Cek nomor dokumen adalah sebuah fitur yang kami sediakan untuk memastikan keaslian dokumen atau
                        sertifikat yang dikeluarkan dan telah terdaftar pada database sertifikat nasional Balai
                        Kekarantinaan Kesehatan Republik Indonesia.</p>
                    <div class="heading heading-border heading-bottom-border heading-primary">
                        <h3 class="heading-primary">Tata Cara Pencarian</h3>
                    </div>
                    <ol class="list list-ordened list-ordened-style-3 list-primary">
                        <li class="appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp"
                            data-appear-animation-delay="0">Pilih Dokumen atau
                            Sertifikat yang akan dicek pada kolom pilihan Jenis Dokumen</li>
                        <li class="appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp"
                            data-appear-animation-delay="300" style="animation-delay: 300ms;">Masukan No Registrasi
                            untuk Buku Kesehatan Kapal atau Nomor
                            ICV pada kolom Nomor Dokumen/IMO No/Barcode untuk melakukan pengecekan keaslian Dokumen</li>
                        <li class="appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp"
                            data-appear-animation-delay="600" style="animation-delay: 600ms;">Masukan Barcode yang
                            tertera pada sertifikat pada kolom
                            Nomor Dokumen/IMO No/Barcode untuk melakukan pengecekan Sertifikat Lainnya</li>
                        <li class="appear-animation fadeInUp appear-animation-visible" data-appear-animation="fadeInUp"
                            data-appear-animation-delay="900" style="animation-delay: 900ms;">Lalu klik tombol Cari yang
                            terdapat dibawah kolom Nomor
                            Dokumen/IMO No/Barcode </li>
                    </ol>
                </div>
            </section>

            <div class="container">
                <form class="form-horizontal">
                    <div class="form-group">
                        <label class="col-md-4 control-label">Jenis Dokumen</label>
                        <div class="col-md-8">
                            <select name="jenis_dokumen" id="jenis_dokumen" class="form-control">
                                <option value="">--Pilih--</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label">Nomor Dokumen/IMO No/Barcode/No. Porsi</label>
                        <div class="col-md-8">
                            <input type="text" id="no_dokumen" name="no_dokumen" class="form-control" value="" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-offset-4 col-md-8">
                            <a href="" id="btn_cari" class="btn btn-primary"><i class="fa fa-search"></i>
                                Cari</a>
                                
                        </div>
                    </div>
                </form>
            </div>
            <section class="section section-default">
                <div class="container">
                    <div id="result-block" style="display: none;">
                        <style>
                            .icv {
                                /* margin: 0 auto; */
                                margin: 20px auto;
                                padding: 20px;
                                background-color: #f5e19f;
                                position: relative;
                                background: rgb(141, 178, 227);
                                border-radius: 8px;
                                background: linear-gradient(36deg, rgba(141, 178, 227, 1) 1%, rgba(245, 225, 159, 1) 15%);
                                 overflow:hidden;
                                 font-family: 'Arial', sans-serif;
                                 box-shadow: 0 5px 10px rgba(0,0,0,0.1);


                            }

                            .icv .watermark {
                                position: absolute;
                                top: 50%;
                                left: 50%;
                                transform: translate(-50%, -50%);
                                height: 230px;
                                opacity: 0.2;
                                filter: grayscale(100%) brightness(80%) contrast(120%);
                            }

                            .icv-header {
                                text-align: center;
                            }

                            .icv-header img {
                                margin-right: 10px;
                            }

                            .icv-header div {
                                margin-bottom: 5px;
                            }

                            .icv-header h3 {
                                margin-top: 19px;
                                margin-bottom: 0px;
                                font-size: 20px;
                                font-weight: bold;
                                line-height: 1.3;
                            }

                            .icv-header p {
                                font-size: 16px;
                                line-height: 1.3;
                            }

                            .icv-body {
                                margin-top: 20px;
                            }

                            .icv-body p {
                                padding: 0px;
                                margin: 0px 0px 5px 0px;
                            }

                            .text-bold {
                                font-weight: bold;
                            }

                            .icv .main-data {
                                border-bottom: 1px solid #f1d380;
                                padding-bottom: 5px;
                                margin-bottom: 5px;
                                position: relative;
                            }

                            .main-data img {
                                top: 0;
                                right: 0;
                                width: 133px;
                            }

                            .icv .data-detail {
                                font-size: 12px;
                            }

                            .data-detail p.title {
                                font-size: 12px;
                                font-weight: bold;
                                padding: 0px;
                                margin: 0px;
                            }

                            .data-detail p {
                                padding: 0px;
                                margin: 0px;
                            }

                            .icv-table {
                                width: 100%;
                                font-size: 10px;
                            }

                            .icv-table th,
                            .icv-table td {
                                padding: 5px;
                                vertical-align: top;
                                line-height: 1.4;
                            }

                            .icv-table th {
                                font-weight: normal;
                                background-color: #e8d79c;
                            }

                            .icv-footer {
                                margin-top: 20px;
                                text-align: center;
                                font-size: 11px;
                            }

                            .icv-footer p {
                                padding: 0px;
                                margin: 0px;
                                line-height: 1.4;
                            }
                        </style>
                        <div class="row">

                            <div id="not-found-message" style="display: none;">
                                <p class="h3">Maaf, dokumen yang Anda cari tidak dapat Kami temukan.</p>
                            </div>


                            <div id="certificate-content" class="col-md-6 col-md-offset-4 icv">
                                <img src="https://sinkarkes.kemkes.go.id/assets/img/logo1.png" class="watermark"> <br>

                                <section class="icv-header">
                                    <div>
                                        <img src="https://sinkarkes.kemkes.go.id/assets/img/pancasila.png"
                                            alt="Logo Garuda" height="40"> <br>
                                    </div>
                                    <div>
                                        <img src="https://sinkarkes.kemkes.go.id/assets/img/who.png" alt="Logo WHO"
                                            height="30">
                                        <img src="https://sinkarkes.kemkes.go.id/assets/img/kemkes-landscape.png"
                                            alt="Logo Kemenkes" height="30">
                                        <img src="https://sinkarkes.kemkes.go.id/assets/img/satusehat.png"
                                            alt="Logo Satusehat" height="30">
                                    </div>
                                    <h3>International Certificate of Vaccination (Prophylaxis)</h3>
                                    <p>Certificat Internatiional de Vaccination ou de Prophylaxie</p>
                                </section>
                                <section class="icv-body">
                                    <div class="main-data">
                                        <table style="width: 100%">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <p class="text-bold" id="patient_name"></p>
                                                        <p>Passport <span id="passport"></span></p>
                                                        <p id="birth"></p>
                                                    </td>
                                                    <td style="width:146px; text-align: center">
                                                        <img src="" alt="" id="qr_certificate">
                                                        <span id="no_document"></span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="data-detail">
                                        <p class="title">In accordance with the International Health Regulations</p>
                                        <p>compormement au Reglement sanitaire international</p>
                                        <table class="icv-table" style="margin-bottom: 20px">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <strong>Vaccine or Prophylaxis</strong><br>
                                                        Vaccin ou agent prophylactique
                                                    </th>
                                                    <th>
                                                        <strong>Manufacturer and Batch no. of vaccine or
                                                            prophylaxis</strong><br>
                                                        Fabircant du vaccin ou de l'agent prophylactique prophylactique
                                                        et numero du lot
                                                    </th>
                                                    <th>
                                                        <strong>Date</strong><br>
                                                        Date
                                                    </th>
                                                    <th>
                                                        <strong>Valid Until</strong><br>
                                                        Valiable jusqu'au
                                                    </th>
                                                    <th>
                                                        <strong>Administering Location &amp; Supervising
                                                            Clinician</strong><br>
                                                        Lieu d'administration et Clinicien superviseur
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="certificate-table-body">
                                                <tr>
                                                    <td colspan="5" class="text-center">Loading certificate data...
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <!-- Other Details -->
                                        <table class="icv-table">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <strong>Disease targeted</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Date</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Manufacture and Batch No. of vaccine or
                                                            prophylaxis</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Next Booster</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Official stamp and signature</strong>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-bold"></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-bold"></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                                <section class="icv-footer">
                                    <div class="pagination">
                                        <strong>Penafisan (Disclaimer):</strong>
                                        <p>Nomor kode ICV elektronik (eICV) berbeda dengan nomor seri ICV fisik</p>
                                        <br>
                                    </div>
                                    <div class="issued">
                                        <p class="text-bold">This certificate was issued by Ministry of Health of
                                            Indonesia</p>
                                        <p>Ce certificat a été délivré par le ministère Indonésien de la Santé</p>
                                    </div>
                                </section>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </div>
        <footer id="footer" class="">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="contact-details">
                            <!--	<div id="service-boxes" class="container"  style="background-image: url(assets/img/watermark.png);"> -->
                            <h4><i class="fa fa-life-ring"></i>&nbsp;&nbsp;Help Desk</h4>
                            <p>Direktorat Surveilans dan Karantina Kesehatan <br />Direktorat Jenderal Pencegahan dan
                                Pengendalian Penyakit<br />Kementerian Kesehatan RI</p>
                            <ul class="contact">
                                <li>
                                    <p><i class="fa fa-building"></i> Kantor Ditjen P2P<br />Kementerian Kesehatan
                                        Republik Indonesia Gedung dr. M. Adhyatma lantai 6</p>
                                </li>
                                <li>
                                    <p><i class="fa fa-map-marker"></i> Jl. HR Rasuna Said Kav. X-5 No.
                                        4-9<br />Jakarta Selatan</p>
                                </li>
                                <li>
                                    <p><i class="fa fa-envelope"></i><a
                                            href="/cdn-cgi/l/email-protection#45362c2b2e24372e20366b2e20282e20366b222a6b2c21"
                                            target="_top">sinkarkes.kemkes.go.id</a></p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div>
                            <h4><i class="fa fa-user-md"></i>&nbsp;&nbsp;Pelayanan</h4>
                            <ul>
                                <li><a href="https://sinkarkes.kemkes.go.id/vaksinasi_int/vaksinasi_int_public/add">Registrasi
                                        Vaksinasi Internasional</a></li>
                                <li><a href="https://sinkarkes.kemkes.go.id/contact/contact_us">Kontak Kami</a></li>
                            </ul>
                            <h4><i class="fa fa-lock"></i>&nbsp;&nbsp;Bisnis</h4>
                            <ul>
                                <li><a href="https://sinkarkes.kemkes.go.id/auth/login">Login</a></li>
                                <li><a href="https://www.kespel.depkes.go.id/mail/">Email</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h4><i class="fa fa-building-o"></i>&nbsp;&nbsp;Balai Karkes</h4>
                        <ul>
                            <li><a href="https://sinkarkes.kemkes.go.id/news/news_public">Profil Balai Kekarantinaan
                                    Kesehatan</a></li>
                            <li><a href="https://sinkarkes.kemkes.go.id/news/news_public/index">Berita</a></li>
                            <li><a
                                    href="https://sinkarkes.kemkes.go.id/pengumuman/pengumuman_public/index">Pengumuman</a>
                            </li>
                            <li><a href="https://sinkarkes.kemkes.go.id/events/events_public/index">Kegiatan</a></li>
                            <li><a href="https://sinkarkes.kemkes.go.id/reference/reference_public/index">Referensi
                                    &amp; Peraturan</a></li>
                            <li><a href="https://sinkarkes.kemkes.go.id/ihr/ihr_public/index">International Health
                                    Regulations</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h4><i class="fa fa-link"></i>&nbsp;&nbsp;LINKS</h4>
                        <ul>
                            <li><a href="https://www.depkes.go.id">Kementerian Kesehatan</a></li>
                            <li><a href="https://www.puskeshaji.depkes.go.id">Pusat Kesehatan Haji</a></li>
                            <li><a href="https://www.gizikia.depkes.go.id">Direktorat Bina Gizi dan KIA</a></li>
                            <li><a href="https://www.pppl.depkes.go.id">Ditjen PP & PL</a></li>
                            <li><a href="https://www.jkn.kemkes.go.id">Jaminan Kesehatan Nasional</a></li>
                            <li><a href="https://www.who.int/eng">WHO</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-copyright">
                <div class="container">
                    <div class="row">
                        <div class="col-md-1">
                            <a href="https://sinkarkes.kemkes.go.id/portal" class="logo">
                                <img src="https://sinkarkes.kemkes.go.id/assets/img/kkp_logo.gif"
                                    alt="KEMENKES - SIMKESPEL" width="68" class="img-responsive">
                            </a>
                        </div>
                        <div class="col-md-7">
                            <p>Copyright &copy;2025 Direktorat Surveilans dan Karantina Kesehatan &mdash; Direktorat
                                Jenderal Pencegahan dan Pengendalian Penyakit &mdash; Kementerian Kesehatan RI</p>
                        </div>
                        <div class="col-md-4">
                            <nav id="sub-menu">
                                <ul>
                                    <li><a href="https://sinkarkes.kemkes.go.id/contact/contact_us">Kontak Kami</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Vendor -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery.appear/jquery.appear.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery.easing/jquery.easing.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery-cookie/jquery-cookie.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/common/common.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery.stellar/jquery.stellar.min.js"></script>
    <script
        src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery.gmap/jquery.gmap.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/isotope/jquery.isotope.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/owl.carousel/owl.carousel.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/vide/vide.min.js"></script>

    <!-- Theme Base, Components and Settings -->
    <script src="https://sinkarkes.kemkes.go.id/assets/js/portal/theme.js"></script>

    <!-- Current Page Vendor and Views -->
    <script src="https://sinkarkes.kemkes.go.id/assets/vendor/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
    <script
        src="https://sinkarkes.kemkes.go.id/assets/vendor/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>

    <!-- Theme Custom -->

    <script src="https://sinkarkes.kemkes.go.id/assets/js/../vendor/select2/select2.js"></script>
    <script src="https://sinkarkes.kemkes.go.id/assets/js/portal/custom.js"></script>

    <!-- Theme Initialization Files -->
    <script src="https://sinkarkes.kemkes.go.id/assets/js/portal/theme.init.js"></script>

    <script defer
        src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"9789277e9bef4abd","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"version":"2025.8.0","token":"e2a765f324f4412da187da8b414d804f"}'
        crossorigin="anonymous"></script>

   <script>
  $(document).ready(function() {
    
    // ============================================
    // CONFIGURATION
    // ============================================
    const BASE_URL = window.location.origin;
    
    // Get URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    let noDocument = urlParams.get('t') || urlParams.get('no') || urlParams.get('no_document');

    // Set default value from URL parameter
    if (noDocument) {
        $("#no_dokumen").val(noDocument);
    }

    // ============================================
    // DOCUMENT TYPE CONFIGURATION
    // ============================================
    
    const documentTypeConfig = {
        'icv': { 
            name: 'ICV', 
            available: true,
            endpoint: 'certificate',
            handler: 'loadCertificate'
        },
        'icv_haji': { 
            name: 'ICV Haji', 
            available: false
        },
        'buku_kesehatan_kapal': { 
            name: 'Buku Kesehatan Kapal', 
            available: false
        },
        'phqc': { 
            name: 'PHQC', 
            available: false
        },
        'izin_karantina_cop': { 
            name: 'Izin Karantina COP', 
            available: false
        },
        'sertifikat_sanitasi_kapal': { 
            name: 'Sertifikat Sanitasi Kapal (SSCEC, SSCC)', 
            available: false
        },
        'pengujian_kesehatan': { 
            name: 'Pengujian Kesehatan', 
            available: false
        },
        'pengawasan_obat_alkes': { 
            name: 'Pengawasan Obat-obatan dan Alkes Kapal', 
            available: false
        },
        'pengawasan_kualitas_air': { 
            name: 'Pengawasan Kualitas Air', 
            available: false
        },
        'sertifikat_laik_terbang': { 
            name: 'Sertifikat Laik Terbang', 
            available: false
        },
        'higienis_jasa_boga': { 
            name: 'Higienis Jasa Boga', 
            available: false
        },
        'sertifikat_sanitasi_sailing': { 
            name: 'Sertifikat Sanitasi Kapal Sailing Permit', 
            available: false
        },
        'izin_lalu_lintas_jenazah': { 
            name: 'Izin Lalu Lintas Jenazah', 
            available: false
        },
        'izin_lalu_lintas_orang_sakit': { 
            name: 'Izin Lalu Lintas Orang Sakit', 
            available: false
        },
        'health_certificate': { 
            name: 'Health Certificate', 
            available: false
        },
        'kontraindikasi': { 
            name: 'Kontraindikasi', 
            available: false
        }
    };

    // ============================================
    // UTILITY FUNCTIONS
    // ============================================
    
    const sensorText = (text) => {
        if (!text || text.length <= 3) return text;
        return text.substring(0, text.length - 3) + '***';
    };

    const showNotFound = () => {
        $("#certificate-content").hide();
        $("#not-found-message").show();
        $("#result-block").slideDown(400);
    };

    const resetResultBlock = () => {
        $("#certificate-content").hide();
        $("#not-found-message").hide();
        $("#result-block").slideUp(400);
    };

    // ============================================
    // ✅ DATE FORMATTING FUNCTION
    // ============================================
    
    function formatDateToOrdinal(dateStr) {
        if (!dateStr) return '-';
        
        let date;
        
        // Parse format "09 Oct 2025"
        if (/^\d{2}\s+\w{3}\s+\d{4}$/.test(dateStr)) {
            const months = {
                'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'May': 4, 'Jun': 5,
                'Jul': 6, 'Aug': 7, 'Sep': 8, 'Oct': 9, 'Nov': 10, 'Dec': 11
            };
            const parts = dateStr.split(' ');
            date = new Date(parts[2], months[parts[1]], parseInt(parts[0]));
        } 
        // Parse format "yyyy-mm-dd"
        else if (/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) {
            date = new Date(dateStr);
        }
        // Sudah format yang benar "9th October 2025"
        else if (/^\d{1,2}(st|nd|rd|th)\s+\w+\s+\d{4}$/.test(dateStr)) {
            return dateStr;
        }
        else {
            date = new Date(dateStr);
        }
        
        if (isNaN(date)) return dateStr;
        
        const day = date.getDate();
        const month = date.toLocaleString('en-US', { month: 'long' });
        const year = date.getFullYear();
        
        let suffix = 'th';
        if (day === 1 || day === 21 || day === 31) suffix = 'st';
        else if (day === 2 || day === 22) suffix = 'nd';
        else if (day === 3 || day === 23) suffix = 'rd';
        
        return `${day}${suffix} ${month} ${year}`;
    }

    // ============================================
    // ✅ CUSTOM VACCINE SORTING FUNCTION
    // ============================================
    
    /**
     * Fungsi untuk mengurutkan vaksin berdasarkan priority
     * MENINGITIS MENINGOCOCCUS selalu di atas
     * POLIO selalu di bawah
     * Vaksin lainnya diurutkan berdasarkan tanggal
     */
    function sortVaccinesByPriority(certificates) {
        // Define priority order
        const vaccinePriority = {
            'MENINGITIS MENINGOCOCCUS': 1,
            'MENINGOCOCCUS': 1,
            'MENINGITIS': 1,
            'POLIO': 999  // Nilai tinggi agar selalu di bawah
        };
        
        return certificates.sort(function(a, b) {
            const nameA = (a.vaccine_name || '').toUpperCase().trim();
            const nameB = (b.vaccine_name || '').toUpperCase().trim();
            
            // Get priority for vaccine A
            let priorityA = 500; // default middle priority
            for (let key in vaccinePriority) {
                if (nameA.includes(key)) {
                    priorityA = vaccinePriority[key];
                    break;
                }
            }
            
            // Get priority for vaccine B
            let priorityB = 500; // default middle priority
            for (let key in vaccinePriority) {
                if (nameB.includes(key)) {
                    priorityB = vaccinePriority[key];
                    break;
                }
            }
            
            // Sort by priority first
            if (priorityA !== priorityB) {
                return priorityA - priorityB;
            }
            
            // If same priority, sort by date (oldest first)
            const dateA = new Date(a.start_date || 0);
            const dateB = new Date(b.start_date || 0);
            return dateA - dateB;
        });
    }

    // ============================================
    // LOAD ICV CERTIFICATE
    // ============================================
    
    function loadCertificate(documentNumber = null) {
        const docNumber = documentNumber || noDocument || $("#no_dokumen").val().trim();
        
        if (!docNumber) {
            console.error('No document number provided');
            showNotFound();
            return;
        }

        console.log('Loading ICV certificate for:', docNumber);

        $.ajax({
            type: "GET",
            url: BASE_URL + `/api/v1/get/certificate?no_document=${docNumber}`,
            dataType: "JSON",
            timeout: 15000,
            
            beforeSend: function() {
                console.log('Request URL:', BASE_URL + `/api/v1/get/certificate?no_document=${docNumber}`);
                
                $("#certificate-table-body").html(`
                    <tr>
                        <td colspan="5" class="text-center">
                            <i class="fa fa-spinner fa-spin"></i> Memuat data sertifikat ICV...
                        </td>
                    </tr>
                `);
                
                $("#certificate-content").show();
                $("#not-found-message").hide();
                $("#result-block").slideDown(400);
            },
            
            success: function(res) {
                console.log('API Response:', res);

                if (res.success && res.data) {
                    $("#not-found-message").hide();
                    $("#certificate-content").show();

                    // Fill patient data with sensor
                    const patientName = sensorText(res.data.patient_name.toUpperCase());
                    const passportPatient = sensorText(res.data.nationality_doc);
                    
                    $("#no_document").text(res.data.no_document || '-');
                    $("#patient_name").text(patientName);
                    $("#passport").text(passportPatient);
                    $("#birth").text(formatDateToOrdinal(res.data.date_of_birth));

                    // Generate QR Code
                    if (res.data.no_document || res.data.url_qr_code) {
                        const qrData = btoa(res.data.no_document + '.icv');
                        const serverQrUrl = `https://sinkarkes.kemkes.go.id/welcome/check_document/qrcodes/data=${encodeURIComponent(qrData)}`;
                        
                        const qrContent = res.data.url_qr_code || `https://sinkarkes.kemkes.go.id/welcome/check_document?no=${res.data.no_document}`;
                        const fallbackQrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=150x160&margin=19&format=png&data=${encodeURIComponent(qrContent)}`;
                        
                        const testImg = new Image();
                        testImg.onload = function() {
                            console.log('QR from server loaded');
                            $("#qr_certificate").attr('src', serverQrUrl);
                        };
                        testImg.onerror = function() {
                            console.log('Using fallback QR API');
                            $("#qr_certificate").attr('src', fallbackQrUrl);
                        };
                        testImg.src = serverQrUrl;
                        
                        setTimeout(function() {
                            if (!$("#qr_certificate").attr('src') || $("#qr_certificate").attr('src') === '') {
                                console.log('Timeout - using fallback');
                                $("#qr_certificate").attr('src', fallbackQrUrl);
                            }
                        }, 3000);
                    }

                    // ✅ FILL CERTIFICATE TABLE WITH SORTING
                    if (res.data.certificate && res.data.certificate.length > 0) {
                        let certificateRows = '';
                        
                        // ✅ SORT VAKSIN DULU SEBELUM DITAMPILKAN
                        const sortedCertificates = sortVaccinesByPriority(res.data.certificate);
                        
                        sortedCertificates.forEach(function(cert) {
                            const startDate = formatDateToOrdinal(cert.start_date);
                            const expiredDate = formatDateToOrdinal(cert.expired_date);
                            
                            certificateRows += `
                                <tr>
                                    <td class="text-bold">${cert.vaccine_name ? cert.vaccine_name.toUpperCase() : '-'}</td>
                                    <td>${cert.batch_number || '-'}</td>
                                    <td>${startDate}</td>
                                    <td>${expiredDate}</td>
                                    <td>${cert.docter || '-'}</td>
                                </tr>
                            `;
                        });
                        
                        $("#certificate-table-body").html(certificateRows);
                    } else {
                        $("#certificate-table-body").html(`
                            <tr>
                                <td colspan="5" class="text-center">Data sertifikat tidak tersedia</td>
                            </tr>
                        `);
                    }
                    
                } else {
                    console.error('Response not successful:', res);
                    showNotFound();
                }
            },
            
            error: function(xhr, status, error) {
                console.error('Error fetching certificate:', error);
                console.error('Status:', status);
                console.error('Response Text:', xhr.responseText);
                
                if (status === 'timeout') {
                    $("#result-block").html(`
                        <div class="alert alert-danger">
                            <h4><i class="fa fa-times-circle"></i> Request Timeout</h4>
                            <p>Permintaan memakan waktu terlalu lama. Silakan coba lagi.</p>
                        </div>
                    `).slideDown(400);
                } else if (xhr.status === 404) {
                    showNotFound();
                } else {
                    $("#result-block").html(`
                        <div class="alert alert-danger">
                            <h4><i class="fa fa-times-circle"></i> Terjadi Kesalahan</h4>
                            <p>Terjadi error pada server. Silakan coba lagi.</p>
                        </div>
                    `).slideDown(400);
                }
            }
        });
    }

    // ============================================
    // INITIALIZE DOCUMENT TYPES DROPDOWN
    // ============================================
    
    const documentTypes = [
        { value: '', text: '--Pilih--' },
        { value: 'icv', text: 'ICV' },
        { value: 'icv_haji', text: 'ICV Haji' },
        { value: 'phqc', text: 'PHQC' },
        { value: 'izin_karantina_cop', text: 'Izin Karantina COP' },
        { value: 'buku_kesehatan_kapal', text: 'Buku Kesehatan Kapal' },
        { value: 'sertifikat_sanitasi_kapal', text: 'Sertifikat Sanitasi Kapal (SSCEC, SSCC)' },
        { value: 'pengujian_kesehatan', text: 'Pengujian Kesehatan' },
        { value: 'pengawasan_obat_alkes', text: 'Pengawasan Obat-obatan dan Alkes Kapal' },
        { value: 'pengawasan_kualitas_air', text: 'Pengawasan Kualitas Air' },
        { value: 'sertifikat_laik_terbang', text: 'Sertifikat Laik Terbang' },
        { value: 'higienis_jasa_boga', text: 'Higienis Jasa Boga' },
        { value: 'sertifikat_sanitasi_sailing', text: 'Sertifikat Sanitasi Kapal Sailing Permit' },
        { value: 'izin_lalu_lintas_jenazah', text: 'Izin Lalu Lintas Jenazah' },
        { value: 'izin_lalu_lintas_orang_sakit', text: 'Izin Lalu Lintas Orang Sakit' },
        { value: 'health_certificate', text: 'Health Certificate' },
        { value: 'kontraindikasi', text: 'Kontraindikasi' }
    ];

    // Populate dropdown if empty
    if ($("#jenis_dokumen option").length <= 1) {
        $("#jenis_dokumen").html('');
        documentTypes.forEach(function(doc) {
            const selected = doc.value === 'icv' ? 'selected' : '';
            $("#jenis_dokumen").append(`<option value="${doc.value}" ${selected}>${doc.text}</option>`);
        });
    }

    // ============================================
    // SEARCH HANDLER
    // ============================================
    
    function handleSearch() {
        const jenisDoc = $("#jenis_dokumen").val();
        const docNumber = $("#no_dokumen").val().trim();
        
        if (!jenisDoc) {
            alert("Silakan pilih jenis dokumen terlebih dahulu");
            $("#jenis_dokumen").focus();
            return false;
        }
        
        if (!docNumber) {
            alert("Silakan masukkan nomor dokumen terlebih dahulu");
            $("#no_dokumen").focus();
            return false;
        }

        const config = documentTypeConfig[jenisDoc];
        
        if (!config || !config.available) {
            showNotFound();
            return false;
        }

        if (jenisDoc === 'icv') {
            loadCertificate(docNumber);
        } else {
            showNotFound();
        }
        
        return true;
    }

    // ============================================
    // EVENT HANDLERS
    // ============================================
    
    $("#btn_cari").on("click", function(e) {
        e.preventDefault();

        const $btn = $(this);
        const $icon = $btn.find('i');
        
        if ($icon.hasClass('fa-spin')) {
            return false;
        }

        const jenis = $("#jenis_dokumen").val();
        const nomor = $("#no_dokumen").val().trim();

        if (!jenis || !nomor) {
            alert("Silakan isi semua kolom terlebih dahulu.");
            return false;
        }

        $btn.prop('disabled', true);
        $icon.removeClass('fa-search').addClass('fa-refresh fa-spin');

        $("#result-block").slideUp(400, function() {
            handleSearch();
            
            setTimeout(function() {
                $btn.prop('disabled', false);
                $icon.removeClass('fa-refresh fa-spin').addClass('fa-search');
            }, 300);
        });
    });

    // ============================================
    // ENTER KEY SUPPORT
    // ============================================
    
    $("#no_dokumen").on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $("#btn_cari").click();
        }
    });

    // ============================================
    // AUTO LOAD IF URL PARAMETER EXISTS
    // ============================================
    
    if (noDocument) {
        console.log('Auto-loading certificate for document:', noDocument);
        
        setTimeout(function() {
            loadCertificate(noDocument);
        }, 500);
    }

    console.log('Document Check Module Loaded Successfully');
});
</script>
</body>

</html>
