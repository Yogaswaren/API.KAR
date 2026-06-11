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
    <title>Bisnis | Biodata</title>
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
                    <li class="active">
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
                <h1>Biodata</h1>
                <ol class="breadcrumb">
                    <li><a href="/dashboard.php">Home</a></li>
                    <li class="active">Biodata</li>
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
                            <table id="biodataTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No Document</th>
                                        <th>Nama Pasien</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Tipe Dokumen</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="box-footer"></div>
                </div>

                <!-- Modal Add/Edit -->
                <div class="modal fade" id="biodataModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title" id="modalTitle">Tambah Biodata</h4>
                            </div>
                            <form id="biodataForm">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="no_document">No Document <span class="text-red">*</span></label>
                                                <input type="text" class="form-control" id="no_document" name="no_document" required>
                                                <span class="help-block text-red" id="no_document_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="patient_name">Nama Pasien <span class="text-red">*</span></label>
                                                <input type="text" class="form-control" id="patient_name" name="patient_name" required>
                                                <span class="help-block text-red" id="patient_name_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date_of_birth">Tanggal Lahir <span class="text-red">*</span></label>
                                                <input type="text" class="form-control" id="date_of_birth" name="date_of_birth" placeholder="dd/mm/yyyy" required>
                                                <span class="help-block text-red" id="date_of_birth_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="nationality_doc">Dokumen Kebangsaan <span class="text-red">*</span></label>
                                                <input type="text" class="form-control" id="nationality_doc" name="nationality_doc" required>
                                                <span class="help-block text-red" id="nationality_doc_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="id_type_document">Tipe Dokumen <span class="text-red">*</span></label>
                                                <select class="form-control" id="id_type_document" name="id_type_document" required>
                                                    <option value="">Pilih Tipe Dokumen</option>
                                                </select>
                                                <span class="help-block text-red" id="id_type_document_error"></span>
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
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true
                });

                let biodataTable;
                let currentId = null;
                let isEdit = false;

                $(document).ready(function() {
                    // Destroy any existing datatable first to prevent duplicate initialization warnings
                    if ($.fn.DataTable.isDataTable('#biodataTable')) {
                        $('#biodataTable').DataTable().destroy();
                    }

                    biodataTable = $('#biodataTable').DataTable({
                        processing: true,
                        ajax: {
                            url: "/api/dashboard/biodata",
                            type: "GET",
                            dataSrc: function(json) {
                                console.log("Data received:", json);
                                if (json.success && json.data) {
                                    return json.data;
                                }
                                return [];
                            },
                            error: function(xhr, error, thrown) {
                                console.error('DataTables Error:', xhr.status, xhr.responseText);
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Gagal memuat data: ' + xhr.status
                                });
                            }
                        },
                        columns: [
                            {
                                data: null,
                                render: function(data, type, row, meta) {
                                    return meta.row + 1;
                                },
                                orderable: false
                            },
                            { data: 'no_document' },
                            { data: 'patient_name' },
                            {
                                data: 'date_of_birth',
                                render: function(data) {
                                    if (!data) return '-';
                                    return new Date(data).toLocaleDateString('id-ID');
                                }
                            },
                            {
                                data: 'id_type_document',
                                render: function(data) {
                                    return data ? data : '-';
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, row) {
                                    return `
                                        <button class="btn btn-sm btn-info btn-view text-black" data-id="${row.no_document}">
                                            <i class="fa fa-eye"></i> View
                                        </button>
                                        <button class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    `;
                                },
                                orderable: false
                            }
                        ]
                    });

                    loadTypeDocuments();

                    $('#btnAdd').off('click').on('click', function() {
                        resetForm();
                        isEdit = false;
                        currentId = null;
                        $('#modalTitle').text('Tambah Biodata');
                        $('#biodataModal').modal('show');
                    });

                    $(document).off('click', '.btn-view').on('click', '.btn-view', function() {
                        const noDocument = $(this).data('id');
                        window.open(`/icv/${noDocument}`, '_blank');
                    });

                    $(document).off('click', '.btn-edit').on('click', '.btn-edit', function() {
                        const id = $(this).data('id');
                        editBiodata(id);
                    });

                    $(document).off('click', '.btn-delete').on('click', '.btn-delete', function() {
                        const id = $(this).data('id');
                        deleteBiodata(id);
                    });

                    $('#biodataForm').off('submit').on('submit', function(e) {
                        e.preventDefault();
                        saveBiodata();
                    });
                });

                function loadTypeDocuments() {
                    $.get("/api/dashboard/type/document")
                        .done(function(response) {
                            if (response.success) {
                                let options = '<option value="">Pilih Tipe Dokumen</option>';
                                response.data.forEach(function(item) {
                                    options += `<option value="${item.id}">${item.name}</option>`;
                                });
                                $('#id_type_document').html(options);
                            }
                        });
                }

                function resetForm() {
                    $('#biodataForm')[0].reset();
                    clearErrors();
                }

                function clearErrors() {
                    $('.help-block').text('');
                    $('.form-group').removeClass('has-error');
                }

                function showErrors(errors) {
                    clearErrors();
                    for (let field in errors) {
                        $('#' + field + '_error').text(errors[field][0]);
                        $('#' + field).closest('.form-group').addClass('has-error');
                    }
                }

                // ============================================
                // 📅 DATE FORMAT HELPER FUNCTIONS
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
                    
                    const d = new Date(dateStr + 'T00:00:00');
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

                // Auto-format on input blur
                $(document).off('blur', '#date_of_birth').on('blur', '#date_of_birth', function() {
                    const val = $(this).val().trim();
                    if (val) {
                        const dbFormat = formatToDatabase(val);
                        const displayFormat = formatToDisplay(dbFormat);
                        $(this).val(displayFormat);
                        console.log(`Auto-format: ${val} → ${dbFormat} → ${displayFormat}`);
                    }
                });

                function editBiodata(id) {
                    $.get(`/api/dashboard/biodata?id=${id}`)
                        .done(function(response) {
                            if (response.success) {
                                const data = response.data;
                                isEdit = true;
                                currentId = id;
                                $('#modalTitle').text('Edit Biodata');

                                $('#no_document').val(data.no_document);
                                $('#patient_name').val(data.patient_name);
                                
                                // Convert database date to display format
                                $('#date_of_birth').val(data.date_of_birth ? formatToDisplay(data.date_of_birth) : '');
                                
                                $('#nationality_doc').val(data.nationality_doc);
                                $('#id_type_document').val(data.id_type_document);

                                $('#biodataModal').modal('show');
                            }
                        })
                        .fail(function() {
                            Toast.fire({
                                icon: 'error',
                                title: 'Gagal mengambil data biodata'
                            });
                        });
                }

                function saveBiodata() {
                    // Temporarily convert display date to database format for serialization
                    const displayDate = $('#date_of_birth').val();
                    if (displayDate) {
                        $('#date_of_birth').val(formatToDatabase(displayDate));
                    }
                    
                    const formData = $('#biodataForm').serialize();
                    
                    // Restore display date value in input field immediately after serialization
                    $('#date_of_birth').val(displayDate);
                    
                    let url = "/api/dashboard/biodata";
                    let method = 'POST';
                    
                    if (isEdit) {
                        url = `/api/dashboard/biodata?id=${currentId}`;
                        method = 'PUT';
                    }

                    // Snappy UI: Hide modal immediately and show saving state
                    $('#biodataModal').modal('hide');
                    Toast.fire({
                        icon: 'info',
                        title: 'Menyimpan data...',
                        timer: 1000,
                        showConfirmButton: false
                    });

                    $.ajax({
                        url: url,
                        type: method,
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                biodataTable.ajax.reload(null, false);
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message || 'Data berhasil disimpan!'
                                });
                            }
                        },
                        error: function(xhr) {
                            // Re-open modal on validation error so user doesn't lose inputs
                            $('#biodataModal').modal('show');
                            if (xhr.status === 422) {
                                const response = JSON.parse(xhr.responseText);
                                showErrors(response.data);
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Periksa kembali inputan Anda.'
                                });
                            } else {
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Terjadi kesalahan saat menyimpan data'
                                });
                            }
                        }
                    });
                }

                function deleteBiodata(id) {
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
                                url: `/api/dashboard/biodata?id=${id}`,
                                type: 'DELETE',
                                success: function(response) {
                                    if (response.success) {
                                        biodataTable.ajax.reload(null, false);
                                        Toast.fire({
                                            icon: 'success',
                                            title: response.message || 'Data berhasil dihapus!'
                                        });
                                    }
                                },
                                error: function() {
                                    Toast.fire({
                                        icon: 'error',
                                        title: 'Gagal menghapus data biodata'
                                    });
                                }
                            });
                        }
                    });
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
</html></html>