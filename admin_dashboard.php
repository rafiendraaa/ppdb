<?php
require_once 'config.php';

// Check if admin is logged in
if (!isAdmin()) {
    redirect('admin_login.php');
}

// Handle logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    redirect('admin_login.php');
}

// Handle change password
$change_password_message = '';
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current admin data
    $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    
    if (verifyPassword($current_password, $admin['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = hashPassword($new_password);
            $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $_SESSION['admin_id']]);
            $change_password_message = "<div class='alert alert-success'>Password berhasil diubah!</div>";
        } else {
            $change_password_message = "<div class='alert alert-danger'>Konfirmasi password tidak sesuai!</div>";
        }
    } else {
        $change_password_message = "<div class='alert alert-danger'>Password saat ini salah!</div>";
    }
}

// Handle status update
if (isset($_GET['update_status']) && isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    if (in_array($status, ['pending', 'accepted', 'rejected'])) {
        $stmt = $pdo->prepare("UPDATE students SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $message = "Status berhasil diperbarui!";
    }
}

// Handle export
$export_data = [];
if (isset($_GET['export'])) {
    $stmt = $pdo->prepare("SELECT * FROM students ORDER BY registration_date DESC");
    $stmt->execute();
    $export_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="ppdb_data_' . date('Y-m-d') . '.csv"');
    
    // Output CSV
    $output = fopen('php://output', 'w');
    
    // Add CSV headers
    fputcsv($output, array_keys($export_data[0]));
    
    // Add data
    foreach ($export_data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
}

// Search functionality
$search = '';
$where_clause = '';
$params = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $where_clause = "WHERE name LIKE ? OR nisn LIKE ?";
    $params = ["%$search%", "%$search%"];
}

// Get statistics
$total_stmt = $pdo->query("SELECT COUNT(*) FROM students");
$total_students = $total_stmt->fetchColumn();

$accepted_stmt = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'accepted'");
$accepted_students = $accepted_stmt->fetchColumn();

$rejected_stmt = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'rejected'");
$rejected_students = $rejected_stmt->fetchColumn();

$pending_stmt = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'pending'");
$pending_students = $pending_stmt->fetchColumn();

// Get students data
$stmt = $pdo->prepare("SELECT * FROM students $where_clause ORDER BY registration_date DESC");
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Current page for pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get students data with pagination
$stmt = $pdo->prepare("SELECT * FROM students $where_clause ORDER BY registration_date DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total count for pagination
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM students $where_clause");
$count_stmt->execute($params);
$total_count = $count_stmt->fetchColumn();
$total_pages = ceil($total_count / $limit);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --info-color: #4895ef;
            --warning-color: #f72585;
            --danger-color: #e63946;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-right: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover, 
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: 250px;
            transition: all 0.3s;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: white !important;
            font-size: 1.5rem;
        }
        
        .stats-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-card i {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .bg-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        }
        
        .bg-success-custom {
            background: linear-gradient(135deg, #06d6a0, #1b9aaa) !important;
        }
        
        .bg-danger-custom {
            background: linear-gradient(135deg, var(--danger-color), #f28482) !important;
        }
        
        .bg-warning-custom {
            background: linear-gradient(135deg, var(--warning-color), #ff9e00) !important;
        }
        
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
            margin-bottom: 25px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 15px 15px 0 0 !important;
            padding: 20px 25px;
        }
        
        .table th {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .btn-custom {
            border-radius: 8px;
            padding: 8px 15px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box .form-control {
            border-radius: 30px;
            padding-left: 40px;
        }
        
        .search-box .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .status-badge {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
        }
        
        .pagination .page-link {
            border-radius: 8px;
            margin: 0 3px;
            border: none;
            color: var(--primary-color);
        }
        
        .pagination .page-item.active .page-link {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        
        .modal-header {
            border-radius: 15px 15px 0 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-card {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="d-flex flex-column h-100">
                    <div class="p-3">
                        <a class="navbar-brand d-flex align-items-center" href="#">
                            <i class="fas fa-graduation-cap me-2"></i>
                            <span>PPDB ADMIN</span>
                        </a>
                    </div>
                    
                    <div class="px-3 py-2 flex-grow-1">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link active" href="admin_dashboard.php">
                                    <i class="fas fa-home"></i>
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#dataPendaftarModal">
                                    <i class="fas fa-users"></i>
                                    Data Pendaftar
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <i class="fas fa-key"></i>
                                    Ganti Password
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="?logout=1">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="px-3 py-3 border-top border-light border-opacity-10">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3">
                                <?php echo substr($_SESSION['admin_username'], 0, 1); ?>
                            </div>
                            <div class="text-white">
                                <div class="fw-bold"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
                                <small class="opacity-75">Administrator</small>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-4 pb-3 mb-4">
                    <div>
                        <h1 class="h3 text-dark">Dashboard Admin</h1>
                        <p class="text-muted">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
                    </div>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <div class="d-flex align-items-center bg-white rounded-pill px-3 py-2 shadow-sm">
                                <i class="fas fa-calendar-alt text-muted me-2"></i>
                                <span><?php echo date('d M Y'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary-custom text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title mb-1">Total Pendaftar</h5>
                                        <h2 class="mb-0"><?php echo $total_students; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <small><i class="fas fa-arrow-up me-1"></i> 12% dari bulan lalu</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success-custom text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title mb-1">Diterima</h5>
                                        <h2 class="mb-0"><?php echo $accepted_students; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <small><i class="fas fa-arrow-up me-1"></i> 8% dari bulan lalu</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger-custom text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title mb-1">Tidak Diterima</h5>
                                        <h2 class="mb-0"><?php echo $rejected_students; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <small><i class="fas fa-arrow-down me-1"></i> 3% dari bulan lalu</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning-custom text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title mb-1">Pending</h5>
                                        <h2 class="mb-0"><?php echo $pending_students; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <small><i class="fas fa-equals me-1"></i> Sama dengan bulan lalu</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Pendaftar Section -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Data Pendaftar Terbaru</h5>
                        <div class="d-flex">
                            <a href="?export=1" class="btn btn-success btn-custom me-2">
                                <i class="fas fa-file-export me-1"></i> Ekspor CSV
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-4">
                            <div class="search-box" style="width: 300px;">
                                <i class="fas fa-search search-icon"></i>
                                <form method="GET">
                                    <input type="text" class="form-control" name="search" placeholder="Cari nama atau NISN..." value="<?php echo htmlspecialchars($search); ?>">
                                </form>
                            </div>
                            <div>
                                <?php if (isset($message)): ?>
                                    <div class="alert alert-success alert-dismissible fade show d-inline-block mb-0" role="alert">
                                        <?php echo $message; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama Lengkap</th>
                                        <th>JK</th>
                                        <th>Tempat, Tanggal Lahir</th>
                                        <th>Asal Sekolah</th>
                                        <th>Jurusan Pilihan</th>
                                        <th>Status</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($students)): ?>
                                        <tr>
                                            <td colspan="10" class="text-center py-5">
                                                <i class="fas fa-users fa-2x text-muted mb-3"></i>
                                                <p class="mb-0">Tidak ada data pendaftar</p>
                                                <p class="text-muted small">Silakan tambahkan data pendaftar baru</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($students as $index => $student): ?>
                                            <tr>
                                                <td><?php echo $offset + $index + 1; ?></td>
                                                <td><?php echo htmlspecialchars($student['nisn']); ?></td>
                                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                                <td><?php echo $student['gender'] == 'Laki-laki' ? 'L' : 'P'; ?></td>
                                                <td><?php echo htmlspecialchars($student['birth_place']) . ', ' . date('d/m/Y', strtotime($student['birth_date'])); ?></td>
                                                <td><?php echo htmlspecialchars($student['school_origin']); ?></td>
                                                <td><?php echo htmlspecialchars($student['major_choice']); ?></td>
                                                <td>
                                                    <?php 
                                                    $status_class = '';
                                                    $status_text = '';
                                                    switch ($student['status']) {
                                                        case 'pending':
                                                            $status_class = 'bg-warning';
                                                            $status_text = 'Pending';
                                                            break;
                                                        case 'accepted':
                                                            $status_class = 'bg-success';
                                                            $status_text = 'Diterima';
                                                            break;
                                                        case 'rejected':
                                                            $status_class = 'bg-danger';
                                                            $status_text = 'Ditolak';
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="status-badge <?php echo $status_class; ?>">
                                                        <?php echo $status_text; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($student['registration_date'])); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="?update_status=1&id=<?php echo $student['id']; ?>&status=accepted" 
                                                           class="btn btn-success" 
                                                           title="Terima"
                                                           onclick="return confirm('Terima pendaftaran ini?')">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                        <a href="?update_status=1&id=<?php echo $student['id']; ?>&status=rejected" 
                                                           class="btn btn-danger" 
                                                           title="Tolak"
                                                           onclick="return confirm('Tolak pendaftaran ini?')">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                        <a href="?update_status=1&id=<?php echo $student['id']; ?>&status=pending" 
                                                           class="btn btn-warning" 
                                                           title="Pending">
                                                            <i class="fas fa-clock"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center mb-0">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" aria-label="Previous">
                                            <span aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" aria-label="Next">
                                            <span aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">Ganti Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <?php echo $change_password_message; ?>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="change_password" class="btn btn-primary">Ganti Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Data Pendaftar Modal (for mobile) -->
    <div class="modal fade" id="dataPendaftarModal" tabindex="-1" aria-labelledby="dataPendaftarModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dataPendaftarModalLabel">Data Pendaftar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Gunakan menu Data Pendaftar di halaman utama untuk mengelola data pendaftar.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if ($change_password_message): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
            modal.show();
        });
    </script>
    <?php endif; ?>
</body>
</html>