<?php
session_start();

// Simpan data user di session (simulasi database)
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        ['username' => 'warga1',   'password' => '123456', 'role' => 'Warga'],
        ['username' => 'petugas1', 'password' => '123456', 'role' => 'Petugas'],
    ];
}

$error   = '';
$success = '';
$mode    = $_POST['mode'] ?? 'login'; // login | register

// ── REGISTRASI ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mode === 'register') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['role'] ?? 'Warga';

    if ($username === '' || $password === '') {
        $error = 'Username dan password tidak boleh kosong.';
    } else {
        $exists = false;
        foreach ($_SESSION['users'] as $u) {
            if ($u['username'] === $username) { $exists = true; break; }
        }
        if ($exists) {
            $error = 'Username sudah digunakan.';
        } else {
            $_SESSION['users'][] = ['username' => $username, 'password' => $password, 'role' => $role];
            $success = 'Registrasi berhasil! Silakan login.';
            $mode = 'login';
        }
    }
}

// ── LOGIN ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mode === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $found = false;
    foreach ($_SESSION['users'] as $u) {
        if ($u['username'] === $username && $u['password'] === $password) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username']  = $u['username'];
            $_SESSION['role']      = $u['role'];
            $found = true;
            header('Location: dashboard.php');
            exit;
        }
    }
    if (!$found) $error = 'Username atau password salah.';
}

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login & Registrasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #adc5d4;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .phone {
            width: 320px;
            background: white;
            border-radius: 28px;
            padding: 28px 24px 32px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .app-logo {
            text-align: center;
            margin-bottom: 6px;
        }
        .app-logo .icon {
            width: 64px; height: 64px;
            background: #adc5d4;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 8px;
        }
        .app-logo h2 {
            font-size: 17px;
            color: #1a3a4a;
            font-weight: 700;
        }
        .app-logo p {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        /* Tab Switch */
        .tabs {
            display: flex;
            background: #f2f2f2;
            border-radius: 14px;
            padding: 4px;
            margin: 20px 0 18px;
        }
        .tabs button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 11px;
            background: transparent;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            color: #888;
            transition: .2s;
        }
        .tabs button.active {
            background: #007bff;
            color: white;
            box-shadow: 0 2px 8px rgba(0,123,255,.3);
        }

        /* Role Select */
        .role-select {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }
        .role-select button {
            flex: 1;
            padding: 10px;
            border-radius: 12px;
            border: 2px solid #eee;
            background: #f9f9f9;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            color: #555;
            transition: .2s;
        }
        .role-select button.active {
            border-color: #007bff;
            background: #e8f2ff;
            color: #007bff;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1.5px solid #eee;
            background: #f8f8f8;
            font-size: 14px;
            margin-bottom: 14px;
            outline: none;
            transition: border .2s;
        }
        input:focus { border-color: #007bff; background: #fff; }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: none;
            background: #007bff;
            color: white;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,123,255,.35);
            transition: .2s;
            margin-top: 4px;
        }
        .btn-submit:hover { background: #0069d9; transform: translateY(-1px); }

        .alert {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .alert-error   { background: #ffe0e0; color: #c0392b; }
        .alert-success { background: #e0f7e9; color: #27ae60; }

        /* Panel show/hide */
        .panel { display: none; }
        .panel.active { display: block; }

        .hint {
            text-align: center;
            font-size: 11px;
            color: #aaa;
            margin-top: 16px;
        }
        .hint span { color: #007bff; cursor: pointer; font-weight: 600; }
    </style>
</head>
<body>
<div class="phone">

    <div class="app-logo">
        <div class="icon">📢</div>
        <h2>Layanan Pengaduan</h2>
        <p>Sistem Pengaduan Warga</p>
    </div>

    <!-- Tab -->
    <div class="tabs">
        <button class="<?= $mode === 'login' ? 'active' : '' ?>" onclick="switchTab('login')">Login</button>
        <button class="<?= $mode === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Registrasi</button>
    </div>

    <?php if ($error):   ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <!-- LOGIN -->
    <div id="panelLogin" class="panel <?= $mode === 'login' ? 'active' : '' ?>">
        <form method="POST">
            <input type="hidden" name="mode" value="login">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            <button type="submit" class="btn-submit">Masuk</button>
        </form>
        <p class="hint">Demo: warga1 / 123456 &nbsp;|&nbsp; petugas1 / 123456</p>
    </div>

    <!-- REGISTRASI -->
    <div id="panelRegister" class="panel <?= $mode === 'register' ? 'active' : '' ?>">
        <form method="POST">
            <input type="hidden" name="mode" value="register">
            <input type="hidden" name="role" id="roleValue" value="Warga">

            <div class="role-select">
                <button type="button" id="btnWarga"   class="active"  onclick="setRole('Warga')">👤 Warga</button>
                <button type="button" id="btnPetugas"               onclick="setRole('Petugas')">🛡️ Petugas</button>
            </div>

            <label>Username</label>
            <input type="text" name="username" placeholder="Buat username" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Buat password" required>
            <button type="submit" class="btn-submit">Daftar Sekarang</button>
        </form>
    </div>

</div>

<script>
function switchTab(tab) {
    document.getElementById('panelLogin').classList.toggle('active', tab === 'login');
    document.getElementById('panelRegister').classList.toggle('active', tab === 'register');
    document.querySelectorAll('.tabs button').forEach((b, i) => {
        b.classList.toggle('active', (i === 0 && tab === 'login') || (i === 1 && tab === 'register'));
    });
}

function setRole(role) {
    document.getElementById('roleValue').value = role;
    document.getElementById('btnWarga').classList.toggle('active', role === 'Warga');
    document.getElementById('btnPetugas').classList.toggle('active', role === 'Petugas');
}
</script>
</body>
</html>
