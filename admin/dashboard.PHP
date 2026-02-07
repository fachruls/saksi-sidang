<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

include '../includes/db.php';

// Ambil semua nomor perkara unik
$stmt = $pdo->query("SELECT DISTINCT nomor_perkara, MIN(created_at) as created_at FROM saksi GROUP BY nomor_perkara ORDER BY created_at DESC");
$perkara_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Proses hapus data
if (isset($_GET['hapus'])) {
    $nomor_perkara = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM saksi WHERE nomor_perkara = ?");
    $stmt->execute([$nomor_perkara]);
    header('Location: dashboard.php?hapus_sukses=1');
    exit;
}

$message = '';
if (isset($_GET['hapus_sukses'])) {
    $message = "✅ Data saksi berhasil dihapus.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pengadilan Agama Sendawar</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Noto Sans', Arial, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background-color: #1a5632;
            color: white;
            padding-top: 20px;
            z-index: 100;
        }
        
        .sidebar-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .sidebar-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .sidebar-title {
            font-size: 16px;
            font-weight: 600;
        }
        
        .sidebar-subtitle {
            font-size: 12px;
            opacity: 0.8;
        }
        
        .sidebar-menu {
            margin-top: 20px;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            text-decoration: none;
            color: white;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            border-left: 3px solid #4CAF50;
        }
        
        .menu-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .header-title {
            font-size: 24px;
            color: #1a5632;
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            background: #1a5632;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-weight: bold;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-section input, .filter-section button {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .filter-section button {
            background: #1a5632;
            color: white;
            cursor: pointer;
        }
        
        /* Message */
        .message-container {
            max-width: 800px;
            margin: 0 auto 20px;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 500;
            text-align: center;
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
            border: 1px solid #28a745;
        }
        
        /* Case Card */
        .case-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .case-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .case-title {
            font-size: 18px;
            color: #1a5632;
            font-weight: 600;
        }
        
        .case-actions {
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            padding: 8px 15px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            font-weight: 500;
        }
        
        .btn-cetak {
            background: #1a5632;
            color: white;
        }
        
        .btn-hapus {
            background: #dc3545;
            color: white;
        }
        
        .btn-hapus:hover {
            background: #c82333;
        }
        
        /* Table */
        .case-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .case-table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
        }
        
        .case-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .case-table tr:hover {
            background: #f9f9f9;
        }
        
        .saksi-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        
        .saksi-i {
            background: #007bff;
        }
        
        .saksi-ii {
            background: #28a745;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: #6c757d;
        }
        
        .empty-icon {
            font-size: 40px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 20px 0;
            color: #6c757d;
            font-size: 12px;
            border-top: 1px solid #eee;
            margin-top: 30px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar-title, .sidebar-subtitle { display: none; }
            .menu-item span { display: none; }
            .main-content { margin-left: 70px; }
            .case-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .filter-section { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="../assets/logo.png" alt="Logo Pengadilan Agama Sendawar">
            </div>
            <div>
                <div class="sidebar-title">Pengadilan Agama</div>
                <div class="sidebar-subtitle">Sendawar</div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="header-title">Dashboard Admin</h1>
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
                <span><?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></span>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="message-container"><?= $message ?></div>
        <?php endif; ?>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <input type="text" id="searchInput" placeholder="Cari nomor perkara, nama, atau NIK...">
            <input type="date" id="dateFilter">
            <button onclick="applyFilter()">Terapkan Filter</button>
            <button onclick="resetFilter()" style="background:#6c757d;">Reset</button>
        </div>
        
        <?php if (empty($perkara_list)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>Belum ada data saksi yang dimasukkan</div>
                <p style="margin-top: 8px; color: #6c757d;">Data akan muncul setelah pihak berperkara mengisi formulir.</p>
            </div>
        <?php else: ?>
            <?php foreach ($perkara_list as $perkara): ?>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM saksi WHERE nomor_perkara = ? ORDER BY saksi_tipe");
                $stmt->execute([$perkara['nomor_perkara']]);
                $saksi_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                
                <div class="case-card" data-perkara="<?= htmlspecialchars($perkara['nomor_perkara']) ?>" data-tanggal="<?= date('Y-m-d', strtotime($perkara['created_at'])) ?>">
                    <div class="case-header">
                        <div class="case-title">Nomor Perkara: <?= htmlspecialchars($perkara['nomor_perkara']) ?></div>
                        <div class="case-actions">
                            <a href="../generate_docx.php?nomor_perkara=<?= urlencode($perkara['nomor_perkara']) ?>" class="action-btn btn-cetak">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                            <a href="?hapus=<?= urlencode($perkara['nomor_perkara']) ?>" class="action-btn btn-hapus" onclick="return confirm('Yakin hapus data saksi untuk perkara ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                    
                    <table class="case-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Saksi</th>
                                <th>Nama Lengkap</th>
                                <th>NIK</th>
                                <th>Alamat</th>
                                <th>Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($saksi_data as $index => $saksi): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <span class="saksi-badge saksi-<?= strtolower($saksi['saksi_tipe']) ?>">
                                            SAKSI <?= htmlspecialchars($saksi['saksi_tipe']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($saksi['nama_lengkap']) ?></td>
                                    <td><?= htmlspecialchars($saksi['nomor_nik']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($saksi['kelurahan_desa']) ?>, 
                                        <?= htmlspecialchars($saksi['kecamatan']) ?>
                                    </td>
                                    <td><?= date('d M Y H:i', strtotime($saksi['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="footer">
            <p>Pengadilan Agama Sendawar &copy; <?= date('Y') ?></p>
            <p>Sistem Instrumen Saksi Sidang - Aplikasi Administrasi Peradilan</p>
        </div>
    </div>

    <script>
        // Filter dan pencarian
        function applyFilter() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const dateFilter = document.getElementById('dateFilter').value;
            const cards = document.querySelectorAll('.case-card');
            
            cards.forEach(card => {
                const perkara = card.getAttribute('data-perkara').toLowerCase();
                const tanggal = card.getAttribute('data-tanggal');
                const textContent = card.textContent.toLowerCase();
                
                const matchesSearch = searchTerm === '' || 
                    perkara.includes(searchTerm) || 
                    textContent.includes(searchTerm);
                const matchesDate = dateFilter === '' || tanggal === dateFilter;
                
                card.style.display = (matchesSearch && matchesDate) ? 'block' : 'none';
            });
        }
        
        function resetFilter() {
            document.getElementById('searchInput').value = '';
            document.getElementById('dateFilter').value = '';
            const cards = document.querySelectorAll('.case-card');
            cards.forEach(card => card.style.display = 'block');
        }
        
        // Event listeners
        document.getElementById('searchInput').addEventListener('keyup', applyFilter);
        document.getElementById('dateFilter').addEventListener('change', applyFilter);
    </script>
</body>
</html>