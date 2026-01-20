<?php
// ============================================================
// Fitur: Halaman Index / Landing Page
// Deskripsi: Redirect ke dashboard sesuai role user
// ============================================================

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

// Fitur: Inisialisasi session
inisialisasi_session();

// Fitur: Jika sudah login, redirect ke dashboard
if (sudah_login()) {
    switch($_SESSION['role']) {
        case 'mahasiswa':
            header("Location: " . base_url("mahasiswa/dashboard.php"));
            break;
        case 'jurusan':
            header("Location: " . base_url("jurusan/dashboard.php"));
            break;
        case 'perusahaan':
            header("Location: " . base_url("perusahaan/dashboard.php"));
            break;
        case 'admin':
            header("Location: " . base_url("admin/dashboard.php"));
            break;
        case 'uks':
            header("Location: " . base_url("uks/dashboard.php"));
            break;
        default:
            header("Location: " . base_url("auth/login.php"));
    }
    exit;
}

// Fitur: Redirect ke login jika belum login
header("Location: " . base_url("auth/login.php"));
exit;

?>

            border-color: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>MyInterCamp
            </a>
            <div class="ms-auto">
                <a href="auth/login.php" class="btn btn-primary px-4">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <span class="badge bg-soft-primary text-primary mb-3">Sistem Manajemen PKL Terpadu</span>
                    <h1 class="display-4 mb-4">Kelola Magang Mahasiswa<br>Lebih <span class="text-primary">Mudah</span> & <span class="text-primary">Modern</span></h1>
                    <p class="lead mb-5">Platform terintegrasi yang menghubungkan Mahasiswa, Jurusan, Unit Kerja Sama, dan Perusahaan dalam satu ekosistem yang efisien.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Options -->
    <section class="pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Mahasiswa -->
                <div class="col-md-3 mb-4">
                    <div class="card p-4 text-center h-100 login-card">
                        <div class="mb-3 text-primary">
                            <i class="fas fa-user-graduate fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Mahasiswa</h5>
                        <p class="text-muted small">Ajukan PKL, pantau status, dan unduh surat.</p>
                        <a href="auth/login.php?role=mahasiswa" class="btn btn-outline-primary w-100 mt-auto">Masuk</a>
                    </div>
                </div>

                <!-- Jurusan -->
                <div class="col-md-3 mb-4">
                    <div class="card p-4 text-center h-100 login-card">
                        <div class="mb-3 text-primary">
                            <i class="fas fa-university fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Jurusan</h5>
                        <p class="text-muted small">Verifikasi mahasiswa dan rekap data.</p>
                        <a href="auth/login.php?role=jurusan" class="btn btn-outline-primary w-100 mt-auto">Masuk</a>
                    </div>
                </div>

                <!-- Perusahaan -->
                <div class="col-md-3 mb-4">
                    <div class="card p-4 text-center h-100 login-card">
                        <div class="mb-3 text-primary">
                            <i class="fas fa-building fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Perusahaan</h5>
                        <p class="text-muted small">Terima pengajuan dan kelola peserta magang.</p>
                        <a href="auth/login.php?role=perusahaan" class="btn btn-outline-primary w-100 mt-auto">Masuk</a>
                    </div>
                </div>

                <!-- Admin -->
                <div class="col-md-3 mb-4">
                    <div class="card p-4 text-center h-100 login-card">
                        <div class="mb-3 text-primary">
                            <i class="fas fa-user-shield fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Admin UKS</h5>
                        <p class="text-muted small">Kelola surat dan administrasi pusat.</p>
                        <a href="auth/login.php?role=admin" class="btn btn-outline-primary w-100 mt-auto">Masuk</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-4 text-muted border-top">
        <div class="container">
             <small>&copy; 2026 MyInterCamp System. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
