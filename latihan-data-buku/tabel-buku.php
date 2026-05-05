<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "db_buku";

try {
    $koneksi = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    exit();
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

$total = $koneksi->query("SELECT COUNT(*) FROM data_buku")->fetchColumn();
$total_pages = ceil($total / $limit);

$stmt = $koneksi->prepare("SELECT * FROM data_buku ORDER BY id_buku DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$buku_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Available books count
$available = $koneksi->query("SELECT COUNT(*) FROM data_buku WHERE stok > 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--gray-50);
            color: var(--gray-900);
        }

        .navbar {
            background: white;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        .navbar-brand {
            font-weight: 600;
            color: var(--primary) !important;
        }

        .card {
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            border-radius: 12px 12px 0 0;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-light);
            border-color: var(--primary-light);
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 0.75rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            color: var(--gray-700);
            font-weight: 500;
            border-bottom: 2px solid var(--gray-200);
            padding: 1rem 0.75rem;
        }

        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-color: var(--gray-100);
        }

        .table tbody tr:hover {
            background-color: var(--gray-50);
        }

        .badge {
            font-weight: 500;
            padding: 0.5em 0.75em;
            border-radius: 6px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary);
        }

        .pagination .page-link {
            color: var(--primary);
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            margin: 0 2px;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--gray-500);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book me-2"></i>Perpustakaan
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Beranda</a>
                <a class="nav-link active" href="#">Buku</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-book text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?php echo number_format($total); ?></div>
                        <div class="text-muted small">Total Buku</div>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-check-circle text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="stat-number text-success"><?php echo number_format($available); ?></div>
                        <div class="text-muted small">Tersedia</div>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-layer-group text-info fs-5"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?php echo $page; ?>/<?php echo $total_pages; ?></div>
                        <div class="text-muted small">Halaman</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-500">
                        <i class="fas fa-list me-2 text-muted"></i>
                        Daftar Buku
                    </h5>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-file-export me-1"></i>Export
                    </button>
                </div>
            </div>
            
            <div class="card-body p-0">
                <!-- Search & Filter -->
                <div class="p-4 border-bottom" style="border-color: var(--gray-200) !important;">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Cari buku, penulis, atau genre...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="genreFilter">
                                <option value="">Semua Genre</option>
                                <?php
                                $genres = $koneksi->query("SELECT DISTINCT genre_buku FROM data_buku ORDER BY genre_buku")->fetchAll();
                                foreach($genres as $genre): ?>
                                    <option value="<?php echo htmlspecialchars($genre['genre_buku']); ?>">
                                        <?php echo htmlspecialchars($genre['genre_buku']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 text-md-end mt-2 mt-md-0">
                            <span class="text-muted">
                                Menampilkan <?php echo count($buku_list); ?> dari <?php echo number_format($total); ?> buku
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="8%" class="text-center">#</th>
                                <th>ID Buku</th>
                                <th>Nama Buku</th>
                                <th>Penulis</th>
                                <th>Genre</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Stok</th>
                                <th width="10%"></th>
                            </tr>
                        </thead>
                        <tbody id="bukuTable">
                            <?php if(empty($buku_list)): ?>
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-search fa-2x mb-3"></i>
                                        <h6>Tidak ada buku ditemukan</h6>
                                        <p class="mb-0">Coba ubah kata kunci pencarian</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($buku_list as $index => $row): ?>
                                <tr class="buku-row" 
                                    data-nama="<?php echo strtolower($row['nama_buku']); ?>" 
                                    data-penulis="<?php echo strtolower($row['penulis']); ?>" 
                                    data-genre="<?php echo strtolower($row['genre_buku']); ?>">
                                    <td class="text-center fw-500">
                                        <?php echo ($page-1)*$limit + $index + 1; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $row['id_buku']; ?></span>
                                    </td>
                                    <td class="fw-500"><?php echo htmlspecialchars($row['nama_buku']); ?></td>
                                    <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $row['genre_buku']; ?></span>
                                    </td>
                                    <td class="text-end fw-500 text-success">
                                        Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($row['stok'] > 0): ?>
                                            <span class="badge bg-success"><?php echo $row['stok']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Habis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-primary" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                <div class="p-4 border-top" style="border-color: var(--gray-200) !important;">
                    <nav>
                        <ul class="pagination justify-content-center mb-0">
                            <?php if($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>">Sebelumnya</a>
                                </li>
                            <?php endif; ?>

                            <?php 
                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            for($i = $start; $i <= $end; $i++): ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>">Selanjutnya</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple search & filter
        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const genre = document.getElementById('genreFilter').value.toLowerCase();
            const rows = document.querySelectorAll('.buku-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const nama = row.dataset.nama;
                const penulis = row.dataset.penulis;
                const rowGenre = row.dataset.genre;
                
                const matchSearch = !search || 
                    nama.includes(search) || 
                    penulis.includes(search);
                const matchGenre = !genre || rowGenre.includes(genre);
                
                if (matchSearch && matchGenre) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update counter
            const counter = document.querySelector('.text-md-end span');
            if (counter) {
                counter.textContent = `Menampilkan ${visibleCount} dari ${rows.length} buku`;
            }
        }

        document.getElementById('searchInput').addEventListener('input', filterTable);
        document.getElementById('genreFilter').addEventListener('change', filterTable);
    </script>
</body>
</html>