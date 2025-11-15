<?php
/**
 * ============================================
 * FILE: index.php
 * DESKRIPSI: Halaman utama aplikasi To-Do List menggunakan MySQL
 * ============================================
 */

// Mulai session untuk pesan notifikasi
if (!session_id()) {
    session_start();
}

// Include file konfigurasi dan fungsi
require_once 'config.php';
require_once 'functions.php';

// ============================================
// PERBAIKAN: PROSES FORM SUBMISSIONS (CRUD)
// (Bagian ini HARUS ada agar fitur Tambah, Edit, Hapus berfungsi)
// ============================================

// Proses Tambah Tugas (dari tambah_tugas.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $judul = $_POST['judul'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    // CATATAN: Pastikan konstanta STATUS_BELUM didefinisikan di config.php
    $status = $_POST['status'] ?? STATUS_BELUM; 
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    
    if (addTask($judul, $deskripsi, $status, $tanggal)) {
        setMessage(MSG_ADD_SUCCESS, 'success');
    } else {
        setMessage(MSG_ERROR, 'danger');
    }
    
    header('Location: index.php');
    exit;
}

// Proses Edit/Update Tugas (dari edit_tugas.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = (int)$_POST['id'];
    $judul = $_POST['judul'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    // CATATAN: Pastikan konstanta STATUS_BELUM didefinisikan di config.php
    $status = $_POST['status'] ?? STATUS_BELUM; 
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    
    if (updateTask($id, $judul, $deskripsi, $status, $tanggal)) {
        setMessage(MSG_UPDATE_SUCCESS, 'success');
    } else {
        setMessage(MSG_ERROR, 'danger');
    }
    
    header('Location: index.php');
    exit;
}

// Proses Hapus Tugas (via GET/link)
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if (deleteTask($id)) {
        setMessage(MSG_DELETE_SUCCESS, 'success');
    } else {
        setMessage(MSG_ERROR, 'danger');
    }
    
    header('Location: index.php');
    exit;
}

// Proses Update Status (Toggle Checkbox) (via GET/link)
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $task = getTaskById($id);
    
    if ($task) {
        // Toggle status: jika selesai -> belum, jika belum/proses -> selesai
        // CATATAN: Pastikan konstanta STATUS_SELESAI didefinisikan di config.php
        $newStatus = ($task['status'] === STATUS_SELESAI) ? STATUS_BELUM : STATUS_SELESAI;
        
        if (updateTaskStatus($id, $newStatus)) {
            setMessage(MSG_UPDATE_SUCCESS, 'success');
        } else {
            setMessage(MSG_ERROR, 'danger');
        }
    }
    
    header('Location: index.php');
    exit;
}

