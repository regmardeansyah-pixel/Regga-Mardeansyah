<?php
/**
 * Fungsi-fungsi CRUD dan Utilitas untuk Aplikasi To-Do List
 */

// Membutuhkan variabel koneksi global
global $conn; 

// ============================================
// FUNGSI CRUD
// ============================================

/**
 * Menambah tugas baru ke database.
 */
function addTask(string $judul, string $deskripsi, string $status, string $tanggal): bool {
    global $conn;
    $judul = mysqli_real_escape_string($conn, $judul);
    $deskripsi = mysqli_real_escape_string($conn, $deskripsi);
    $status = mysqli_real_escape_string($conn, $status);
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    
    $sql = "INSERT INTO tasks (judul, deskripsi, status, tanggal) 
            VALUES ('$judul', '$deskripsi', '$status', '$tanggal')";
            
    return mysqli_query($conn, $sql);
}

/**
 * Mengambil semua tugas dari database.
 */
function getAllTasks(): array {
    global $conn;
    $sql = "SELECT * FROM tasks ORDER BY tanggal ASC, id DESC";
    $result = mysqli_query($conn, $sql);
    $tasks = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $tasks[] = $row;
        }
        mysqli_free_result($result);
    }
    return $tasks;
}

/**
 * Mengambil tugas berdasarkan ID.
 */
function getTaskById(int $id): ?array {
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "SELECT * FROM tasks WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $task = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return $task;
    }
    return null;
}

/**
 * Memperbarui data tugas yang sudah ada.
 */
function updateTask(int $id, string $judul, string $deskripsi, string $status, string $tanggal): bool {
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $judul = mysqli_real_escape_string($conn, $judul);
    $deskripsi = mysqli_real_escape_string($conn, $deskripsi);
    $status = mysqli_real_escape_string($conn, $status);
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    
    $sql = "UPDATE tasks SET 
            judul = '$judul', 
            deskripsi = '$deskripsi', 
            status = '$status', 
            tanggal = '$tanggal' 
            WHERE id = '$id'";
            
    return mysqli_query($conn, $sql);
}

/**
 * Memperbarui hanya status tugas.
 */
function updateTaskStatus(int $id, string $newStatus): bool {
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $newStatus = mysqli_real_escape_string($conn, $newStatus);
    
    $sql = "UPDATE tasks SET status = '$newStatus' WHERE id = '$id'";
    return mysqli_query($conn, $sql);
}

/**
 * Menghapus tugas dari database.
 */
function deleteTask(int $id): bool {
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "DELETE FROM tasks WHERE id = '$id'";
    
    return mysqli_query($conn, $sql);
}

// ============================================
// FUNGSI UTILITAS
// ============================================

/**
 * Menghitung statistik tugas (total, selesai, proses, belum).
 */
function getTaskStatistics(): array {
    global $conn;
    $stats = [
        'total' => 0,
        'selesai' => 0,
        'proses' => 0,
        'belum' => 0,
        'persentase' => 0
    ];

    $sql = "SELECT status, COUNT(id) as count FROM tasks GROUP BY status";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stats[$row['status']] = (int)$row['count'];
            $stats['total'] += (int)$row['count'];
        }
        mysqli_free_result($result);
    }
    
    if ($stats['total'] > 0) {
        $stats['persentase'] = round(($stats['selesai'] / $stats['total']) * 100);
    }
    
    return $stats;
}

/**
 * Mengatur pesan notifikasi (menggunakan session).
 */
function setMessage(string $message, string $type): void {
    if (!session_id()) {
        session_start();
    }
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

/**
 * Menampilkan dan menghapus pesan notifikasi.
 */
function displayMessage(): string {
    if (!session_id()) {
        session_start();
    }
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'];
        
        // Hapus session setelah ditampilkan
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        
        return "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                    $message
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    return '';
}

/**
 * Mendapatkan Badge Bootstrap berdasarkan status.
 */
function getStatusBadge(string $status): array {
    switch ($status) {
        case STATUS_SELESAI:
            return ['text' => 'Selesai', 'class' => 'success', 'icon' => 'bi-check-circle'];
        case STATUS_PROSES:
            return ['text' => 'Proses', 'class' => 'warning', 'icon' => 'bi-hourglass-split'];
        case STATUS_BELUM:
        default:
            return ['text' => 'Belum', 'class' => 'danger', 'icon' => 'bi-x-circle'];
    }
}

/**
 * Format tanggal ke format Indonesia.
 */
function formatTanggalIndonesia(string $date): string {
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if ($dateObj) {
        return $dateObj->format('d/m/Y');
    }
    return $date;
}

?>