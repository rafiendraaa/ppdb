<?php
require_once 'config.php';

// Initialize variables
$error = '';
$success = '';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // THIS IS A SIMPLIFIED EXAMPLE. A REAL IMPLEMENTATION WOULD:
    // 1. Handle file uploads securely (check type, size, rename files).
    // 2. Save file paths to the database along with the student data.
    // 3. The logic below is for the form fields ONLY. File handling is not implemented here.

    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'])) {
        $error = "Token tidak valid!";
    } else {
        // Get form data
        $nisn = $_POST['nisn'];
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $birth_place = $_POST['birth_place'];
        $birth_date = $_POST['birth_date'];
        $address = $_POST['address'];
        $school_origin = $_POST['school_origin'];
        $registration_path = $_POST['registration_path']; // Jalur Pendaftaran
        $major_choice = $_POST['major_choice'];
        $father_name = $_POST['father_name'];
        $mother_name = $_POST['mother_name'];
        $parent_income = $_POST['parent_income'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validation
        $errors = [];
        
        $stmt = $pdo->prepare("SELECT id FROM students WHERE nisn = ?");
        $stmt->execute([$nisn]);
        if ($stmt->fetch()) {
            $errors[] = "NISN sudah terdaftar!";
        }
        
        if ($password !== $confirm_password) {
            $errors[] = "Konfirmasi password tidak sesuai!";
        }
        
        if (empty($errors)) {
            $hashed_password = hashPassword($password);
            // Note: Added registration_path to the query
            $stmt = $pdo->prepare("INSERT INTO students (nisn, name, gender, birth_place, birth_date, address, school_origin, registration_path, major_choice, father_name, mother_name, parent_income, phone, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            try {
                $stmt->execute([
                    $nisn, $name, $gender, $birth_place, $birth_date, $address, 
                    $school_origin, $registration_path, $major_choice, $father_name, $mother_name, 
                    $parent_income, $phone, $email, $hashed_password
                ]);
                
                $success = "Pendaftaran data diri berhasil! Silakan lanjutkan dengan mengunggah dokumen.";
            } catch (PDOException $e) {
                $error = "Terjadi kesalahan saat mendaftar: " . $e->getMessage();
            }
        } else {
            $error = implode("<br>", $errors);
        }
    }
}

