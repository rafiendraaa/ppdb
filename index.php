<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online 2025 - Sistem Pendaftaran Peserta Didik Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), #0056b3);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
        }

        .info-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
        }

        .info-card h4 {
            color: var(--primary-color);
            font-weight: 600;
        }

        .quota-table {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-list .list-group-item {
            border: none;
            padding-left: 0;
            font-size: 1.1rem;
        }

        .feature-list .list-group-item i {
            color: var(--success-color);
            margin-right: 10px;
        }

        .summary-card {
            background-color: #e9ecef;
            border: 1px solid #dee2e6;
        }

        footer {
            background-color: var(--dark-color);
        }
    </style>
</head>
<body>
    <header class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Pendaftaran Peserta Didik Baru 2025</h1>
            <p class="lead">Sistem pendaftaran yang adil, modern, dan inklusif untuk masa depan pendidikan yang lebih baik.</p>
            <div class="mt-4">
                <a href="student_login.php" class="btn btn-light btn-lg me-3 mb-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Siswa
                </a>
                <a href="register.php" class="btn btn-success btn-lg me-3 mb-2">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </a>
                <a href="admin_login.php" class="btn btn-secondary btn-lg mb-2">
                    <i class="fas fa-user-shield me-2"></i>Login Admin
                </a>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <section id="why-us">
            <h2 class="section-title">Kenapa Menggunakan Sistem Ini?</h2>
            <div class="row">
                <div class="col-lg-4">
                    <div class="info-card h-100">
                        <h4><i class="fas fa-map-marker-alt me-2"></i> Domisili — Lebih Adil & Terstruktur</h4>
                        <p>Sistem kini memakai jalur domisili berdasarkan wilayah administratif, menggantikan zonasi jarak. Ini lebih adil dan mengurangi manipulasi alamat.</p>
                        <small class="text-muted"><strong>Syarat:</strong> Kartu Keluarga (KK) minimal 1 tahun atau surat keterangan domisili.</small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-card h-100">
                        <h4><i class="fas fa-trophy me-2"></i> Prestasi — Adil & Mengapresiasi Talenta</h4>
                        <p>Jalur prestasi memberi bobot 70% untuk nilai rapor dan 30% untuk prestasi akademik/non-akademik. Membuka peluang bagi siswa dari dalam maupun luar domisili.</p>
                        <small class="text-muted"><strong>Contoh Prestasi:</strong> Ketua OSIS, Pramuka, seni, budaya, olahraga (tervalidasi).</small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-card h-100">
                        <h4><i class="fas fa-hands-helping me-2"></i> Afirmasi & Mutasi — Inklusif & Mendampingi</h4>
                        <p>Jalur afirmasi untuk siswa dari keluarga kurang mampu/disabilitas. Jalur mutasi untuk anak yang orang tua/gurunya pindah tugas.</p>
                        <small class="text-muted"><strong>Kuota Mutasi:</strong> Maksimal 5% dari daya tampung sekolah.</small>
                    </div>
                </div>
            </div>
        </section>

        <section id="quota" class="py-5">
            <h2 class="section-title">Rincian Kuota SPMB 2025 (Jenjang SMA/Sederajat)</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered text-center quota-table">
                            <thead class="table-dark">
                                <tr>
                                    <th>Jalur Pendaftaran</th>
                                    <th>Kuota Minimal/Maksimal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><i class="fas fa-map-marker-alt text-primary me-2"></i> Domisili</td>
                                    <td>≥ 30%</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-hands-helping text-success me-2"></i> Afirmasi</td>
                                    <td>≥ 30%</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-trophy text-warning me-2"></i> Prestasi</td>
                                    <td>≥ 30%</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-people-arrows text-info me-2"></i> Mutasi</td>
                                    <td>≤ 5%</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2">Total mencapai 100% daya tampung sekolah.</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title text-start" style="margin-left: 0; transform: none;">Fitur Utama Kami</h2>
                    <ul class="list-group list-group-flush feature-list">
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Login Peserta & Admin:</strong> Akses cepat dan aman.</li>
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Formulir Pendaftaran Online:</strong> Isi data digital tanpa ke sekolah.</li>
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Dashboard Peserta Didik:</strong> Pantau status, jadwal, dan hasil real-time.</li>
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Pusat Bantuan 24/7:</strong> Tim kami siap membantu dengan cepat.</li>
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Informasi Lengkap & Transparan:</strong> Detail jalur, syarat, dan kuota.</li>
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Keamanan & Privasi Terjamin:</strong> Data pribadi dilindungi enkripsi.</li>
                        <li class="list-group-item"><i class="fas fa-check-circle"></i> <strong>Pengumuman Online:</strong> Hasil seleksi diumumkan instan.</li>
                    </ul>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    <img src="https://via.placeholder.com/450x400.png?text=Ilustrasi+PPDB+Online" class="img-fluid rounded" alt="PPDB Online">
                </div>
            </div>
        </section>

        

    </main>

    <footer class="py-4 mt-auto text-white">
        <div class="container text-center">
            <h4 class="mb-3">Visi Kami</h4>
            <p class="px-md-5">Mewujudkan sistem penerimaan siswa baru yang adil, modern, dan inklusif. Dengan mengedepankan akses domisili yang lebih representatif, penghargaan terhadap prestasi, serta perhatian kepada kondisi sosial dan mutasi, kami berupaya membentuk pendidikan yang lebih profesional dan merata.</p>
            <hr>
            <p class="mb-0">&copy; 2023-2025 PPDB Online. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>