<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --primary-light: #3b82f6;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-500: #64748b;
            --gray-700: #334155;
            --gray-900: #0f172a;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--gray-50) 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--gray-900);
        }

        .hero-section {
            padding: 4rem 0;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            padding: 3rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .hero-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        .hero-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.3);
        }

        .hero-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--gray-500);
            font-weight: 400;
            margin-bottom: 3rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 500;
            font-size: 1.1rem;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.4);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-outline-secondary {
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 500;
            font-size: 1.1rem;
            color: var(--gray-700);
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.15);
        }

        .features-grid {
            margin-top: 5rem;
            padding: 0 2rem;
        }

        .feature-card {
            background: white;
            border: 1px solid var(--gray-100);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .feature-icon i {
            color: white;
            font-size: 1.5rem;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.75rem;
        }

        .stats-section {
            background: white;
            padding: 4rem 0;
            margin: 4rem 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
        }

        .stat-label {
            color: var(--gray-500);
            font-weight: 500;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        @media (max-width: 768px) {
            .hero-card {
                margin: 1rem;
                padding: 2rem 1.5rem;
            }
            
            .features-grid {
                padding: 0 1rem;
            }
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="hero-card fade-in" data-delay="0">
                        <div class="hero-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h1 class="hero-title">Sistem Manajemen Buku</h1>
                        <p class="hero-subtitle">
                            Kelola koleksi perpustakaan dengan interface yang intuitif dan performa optimal.
                        </p>
                        
                        <div class="row g-4 justify-content-center">
                            <div class="col-md-5 col-sm-6">
                                <a href="tabel-buku.php" class="btn btn-primary w-100">
                                    <i class="fas fa-list me-2"></i>
                                    Lihat Daftar Buku
                                </a>
                            </div>
                            <div class="col-md-5 col-sm-6">
                                <button class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Tentang Sistem
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-grid">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in" data-delay="100">
                        <div class="feature-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <h3 class="feature-title">Data Terpusat</h3>
                        <p class="text-muted">Semua informasi buku tersimpan dalam database MySQL yang aman dan scalable.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in" data-delay="200">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="feature-title">Pencarian Cepat</h3>
                        <p class="text-muted">Cari buku berdasarkan judul, penulis, atau genre secara real-time.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in" data-delay="300">
                        <div class="feature-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <h3 class="feature-title">Export Data</h3>
                        <p class="text-muted">Ekspor laporan ke Excel, CSV, dan PDF dengan filter yang aktif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="stat-item fade-in" data-delay="400">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Responsive</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item fade-in" data-delay="500">
                        <div class="stat-number">0s</div>
                        <div class="stat-label">Loading Cepat</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item fade-in" data-delay="600">
                        <div class="stat-number">✓</div>
                        <div class="stat-label">Ready to Use</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Modal -->
    <div class="modal fade" id="aboutModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 bg-gradient" style="background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 p-2 rounded-circle me-3">
                            <i class="fas fa-info-circle fs-4"></i>
                        </div>
                        <h5 class="modal-title mb-0 fw-600">Tentang Sistem Manajemen Buku</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-600 text-muted mb-3">Fitur Utama</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Kelola data buku lengkap</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Pencarian & filter cerdas</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Export Excel/CSV/PDF</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Pagination server-side</li>
                                <li><i class="fas fa-check text-primary me-2"></i>Fully responsive design</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-600 text-muted mb-3">Teknologi</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary">PHP 8+</span>
                                <span class="badge bg-info">MySQL</span>
                                <span class="badge bg-success">Bootstrap 5</span>
                                <span class="badge bg-warning text-dark">Font Awesome 6</span>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted">
                                    Dibuat dengan ❤️ untuk perpustakaan modern
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll animation
        function checkFadeIn() {
            const elements = document.querySelectorAll('.fade-in');
            elements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    const delay = el.dataset.delay || 0;
                    setTimeout(() => {
                        el.classList.add('visible');
                    }, parseInt(delay));
                }
            });
        }

        window.addEventListener('scroll', checkFadeIn);
        window.addEventListener('load', checkFadeIn);
        checkFadeIn();

        // Button shimmer effect
        document.querySelectorAll('.btn-primary').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>