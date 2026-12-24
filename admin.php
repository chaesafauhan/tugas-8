<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

if (file_exists("koneksi.php")) {
    include "koneksi.php";
}

$allowed_pages = ["dashboard", "article"];
$page = (isset($_GET['page']) && in_array($_GET['page'], $allowed_pages, true))
    ? $_GET['page']
    : "dashboard";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin | MyPortfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <style>
        :root {
            --bg-color: #f8fafc;
            --surface-color: #ffffff;
            --text-color: #1e293b;
            --text-muted: #64748b;
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] {
            --bg-color: #0f172a;
            --surface-color: #1e293b;
            --text-color: #f1f5f9;
            --text-muted: #94a3b8;
            --primary-color: #3b82f6;
            --primary-hover: #60a5fa;
            --border-color: #334155;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4), 0 2px 4px -2px rgba(0, 0, 0, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        header {
            background-color: var(--surface-color);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow);
        }

        .navbar {
            max-width: 1100px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-color);
            font-weight: 500;
        }

        .nav-links a:hover,
        .nav-links a.active-link {
            color: var(--primary-color);
            font-weight: 600;
        }

        .header-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        #datetime-display {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-muted);
            background-color: var(--bg-color);
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            border: 1px solid var(--border-color);
        }

        #theme-toggle {
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            padding: 0.45rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.875rem;
        }

        #theme-toggle:hover {
            background-color: var(--primary-hover);
        }

        main {
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            flex: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-left: 4px solid var(--primary-color);
            padding-left: 0.75rem;
        }

        .page-header h1 {
            font-size: 1.75rem;
        }

        .page-header .user-badge {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .btn-primary,
        .btn-secondary,
        .btn-danger {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.55rem 1.1rem;
            border-radius: 0.5rem;
            border: none;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            background-color: var(--bg-color);
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        .btn-danger {
            background-color: #dc2626;
            color: #ffffff;
        }

        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background-color: var(--surface-color);
            padding: 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .stat-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-top: 0.25rem;
        }

        .stat-num {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 0.85rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            vertical-align: top;
        }

        th {
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .thumb-img {
            max-height: 75px;
            max-width: 110px;
            border-radius: 0.5rem;
            object-fit: cover;
            display: block;
        }

        .action-btns {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 200;
        }

        .modal-backdrop.active {
            display: flex;
        }

        .modal-box {
            background-color: var(--surface-color);
            color: var(--text-color);
            width: 100%;
            max-width: 500px;
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            padding: 1.5rem;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }

        .form-control {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
            background-color: var(--bg-color);
            color: var(--text-color);
            font-size: 0.95rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 0.6rem;
            margin-top: 1.25rem;
        }

        footer {
            text-align: center;
            padding: 1.5rem;
            background-color: var(--surface-color);
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            margin-top: auto;
        }

        #scroll-top-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            font-size: 1.25rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: var(--shadow);
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.3s ease, background-color 0.2s ease;
            z-index: 99;
        }

        #scroll-top-btn.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #scroll-top-btn:hover {
            background-color: var(--primary-hover);
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">MyPortfolio</a>
            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="admin.php?page=dashboard" class="<?= $page === 'dashboard' ? 'active-link' : '' ?>">Dashboard</a></li>
                <li><a href="admin.php?page=article" class="<?= $page === 'article' ? 'active-link' : '' ?>">Article</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="header-controls">
                <div id="datetime-display">Memuat waktu...</div>
                <button type="button" id="theme-toggle" aria-label="Ganti Tema">🌙 Dark Mode</button>
            </div>
        </nav>
    </header>

    <main>
        <div class="page-header">
            <h1><?= htmlspecialchars(ucfirst($page)) ?></h1>
            <div class="user-badge">Login sebagai: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></div>
        </div>

        <?php include $page . ".php"; ?>
    </main>

    <footer>
        <p>&copy; <span id="footer-year"></span> MyPortfolio - Project Homepage.</p>
    </footer>

    <button type="button" id="scroll-top-btn" title="Kembali ke atas" aria-label="Scroll to top">&#8679;</button>

    <script>
        function updateDateTime() {
            const now = new Date();
            const tanggalStr = now.toLocaleDateString('id-ID', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            });
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('datetime-display').textContent = `${tanggalStr} | ${jam}:${menit}:${detik}`;
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);
        document.getElementById('footer-year').textContent = new Date().getFullYear();

        const themeToggleBtn = document.getElementById('theme-toggle');
        const htmlElement = document.documentElement;
        if (localStorage.getItem('theme') === 'dark') {
            htmlElement.setAttribute('data-theme', 'dark');
            themeToggleBtn.textContent = '☀️ Light Mode';
        }
        themeToggleBtn.addEventListener('click', () => {
            if (htmlElement.getAttribute('data-theme') === 'dark') {
                htmlElement.removeAttribute('data-theme');
                themeToggleBtn.textContent = '🌙 Dark Mode';
                localStorage.setItem('theme', 'light');
            } else {
                htmlElement.setAttribute('data-theme', 'dark');
                themeToggleBtn.textContent = '☀️ Light Mode';
                localStorage.setItem('theme', 'dark');
            }
        });

        const scrollTopBtn = document.getElementById('scroll-top-btn');
        window.addEventListener('scroll', () => {
            scrollTopBtn.classList.toggle('show', window.scrollY > 200);
        });
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        function openModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('active');
        }
        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('active');
        }
    </script>
</body>
</html>