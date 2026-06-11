<?php
require_once __DIR__ . '/../../includes/auth.php';

if (!is_logged_in()) {
    header("Location: ../../login.html");
    exit();
}

$user = get_logged_in_user();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bisnis | Tipe Dokumen</title>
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
                    <li class="active">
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
                <h1>Tipe Dokumen</h1>
                <ol class="breadcrumb">
                    <li><a href="/dashboard.php">Home</a></li>
                    <li class="active">Tipe Dokumen</li>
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
                            <table id="documentTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Dokumen</th>
                                        <th>Deskripsi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="documentModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title" id="modalTitle">Tambah Tipe Dokumen</h4>
                            </div>
                            <form id="documentForm">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="name">Nama Dokumen <span class="text-red">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                        <span class="help-block text-red" id="name_error"></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Deskripsi</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                        <span class="help-block text-red" id="description_error"></span>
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

                // Base URL - FIXED: Removed wrong path concatenation
                const BASE_URL = window.location.origin;
                const API_URL = BASE_URL + '/api/dashboard/type/document';
                
                let documentTable;
                let currentId = null;
                let isEdit = false;

                $(document).ready(function() {
                    // Destroy any existing datatable first to prevent duplicate initialization warnings
                    if ($.fn.DataTable.isDataTable('#documentTable')) {
                        $('#documentTable').DataTable().destroy();
                    }

                    // Initialize DataTable
                    documentTable = $('#documentTable').DataTable({
                        processing: true,
                        serverSide: false,
                        ajax: {
                            url: API_URL,
                            type: "GET",
                            dataSrc: function(json) {
                                console.log('API Response:', json);
                                if (json.success) {
                                    return json.data;
                                }
                                console.error('API Error:', json);
                                return [];
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX Error:', {xhr, status, error});
                                console.error('Response:', xhr.responseText);
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Gagal memuat data: ' + error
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
                            { data: 'name' },
                            { 
                                data: 'description',
                                render: function(data) {
                                    return data || '-';
                                }
                            },
                            {
                                data: null,
                                render: function(data, type, row) {
                                    return `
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

                    // Add button
                    $('#btnAdd').off('click').on('click', function() {
                        resetForm();
                        isEdit = false;
                        currentId = null;
                        $('#modalTitle').text('Tambah Tipe Dokumen');
                        $('#documentModal').modal('show');
                    });

                    // Edit button
                    $(document).off('click', '.btn-edit').on('click', '.btn-edit', function() {
                        const id = $(this).data('id');
                        editDocument(id);
                    });

                    // Delete button
                    $(document).off('click', '.btn-delete').on('click', '.btn-delete', function() {
                        const id = $(this).data('id');
                        deleteDocument(id);
                    });

                    // Form submit
                    $('#documentForm').off('submit').on('submit', function(e) {
                        e.preventDefault();
                        saveDocument();
                    });
                });

                function resetForm() {
                    $('#documentForm')[0].reset();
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

                function editDocument(id) {
                    $.get(API_URL + '?id=' + id)
                        .done(function(response) {
                            if (response.success) {
                                const data = response.data;
                                isEdit = true;
                                currentId = id;
                                $('#modalTitle').text('Edit Tipe Dokumen');
                                $('#name').val(data.name);
                                $('#description').val(data.description);
                                $('#documentModal').modal('show');
                            }
                        })
                        .fail(function(xhr) {
                            console.error('Edit error:', xhr);
                            Toast.fire({
                                icon: 'error',
                                title: 'Gagal mengambil data dokumen'
                            });
                        });
                }

                function saveDocument() {
                    const formData = $('#documentForm').serialize();
                    const url = isEdit ? (API_URL + '?id=' + currentId) : API_URL;
                    const method = isEdit ? 'PUT' : 'POST';

                    // Snappy UI: Close modal instantly and show saving state
                    $('#documentModal').modal('hide');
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
                                documentTable.ajax.reload();
                                Toast.fire({
                                    icon: 'success',
                                    title: response.message || 'Data berhasil disimpan!'
                                });
                            }
                        },
                        error: function(xhr) {
                            // Reopen modal on validation error
                            $('#documentModal').modal('show');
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

                function deleteDocument(id) {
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
                                url: API_URL + '?id=' + id,
                                type: 'DELETE',
                                success: function(response) {
                                    if (response.success) {
                                        documentTable.ajax.reload();
                                        Toast.fire({
                                            icon: 'success',
                                            title: response.message || 'Data berhasil dihapus!'
                                        });
                                    }
                                },
                                error: function(xhr) {
                                    console.error('Delete error:', xhr);
                                    Toast.fire({
                                        icon: 'error',
                                        title: 'Gagal menghapus data dokumen'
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