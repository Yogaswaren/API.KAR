<?php
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in()) {
    header("Location: ../login.html");
    exit();
}

$user = get_logged_in_user();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bisnis | Sertifikat Vaksin</title>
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
    <style>
        .cert-success-popup .swal2-html-container {
            text-align: left !important;
        }
        .cert-success-popup .input-group {
            display: flex;
            width: 100%;
        }
        .cert-success-popup .input-group input {
            flex: 1;
        }
        .cert-success-popup .input-group-btn {
            display: flex;
        }
        .cert-success-popup .btn-action {
            margin: 5px;
            min-width: 120px;
        }
    </style>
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
                                    <a href="#" id="logout-btn" class="btn btn-default btn-flat text-primary" style="color: black;">Sign out</a>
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
                    <li>
                        <a href="/dashboard.php"><i class="fa fa-home"></i> <span>Beranda</span></a>
                    </li>
                    <li>
                        <a href="/dashboard/type/document.php"><i class="fa fa-file-text"></i> <span>Tipe dokumen</span></a>
                    </li>
                    <li>
                        <a href="/dashboard/biodata.php"><i class="fa fa-id-card"></i> <span>Biodata</span></a>
                    </li>
                    <li class="active">
                        <a href="/dashboard/certificate.php"><i class="fa fa-shield"></i> <span>Sertifikat Vaksin</span></a>
                    </li>
                </ul>
            </section>
        </aside>
        
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Sertifikat Vaksin</h1>
                <ol class="breadcrumb">
                    <li><a href="/dashboard.php">Home</a></li>
                    <li class="active">Sertifikat Vaksin</li>
                </ol>
            </section>
            
            <section class="content">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-primary" id="btnAdd">
                                <i class="fa fa-plus"></i> Add
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="certificateTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Pasien</th>
                                        <th>Nama Vaksin</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Dokter</th>
                                        <th>No Batch</th>
                                        <th>Tanggal Kadaluarsa</th>
                                        <th>Booster Berikutnya</th>
                                        <th>Target Penyakit</th>
                                        <th>Link Sertifikat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="certificateModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title" id="modalTitle">Tambah Sertifikat Vaksin</h4>
                            </div>
                            <form id="certificateForm">
                                <input type="hidden" id="certificate_id" name="certificate_id">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="id_biodata">Pasien <span class="text-red">*</span></label>
                                                <select class="form-control" id="id_biodata" name="id_biodata" required style="width: 100%;">
                                                    <option value="">Pilih Pasien</option>
                                                </select>
                                                <span class="help-block text-red" id="id_biodata_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="vaccine_name">Nama Vaksin</label>
                                                <input type="text" class="form-control" id="vaccine_name" name="vaccine_name">
                                                <span class="help-block text-red" id="vaccine_name_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="start_date">Tanggal Mulai <span class="text-red">*</span></label>
                                                <input type="text" class="form-control" id="start_date" name="start_date" placeholder="dd/mm/yyyy" required>
                                                <span class="help-block text-red" id="start_date_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="docter">Dokter</label>
                                                <input type="text" class="form-control" id="docter" name="docter">
                                                <span class="help-block text-red" id="docter_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="batch_number">Nomor Batch</label>
                                                <input type="text" class="form-control" id="batch_number" name="batch_number">
                                                <span class="help-block text-red" id="batch_number_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="expired_date">Tanggal Kadaluarsa</label>
                                                <input type="text" class="form-control" id="expired_date" name="expired_date" placeholder="dd/mm/yyyy">
                                                <span class="help-block text-red" id="expired_date_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="next_booster">Booster Berikutnya</label>
                                                <input type="text" class="form-control" id="next_booster" name="next_booster" placeholder="dd/mm/yyyy">
                                                <span class="help-block text-red" id="next_booster_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="dease_target">Target Penyakit</label>
                                                <input type="text" class="form-control" id="dease_target" name="dease_target">
                                                <span class="help-block text-red" id="dease_target_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            
            <script>
                // FIXED: BASE_URL tanpa path tambahan
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true
                });

                const BASE_URL = window.location.origin;
                let certificateTable;
                let currentId = null;
                let isEdit = false;

                $(document).ready(function() {
                    initDataTable();
                    initSelect2();
                    initEventHandlers();
                });

                function initDataTable() {
                    // Destroy any existing datatable first to prevent duplicate initialization warnings
                    if ($.fn.DataTable.isDataTable('#certificateTable')) {
                        $('#certificateTable').DataTable().destroy();
                    }

                    certificateTable = $('#certificateTable').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: function(data, callback) {
                            const page = Math.floor(data.start / data.length) + 1;
                            $.ajax({
                                url: BASE_URL + "/api/dashboard/certificate",
                                type: "GET",
                                data: {
                                    is_compress: true,
                                    search: data.search.value,
                                    page: page,
                                    per_page: data.length === -1 ? 999999 : data.length
                                },
                                success: function(res) {
                                    if (res.success) {
                                        callback({
                                            data: res.data.data || res.data,
                                            recordsTotal: res.data.total || 0,
                                            recordsFiltered: res.data.total || 0
                                        });
                                    } else {
                                        callback({data: [], recordsTotal: 0, recordsFiltered: 0});
                                    }
                                },
                                error: function(xhr) {
                                    console.error('Error loading data:', xhr);
                                    callback({data: [], recordsTotal: 0, recordsFiltered: 0});
                                }
                            });
                        },
                        columns: [
                            {data: null, render: (d, t, r, m) => m.row + m.settings._iDisplayStart + 1, orderable: false},
                            {data: 'biodata', render: d => d ? d.patient_name : '-'},
                            {data: 'vaccine_name', render: d => d || '-'},
                            {data: 'start_date', render: d => d ? formatToDisplay(d) : '-'},
                            {data: 'docter', render: d => d || '-'},
                            {data: 'batch_number', render: d => d || '-'},
                            {data: 'expired_date', render: d => d ? formatToDisplay(d) : '-'},
                            {data: 'next_booster', render: d => d ? formatToDisplay(d) : '-'},
                            {data: 'dease_target', render: d => d || '-'},
                            {
                                data: null,
                                render: function(d, t, r) {
                                    const noDoc = r.biodata ? r.biodata.no_document : '';
                                    if (noDoc) {
                                        const certLink = BASE_URL + `/welcome/check_document.php?no_document=${noDoc}`;
                                        return `
                                            <a href="${certLink}" target="_blank" class="btn btn-sm btn-info" title="Lihat Sertifikat">
                                                <i class="fa fa-external-link"></i> Lihat
                                            </a>
                                            <button class="btn btn-sm btn-default btn-copy-link" data-link="${certLink}" title="Salin Link">
                                                <i class="fa fa-copy"></i>
                                            </button>
                                        `;
                                    }
                                    return '-';
                                },
                                orderable: false
                            },
                            {
                                data: null,
                                render: function(d, t, r) {
                                    const noDoc = r.biodata ? r.biodata.no_document : '';
                                    const patientName = r.biodata ? r.biodata.patient_name : '';
                                    return `
                                        <button class="btn btn-sm btn-success btn-download-pdf" data-no-doc="${noDoc}" data-patient="${patientName}" title="Download PDF">
                                            <i class="fa fa-file-pdf-o"></i> PDF
                                        </button>
                                        <button class="btn btn-sm btn-warning btn-edit" data-id="${r.id}">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger btn-delete" data-id="${r.id}">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    `;
                                },
                                orderable: false
                            }
                        ],
                        order: [[0, 'asc']],
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "Semua"]],
                        language: {
                            processing: "Memuat data...",
                            search: "Cari:",
                            lengthMenu: "Tampilkan _MENU_ data",
                            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                            infoEmpty: "Tidak ada data",
                            infoFiltered: "(disaring dari _MAX_ total data)",
                            zeroRecords: "Tidak ada data yang cocok",
                            emptyTable: "Tidak ada data tersedia",
                            paginate: {first: "Pertama", previous: "Sebelumnya", next: "Selanjutnya", last: "Terakhir"}
                        }
                    });
                }

                function initSelect2() {
                    $('#id_biodata').select2({
                        placeholder: "Pilih Pasien",
                        allowClear: true,
                        width: '100%',
                        ajax: {
                            url: BASE_URL + "/api/dashboard/biodata",
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                return {
                                    search: params.term || "",
                                    page: params.page || 1,
                                    per_page: 10
                                };
                            },
                            processResults: function(res) {
                                console.log('Biodata response:', res);
                                if (res.success && res.data) {
                                    return {
                                        results: $.map(res.data, function(item) {
                                            return {
                                                id: item.id,
                                                text: item.patient_name + " - " + item.no_document
                                            };
                                        })
                                    };
                                }
                                return {results: []};
                            },
                            cache: true
                        },
                        minimumInputLength: 0
                    });
                }

                function initEventHandlers() {
                    $('#btnAdd').off('click').on('click', function() {
                        resetForm();
                        $('#modalTitle').text('Tambah Sertifikat Vaksin');
                        $('#certificateModal').modal('show');
                    });

                    $(document).off('click', '.btn-download-pdf').on('click', '.btn-download-pdf', function() {
                        const noDoc = $(this).data('no-doc');
                        const patientName = $(this).data('patient');
                        if (noDoc) {
                            const certLink = BASE_URL + `/welcome/check_document.php?no_document=${noDoc}`;
                            printCertificatePDF(certLink, noDoc, patientName);
                        } else {
                            Toast.fire({icon: 'error', title: 'No. Dokumen tidak ditemukan'});
                        }
                    });

                    $(document).off('click', '.btn-copy-link').on('click', '.btn-copy-link', function() {
                        copyToClipboard($(this).data('link'));
                    });

                    $(document).off('click', '.btn-edit').on('click', '.btn-edit', function() {
                        editCertificate($(this).data('id'));
                    });
                    
                    $(document).off('click', '.btn-delete').on('click', '.btn-delete', function() {
                        deleteCertificate($(this).data('id'));
                    });

                    $('#certificateForm').off('submit').on('submit', function(e) {
                        e.preventDefault();
                        saveCertificate();
                    });
                }

                function deleteCertificate(id) {
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Toast.fire({
                                icon: 'info',
                                title: 'Menghapus data...',
                                timer: 800,
                                showConfirmButton: false
                            });

                            $.ajax({
                                url: BASE_URL + `/api/dashboard/certificate/${id}`,
                                type: 'DELETE',
                                success: function(response) {
                                    if (response.success) {
                                        certificateTable.ajax.reload(null, false);
                                        Toast.fire({icon: 'success', title: response.message || 'Data berhasil dihapus!'});
                                    }
                                },
                                error: function(xhr) {
                                    console.error('Delete error:', xhr);
                                    Toast.fire({icon: 'error', title: 'Gagal menghapus data'});
                                }
                            });
                        }
                    });
                }

                function resetForm() {
                    $('#certificateForm')[0].reset();
                    $('#certificate_id').val('');
                    $('#id_biodata').val(null).trigger('change');
                    $('.help-block').text('');
                    $('.form-group').removeClass('has-error');
                    isEdit = false;
                    currentId = null;
                }

                function copyToClipboard(text) {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text).then(() => {
                            Swal.fire({icon: 'success', title: 'Link Disalin!', timer: 1500, showConfirmButton: false, toast: true, position: 'top-end'});
                        });
                    }
                }

                window.printCertificatePDF = function(certLink, noDocument, patientName) {
                    Swal.fire({title: 'Mencetak PDF...', allowOutsideClick: false, didOpen: () => Swal.showLoading()});
                    window.open(certLink, '_blank');
                    setTimeout(() => Swal.close(), 1000);
                }

                // ============================================
                // ✅ DATE FORMAT FUNCTIONS
                // ============================================

                function getOrdinalSuffix(day) {
                    if (day === 1 || day === 21 || day === 31) return 'st';
                    if (day === 2 || day === 22) return 'nd';
                    if (day === 3 || day === 23) return 'rd';
                    return 'th';
                }

                function formatToDisplay(dateStr) {
                    if (!dateStr) return '';
                    
                    const match = dateStr.match(/^(\d{4})-(\d{2})-(\d{2})/);
                    if (match) {
                        const year = parseInt(match[1]);
                        const month = parseInt(match[2]) - 1; // 0-indexed
                        const day = parseInt(match[3]);
                        
                        const suffix = getOrdinalSuffix(day);
                        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                                           'July', 'August', 'September', 'October', 'November', 'December'];
                        
                        return `${day}${suffix} ${monthNames[month]} ${year}`;
                    }
                    
                    const d = new Date(dateStr + 'T00:00:00'); // Tambahkan waktu untuk menghindari UTC shift
                    if (isNaN(d)) return dateStr;
                    
                    const day = d.getDate();
                    const suffix = getOrdinalSuffix(day);
                    const month = d.toLocaleString('en-US', { month: 'long' });
                    const year = d.getFullYear();
                    
                    return `${day}${suffix} ${month} ${year}`;
                }

                function formatToDatabase(displayStr) {
                    if (!displayStr) return '';
                    
                    if (/^\d{4}-\d{2}-\d{2}$/.test(displayStr)) {
                        return displayStr;
                    }
                    
                    const match = displayStr.match(/(\d{1,2})(st|nd|rd|th)?\s+(\w+)\s+(\d{4})/i);
                    if (match) {
                        const day = match[1].padStart(2, '0');
                        const monthName = match[3];
                        const year = match[4];
                        
                        const months = {
                            'january': '01', 'february': '02', 'march': '03', 'april': '04',
                            'may': '05', 'june': '06', 'july': '07', 'august': '08',
                            'september': '09', 'october': '10', 'november': '11', 'december': '12'
                        };
                        
                        const month = months[monthName.toLowerCase()];
                        if (month) {
                            return `${year}-${month}-${day}`;
                        }
                    }
                    
                    const dmyMatch = displayStr.match(/(\d{1,2})\/(\d{1,2})\/(\d{4})/);
                    if (dmyMatch) {
                        const day = dmyMatch[1].padStart(2, '0');
                        const month = dmyMatch[2].padStart(2, '0');
                        const year = dmyMatch[3];
                        return `${year}-${month}-${day}`;
                    }
                    
                    return displayStr;
                }

                // Auto-format saat user selesai input
                $(document).off('blur', '#start_date, #expired_date, #next_booster').on('blur', '#start_date, #expired_date, #next_booster', function() {
                    const val = $(this).val().trim();
                    if (val) {
                        const dbFormat = formatToDatabase(val);
                        const displayFormat = formatToDisplay(dbFormat);
                        $(this).val(displayFormat);
                        console.log(`Auto-format: ${val} → ${dbFormat} → ${displayFormat}`);
                    }
                });

                function editCertificate(id) {
                    $.ajax({
                        url: BASE_URL + `/api/dashboard/certificate?id=${id}`,
                        type: 'GET',
                        success: function(response) {
                            if (response.success && response.data) {
                                const data = response.data;
                                isEdit = true;
                                currentId = id;
                                $('#certificate_id').val(id);
                                $('#modalTitle').text('Edit Sertifikat Vaksin');

                                if (data.biodata && data.biodata.id) {
                                    const biodataText = data.biodata.patient_name + " - " + data.biodata.no_document;
                                    const option = new Option(biodataText, data.biodata.id, true, true);
                                    $('#id_biodata').append(option).trigger('change');
                                }

                                $('#vaccine_name').val(data.vaccine_name || '');
                                $('#docter').val(data.docter || '');
                                $('#batch_number').val(data.batch_number || '');
                                $('#dease_target').val(data.dease_target || '');
                                
                                $('#start_date').val(data.start_date ? formatToDisplay(data.start_date) : '');
                                $('#expired_date').val(data.expired_date ? formatToDisplay(data.expired_date) : '');
                                $('#next_booster').val(data.next_booster ? formatToDisplay(data.next_booster) : '');

                                $('.help-block').text('');
                                $('.form-group').removeClass('has-error');
                                $('#certificateModal').modal('show');
                            }
                        },
                        error: function(xhr) {
                            console.error('Edit error:', xhr);
                            Swal.fire({icon: 'error', title: 'Error!', text: 'Gagal mengambil data'});
                        }
                    });
                }

                function saveCertificate() {
                    $('.help-block').text('');
                    $('.form-group').removeClass('has-error');

                    const biodataId = $('#id_biodata').val();
                    const startDate = $('#start_date').val();
                    
                    if (!biodataId) {
                        $('#id_biodata_error').text('Pasien harus dipilih');
                        $('#id_biodata').closest('.form-group').addClass('has-error');
                        return;
                    }
                    
                    if (!startDate) {
                        $('#start_date_error').text('Tanggal mulai harus diisi');
                        $('#start_date').closest('.form-group').addClass('has-error');
                        return;
                    }

                    const formData = new FormData($('#certificateForm')[0]);
                    
                    // Konversi tanggal display → database
                    const dateFields = ['start_date', 'expired_date', 'next_booster'];
                    dateFields.forEach(field => {
                        const displayValue = $(`#${field}`).val();
                        if (displayValue) {
                            const dbValue = formatToDatabase(displayValue);
                            formData.set(field, dbValue);
                        }
                    });

                    // Snappy UI: Close modal immediately and show saving state
                    $('#certificateModal').modal('hide');
                    Toast.fire({
                        icon: 'info',
                        title: 'Menyimpan data...',
                        timer: 1000,
                        showConfirmButton: false
                    });

                    const url = isEdit ? BASE_URL + `/api/dashboard/certificate/${currentId}` : BASE_URL + "/api/dashboard/certificate";
                    const method = isEdit ? 'PUT' : 'POST';

                    let ajaxData;
                    let ajaxContentType;
                    
                    if (method === 'PUT') {
                        const params = new URLSearchParams();
                        for (let [key, value] of formData.entries()) {
                            params.append(key, value);
                        }
                        ajaxData = params.toString();
                        ajaxContentType = 'application/x-www-form-urlencoded';
                    } else {
                        ajaxData = formData;
                        ajaxContentType = false;
                    }

                    $.ajax({
                        url: url,
                        type: method,
                        data: ajaxData,
                        processData: method === 'PUT',
                        contentType: ajaxContentType,
                        success: function(response) {
                            if (response.success) {
                                certificateTable.ajax.reload(null, false);
                                Toast.fire({
                                    icon: 'success', 
                                    title: response.message || 'Data berhasil disimpan!'
                                });
                            } else {
                                Toast.fire({
                                    icon: 'error', 
                                    title: response.message || 'Gagal menyimpan data'
                                });
                            }
                        },
                        error: function(xhr) {
                            // Reopen modal on error
                            $('#certificateModal').modal('show');
                            console.error('Save error:', xhr);
                            const errorMsg = xhr.responseJSON?.message || 'Gagal menyimpan data';
                            Toast.fire({icon: 'error', title: errorMsg});
                        }
                    });
                }
            </script>
        </div>
        
        <footer class="main-footer">
            <strong>Copyright &copy; 2025 <a>Bisnis</a>.</strong> All rights reserved.
        </footer>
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