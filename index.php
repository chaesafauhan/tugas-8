<?php
if (file_exists("koneksi.php")) {
    include "koneksi.php";
}

$hasil_artikel = false;
try {
    if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
        $hasil_artikel = $conn->query("SELECT * FROM article ORDER BY tanggal DESC");
    }
} catch (mysqli_sql_exception $e) {
    $hasil_artikel = false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyPortfolio</title>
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
        .nav-links a.login-link {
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
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .hero {
            text-align: center;
            padding: 4rem 1.5rem;
            background-color: var(--surface-color);
            border-radius: 1rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            margin-bottom: 3rem;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 2rem;
            font-size: 1.1rem;
        }

        .btn-primary {
            display: inline-block;
            background-color: var(--primary-color);
            color: #ffffff;
            padding: 0.75rem 1.75rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        section {
            margin-bottom: 3.5rem;
        }

        h2.section-title {
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-color);
            padding-left: 0.75rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background-color: var(--surface-color);
            padding: 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 0.5rem;
            margin-bottom: 0.9rem;
        }

        .card h3 {
            margin-bottom: 0.75rem;
            color: var(--primary-color);
        }

        .card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .card-meta {
            margin-top: 0.75rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        footer {
            text-align: center;
            padding: 2rem 1.5rem;
            background-color: var(--surface-color);
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            margin-top: 2rem;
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
            <a href="#" class="logo">MyPortfolio</a>
            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#artikel">Article</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><a href="login.php" class="login-link">Login</a></li>
            </ul>
            <div class="header-controls">
                <div id="datetime-display">Memuat waktu...</div>
                <button type="button" id="theme-toggle" aria-label="Ganti Tema">🌙 Dark Mode</button>
            </div>
        </nav>
    </header>

    <main>
        <section id="beranda" class="hero">
            <h1>Selamat Datang di Homepage Saya</h1>
            <p>Project halaman web interaktif yang dilengkapi dengan fitur penunjuk waktu real-time, pengubah tema (Light/Dark Mode), dan tombol navigasi cepat ke atas menggunakan JavaScript serta panel admin PHP.</p>
            <a href="#fitur" class="btn-primary">Lihat Fitur JavaScript</a>
        </section>

        <section id="fitur">
            <h2 class="section-title">Fitur Utama</h2>
            <div class="grid">
                <div class="card">
                    <h3>1. Tanggal &amp; Jam Real-Time</h3>
                    <p>Menampilkan hari, tanggal, bulan, tahun, serta jam, menit, dan detik terkini secara otomatis setiap detik menggunakan objek <code>Date()</code> dan <code>setInterval()</code>.</p>
                </div>
                <div class="card">
                    <h3>2. Theme Switcher</h3>
                    <p>Mengubah tampilan antara mode terang (Light Mode) dan mode gelap (Dark Mode) dengan manipulasi atribut DOM serta penyimpanan preferensi menggunakan <code>localStorage</code>.</p>
                </div>
                <div class="card">
                    <h3>3. Scroll to Top</h3>
                    <p>Tombol melayang di pojok kanan bawah yang muncul otomatis saat halaman digulir ke bawah dan mengembalikan tampilan ke atas secara halus dengan <code>window.scrollTo()</code>.</p>
                </div>
            </div>
        </section>

        <section id="artikel">
            <h2 class="section-title">Article Terbaru</h2>
            <div class="grid">
                <?php if ($hasil_artikel && $hasil_artikel->num_rows > 0): ?>
                    <?php while ($art = $hasil_artikel->fetch_assoc()): ?>
                    <div class="card">
                        <?php if (!empty($art['gambar']) && file_exists("img/" . $art['gambar'])): ?>
                            <img src="img/<?= htmlspecialchars($art['gambar']) ?>" alt="<?= htmlspecialchars($art['judul']) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($art['judul']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($art['isi'])) ?></p>
                        <div class="card-meta">Diposting: <?= htmlspecialchars($art['tanggal']) ?> oleh <?= htmlspecialchars($art['username']) ?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="card">
                        <h3>Catatan Proyek MyPortfolio</h3>
                        <p>Kelola konten artikel beserta gambar melalui halaman <strong>Login</strong> &rarr; <strong>Admin</strong> &rarr; <strong>Article</strong>.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="tentang">
            <h2 class="section-title">Tentang Project Ini</h2>
            <div class="grid">
                <div class="card">
                    <h3>Struktur HTML5 &amp; PHP Modular</h3>
                    <p>Memisahkan halaman publik, autentikasi login/logout, dashboard, dan manajemen artikel agar rapi dan mudah dikembangkan.</p>
                </div>
                <div class="card">
                    <h3>CSS Variables &amp; Responsive</h3>
                    <p>Menggunakan variabel CSS (<code>:root</code>) untuk memudahkan pergantian palet warna tema terang dan gelap serta tata letak Grid yang responsif.</p>
                </div>
            </div>
        </section>

        <section id="kontak">
            <h2 class="section-title">Kontak &amp; Informasi</h2>
            <div class="card">
                <h3>Hubungi Saya</h3>
                <p>Silakan gulir halaman ini ke bawah untuk menguji tombol <strong>Scroll to Top</strong> di pojok kanan bawah layar, atau klik tombol tema di bagian navigasi atas untuk mencoba pergantian mode tampilan.</p>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <span id="footer-year"></span> Project Homepage - Materi 7 JavaScript.</p>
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
    </script>
</body>
</html>