<?php
session_start();
if (empty($_SESSION['logged_in'])) { header('Location: index.php'); exit; }

$role      = $_SESSION['role'];
$username  = $_SESSION['username'];
$pengaduan = $_SESSION['pengaduan'] ?? [];

// Filter: Warga hanya lihat milik sendiri
if ($role === 'Warga') {
    $pengaduan = array_filter($pengaduan, fn($p) => $p['pelapor'] === $username);
}

// Search
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $pengaduan = array_filter($pengaduan, function($p) use ($search) {
        return stripos($p['nama'], $search) !== false
            || stripos($p['jenis'], $search) !== false
            || stripos($p['waktu'], $search) !== false;
    });
}

// Urutkan terbaru dulu
$pengaduan = array_reverse($pengaduan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengaduan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #adc5d4;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }

        .phone {
            width: 340px;
            background: #adc5d4;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
            max-height: 640px;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 16px;
            text-align: center;
            font-size: 17px;
            font-weight: 700;
            position: relative;
            flex-shrink: 0;
        }
        .back {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%);
            font-size: 22px; color: white; text-decoration: none;
        }
        .role-tag {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 11px;
        }

        /* Search */
        .search-wrap {
            padding: 10px 14px;
            flex-shrink: 0;
        }
        .search-wrap form {
            display: flex; gap: 8px;
        }
        .search-wrap input {
            flex: 1;
            padding: 10px 14px;
            border-radius: 12px;
            border: none;
            font-size: 13px;
            background: white;
            outline: none;
        }
        .search-wrap button {
            padding: 10px 14px;
            background: #007bff; color: white;
            border: none; border-radius: 12px;
            cursor: pointer; font-size: 13px;
        }

        /* List */
        .list-wrap {
            flex: 1; overflow-y: auto;
            padding: 0 14px 14px;
        }
        .list-wrap::-webkit-scrollbar { width: 4px; }
        .list-wrap::-webkit-scrollbar-thumb { background: rgba(0,0,0,.2); border-radius: 4px; }

        .section-label {
            font-size: 12px; font-weight: 700;
            color: #3a5a6a; padding: 8px 0 6px;
        }

        .item {
            background: white;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 10px;
            display: flex;
            gap: 12px;
            cursor: pointer;
            transition: .2s;
            text-decoration: none;
        }
        .item:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.1); }

        .avatar {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: #adc5d4;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 13px;
            color: #1a3a4a;
            flex-shrink: 0;
        }

        .item-body { flex: 1; min-width: 0; }
        .item-body .name {
            font-size: 13px; font-weight: 700;
            color: #1a3a4a; white-space: nowrap;
            overflow: hidden; text-overflow: ellipsis;
        }
        .item-body .time {
            font-size: 11px; color: #aaa; margin-top: 2px;
        }
        .item-body .desc {
            font-size: 12px; color: #666; margin-top: 4px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .item-right { text-align: right; flex-shrink: 0; }
        .badge-jenis {
            font-size: 10px; font-weight: 700;
            padding: 3px 8px; border-radius: 20px;
            background: #e8f2ff; color: #007bff;
        }
        .badge-status {
            display: block; font-size: 10px;
            color: #27ae60; margin-top: 6px;
        }

        .empty {
            text-align: center; padding: 40px 20px;
            color: #888; font-size: 13px;
        }
        .empty span { font-size: 40px; display: block; margin-bottom: 10px; }

        /* Detail modal */
        .modal-bg {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.5);
            display: none;
            align-items: flex-end;
            justify-content: center;
            z-index: 999;
        }
        .modal-bg.open { display: flex; }
        .modal {
            background: white;
            border-radius: 20px 20px 0 0;
            padding: 20px;
            width: 100%; max-width: 340px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal h3 { font-size: 16px; color: #1a3a4a; margin-bottom: 14px; }
        .modal-row {
            display: flex; gap: 8px;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }
        .modal-row:last-child { border-bottom: none; }
        .modal-row .lbl { color: #aaa; width: 80px; flex-shrink: 0; }
        .modal-row .val { color: #333; font-weight: 600; }
        .desc-box {
            background: #f8f9fa; border-radius: 10px;
            padding: 12px; margin-top: 10px;
            font-size: 13px; color: #555; line-height: 1.5;
        }
        .close-btn {
            width: 100%; padding: 12px;
            background: #007bff; color: white;
            border: none; border-radius: 12px;
            font-size: 14px; font-weight: 700;
            cursor: pointer; margin-top: 14px;
        }
    </style>
</head>
<body>
<div class="phone">

    <div class="header">
        <a class="back" href="dashboard.php">&#8249;</a>
        Riwayat Pengaduan
        <span class="role-tag"><?= htmlspecialchars($role) ?></span>
    </div>

    <!-- Search -->
    <div class="search-wrap">
        <form method="GET">
            <input type="text" name="q" placeholder="Cari nama, jenis, tanggal..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">🔍</button>
        </form>
    </div>

    <!-- List -->
    <div class="list-wrap">
        <div class="section-label">
            Daftar Riwayat &nbsp;(<?= count($pengaduan) ?> data)
        </div>

        <?php if (empty($pengaduan)): ?>
        <div class="empty">
            <span>📭</span>
            <?= $search ? 'Tidak ada hasil untuk "<b>'.htmlspecialchars($search).'</b>"' : 'Belum ada pengaduan.' ?>
        </div>
        <?php else: ?>
        <?php foreach ($pengaduan as $i => $p): ?>
        <?php $initials = strtoupper(substr($p['nama'], 0, 1) . (strpos($p['nama'],' ') !== false ? substr($p['nama'], strpos($p['nama'],' ')+1, 1) : '')); ?>
        <div class="item" onclick="openDetail(<?= $i ?>)">
            <div class="avatar"><?= htmlspecialchars($initials) ?></div>
            <div class="item-body">
                <div class="name"><?= htmlspecialchars($p['nama']) ?></div>
                <div class="time"><?= htmlspecialchars($p['waktu']) ?></div>
                <div class="desc"><?= htmlspecialchars($p['deskripsi']) ?></div>
            </div>
            <div class="item-right">
                <span class="badge-jenis"><?= htmlspecialchars($p['jenis']) ?></span>
                <span class="badge-status">✓ <?= htmlspecialchars($p['status']) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<!-- Detail Modal -->
<div class="modal-bg" id="modalBg" onclick="closeDetail(event)">
    <div class="modal" id="modalBox">
        <h3>Detail Pengaduan</h3>
        <div class="modal-row"><span class="lbl">ID</span>      <span class="val" id="mId"></span></div>
        <div class="modal-row"><span class="lbl">Nama</span>    <span class="val" id="mNama"></span></div>
        <div class="modal-row"><span class="lbl">Kontak</span>  <span class="val" id="mKontak"></span></div>
        <div class="modal-row"><span class="lbl">Waktu</span>   <span class="val" id="mWaktu"></span></div>
        <div class="modal-row"><span class="lbl">Jenis</span>   <span class="val" id="mJenis"></span></div>
        <div class="modal-row"><span class="lbl">Status</span>  <span class="val" id="mStatus" style="color:#27ae60"></span></div>
        <div class="desc-box" id="mDesc"></div>
        <button class="close-btn" onclick="document.getElementById('modalBg').classList.remove('open')">Tutup</button>
    </div>
</div>

<script>
// Data dari PHP ke JS
const data = <?= json_encode(array_values($pengaduan)) ?>;

function openDetail(i) {
    const p = data[i];
    document.getElementById('mId').textContent     = p.id;
    document.getElementById('mNama').textContent   = p.nama;
    document.getElementById('mKontak').textContent = p.kontak;
    document.getElementById('mWaktu').textContent  = p.waktu;
    document.getElementById('mJenis').textContent  = p.jenis;
    document.getElementById('mStatus').textContent = p.status;
    document.getElementById('mDesc').textContent   = p.deskripsi;
    document.getElementById('modalBg').classList.add('open');
}

function closeDetail(e) {
    if (e.target === document.getElementById('modalBg'))
        document.getElementById('modalBg').classList.remove('open');
}
</script>
</body>
</html>
