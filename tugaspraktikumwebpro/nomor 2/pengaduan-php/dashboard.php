<?php
session_start();
if (empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}
$username = $_SESSION['username'];
$role     = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .phone {
            width: 320px;
            height: 580px;
            background: #adc5d4;
            border-radius: 28px;
            padding: 20px;
            position: relative;
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
            overflow: hidden;
        }

        /* Header */
        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .dash-header h1 {
            font-size: 18px;
            color: #1a3a4a;
            font-weight: 800;
        }
        .dash-header p {
            font-size: 12px;
            color: #3a5a6a;
            margin-top: 2px;
        }
        .avatar-btn {
            width: 38px; height: 38px;
            background: #1a3a4a;
            border-radius: 12px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 16px;
            flex-shrink: 0;
        }

        /* Greeting card */
        .greeting-card {
            background: white;
            border-radius: 16px;
            padding: 14px 16px;
            margin: 14px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .greeting-card .g-icon {
            width: 44px; height: 44px;
            background: #adc5d4;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .greeting-card h3 { font-size: 14px; color: #1a3a4a; font-weight: 700; }
        .greeting-card p  { font-size: 11px; color: #888; margin-top: 2px; }
        .badge {
            margin-left: auto;
            background: #007bff;
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
            flex-shrink: 0;
        }

        /* Menu Grid */
        .menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 14px;
        }
        .box {
            height: 88px;
            border-radius: 16px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            font-size: 12px;
            color: #1a3a4a;
            cursor: pointer;
            text-decoration: none;
            transition: .25s;
        }
        .box.big { grid-column: span 2; height: 96px; }
        .box i   { font-size: 24px; color: #007bff; }
        .box:hover { background: #abe2e8; color: #fff; transform: translateY(-3px); }
        .box:hover i { color: white; }

        /* Scanner FAB */
        .scanner {
            width: 80px; height: 80px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            position: absolute;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 26px;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(0,123,255,.45);
            transition: .3s;
        }
        .scanner:hover { transform: translateX(-50%) scale(1.1); }
    </style>
</head>
<body>
<div class="phone">

    <!-- Header -->
    <div class="dash-header">
        <div>
            <h1>Selamat Datang 👋</h1>
            <p><?= date('l, d F Y') ?></p>
        </div>
        <a href="logout.php" class="avatar-btn" title="Logout">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>

    <!-- Greeting Card -->
    <div class="greeting-card">
        <div class="g-icon">👤</div>
        <div>
            <h3><?= htmlspecialchars($username) ?></h3>
            <p>Pengguna aktif</p>
        </div>
        <span class="badge"><?= htmlspecialchars($role) ?></span>
    </div>

    <!-- Menu -->
    <div class="menu">
        <a href="pengaduan.php" class="box big">
            <i class="fa-solid fa-bullhorn"></i>
            <span>Buat Pengaduan</span>
        </a>
        <a href="riwayat.php" class="box">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Riwayat</span>
        </a>
        <a href="logout.php" class="box">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </div>

    <!-- Scanner FAB -->
    <div class="scanner"><i class="fa-solid fa-qrcode"></i></div>

</div>
</body>
</html>
