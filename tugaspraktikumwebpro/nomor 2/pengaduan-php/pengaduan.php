<?php
session_start();
if (empty($_SESSION['logged_in'])) { header('Location: index.php'); exit; }

// Inisialisasi penyimpanan pengaduan di session
if (!isset($_SESSION['pengaduan'])) $_SESSION['pengaduan'] = [];

$error   = '';
$success = '';
$step    = (int)($_POST['step'] ?? 1);

// Data dari step 1
$nama   = trim($_POST['nama']   ?? '');
$kontak = trim($_POST['kontak'] ?? '');

// ── SIMPAN PENGADUAN (step 2 submit) ──────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 2) {
    $jenis     = trim($_POST['jenis']     ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '' || $kontak === '' || $jenis === '' || $deskripsi === '') {
        $error = 'Semua field harus diisi.';
        $step  = 2;
    } else {
        $_SESSION['pengaduan'][] = [
            'id'        => 'RPT-' . strtoupper(substr(md5(uniqid()), 0, 6)),
            'nama'      => $nama,
            'kontak'    => $kontak,
            'jenis'     => $jenis,
            'deskripsi' => $deskripsi,
            'waktu'     => date('d M Y · H:i'),
            'status'    => 'Terkirim',
            'pelapor'   => $_SESSION['username'],
        ];
        $success = 'Pengaduan berhasil dikirim!';
        $step    = 3; // halaman sukses
        $nama = $kontak = '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Pengaduan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #adc5d4;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px 0;
        }

        .phone {
            width: 340px;
            background: #adc5d4;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .header {
            background: #007bff;
            color: white;
            padding: 16px;
            text-align: center;
            font-size: 17px;
            font-weight: 700;
            position: relative;
        }
        .back {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%);
            font-size: 22px; cursor: pointer;
            color: white; text-decoration: none;
        }

        /* Step indicator */
        .steps {
            display: flex;
            justify-content: center;
            gap: 8px;
            padding: 14px 0 4px;
        }
        .step-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,.4);
        }
        .step-dot.active { background: white; }

        .card {
            background: white;
            margin: 12px 16px 16px;
            padding: 24px 20px;
            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
        }
        .card h2 {
            font-size: 15px; color: #333;
            text-align: center; margin-bottom: 4px;
        }
        .card p.sub {
            text-align: center; color: #888;
            font-size: 12px; margin-bottom: 20px;
        }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; font-size: 12px;
            font-weight: 700; color: #555; margin-bottom: 6px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #eee;
            border-radius: 12px;
            font-size: 14px;
            background: #fafafa;
            outline: none;
            transition: border .2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: #007bff; background: #fff; }
        .form-group textarea { resize: vertical; }

        .btn {
            width: 100%; padding: 14px;
            background: #007bff; color: white;
            border: none; border-radius: 13px;
            font-size: 15px; font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,123,255,.3);
            transition: .2s;
        }
        .btn:hover { background: #0069d9; transform: translateY(-1px); }
        .btn.secondary {
            background: #f2f2f2; color: #555;
            box-shadow: none; margin-top: 10px;
        }

        .alert {
            margin: 0 16px 4px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
        }
        .alert-error   { background: #ffe0e0; color: #c0392b; }
        .alert-success { background: #e0f7e9; color: #27ae60; }

        /* Sukses */
        .success-screen {
            text-align: center; padding: 20px 10px;
        }
        .success-screen .s-icon {
            font-size: 56px; margin-bottom: 12px;
        }
        .success-screen h2 { color: #1a3a4a; margin-bottom: 8px; }
        .success-screen p  { color: #666; font-size: 13px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="phone">

    <div class="header">
        <a class="back" href="dashboard.php">&#8249;</a>
        Layanan Pengaduan
    </div>

    <!-- Step dots -->
    <div class="steps">
        <div class="step-dot <?= $step >= 1 ? 'active' : '' ?>"></div>
        <div class="step-dot <?= $step >= 2 ? 'active' : '' ?>"></div>
        <div class="step-dot <?= $step >= 3 ? 'active' : '' ?>"></div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($step === 1): ?>
    <!-- ── STEP 1: Identitas ─────────────────────────────── -->
    <div class="card">
        <h2>Langkah 1 dari 2</h2>
        <p class="sub">Masukkan nama dan kontak Anda</p>
        <form method="POST">
            <input type="hidden" name="step" value="2">
            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required value="<?= htmlspecialchars($nama) ?>">
            </div>
            <div class="form-group">
                <label>Email atau No. HP *</label>
                <input type="text" name="kontak" placeholder="email@contoh.com atau 08123..." required value="<?= htmlspecialchars($kontak) ?>">
            </div>
            <button type="submit" class="btn">Lanjut →</button>
        </form>
    </div>

    <?php elseif ($step === 2): ?>
    <!-- ── STEP 2: Detail Pengaduan ──────────────────────── -->
    <div class="card">
        <h2>Langkah 2 dari 2</h2>
        <p class="sub">Pilih jenis dan jelaskan pengaduan Anda</p>
        <form method="POST">
            <input type="hidden" name="step" value="2">
            <input type="hidden" name="nama"   value="<?= htmlspecialchars($nama) ?>">
            <input type="hidden" name="kontak" value="<?= htmlspecialchars($kontak) ?>">

            <div class="form-group">
                <label>Jenis Pengaduan *</label>
                <select name="jenis" required>
                    <option value="" disabled selected>Pilih jenis pengaduan</option>
                    <option>Laporan</option>
                    <option>Fasilitas</option>
                    <option>Sampah Menumpuk</option>
                    <option>Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Deskripsi Pengaduan *</label>
                <textarea name="deskripsi" rows="5" placeholder="Jelaskan secara detail..." required></textarea>
            </div>
            <button type="submit" class="btn">Kirim Pengaduan 📤</button>
        </form>
        <form method="POST">
            <input type="hidden" name="step" value="1">
            <button type="submit" class="btn secondary">← Kembali</button>
        </form>
    </div>

    <?php elseif ($step === 3): ?>
    <!-- ── STEP 3: Sukses ────────────────────────────────── -->
    <div class="card">
        <div class="success-screen">
            <div class="s-icon">✅</div>
            <h2>Pengaduan Terkirim!</h2>
            <p>Pengaduan Anda telah berhasil dicatat dan akan segera ditindaklanjuti.</p>
            <a href="riwayat.php"><button class="btn">Lihat Riwayat</button></a>
            <br>
            <a href="dashboard.php"><button class="btn secondary" style="margin-top:10px">Kembali ke Dashboard</button></a>
        </div>
    </div>
    <?php endif; ?>

</div>
</body>
</html>
