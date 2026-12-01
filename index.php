<?php
session_start();

if (!isset($_SESSION['contact_csrf_token'])) {
    $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}

$contactFormState = [
    'feedback' => '',
    'isError' => false,
    'name' => '',
    'email' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    $contactFormState['name'] = is_string($name) ? trim($name) : '';
    $contactFormState['email'] = is_string($email) ? trim($email) : '';
    $contactFormState['message'] = is_string($message) ? trim($message) : '';

    if (!is_string($token) || !hash_equals($_SESSION['contact_csrf_token'], $token)) {
        $contactFormState['feedback'] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.';
        $contactFormState['isError'] = true;
    } elseif (
        $contactFormState['name'] === ''
        || mb_strlen($contactFormState['name'], 'UTF-8') > 100
    ) {
        $contactFormState['feedback'] = 'Nama wajib diisi dan maksimal 100 karakter.';
        $contactFormState['isError'] = true;
    } elseif (
        !filter_var($contactFormState['email'], FILTER_VALIDATE_EMAIL)
        || mb_strlen($contactFormState['email'], 'UTF-8') > 254
    ) {
        $contactFormState['feedback'] = 'Masukkan alamat email yang valid (maksimal 254 karakter).';
        $contactFormState['isError'] = true;
    } elseif (
        $contactFormState['message'] === ''
        || mb_strlen($contactFormState['message'], 'UTF-8') > 5000
    ) {
        $contactFormState['feedback'] = 'Pesan wajib diisi dan maksimal 5.000 karakter.';
        $contactFormState['isError'] = true;
    } else {
        require_once __DIR__ . '/database.php';

        try {
            $database = connectToDatabase();
            $statement = $database->prepare(
                'INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)'
            );
            $statement->bind_param(
                'sss',
                $contactFormState['name'],
                $contactFormState['email'],
                $contactFormState['message']
            );
            $statement->execute();
            $statement->close();
            $database->close();

            $contactFormState['feedback'] = 'Terima kasih, pesan Anda berhasil disimpan.';
            $contactFormState['name'] = '';
            $contactFormState['email'] = '';
            $contactFormState['message'] = '';
        } catch (mysqli_sql_exception $exception) {
            error_log('Contact form database error: ' . $exception->getMessage());
            $contactFormState['feedback'] = 'Pesan belum bisa disimpan. Pastikan MySQL aktif dan database sudah disiapkan.';
            $contactFormState['isError'] = true;
        }
    }

    $_SESSION['contact_form_state'] = $contactFormState;
    header('Location: index.php#contact', true, 303);
    exit;
}

