<?php
require_once __DIR__ . '/includes/auth.php';

// Cek session
if (!is_logged_in()) {
    header("Location: login.html");
    exit();
}

$user = get_logged_in_user();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bisnis | Dashboard</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-token" content="ZUUgdPCqfPrtuBYr19MvXEIVH9uxeBgKs0dGf6CQ">
    <link rel="stylesheet" href="/template/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/template/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="/template/bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="/template/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="/template/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="/template/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="/template/dist/css/custom.css?v=2">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <header class="main-header">
            <a href="/dashboard.php" class="logo">
                <span class="logo-mini"><b>BIS</b></span>
                <span class="logo-lg"><b>Bisnis</b></span>
            </a>
            <nav class="navbar navbar-static-top">
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <span class="user-name"><?php echo htmlspecialchars($user['name']); ?></span>
                            </a>
                            <ul class="dropdown-menu" style="width: 50px">
                                <li class="user-footer" style="padding: 5px">
                                    <a href="#" id="logout-btn" class="btn btn-default btn-flat text-primary"
                                        style="color: black;">Sign out</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        <aside class="main-sidebar">
            <section class="sidebar">
                <ul class="sidebar-menu" data-widget="tree">
                    <li class="header">MAIN NAVIGATION</li>
                    <li class="active">
                        <a href="/dashboard.php"><i class="fa fa-home"></i> <span>Beranda</span></a>
                    </li>
                    <li>
                       <a href="/dashboard/type/document.php"><i class="fa fa-file-text"></i> <span>Tipe dokumen</span></a>
                    </li>
                    <li>
                        <a href="/dashboard/biodata.php"><i class="fa fa-id-card"></i> <span>Biodata</span></a>
                    </li>
                    <li>
                        <a href="/dashboard/certificate.php"><i class="fa fa-shield"></i> <span>Sertifikat Vaksin</span></a>
                    </li>
                </ul>
            </section>
        </aside>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Dashboard</h1>
                <ol class="breadcrumb">
                    <li><a href="/dashboard.php">Home</a></li>
                    <li class="active">Dashboard</li>
                </ol>
            </section>
            <section class="content">
                <!-- Welcome Section -->
                <div class="box box-default">
                    <div class="box-body">
                        <h3 class="bold" style="margin-top: 5px; margin-bottom: 5px; font-weight: 700;">
                            Selamat Datang Kembali, <span id="welcome-name" class="text-primary"><?php echo htmlspecialchars($user['name']); ?></span>! 👋
                        </h3>
                        <p class="text-muted" style="margin-bottom: 0;">Berikut adalah ringkasan aktivitas pembuatan data pada sistem Bisnis.</p>
                    </div>
                </div>

                <!-- Summary Stats Widgets -->
                <div class="summary-widget-container">
                    <div class="summary-card">
                        <div class="summary-card-info">
                            <h4>Biodata Hari Ini</h4>
                            <div class="count" id="count-biodata-today">-</div>
                        </div>
                        <div class="summary-card-icon blue">
                            <i class="fa fa-id-card"></i>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-card-info">
                            <h4>Sertifikat Hari Ini</h4>
                            <div class="count" id="count-certs-today">-</div>
                        </div>
                        <div class="summary-card-icon emerald">
                            <i class="fa fa-shield"></i>
                        </div>
                    </div>
                </div>

                <!-- Daily Summary Table -->
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bar-chart" style="margin-right: 8px; color: var(--primary-color);"></i> Rekapitulasi Pembuatan Data Harian</h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="summaryTable">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">No</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Jumlah Biodata Baru</th>
                                        <th class="text-center">Jumlah Sertifikat Baru</th>
                                        <th class="text-center" style="font-weight: 700;">Total Input</th>
                                    </tr>
                                </thead>
                                <tbody id="summaryTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted" style="padding: 30px !important;">
                                            <i class="fa fa-spinner fa-spin fa-2x" style="margin-bottom: 10px; display: block; color: var(--primary-color);"></i>
                                            Memuat rekapan harian...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
            
            <script>
                $(document).ready(function () {
                    // Load daily summary data
                    loadDailySummary();
                });

                function loadDailySummary() {
                    $.ajax({
                        url: '/api/dashboard/summary',
                        type: 'GET',
                        dataType: 'json',
                        success: function (response) {
                            if (response.success && response.data) {
                                renderSummary(response.data);
                            } else {
                                showErrorSummary();
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error loading summary:', error);
                            showErrorSummary();
                        }
                    });
                }

                function renderSummary(data) {
                    const todayStr = new Date().toISOString().split('T')[0];
                    let todayBioCount = 0;
                    let todayCertCount = 0;

                    let html = '';
                    if (data.length === 0) {
                        html = `<tr><td colspan="5" class="text-center text-muted" style="padding: 20px !important;">Belum ada data yang tercatat.</td></tr>`;
                    } else {
                        data.forEach(function (item, index) {
                            if (item.date === todayStr) {
                                todayBioCount = item.biodata;
                                todayCertCount = item.certificates;
                            }

                            // Format date to local Indonesian format
                            const formattedDate = formatIndonesianDate(item.date);
                            const totalInput = item.biodata + item.certificates;

                            html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td style="font-weight: 600;">${formattedDate}</td>
                                    <td class="text-center"><span class="badge bg-blue" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: var(--primary-color) !important;">${item.biodata} data</span></td>
                                    <td class="text-center"><span class="badge bg-teal" style="font-size: 12px; padding: 5px 10px; border-radius: 4px; background-color: var(--success-color) !important;">${item.certificates} data</span></td>
                                    <td class="text-center" style="font-weight: 700; color: var(--primary-color);">${totalInput} data</td>
                                </tr>
                            `;
                        });
                    }

                    // Set Today Counts
                    $('#count-biodata-today').text(todayBioCount);
                    $('#count-certs-today').text(todayCertCount);

                    // Set Table Body
                    $('#summaryTableBody').html(html);
                }

                function showErrorSummary() {
                    $('#count-biodata-today').text('Error');
                    $('#count-certs-today').text('Error');
                    $('#summaryTableBody').html(`
                        <tr>
                            <td colspan="5" class="text-center text-danger" style="padding: 20px !important;">
                                <i class="fa fa-exclamation-triangle" style="margin-right: 5px;"></i> Gagal memuat data rekapan harian.
                            </td>
                        </tr>
                    `);
                }

                function formatIndonesianDate(dateStr) {
                    if (!dateStr) return '-';
                    const months = [
                        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                    ];
                    const parts = dateStr.split('-');
                    if (parts.length === 3) {
                        const day = parseInt(parts[2]);
                        const month = months[parseInt(parts[1]) - 1];
                        const year = parts[0];
                        return `${day} ${month} ${year}`;
                    }
                    return dateStr;
                }
            </script>
        </div>

        <footer class="main-footer">
            <strong>Copyright &copy; 2025 <a>Bisnis</a>.</strong> All rights reserved.
        </footer>
        <div class="control-sidebar-bg"></div>
    </div>

    <script src="/template/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="/template/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/template/bower_components/fastclick/lib/fastclick.js"></script>
    <script src="/template/dist/js/adminlte.min.js"></script>
    <script src="/template/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="/template/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="/assets/js/pjax.js"></script>
</body>

</html>