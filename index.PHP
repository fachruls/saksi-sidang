<?php
include 'includes/db.php';
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validasi NIK Saksi I
        if (!empty($_POST['nomor_nik_i'])) {
            $stmt = $pdo->prepare("SELECT id FROM saksi WHERE nomor_nik = ?");
            $stmt->execute([$_POST['nomor_nik_i']]);
            if ($stmt->fetch()) {
                throw new Exception("NIK Saksi I sudah terdaftar.");
            }
        }

        // Validasi NIK Saksi II
        if (!empty($_POST['nomor_nik_ii'])) {
            $stmt = $pdo->prepare("SELECT id FROM saksi WHERE nomor_nik = ?");
            $stmt->execute([$_POST['nomor_nik_ii']]);
            if ($stmt->fetch()) {
                throw new Exception("NIK Saksi II sudah terdaftar.");
            }
        }

        $nomor_antrean = $_POST['nomor_antrean'] ?? '';
        $nomor_perkara = $_POST['nomor_perkara'] ?? '';
        $nomor_perkara_tahun = $_POST['nomor_perkara_tahun'] ?? date('Y');
        $nomor_perkara_kode = $_POST['nomor_perkara_kode'] ?? 'PA.S';

        // Simpan Saksi I
        $stmt = $pdo->prepare("
            INSERT INTO saksi (
                nomor_antrean, nomor_perkara, saksi_tipe,
                nama_lengkap, nama_ayah_kandung, jenis_kelamin, nomor_nik,
                tempat_lahir, tanggal_lahir, umur, agama, gol_darah,
                status_perkawinan, pendidikan_terakhir, pekerjaan,
                alamat_jalan, alamat_gang, alamat_rt, alamat_rw, alamat_nomor,
                kelurahan_desa, kecamatan, kabupaten_kota, propinsi, hubungan_dengan_pt
            ) VALUES (?, ?, 'I', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $nomor_antrean, $nomor_perkara,
            $_POST['nama_lengkap_i'] ?? '',
            $_POST['nama_ayah_kandung_i'] ?? '',
            $_POST['jenis_kelamin_i'] ?? '',
            $_POST['nomor_nik_i'] ?? '',
            $_POST['tempat_lahir_i'] ?? '',
            $_POST['tanggal_lahir_i'] ?? '',
            $_POST['umur_i'] ?? 0,
            $_POST['agama_i'] ?? '',
            $_POST['gol_darah_i'] ?? '',
            $_POST['status_perkawinan_i'] ?? '',
            $_POST['pendidikan_terakhir_i'] ?? '',
            $_POST['pekerjaan_i'] ?? '',
            $_POST['alamat_jalan_i'] ?? '',
            $_POST['alamat_gang_i'] ?? '',
            $_POST['alamat_rt_i'] ?? '',
            $_POST['alamat_rw_i'] ?? '',
            $_POST['alamat_nomor_i'] ?? '',
            $_POST['kelurahan_desa_i'] ?? '',
            $_POST['kecamatan_i'] ?? '',
            $_POST['kabupaten_kota_i'] ?? '',
            $_POST['propinsi_i'] ?? '',
            $_POST['hubungan_dengan_pt_i'] ?? ''
        ]);

        // Simpan Saksi II
        $stmt = $pdo->prepare("
            INSERT INTO saksi (
                nomor_antrean, nomor_perkara, saksi_tipe,
                nama_lengkap, nama_ayah_kandung, jenis_kelamin, nomor_nik,
                tempat_lahir, tanggal_lahir, umur, agama, gol_darah,
                status_perkawinan, pendidikan_terakhir, pekerjaan,
                alamat_jalan, alamat_gang, alamat_rt, alamat_rw, alamat_nomor,
                kelurahan_desa, kecamatan, kabupaten_kota, propinsi, hubungan_dengan_pt
            ) VALUES (?, ?, 'II', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $nomor_antrean, $nomor_perkara,
            $_POST['nama_lengkap_ii'] ?? '',
            $_POST['nama_ayah_kandung_ii'] ?? '',
            $_POST['jenis_kelamin_ii'] ?? '',
            $_POST['nomor_nik_ii'] ?? '',
            $_POST['tempat_lahir_ii'] ?? '',
            $_POST['tanggal_lahir_ii'] ?? '',
            $_POST['umur_ii'] ?? 0,
            $_POST['agama_ii'] ?? '',
            $_POST['gol_darah_ii'] ?? '',
            $_POST['status_perkawinan_ii'] ?? '',
            $_POST['pendidikan_terakhir_ii'] ?? '',
            $_POST['pekerjaan_ii'] ?? '',
            $_POST['alamat_jalan_ii'] ?? '',
            $_POST['alamat_gang_ii'] ?? '',
            $_POST['alamat_rt_ii'] ?? '',
            $_POST['alamat_rw_ii'] ?? '',
            $_POST['alamat_nomor_ii'] ?? '',
            $_POST['kelurahan_desa_ii'] ?? '',
            $_POST['kecamatan_ii'] ?? '',
            $_POST['kabupaten_kota_ii'] ?? '',
            $_POST['propinsi_ii'] ?? '',
            $_POST['hubungan_dengan_pt_ii'] ?? ''
        ]);

        $message = "✅ Data saksi berhasil disimpan! Silakan serahkan bukti ini kepada petugas.";
        $success = true;
    } catch (Exception $e) {
        $message = "❌ " . htmlspecialchars($e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>INSTRUMEN SAKSI - Pengadilan Agama Sendawar</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a5632;
            --secondary-color: #2e7d32;
            --accent-color: #4caf50;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-color: #d1d5db;
            --success-color: #28a745;
            --error-color: #dc3545;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Noto Sans', Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf9 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            padding: 15px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Styles */
        .header-container {
            background: white;
            border-bottom: 1px solid #ddd;
            padding: 25px 0;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo-container {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            flex-shrink: 0;
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .text-container {
            text-align: center;
            flex-grow: 1;
        }

        .institution-name {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            letter-spacing: 1px;
            margin: 0;
            line-height: 1.2;
        }

        .institution-location {
            font-size: 16px;
            color: var(--secondary-color);
            font-weight: 500;
            margin: 8px 0 0;
        }

        .institution-address {
            font-size: 14px;
            color: #6c757d;
            margin: 5px 0 15px;
        }

        .document-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            letter-spacing: 1px;
            margin: 20px 0 0;
            padding-top: 15px;
            border-top: 2px solid #e9ecef;
            display: inline-block;
        }

        .document-subtitle {
            font-size: 15px;
            color: #666;
            text-align: center;
            margin: 5px 0 0;
        }

        /* Form Styles */
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .form-header {
            background: var(--primary-color);
            color: white;
            padding: 18px 20px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .antrean-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .antrean-input {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .antrean-input label {
            font-weight: 500;
            font-size: 14px;
        }

        .antrean-input input {
            width: 150px;
            padding: 7px 10px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-weight: 500;
            font-size: 14px;
        }

        .perkara-section {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .perkara-input {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .perkara-input input {
            width: 90px;
            padding: 5px 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-weight: 500;
            font-size: 14px;
        }

        .form-body {
            padding: 20px;
        }

        .form-section {
            margin-bottom: 25px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 20px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 6px;
            border-bottom: 2px solid var(--accent-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: var(--accent-color);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px 20px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(26, 86, 50, 0.2);
        }

        .radio-group {
            display: flex;
            gap: 12px;
            margin-top: 4px;
            flex-wrap: wrap;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 14px;
        }

        .radio-option input {
            width: auto;
        }

        .alamat-group {
            grid-column: span 2;
        }

        .alamat-subgroup {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 12px;
            margin-top: 6px;
        }

        .alamat-subgroup .form-group {
            margin-bottom: 0;
        }

        .saksi-type-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .saksi-i {
            background: rgba(46, 125, 50, 0.15);
            color: var(--secondary-color);
            border: 1px solid var(--secondary-color);
        }

        .saksi-ii {
            background: rgba(76, 175, 80, 0.15);
            color: var(--accent-color);
            border: 1px solid var(--accent-color);
        }

        /* Button & Footer */
        .form-footer {
            padding: 18px 20px;
            background: #f8f9fa;
            border-top: 1px solid var(--border-color);
            text-align: center;
        }

        .submit-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 3px 8px rgba(26, 86, 50, 0.3);
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }

        .submit-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(26, 86, 50, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn.loading {
            opacity: 0.8;
            cursor: not-allowed;
        }

        .submit-btn.loading:after {
            content: "";
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255,255,255,0.5);
            border-top-color: white;
            border-radius: 50%;
            margin-left: 6px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Messages */
        .message-container {
            max-width: 800px;
            margin: 15px auto;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 500;
            text-align: center;
            animation: fadeIn 0.5s;
            font-size: 15px;
        }

        .success-message {
            background: rgba(40, 167, 69, 0.15);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }

        .error-message {
            background: rgba(220, 53, 69, 0.15);
            color: var(--error-color);
            border: 1px solid var(--error-color);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Helper Text */
        .helper-text {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
            font-style: italic;
        }

        .required::after {
            content: " *";
            color: var(--error-color);
        }

        /* Progress Indicator */
        .progress-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .progress-steps {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .progress-step {
            text-align: center;
            position: relative;
            min-width: 80px;
        }

        .step-number {
            width: 28px;
            height: 28px;
            background: var(--border-color);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 13px;
            margin: 0 auto 6px;
            transition: var(--transition);
        }

        .step-label {
            font-size: 13px;
            font-weight: 500;
            color: #666;
        }

        .progress-step.active .step-number {
            background: var(--primary-color);
        }

        .progress-step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                padding: 0 15px;
            }
            
            .logo-container {
                width: 60px;
                height: 60px;
            }
            
            .institution-name {
                font-size: 20px;
            }
            
            .institution-location {
                font-size: 14px;
            }
            
            .institution-address {
                font-size: 12px;
            }
            
            .document-title {
                font-size: 24px;
                padding-top: 10px;
            }
            
            .document-subtitle {
                font-size: 13px;
            }

            .antrean-section, .perkara-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .antrean-input, .perkara-input {
                width: 100%;
            }

            .antrean-input input, .perkara-input input {
                width: 100%;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .alamat-subgroup {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 22px;
            }

            .institution-name {
                font-size: 19px;
            }
        }

        @media (max-width: 480px) {
            .form-body {
                padding: 15px;
            }

            .radio-group {
                flex-direction: column;
                gap: 6px;
            }

            .submit-btn {
                padding: 14px;
                font-size: 16px;
            }

            .institution-name {
                font-size: 18px;
            }

            .document-title {
                font-size: 22px;
            }

            .section-title {
                font-size: 17px;
            }
        }

        /* Privacy Notice */
        .privacy-notice {
            background: rgba(26, 86, 50, 0.05);
            border-left: 4px solid var(--primary-color);
            padding: 12px 15px;
            border-radius: 0 8px 8px 0;
            margin: 20px 0;
            font-size: 14px;
            color: var(--dark-color);
        }

        .privacy-notice i {
            color: var(--primary-color);
            margin-right: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Logo -->
        <div class="header-container">
            <div class="header-content">
                <div class="logo-container">
                    <img src="assets/logo.png" alt="Logo Pengadilan Agama Sendawar" class="logo-institution" onerror="this.style.display='none'">
                </div>
                
                <div class="text-container">
                    <h1 class="institution-name">PENGADILAN AGAMA SENDAWAR</h1>
                    <div class="institution-location">Kabupaten Kutai Barat, Provinsi Kalimantan Timur</div>
                    <div class="institution-address">Jl. Paulus Doy Lambeng, Barong Tongkok, Kec. Barong Tongkok</div>
                    
                    <h2 class="document-title">SIMSAK</h2>
                    <div class="document-subtitle">Sistem Informasi Manajemen Saksi</div>
                </div>
            </div>
        </div>

        <!-- Success/Error Message -->
        <?php if ($message): ?>
            <div class="message-container <?= $success ? 'success-message' : 'error-message' ?>">
                <i class="<?= $success ? 'fas fa-check-circle' : 'fas fa-exclamation-circle' ?>"></i>
                <?= $message ?>
            </div>
        <?php endif; ?>

        <!-- Privacy Notice -->
        <div class="privacy-notice">
            <i class="fas fa-lock"></i>
            <strong>Privasi Data:</strong> Data yang Anda masukkan akan dijaga kerahasiaannya sesuai ketentuan peraturan perundang-undangan dan hanya digunakan untuk keperluan persidangan.
        </div>

        <!-- Progress Steps -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="progress-step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Nomor Perkara</div>
                </div>
                <div class="progress-step active">
                    <div class="step-number">2</div>
                    <div class="step-label">Data Saksi I</div>
                </div>
                <div class="progress-step active">
                    <div class="step-number">3</div>
                    <div class="step-label">Data Saksi II</div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <form method="POST" class="form-container" id="saksiForm">
            <div class="form-header">
                <div class="antrean-section">
                    <div class="antrean-input">
                        <label for="nomor_antrean">Nomor Antrean Sidang:</label>
                        <input type="text" id="nomor_antrean" name="nomor_antrean" value="<?= htmlspecialchars($_POST['nomor_antrean'] ?? '') ?>" placeholder="Isi nomor antrean">
                    </div>
                    <div class="saksi-type">
                        <span>SAKSI: P / T</span>
                    </div>
                </div>

                <div class="perkara-section">
                    <div class="perkara-input">
                        <span>Nomor Perkara:</span>
                        <input type="text" name="nomor_perkara" value="<?= htmlspecialchars($_POST['nomor_perkara'] ?? '') ?>" placeholder="Nomor" required>
                        <span>/Pdt.G/</span>
                        <input type="text" name="nomor_perkara_tahun" value="<?= htmlspecialchars($_POST['nomor_perkara_tahun'] ?? date('Y')) ?>" maxlength="4" style="width: 55px;" placeholder="<?= date('Y') ?>" required>
                        <span>/</span>
                        <input type="text" name="nomor_perkara_kode" value="<?= htmlspecialchars($_POST['nomor_perkara_kode'] ?? 'PA.S') ?>" style="width: 50px;" placeholder="PA.S" required>
                    </div>
                </div>
            </div>

            <div class="form-body">
                <!-- Saksi I Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-tie"></i>
                        <span class="saksi-type-badge saksi-i">SAKSI I</span>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap_i" class="form-control" value="<?= htmlspecialchars($_POST['nama_lengkap_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Nama Ayah Kandung</label>
                            <input type="text" name="nama_ayah_kandung_i" class="form-control" value="<?= htmlspecialchars($_POST['nama_ayah_kandung_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Jenis Kelamin</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="jk_l_i" name="jenis_kelamin_i" value="L" <?= ($_POST['jenis_kelamin_i'] ?? '') == 'L' ? 'checked' : '' ?> required>
                                    <label for="jk_l_i">Laki-laki</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="jk_p_i" name="jenis_kelamin_i" value="P" <?= ($_POST['jenis_kelamin_i'] ?? '') == 'P' ? 'checked' : '' ?>>
                                    <label for="jk_p_i">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="required">Nomor NIK</label>
                            <input type="text" name="nomor_nik_i" class="form-control" value="<?= htmlspecialchars($_POST['nomor_nik_i'] ?? '') ?>" maxlength="16" required>
                            <div class="helper-text">Masukkan 16 digit NIK sesuai KTP</div>
                        </div>

                        <div class="form-group">
                            <label class="required">Tempat, Tanggal Lahir</label>
                            <input type="text" name="tempat_lahir_i" class="form-control" value="<?= htmlspecialchars($_POST['tempat_lahir_i'] ?? '') ?>" placeholder="Tempat lahir" required style="margin-bottom: 6px;">
                            <input type="date" name="tanggal_lahir_i" class="form-control" value="<?= htmlspecialchars($_POST['tanggal_lahir_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Umur (tahun)</label>
                            <input type="number" name="umur_i" class="form-control" value="<?= htmlspecialchars($_POST['umur_i'] ?? '') ?>" min="1" max="120">
                            <div class="helper-text">Akan terisi otomatis jika tanggal lahir diisi</div>
                        </div>

                        <div class="form-group">
                            <label class="required">Agama</label>
                            <select name="agama_i" class="form-control" required>
                                <option value="">-- Pilih Agama --</option>
                                <option value="Islam" <?= ($_POST['agama_i'] ?? '') == 'Islam' ? 'selected' : '' ?>>Islam</option>
                                <option value="Kristen" <?= ($_POST['agama_i'] ?? '') == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                                <option value="Katolik" <?= ($_POST['agama_i'] ?? '') == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                                <option value="Hindu" <?= ($_POST['agama_i'] ?? '') == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                                <option value="Buddha" <?= ($_POST['agama_i'] ?? '') == 'Buddha' ? 'selected' : '' ?>>Buddha</option>
                                <option value="Konghucu" <?= ($_POST['agama_i'] ?? '') == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status Perkawinan</label>
                            <select name="status_perkawinan_i" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="Belum Kawin" <?= ($_POST['status_perkawinan_i'] ?? '') == 'Belum Kawin' ? 'selected' : '' ?>>Belum Kawin</option>
                                <option value="Kawin" <?= ($_POST['status_perkawinan_i'] ?? '') == 'Kawin' ? 'selected' : '' ?>>Kawin</option>
                                <option value="Janda" <?= ($_POST['status_perkawinan_i'] ?? '') == 'Janda' ? 'selected' : '' ?>>Janda</option>
                                <option value="Duda" <?= ($_POST['status_perkawinan_i'] ?? '') == 'Duda' ? 'selected' : '' ?>>Duda</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_terakhir_i" class="form-control" value="<?= htmlspecialchars($_POST['pendidikan_terakhir_i'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan</label>
                            <input type="text" name="pekerjaan_i" class="form-control" value="<?= htmlspecialchars($_POST['pekerjaan_i'] ?? '') ?>">
                        </div>

                        <div class="form-group alamat-group">
                            <label class="required">Alamat Lengkap</label>
                            <input type="text" name="alamat_jalan_i" class="form-control" value="<?= htmlspecialchars($_POST['alamat_jalan_i'] ?? '') ?>" placeholder="Jalan" required>
                            <input type="text" name="alamat_gang_i" class="form-control" value="<?= htmlspecialchars($_POST['alamat_gang_i'] ?? '') ?>" placeholder="Gang/Dusun" style="margin-top: 6px;">

                            <div class="alamat-subgroup">
                                <div class="form-group">
                                    <label>RT</label>
                                    <input type="text" name="alamat_rt_i" class="form-control" value="<?= htmlspecialchars($_POST['alamat_rt_i'] ?? '') ?>" maxlength="3">
                                </div>
                                <div class="form-group">
                                    <label>RW</label>
                                    <input type="text" name="alamat_rw_i" class="form-control" value="<?= htmlspecialchars($_POST['alamat_rw_i'] ?? '') ?>" maxlength="3">
                                </div>
                                <div class="form-group">
                                    <label>Nomor Rumah</label>
                                    <input type="text" name="alamat_nomor_i" class="form-control" value="<?= htmlspecialchars($_POST['alamat_nomor_i'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="required">Kelurahan/Desa</label>
                            <input type="text" name="kelurahan_desa_i" class="form-control" value="<?= htmlspecialchars($_POST['kelurahan_desa_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Kecamatan</label>
                            <input type="text" name="kecamatan_i" class="form-control" value="<?= htmlspecialchars($_POST['kecamatan_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Kabupaten/Kota</label>
                            <input type="text" name="kabupaten_kota_i" class="form-control" value="<?= htmlspecialchars($_POST['kabupaten_kota_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Propinsi</label>
                            <input type="text" name="propinsi_i" class="form-control" value="<?= htmlspecialchars($_POST['propinsi_i'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Hubungan Dengan Pihak</label>
                            <select name="hubungan_dengan_pt_i" class="form-control">
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="Penggugat" <?= ($_POST['hubungan_dengan_pt_i'] ?? '') == 'Penggugat' ? 'selected' : '' ?>>Penggugat</option>
                                <option value="Tergugat" <?= ($_POST['hubungan_dengan_pt_i'] ?? '') == 'Tergugat' ? 'selected' : '' ?>>Tergugat</option>
                                <option value="Keluarga" <?= ($_POST['hubungan_dengan_pt_i'] ?? '') == 'Keluarga' ? 'selected' : '' ?>>Keluarga</option>
                                <option value="Tetangga" <?= ($_POST['hubungan_dengan_pt_i'] ?? '') == 'Tetangga' ? 'selected' : '' ?>>Tetangga</option>
                                <option value="Rekan Kerja" <?= ($_POST['hubungan_dengan_pt_i'] ?? '') == 'Rekan Kerja' ? 'selected' : '' ?>>Rekan Kerja</option>
                                <option value="Lainnya" <?= ($_POST['hubungan_dengan_pt_i'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Saksi II Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-tie"></i>
                        <span class="saksi-type-badge saksi-ii">SAKSI II</span>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap_ii" class="form-control" value="<?= htmlspecialchars($_POST['nama_lengkap_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Nama Ayah Kandung</label>
                            <input type="text" name="nama_ayah_kandung_ii" class="form-control" value="<?= htmlspecialchars($_POST['nama_ayah_kandung_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Jenis Kelamin</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="jk_l_ii" name="jenis_kelamin_ii" value="L" <?= ($_POST['jenis_kelamin_ii'] ?? '') == 'L' ? 'checked' : '' ?> required>
                                    <label for="jk_l_ii">Laki-laki</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="jk_p_ii" name="jenis_kelamin_ii" value="P" <?= ($_POST['jenis_kelamin_ii'] ?? '') == 'P' ? 'checked' : '' ?>>
                                    <label for="jk_p_ii">Perempuan</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="required">Nomor NIK</label>
                            <input type="text" name="nomor_nik_ii" class="form-control" value="<?= htmlspecialchars($_POST['nomor_nik_ii'] ?? '') ?>" maxlength="16" required>
                            <div class="helper-text">Masukkan 16 digit NIK sesuai KTP</div>
                        </div>

                        <div class="form-group">
                            <label class="required">Tempat, Tanggal Lahir</label>
                            <input type="text" name="tempat_lahir_ii" class="form-control" value="<?= htmlspecialchars($_POST['tempat_lahir_ii'] ?? '') ?>" placeholder="Tempat lahir" required style="margin-bottom: 6px;">
                            <input type="date" name="tanggal_lahir_ii" class="form-control" value="<?= htmlspecialchars($_POST['tanggal_lahir_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Umur (tahun)</label>
                            <input type="number" name="umur_ii" class="form-control" value="<?= htmlspecialchars($_POST['umur_ii'] ?? '') ?>" min="1" max="120">
                            <div class="helper-text">Akan terisi otomatis jika tanggal lahir diisi</div>
                        </div>

                        <div class="form-group">
                            <label class="required">Agama</label>
                            <select name="agama_ii" class="form-control" required>
                                <option value="">-- Pilih Agama --</option>
                                <option value="Islam" <?= ($_POST['agama_ii'] ?? '') == 'Islam' ? 'selected' : '' ?>>Islam</option>
                                <option value="Kristen" <?= ($_POST['agama_ii'] ?? '') == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                                <option value="Katolik" <?= ($_POST['agama_ii'] ?? '') == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                                <option value="Hindu" <?= ($_POST['agama_ii'] ?? '') == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                                <option value="Buddha" <?= ($_POST['agama_ii'] ?? '') == 'Buddha' ? 'selected' : '' ?>>Buddha</option>
                                <option value="Konghucu" <?= ($_POST['agama_ii'] ?? '') == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Status Perkawinan</label>
                            <select name="status_perkawinan_ii" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                <option value="Belum Kawin" <?= ($_POST['status_perkawinan_ii'] ?? '') == 'Belum Kawin' ? 'selected' : '' ?>>Belum Kawin</option>
                                <option value="Kawin" <?= ($_POST['status_perkawinan_ii'] ?? '') == 'Kawin' ? 'selected' : '' ?>>Kawin</option>
                                <option value="Janda" <?= ($_POST['status_perkawinan_ii'] ?? '') == 'Janda' ? 'selected' : '' ?>>Janda</option>
                                <option value="Duda" <?= ($_POST['status_perkawinan_ii'] ?? '') == 'Duda' ? 'selected' : '' ?>>Duda</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan_terakhir_ii" class="form-control" value="<?= htmlspecialchars($_POST['pendidikan_terakhir_ii'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan</label>
                            <input type="text" name="pekerjaan_ii" class="form-control" value="<?= htmlspecialchars($_POST['pekerjaan_ii'] ?? '') ?>">
                        </div>

                        <div class="form-group alamat-group">
                            <label class="required">Alamat Lengkap</label>
                            <input type="text" name="alamat_jalan_ii" class="form-control" value="<?= htmlspecialchars($_POST['alamat_jalan_ii'] ?? '') ?>" placeholder="Jalan" required>
                            <input type="text" name="alamat_gang_ii" class="form-control" value="<?= htmlspecialchars($_POST['alamat_gang_ii'] ?? '') ?>" placeholder="Gang/Dusun" style="margin-top: 6px;">

                            <div class="alamat-subgroup">
                                <div class="form-group">
                                    <label>RT</label>
                                    <input type="text" name="alamat_rt_ii" class="form-control" value="<?= htmlspecialchars($_POST['alamat_rt_ii'] ?? '') ?>" maxlength="3">
                                </div>
                                <div class="form-group">
                                    <label>RW</label>
                                    <input type="text" name="alamat_rw_ii" class="form-control" value="<?= htmlspecialchars($_POST['alamat_rw_ii'] ?? '') ?>" maxlength="3">
                                </div>
                                <div class="form-group">
                                    <label>Nomor Rumah</label>
                                    <input type="text" name="alamat_nomor_ii" class="form-control" value="<?= htmlspecialchars($_POST['alamat_nomor_ii'] ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="required">Kelurahan/Desa</label>
                            <input type="text" name="kelurahan_desa_ii" class="form-control" value="<?= htmlspecialchars($_POST['kelurahan_desa_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Kecamatan</label>
                            <input type="text" name="kecamatan_ii" class="form-control" value="<?= htmlspecialchars($_POST['kecamatan_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Kabupaten/Kota</label>
                            <input type="text" name="kabupaten_kota_ii" class="form-control" value="<?= htmlspecialchars($_POST['kabupaten_kota_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="required">Propinsi</label>
                            <input type="text" name="propinsi_ii" class="form-control" value="<?= htmlspecialchars($_POST['propinsi_ii'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Hubungan Dengan Pihak</label>
                            <select name="hubungan_dengan_pt_ii" class="form-control">
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="Penggugat" <?= ($_POST['hubungan_dengan_pt_ii'] ?? '') == 'Penggugat' ? 'selected' : '' ?>>Penggugat</option>
                                <option value="Tergugat" <?= ($_POST['hubungan_dengan_pt_ii'] ?? '') == 'Tergugat' ? 'selected' : '' ?>>Tergugat</option>
                                <option value="Keluarga" <?= ($_POST['hubungan_dengan_pt_ii'] ?? '') == 'Keluarga' ? 'selected' : '' ?>>Keluarga</option>
                                <option value="Tetangga" <?= ($_POST['hubungan_dengan_pt_ii'] ?? '') == 'Tetangga' ? 'selected' : '' ?>>Tetangga</option>
                                <option value="Rekan Kerja" <?= ($_POST['hubungan_dengan_pt_ii'] ?? '') == 'Rekan Kerja' ? 'selected' : '' ?>>Rekan Kerja</option>
                                <option value="Lainnya" <?= ($_POST['hubungan_dengan_pt_ii'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="submit-btn" id="submitButton">
                    <i class="fas fa-save"></i> SIMPAN DATA SAKSI
                </button>
                <p class="helper-text" style="margin-top: 10px; font-size: 13px; color: var(--primary-color);">
                    <i class="fas fa-info-circle"></i> Setelah disimpan, data dapat dilihat dan dicetak oleh petugas Pengadilan Agama Sendawar
                </p>
            </div>
        </form>

        <div style="text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid var(--border-color); color: var(--primary-color); font-weight: 500; font-size: 14px;">
            <i class="fas fa-shield-alt"></i> © <?= date('Y') ?> Pengadilan Agama Sendawar - Sistem Instrumen Saksi Sidang
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('saksiForm');
    const submitButton = document.getElementById('submitButton');

    // Form submission with loading state
    form.addEventListener('submit', function() {
        submitButton.classList.add('loading');
        submitButton.disabled = true;
    });

    // Real-time NIK validation
    const nikInputs = document.querySelectorAll('input[name$="_nik_i"], input[name$="_nik_ii"]');
    nikInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 16) {
                this.value = this.value.substring(0, 16);
            }
        });
    });

    // Auto-calculate age from birth date — for BOTH saksi I and II
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        input.addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            // Determine which umur field to update based on input name
            let umurFieldName = '';
            if (this.name === 'tanggal_lahir_i') {
                umurFieldName = 'umur_i';
            } else if (this.name === 'tanggal_lahir_ii') {
                umurFieldName = 'umur_ii';
            }

            if (umurFieldName) {
                const umurInput = document.querySelector(`input[name="${umurFieldName}"]`);
                if (umurInput && age >= 0) {
                    umurInput.value = age;
                }
            }
        });
    });

    // Smooth scroll to error messages
    <?php if ($message && !$success): ?>
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    <?php endif; ?>
});
</script>
</body>
</html>