if (isset($_SESSION['contact_form_state']) && is_array($_SESSION['contact_form_state'])) {
    $contactFormState = array_merge($contactFormState, $_SESSION['contact_form_state']);
    unset($_SESSION['contact_form_state']);
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f7f6">
    <meta name="description" content="Portofolio Hawail Amwaji, mahasiswa yang tertarik pada UI/UX, pengembangan web, dan computer vision.">
    <title>Hawail Amwaji — Portofolio</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a class="brand" href="#home" aria-label="Hawail Amwaji, kembali ke beranda">HA<span>.</span></a>
        <button class="menu-toggle" id="menuToggle" type="button" aria-expanded="false" aria-controls="navLinks" aria-label="Buka menu navigasi">
            <span></span>
            <span></span>
        </button>
        <ul class="nav-links" id="navLinks">
            <li><a href="#about">Tentang</a></li>
            <li><a href="#education">Pendidikan</a></li>
            <li><a href="#skills">Keahlian</a></li>
            <li><a href="#projects">Proyek</a></li>
            <li><a href="#certificates">Sertifikat</a></li>
            <li><a href="#contact" class="nav-contact">Kontak <span aria-hidden="true">↗</span></a></li>
        </ul>
    </nav>

    <main>
        <header id="home" class="hero">
            <div class="hero-inner">
                <div class="hero-copy">
                    <h1>Halo, saya<br><span>Hawail Amwaji</span></h1>
                    <p class="hero-role">MAHASISWA <span>·</span> UI/UX DESIGN <span>·</span> WEB DEVELOPMENT</p>
                    <p class="hero-description">Tertarik merancang pengalaman digital yang nyaman, membangun web, dan mengeksplorasi teknologi computer vision.</p>
                    <a href="#projects" class="hero-button">Jelajahi karya <span aria-hidden="true">↓</span></a>
                </div>
                <div class="hero-media">
                    <div class="hero-media-pattern" aria-hidden="true"></div>
                    <img src="assets/foto-profil.webp" alt="Foto Hawail Amwaji" class="profile-pic">
                    <div class="hero-id"><span>HAWAIL AMWAJI</span><span>NIM · 241114019</span></div>
                </div>
            </div>
        </header>

        <section id="about" class="intro-band">
            <div class="intro-inner">
                <div>
                    <p class="section-kicker">01 / PERKENALAN</p>
                    <h2>Belajar. Merancang.<br><span>Mewujudkan.</span></h2>
                </div>
                <div class="intro-copy">
                    <p>Saya adalah mahasiswa yang memiliki minat pada desain antarmuka (UI/UX), pengembangan aplikasi web, dan pengolahan citra digital menggunakan Python.</p>
                    <p>Saya senang mempelajari hal baru dan mengubahnya menjadi solusi digital yang fungsional serta mudah digunakan.</p>
                    <a href="#contact" class="light-link">Mari terhubung <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section id="education" class="education-section content-section">
            <div class="section-heading education-heading">
                <div>
                    <p class="section-kicker">02 / PENDIDIKAN</p>
                    <h2>Education <span>Journey</span></h2>
                </div>
                <p>Perjalanan pendidikan saya saat ini.</p>
            </div>
            <div class="education-timeline">
                <article class="education-card">
                    <img src="assets/foto-profil.webp" alt="Foto Hawail Amwaji" class="education-photo">
                    <div class="education-details">
                        <p class="education-status">PENDIDIKAN SAAT INI</p>
                        <h3>Mahasiswa Semester 5</h3>
                        <p><strong>Perguruan Tinggi:</strong> Universitas Annuqayah, Sumenep, Jawa Timur</p>
                        <p><strong>Program Studi:</strong> Teknologi Informasi</p>
                        <p><strong>Fakultas:</strong> Teknik dan Transformasi Digital</p>
                    </div>
                </article>
            </div>
        </section>

        <section id="skills" class="skills-section content-section">
            <div class="section-heading">
                <div>
                    <p class="section-kicker">03 / YANG SAYA PELAJARI</p>
                    <h2>Software &amp; skills</h2>
                </div>
                <p>Teknologi dan bidang yang sedang saya kembangkan.</p>
            </div>
            <div class="skill-grid">
                <article class="skill-card">
                    <div class="skill-card-glow"></div>
                    <div class="skill-card-icon skill-card-icon-web">&lt;/&gt;</div>
                    <h3>Web Development</h3>
                    <p>Membangun website responsif dengan fondasi web modern.</p>
                    <div class="skill-tags">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                        <span>PHP</span>
                    </div>
                </article>
                <article class="skill-card skill-card-design">
                    <div class="skill-card-glow"></div>
                    <div class="skill-card-icon skill-card-icon-design">UI</div>
                    <h3>UI/UX Design</h3>
                    <p>Merancang antarmuka digital yang jelas, nyaman, dan mudah digunakan.</p>
                    <div class="skill-tags">
                        <span>Figma</span>
                        <span>Wireframe</span>
                        <span>Prototype</span>
                        <span>Usability</span>
                    </div>
                </article>
            </div>
        </section>

        <section id="projects" class="projects-section content-section">
            <div class="section-heading section-heading-light">
                <div>
                    <p class="section-kicker">04 / PILIHAN KARYA</p>
                    <h2>My projects</h2>
                </div>
                <p>Beberapa proyek dan eksplorasi selama proses belajar.</p>
            </div>
            <div class="project-grid">
                <article class="project-card">
                    <div class="project-art project-art-photo">
                        <img src="assets/skillswap-project.jpeg" alt="Tampilan website SkillSwap">
                    </div>
                    <div class="project-info">
                        <p class="project-type">PLATFORM DIGITAL</p>
                        <h3>SkillSwap</h3>
                        <p>Platform pertukaran keterampilan agar pengguna dapat saling berbagi dan belajar.</p>
                        <a href="assets/skillswap-project.jpeg" target="_blank" rel="noopener noreferrer" class="project-button">Lihat tampilan <span aria-hidden="true">↗</span></a>
                    </div>
                </article>
                <article class="project-card">
                    <div class="project-art project-art-photo">
                        <img src="assets/kasir-cafe-project.png" alt="Tampilan selamat datang Kasir Cafe">
                    </div>
                    <div class="project-info">
                        <p class="project-type">SISTEM KASIR</p>
                        <h3>Kasir Cafe</h3>
                        <p>Sistem kasir untuk membantu pencatatan transaksi dan operasional kafe.</p>
                        <a href="assets/kasir-cafe-project.png" target="_blank" rel="noopener noreferrer" class="project-button">Lihat tampilan <span aria-hidden="true">↗</span></a>
                    </div>
                </article>
            </div>
        </section>

        <section id="certificates" class="certificates-section content-section">
            <div class="section-heading">
                <div>
                    <p class="section-kicker">05 / PENCAPAIAN</p>
                    <h2>Sertifikat</h2>
                </div>
                <p>Dokumentasi kegiatan dan pembelajaran yang pernah saya ikuti.</p>
            </div>
            <div class="certificate-grid">
                <article class="certificate-card">
                    <a class="certificate-image" href="assets/certificates/pekan-ngaji-8-ngaji-teknologi.png" target="_blank" rel="noopener noreferrer" aria-label="Buka sertifikat Pekan Ngaji 8">
                        <img src="assets/certificates/pekan-ngaji-8-ngaji-teknologi.png" alt="Sertifikat peserta Ngaji Teknologi Modern pada Pekan Ngaji 8, Januari 2023">
                        <span class="certificate-open" aria-hidden="true">↗</span>
                    </a>
                    <div class="certificate-info">
                        <h3>Pekan Ngaji 8</h3>
                        <span>2023</span>
                    </div>
                </article>
                <article class="certificate-card">
                    <a class="certificate-image" href="assets/certificates/pekan-ngaji-7-ngaji-teknologi.png" target="_blank" rel="noopener noreferrer" aria-label="Buka sertifikat Pekan Ngaji 7">
                        <img src="assets/certificates/pekan-ngaji-7-ngaji-teknologi.png" alt="Sertifikat peserta Ngaji Teknologi pada Pekan Ngaji 7, Januari 2022">
                        <span class="certificate-open" aria-hidden="true">↗</span>
                    </a>
                    <div class="certificate-info">
                        <h3>Pekan Ngaji 7</h3>
                        <span>2022</span>
                    </div>
                </article>
            </div>
        </section>

        <section id="contact" class="contact-section">
            <div class="contact-inner">
                <p class="section-kicker">06 / TERHUBUNG</p>
                <h2>Punya ide?<br><span>Mari berbincang.</span></h2>
                <div class="social-links">
                    <a href="mailto:wailmayor24@gmail.com">
                        <svg class="social-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m4 7 8 6 8-6"></path>
                        </svg>
                        <span>wailmayor24@gmail.com</span>
                        <span class="social-arrow" aria-hidden="true">↗</span>
                    </a>
                    <a href="https://github.com/wail-ti" target="_blank" rel="noopener noreferrer">
                        <svg class="social-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48l-.01-1.69c-2.78.61-3.37-1.18-3.37-1.18-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.9 1.53 2.34 1.09 2.91.83.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.99 1.03-2.69-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.03A9.55 9.55 0 0 1 12 7.98c.85 0 1.71.11 2.51.34 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.2 2.4.1 2.65.64.7 1.03 1.6 1.03 2.69 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.86l-.01 2.59c0 .27.18.58.69.48A10 10 0 0 0 12 2Z"></path>
                        </svg>
                        <span>@wail-ti</span>
                        <span class="social-arrow" aria-hidden="true">↗</span>
                    </a>
                    <a href="https://www.instagram.com/amwjs.il_/" target="_blank" rel="noopener noreferrer">
                        <svg class="social-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <circle cx="17.5" cy="6.5" r="1" class="icon-fill"></circle>
                        </svg>
                        <span>@amwjs.il_</span>
                        <span class="social-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
                <form class="contact-form" method="post" action="#contact">
                    <h3>Kirim pesan</h3>
                    <p class="contact-form-description">Pesan Anda akan disimpan di database portofolio ini.</p>
                    <?php if ($contactFormState['feedback'] !== ''): ?>
                        <p class="contact-feedback<?php echo $contactFormState['isError'] ? ' contact-feedback-error' : ''; ?>" role="<?php echo $contactFormState['isError'] ? 'alert' : 'status'; ?>">
                            <?php echo escapeHtml($contactFormState['feedback']); ?>
                        </p>
                    <?php endif; ?>
                    <input type="hidden" name="csrf_token" value="<?php echo escapeHtml($_SESSION['contact_csrf_token']); ?>">
                    <label for="contact-name">Nama</label>
                    <input id="contact-name" name="name" type="text" maxlength="100" autocomplete="name" value="<?php echo escapeHtml($contactFormState['name']); ?>" required>
                    <label for="contact-email">Email</label>
                    <input id="contact-email" name="email" type="email" maxlength="254" autocomplete="email" value="<?php echo escapeHtml($contactFormState['email']); ?>" required>
                    <label for="contact-message">Pesan</label>
                    <textarea id="contact-message" name="message" rows="5" maxlength="5000" required><?php echo escapeHtml($contactFormState['message']); ?></textarea>
                    <button class="contact-submit" type="submit" name="contact_submit" value="1">Simpan pesan</button>
                </form>
            </div>
            <footer class="site-footer">
                <span>© 2026 Hawail Amwaji</span>
                <a href="#home">Kembali ke atas ↑</a>
            </footer>
        </section>
    </main>
    <script src="js/script.js"></script>
</body>
</html>
