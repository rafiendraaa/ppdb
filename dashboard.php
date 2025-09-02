<?php
require_once 'config.php';

// Check if student is logged in
if (!isStudent()) {
    redirect('index.php');
}

// Handle logout
if (isset($_GET['logout'])) {
    unset($_SESSION['student_id']);
    unset($_SESSION['student_name']);
    redirect('index.php');
}

// Get student data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$_SESSION['student_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    // If student not found, logout
    unset($_SESSION['student_id']);
    unset($_SESSION['student_name']);
    redirect('index.php');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - PPDB</title>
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
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .profile-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
            background: white;
            margin-bottom: 2rem;
        }
        
        .status-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
            background: white;
        }
        
        .info-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
            background: white;
        }
        
        .section-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .status-badge {
            font-size: 1rem;
            padding: 0.5em 1em;
            border-radius: 50px;
            font-weight: 600;
        }
        
        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            margin-right: 15px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #495057;
            min-width: 200px;
        }
        
        .info-value {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .section-header {
                padding: 1rem;
            }
            
            .info-label {
                min-width: 150px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>PPDB Siswa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user me-1"></i>Halo, <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="?logout=1">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <div class="profile-card">
                    <div class="section-header">
                        <h3 class="mb-0"><i class="fas fa-user-circle me-2"></i>Profil Siswa</h3>
                        <p class="mb-0">Informasi lengkap data pendaftaran Anda</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="row">
                            <!-- Status Card -->
                            <div class="col-lg-4 mb-4 mb-lg-0">
                                <div class="status-card h-100">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-4">Status Pendaftaran</h5>
                                        
                                        <?php 
                                        $status_class = '';
                                        $status_text = '';
                                        switch ($student['status']) {
                                            case 'pending':
                                                $status_class = 'bg-warning text-dark';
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
                                        
                                        <div class="mb-4">
                                            <span class="status-badge <?php echo $status_class; ?>">
                                                <?php echo $status_text; ?>
                                            </span>
                                        </div>
                                        
                                        <div class="text-muted mb-3">
                                            <small>
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                Tanggal Pendaftaran: 
                                                <?php echo date('d F Y H:i', strtotime($student['registration_date'])); ?>
                                            </small>
                                        </div>
                                        
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Status pendaftaran akan diperbarui oleh admin
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Personal Info -->
                            <div class="col-lg-8">
                                <div class="info-card">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4">
                                            <i class="fas fa-user me-2 text-primary"></i>Informasi Pribadi
                                        </h5>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-primary">
                                                <i class="fas fa-id-card"></i>
                                            </div>
                                            <div class="info-label">NISN</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['nisn']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-success">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div class="info-label">Nama Lengkap</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['name']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-info">
                                                <i class="fas fa-venus-mars"></i>
                                            </div>
                                            <div class="info-label">Jenis Kelamin</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['gender']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-warning">
                                                <i class="fas fa-calendar"></i>
                                            </div>
                                            <div class="info-label">Tempat, Tanggal Lahir</div>
                                            <div class="info-value">
                                                <?php echo htmlspecialchars($student['birth_place']) . ', ' . date('d F Y', strtotime($student['birth_date'])); ?>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-danger">
                                                <i class="fas fa-home"></i>
                                            </div>
                                            <div class="info-label">Alamat</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['address']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-secondary">
                                                <i class="fas fa-school"></i>
                                            </div>
                                            <div class="info-label">Asal Sekolah</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['school_origin']); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <!-- Parent Info -->
                            <div class="col-lg-6 mb-4">
                                <div class="info-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4">
                                            <i class="fas fa-users me-2 text-success"></i>Informasi Orang Tua
                                        </h5>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-success">
                                                <i class="fas fa-male"></i>
                                            </div>
                                            <div class="info-label">Nama Ayah</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['father_name']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-info">
                                                <i class="fas fa-female"></i>
                                            </div>
                                            <div class="info-label">Nama Ibu</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['mother_name']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-warning">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <div class="info-label">Penghasilan Orang Tua</div>
                                            <div class="info-value">
                                                <?php echo $student['parent_income'] ? formatCurrency($student['parent_income']) : '-'; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contact & Major Info -->
                            <div class="col-lg-6">
                                <div class="info-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4">
                                            <i class="fas fa-graduation-cap me-2 text-primary"></i>Informasi Akademik
                                        </h5>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-primary">
                                                <i class="fas fa-book"></i>
                                            </div>
                                            <div class="info-label">Pilihan Jurusan</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['major_choice']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-success">
                                                <i class="fas fa-phone"></i>
                                            </div>
                                            <div class="info-label">No. HP</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['phone']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-info">
                                                <i class="fas fa-envelope"></i>
                                            </div>
                                            <div class="info-label">Email</div>
                                            <div class="info-value"><?php echo htmlspecialchars($student['email']); ?></div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-icon bg-danger">
                                                <i class="fas fa-calendar-alt"></i>
                                            </div>
                                            <div class="info-label">Tanggal Pendaftaran</div>
                                            <div class="info-value"><?php echo date('d F Y H:i:s', strtotime($student['registration_date'])); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <h5 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Penting</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-sync fa-2x text-success me-3"></i>
                                    <div>
                                        <h6 class="mb-0">Status Real-time</h6>
                                        <small class="text-muted">Status selalu terkini</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-headset fa-2x text-info me-3"></i>
                                    <div>
                                        <h6 class="mb-0">Bantuan 24/7</h6>
                                        <small class="text-muted">Tim support selalu siap</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-shield-alt fa-2x text-warning me-3"></i>
                                    <div>
                                        <h6 class="mb-0">Keamanan Data</h6>
                                        <small class="text-muted">Data Anda terlindungi</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="py-4 mt-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2023 PPDB Online. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Sistem Pendaftaran Peserta Didik Baru</p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>