// Ambil data tugas dan statistik untuk ditampilkan
$tasks = getAllTasks();
$stats = getTaskStatistics();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    
    <style>
        /* Menggunakan warna background yang lembut */
        body {
            background-color: #f8f9fa; 
        }
        /* Memberi padding atas dan bawah pada container utama */
        .main-content {
            padding-top: 30px;
            padding-bottom: 50px;
        }
        /* Styling untuk card statistik baru */
        .stat-icon {
            font-size: 2rem;
            opacity: 0.7;
        }
        .stat-card-item {
            border-left: 5px solid;
            transition: transform 0.2s;
        }
        .stat-card-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,.05);
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-check2-square me-2"></i> <?php echo APP_NAME; ?>
            </a>
            <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                <i class="bi bi-plus-circle me-1"></i> Tambah Tugas
            </button>
        </div>
    </nav>
    
    <div class="container main-content">
        
        <?php echo displayMessage(); ?>

        <h1 class="mb-4 mt-3 display-6 fw-bold text-secondary">Dashboard Tugas Harian</h1>

        <div class="row g-4 mb-5">
            
            <div class="col-md-3">
                <div class="card stat-card-item border-primary shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title text-muted mb-0">Total Tugas</h5>
                                <p class="h3 fw-bold mb-0"><?php echo $stats['total']; ?></p>
                            </div>
                            <i class="bi bi-list-check stat-icon text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card-item border-success shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title text-muted mb-0">Selesai</h5>
                                <p class="h3 fw-bold text-success mb-0"><?php echo $stats['selesai']; ?></p>
                            </div>
                            <i class="bi bi-check-circle stat-icon text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card-item border-warning shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title text-muted mb-0">Sedang Proses</h5>
                                <p class="h3 fw-bold text-warning mb-0"><?php echo $stats['proses']; ?></p>
                            </div>
                            <i class="bi bi-hourglass stat-icon text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card-item border-danger shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title text-muted mb-0">Belum Dikerjakan</h5>
                                <p class="h3 fw-bold text-danger mb-0"><?php echo $stats['belum']; ?></p>
                            </div>
                            <i class="bi bi-x-octagon stat-icon text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mb-5 p-3 rounded-3 bg-white shadow-sm">
            <h6 class="text-muted mb-2">Progress Keseluruhan (<?php echo $stats['persentase']; ?>%)</h6>
            <div class="progress" style="height: 30px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: <?php echo $stats['persentase']; ?>%" role="progressbar" aria-valuenow="<?php echo $stats['persentase']; ?>" aria-valuemin="0" aria-valuemax="100">
                    <span class="fw-bold"><?php echo $stats['persentase']; ?>% Selesai</span>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold text-dark">
                 <i class="bi bi-list-task me-1"></i> Daftar Tugas
            </div>
            <ul class="list-group list-group-flush">
                
                <?php if (empty($tasks)): ?>
                    <li class="list-group-item">
                        <div class="empty-state text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <h4 class="mt-3">Belum Ada Tugas</h4>
                            <p class="text-muted">Gunakan tombol "Tambah Tugas" di atas untuk memulai!</p>
                        </div>
                    </li>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <?php $badge = getStatusBadge($task['status']); ?>
                        
                        <li class="list-group-item list-group-item-action d-flex align-items-center <?php echo $task['status'] === STATUS_SELESAI ? 'bg-light' : ''; ?>">
                            
                            <div class="form-check me-3">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input fs-5"
                                    <?php echo $task['status'] === STATUS_SELESAI ? 'checked' : ''; ?>
                                    onchange="window.location.href='index.php?action=toggle&id=<?php echo $task['id']; ?>'"
                                >
                            </div>
                            
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bold <?php echo $task['status'] === STATUS_SELESAI ? 'text-decoration-line-through text-muted' : 'text-dark'; ?>">
                                    <?php echo htmlspecialchars($task['judul']); ?>
                                </p>
                                <?php if (!empty($task['deskripsi'])): ?>
                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 400px;">
                                        <?php echo htmlspecialchars($task['deskripsi']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="text-end me-3 d-none d-md-block">
                                <span class="badge rounded-pill bg-<?php echo $badge['class']; ?> me-2">
                                    <i class="bi <?php echo $badge['icon']; ?>"></i> <?php echo $badge['text']; ?>
                                </span>
                                <span class="text-secondary small">
                                    <i class="bi bi-calendar-check"></i> <?php echo formatTanggalIndonesia($task['tanggal']); ?>
                                </span>
                            </div>

                            <div class="ms-auto btn-group">
                                <button 
                                    class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editTaskModal"
                                    data-id="<?php echo $task['id']; ?>"
                                    data-judul="<?php echo htmlspecialchars($task['judul']); ?>"
                                    data-deskripsi="<?php echo htmlspecialchars($task['deskripsi']); ?>"
                                    data-status="<?php echo $task['status']; ?>"
                                    data-tanggal="<?php echo $task['tanggal']; ?>"
                                >
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button 
                                    class="btn btn-sm btn-danger"
                                    onclick="confirmDelete(<?php echo $task['id']; ?>, '<?php echo htmlspecialchars($task['judul']); ?>')"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

    </div>
    
    <?php require_once 'tambah_tugas.php'; ?>
    <?php require_once 'edit_tugas.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        /**
         * Konfirmasi sebelum menghapus tugas
         */
        function confirmDelete(id, title) {
            if (confirm('Apakah Anda yakin ingin menghapus tugas "' + title + '"?')) {
                window.location.href = 'index.php?action=delete&id=' + id;
            }
        }
        
        /**
         * Auto hide alert setelah 5 detik
         */
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Logika untuk memuat data ke modal Edit (TIDAK BERUBAH)
            const editTaskModal = document.getElementById('editTaskModal');
            if (editTaskModal) {
                editTaskModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget; 
                    
                    const id = button.getAttribute('data-id');
                    const judul = button.getAttribute('data-judul');
                    const deskripsi = button.getAttribute('data-deskripsi');
                    const status = button.getAttribute('data-status');
                    const tanggal = button.getAttribute('data-tanggal');
                    
                    const modalIdInput = editTaskModal.querySelector('#edit-id');
                    const modalJudulInput = editTaskModal.querySelector('#edit-judul');
                    const modalDeskripsiInput = editTaskModal.querySelector('#edit-deskripsi');
                    const modalStatusSelect = editTaskModal.querySelector('#edit-status');
                    const modalTanggalInput = editTaskModal.querySelector('#edit-tanggal');

                    modalIdInput.value = id;
                    modalJudulInput.value = judul;
                    modalDeskripsiInput.value = deskripsi;
                    modalStatusSelect.value = status;
                    modalTanggalInput.value = tanggal;
                });
            }
        });
    </script>
</body>
</html>