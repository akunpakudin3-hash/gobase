<?php
/* =========================================================================
   NAMA FILE : index.php
   LOKASI    : Folder Utama (Root)
   FUNGSI    : Pengatur laluan utama aplikasi. Memastikan pengguna log masuk
               dan memaparkan halaman yang betul.
   ========================================================================= */

require_once 'config/database.php';
require_once 'actions/auth_action.php';

// Cek status log masuk
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = [];

if ($isLoggedIn) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$currentUser) {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}

// Log Keluar
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Tangkap parameter halaman
$page = $_GET['p'] ?? 'dashboard';

// Jika belum log masuk, tunjukkan halaman login
if (!$isLoggedIn) {
    require_once 'views/pages/login.php';
    exit;
}

// Muat kerangka atas (Sidebar & Topbar)
require_once 'views/layouts/header.php';

// Cari fail halaman dalam folder views/pages/
$viewFile = "views/pages/{$page}.php";

// [FIX 404] Memastikan rute pos, inventory, dan profile dijumpai
if (file_exists($viewFile)) {
    require_once $viewFile;
} else {
    // Tampilan jika modul tidak dijumpai
    echo "<div class='p-10 text-center text-slate-500 font-bold'>
            <h2 class='text-2xl text-slate-800 mb-2'>404 - Modul Tidak Dijumpai</h2>
            <p>Maaf, modul yang anda cari belum dibina atau sedang dalam penyelenggaraan.</p>
          </div>";
}

// Muat kerangka bawah
require_once 'views/layouts/footer.php';