$csrf_token = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa - PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
        }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .register-card { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; }
        .header-section { background: linear-gradient(135deg, var(--primary-color), #3f37c9); color: white; border-radius: 15px 15px 0 0; padding: 2rem; }
        .form-control:focus { border-color: var(--primary-color); box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25); }
        .input-group-text { background-color: var(--primary-color); color: white; border: none; }
        .form-section-title { font-weight: 600; color: var(--primary-color); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; margin-bottom: 20px; }
        .upload-row { display: flex; align-items: center; justify-content: space-between; padding: 10px; border-bottom: 1px solid #eee; }
        .upload-row:last-child { border-bottom: none; }
        .upload-label { font-weight: 500; }
        .upload-status .badge { font-size: 0.8rem; }
        .special-docs { display: none; }
        #final-buttons { display: none; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="register-card">
                    <div class="header-section text-center">
                        <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>Pendaftaran Siswa Baru</h3>
                        <p class="mb-0">Silakan isi formulir pendaftaran di bawah ini</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <h5 class="form-section-title">Data Diri Calon Siswa</h5>
                            <!-- Existing form fields -->
                            <div class="row">
                                <div class="col-md-6 mb-3"><label for="nisn" class="form-label fw-bold">NISN</label><input type="text" class="form-control" id="nisn" name="nisn" required placeholder="NISN"></div>
                                <div class="col-md-6 mb-3"><label for="name" class="form-label fw-bold">Nama Lengkap</label><input type="text" class="form-control" id="name" name="name" required placeholder="Nama lengkap"></div>
                            </div>
                             <div class="row">
                                <div class="col-md-6 mb-3"><label for="gender" class="form-label fw-bold">Jenis Kelamin</label><select class="form-select" id="gender" name="gender" required><option value="">Pilih</option><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
                                <div class="col-md-6 mb-3"><label for="birth_place" class="form-label fw-bold">Tempat Lahir</label><input type="text" class="form-control" id="birth_place" name="birth_place" required placeholder="Tempat lahir"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3"><label for="birth_date" class="form-label fw-bold">Tanggal Lahir</label><input type="date" class="form-control" id="birth_date" name="birth_date" required></div>
                                <div class="col-md-6 mb-3"><label for="school_origin" class="form-label fw-bold">Asal Sekolah</label><input type="text" class="form-control" id="school_origin" name="school_origin" required placeholder="Nama sekolah"></div>
                            </div>
                            <div class="mb-3"><label for="address" class="form-label fw-bold">Alamat</label><textarea class="form-control" id="address" name="address" rows="2" required placeholder="Alamat lengkap"></textarea></div>
                            
                            <h5 class="form-section-title mt-4">Pilihan Pendaftaran</h5>
                             <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="registration_path" class="form-label fw-bold">Jalur Pendaftaran</label>
                                    <select class="form-select" id="registration_path" name="registration_path" required>
                                        <option value="">Pilih Jalur</option>
                                        <option value="domisili">Domisili</option>
                                        <option value="prestasi">Prestasi</option>
                                        <option value="afirmasi">Afirmasi</option>
                                        <option value="mutasi">Perpindahan Orang Tua</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="major_choice" class="form-label fw-bold">Pilihan Jurusan</label>
                                    <select class="form-select" id="major_choice" name="major_choice" required>
                                        <option value="">Pilih Jurusan</option>
                                        <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                                        <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                                        <option value="Multimedia">Multimedia</option>
                                    </select>
                                </div>
                            </div>

                            <h5 class="form-section-title mt-4">Data Orang Tua & Kontak</h5>
                            <!-- Parent and contact fields -->
                             <div class="row">
                                <div class="col-md-6 mb-3"><label for="father_name" class="form-label fw-bold">Nama Ayah</label><input type="text" class="form-control" id="father_name" name="father_name" required></div>
                                <div class="col-md-6 mb-3"><label for="mother_name" class="form-label fw-bold">Nama Ibu</label><input type="text" class="form-control" id="mother_name" name="mother_name" required></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3"><label for="parent_income" class="form-label fw-bold">Penghasilan Orang Tua</label><input type="number" class="form-control" id="parent_income" name="parent_income" placeholder="cth: 5000000"></div>
                                <div class="col-md-6 mb-3"><label for="phone" class="form-label fw-bold">No. HP</label><input type="text" class="form-control" id="phone" name="phone" required></div>
                            </div>

                            <h5 class="form-section-title mt-4">Akun Login</h5>
                            <!-- Account fields -->
                            <div class="row">
                                <div class="col-md-6 mb-3"><label for="email" class="form-label fw-bold">Email</label><input type="email" class="form-control" id="email" name="email" required></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3"><label for="password" class="form-label fw-bold">Password</label><input type="password" class="form-control" id="password" name="password" required></div>
                                <div class="col-md-6 mb-3"><label for="confirm_password" class="form-label fw-bold">Konfirmasi Password</label><input type="password" class="form-control" id="confirm_password" name="confirm_password" required></div>
                            </div>
                            
                            <!-- Initial Submit for Personal Data -->
                            <div class="d-grid my-3">
                                <button type="submit" class="btn btn-primary btn-lg">Simpan Data Diri & Lanjut Upload</button>
                            </div>
                        </form>

                        <!-- Document Upload Section -->
                        <div id="upload-section" class="mt-5">
                            <h5 class="form-section-title">Unggah Dokumen</h5>
                            <p class="text-muted">Format file: PDF, JPG, PNG. Maksimal ukuran: 2MB.</p>

                            <div class="card">
                                <div class="card-header fw-bold">Dokumen Umum (Wajib)</div>
                                <div class="card-body">
                                    <!-- Akta Kelahiran -->
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-file-alt me-2"></i>Akta Kelahiran</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                    <!-- Kartu Keluarga -->
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-users me-2"></i>Kartu Keluarga (KK)</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                    <!-- Ijazah/SKL -->
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-graduation-cap me-2"></i>Ijazah/SKL</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                    <!-- Foto -->
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-portrait me-2"></i>Foto Terbaru</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                    <!-- SPTJM -->
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-file-signature me-2"></i>SPTJM</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-4 special-docs" id="dokumen-afirmasi">
                                <div class="card-header fw-bold text-white bg-info">Dokumen Khusus (Jalur Afirmasi)</div>
                                <div class="card-body">
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-id-card-alt me-2"></i>KIP/KKS/PKH/dll.</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-4 special-docs" id="dokumen-mutasi">
                                <div class="card-header fw-bold text-white bg-warning">Dokumen Khusus (Jalur Perpindahan Orang Tua)</div>
                                <div class="card-body">
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-briefcase me-2"></i>Surat Penugasan</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-4 special-docs" id="dokumen-prestasi">
                                <div class="card-header fw-bold text-white bg-success">Dokumen Khusus (Jalur Prestasi)</div>
                                <div class="card-body">
                                    <div class="upload-row">
                                        <span class="upload-label"><i class="fas fa-trophy me-2"></i>Sertifikat/Piagam</span>
                                        <div class="upload-controls">
                                            <input type="file" class="form-control form-control-sm" accept=".pdf,.jpg,.png" style="max-width: 250px; display: inline-block;">
                                            <span class="upload-status ms-2"><span class="badge bg-secondary">Belum diunggah</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Final Submit Buttons -->
                        <div id="final-buttons" class="mt-5 text-center">
                            <p class="text-success"><i class="fas fa-check-circle"></i> Semua dokumen yang diperlukan telah diunggah.</p>
                            <button type="button" class="btn btn-success btn-lg"><i class="fas fa-paper-plane me-2"></i>Submit Pendaftaran</button>
                            <button type="button" class="btn btn-secondary btn-lg"><i class="fas fa-print me-2"></i>Cetak Bukti Pendaftaran</button>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php"><i class="fas fa-arrow-left me-1"></i>Kembali ke halaman utama</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="py-4 mt-5 bg-dark text-white text-center">
        <p class="mb-0">&copy; 2023 PPDB Online. All rights reserved.</p>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const registrationPath = document.getElementById('registration_path');
            const allSpecialDocs = document.querySelectorAll('.special-docs');
            
            registrationPath.addEventListener('change', function() {
                // Hide all special document sections
                allSpecialDocs.forEach(doc => {
                    doc.style.display = 'none';
                });

                // Show the relevant section based on selection
                const selectedPath = this.value;
                if (selectedPath) {
                    const targetDoc = document.getElementById('dokumen-' + selectedPath);
                    if (targetDoc) {
                        targetDoc.style.display = 'block';
                    }
                }
            });

            // Dummy logic to show final buttons. 
            // In a real app, this would be triggered by successful AJAX uploads.
            const fileInputs = document.querySelectorAll('#upload-section input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const statusSpan = this.parentElement.querySelector('.upload-status .badge');
                    if (this.files.length > 0) {
                        statusSpan.textContent = 'Diunggah';
                        statusSpan.classList.remove('bg-secondary', 'bg-danger');
                        statusSpan.classList.add('bg-success');
                        
                        // For demo: show final buttons after one file is "uploaded"
                        document.getElementById('final-buttons').style.display = 'block';
                    }
                });
            });
        });
    </script>
</body>
</html>
