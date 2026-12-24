<?php
session_start();

if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$username_dummy = "admin";
$password_dummy = "123456";
$pesan_status   = "";
$tipe_alert     = "";
$detail_post    = [];

$conn = null;
if (file_exists("koneksi.php")) {
    include "koneksi.php";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userInput = trim($_POST['user'] ?? "");
    $passInput = trim($_POST['pass'] ?? "");

    if ($userInput === "") {
        $pesan_status = "Username tidak boleh kosong!";
        $tipe_alert   = "danger";
    } elseif ($passInput === "") {
        $pesan_status = "Password tidak boleh kosong!";
        $tipe_alert   = "danger";
    } else {
        foreach ($_POST as $key => $val) {
            $detail_post[$key] = $val;
        }

        $login_berhasil = false;
        $user_valid     = "";

        if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
            try {
                $password_md5 = md5($passInput);
                $stmt = $conn->prepare("SELECT username FROM user WHERE username = ? AND password = ?");
                if ($stmt) {
                    $stmt->bind_param("ss", $userInput, $password_md5);
                    $stmt->execute();
                    $hasil = $stmt->get_result();
                    if ($row = $hasil->fetch_assoc()) {
                        $login_berhasil = true;
                        $user_valid     = $row['username'];
                    }
                    $stmt->close();
                }
            } catch (mysqli_sql_exception $e) {
                $login_berhasil = false;
            }
        }

        if (!$login_berhasil && $userInput === $username_dummy && $passInput === $password_dummy) {
            $login_berhasil = true;
            $user_valid     = $userInput;
        }

        if ($login_berhasil) {
            $_SESSION['username'] = $user_valid;
            header("location:admin.php");
            exit;
        } else {
            $pesan_status = "Username atau Password Salah";
            $tipe_alert   = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | MyPortfolio</title>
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
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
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
            --danger-bg: rgba(153, 27, 27, 0.35);
            --danger-text: #fca5a5;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4), 0 2px 4px -2px rgba(0, 0, 0, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            margin: auto;
            padding: 3rem 1.5rem;
        }

        .login-card {
            max-width: 440px;
            margin: 0 auto;
            background-color: var(--surface-color);
            padding: 2rem;
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
        }

        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .login-header i {
            font-size: 3.25rem;
            color: var(--primary-color);
            display: block;
            margin-bottom: 0.35rem;
        }

        .login-header p {
            font-size: 1.15rem;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
            background-color: var(--bg-color);
            color: var(--text-color);
            font-size: 0.95rem;
        }

        .btn-submit {
            width: 100%;
            padding: 0.75rem 1.25rem;
            border: none;
            border-radius: 0.5rem;
            background-color: var(--primary-color);
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .alert-danger {
            margin-top: 1.25rem;
            padding: 0.9rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--border-color);
        }

        footer {
            text-align: center;
            padding: 1.5rem;
            background-color: var(--surface-color);
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            margin-top: auto;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">MyPortfolio</a>
            <ul class="nav-links">
                <li><a href="index.php#beranda">Beranda</a></li>
                <li><a href="index.php#fitur">Fitur</a></li>
                <li><a href="index.php#tentang">Tentang</a></li>
                <li><a href="index.php#kontak">Kontak</a></li>
                <li><a href="login.php" class="active-link">Login</a></li>
            </ul>
            <div class="header-controls">
                <div id="datetime-display">Memuat waktu...</div>
                <button type="button" id="theme-toggle" aria-label="Ganti Tema">🌙 Dark Mode</button>
            </div>
        </nav>
    </header>

    <main>
        <div class="login-card">
            <div class="login-header">
                <i class="bi bi-person-circle"></i>
                <p>Welcome to MyPortfolio</p>
            </div>

            <form action="" method="post" id="loginForm">
                <div class="form-group">
                    <input type="text" name="user" id="user" class="form-control" placeholder="Username" />
                </div>
                <div class="form-group">
                    <input type="password" name="pass" id="pass" class="form-control" placeholder="Password" />
                </div>
                <button type="submit" class="btn-submit">Login</button>
            </form>

            <?php if ($pesan_status !== ""): ?>
            <div class="alert-danger">
                <div><strong><?= htmlspecialchars($pesan_status) ?></strong></div>
                <?php foreach ($detail_post as $key => $val): ?>
                    <div><?= htmlspecialchars($key) ?> : <?= htmlspecialchars($val) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; <span id="footer-year"></span> MyPortfolio - Project Homepage.</p>
    </footer>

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

        document.getElementById("loginForm").addEventListener("submit", function(event) {
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();
            if (user === "") {
                alert("Username tidak boleh kosong!");
                event.preventDefault();
                return;
            }
            if (pass === "") {
                alert("Password tidak boleh kosong!");
                event.preventDefault();
            }
        });
    </script>
</body>
</html>