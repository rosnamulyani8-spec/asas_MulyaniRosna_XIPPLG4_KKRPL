<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About | PPLG SMKN 4 Tasikmalaya</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f8faf9;
    color: #263b32;
}

/* HEADER */
.top-header {
    height: 48px;
    background: #15966b;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 0 25px;
}

.menu-button {
    background: transparent;
    border: none;
    color: white;
    font-size: 27px;
    cursor: pointer;
}

/* LAYOUT */
.layout {
    display: flex;
    min-height: calc(100vh - 48px);
}

/* SIDEBAR */
.sidebar {
    width: 200px;
    background: #15966b;
    color: white;
    padding: 25px 15px;
    flex-shrink: 0;
    transition: 0.3s;
}

.layout.sidebar-hidden .sidebar {
    display: none;
}

.brand {
    text-align: center;
    margin-bottom: 38px;
}

.brand-logo {
    width: 55px;
    height: 55px;
    object-fit: contain;
    display: block;
    margin: 0 auto 10px;
}

.brand h3 {
    font-size: 13px;
    line-height: 1.5;
}

.brand p {
    font-size: 11px;
    color: #e0f5eb;
    margin-top: 2px;
}

.sidebar nav {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.sidebar nav a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 10px;
    border-radius: 8px;
}

.sidebar nav a:hover,
.sidebar nav a.active {
    background: #dff3e8;
    color: #08734e;
}

.nav-icon {
    font-size: 19px;
    width: 25px;
    text-align: center;
}

/* KONTEN */
.content {
    flex: 1;
    min-width: 0;
    padding: 30px 35px 15px;
}

.page-title {
    font-size: 29px;
    margin-bottom: 5px;
}

.subtitle {
    font-size: 14px;
    color: #68776f;
    margin-bottom: 22px;
}

/* KARTU ABOUT */
.about-card {
    max-width: 850px;
    margin: 0 auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
}

/* PROFIL */
.profile {
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid #e1e9e4;
}

.profile-photo {
    width: 135px;
    height: 135px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    display: block;
    margin: 0 auto 15px;
    border: 4px solid #dff3e8;
    background: #b9e5d2;
}

.profile h2 {
    font-size: 23px;
    color: #164c38;
    margin-bottom: 7px;
}

.profile p {
    font-size: 14px;
    color: #68776f;
}

/* INFORMASI */
.about-info {
    padding-top: 25px;
}

.about-info h3 {
    font-size: 18px;
    color: #164c38;
    margin-bottom: 13px;
}

.about-info p {
    font-size: 14px;
    color: #52665b;
    line-height: 1.8;
    text-align: justify;
    margin-bottom: 20px;
}

/* INFORMASI PROFIL */
.detail {
    margin-top: 25px;
    background: #e5f4ec;
    padding: 20px;
    border-radius: 10px;
}

.detail h3 {
    margin-bottom: 17px;
}

.detail p {
    display: flex;
    margin-bottom: 12px;
    text-align: left;
    font-size: 14px;
    line-height: 1.6;
}

.detail strong {
    width: 125px;
    flex-shrink: 0;
    color: #164c38;
}

/* KONTAK */
.contact {
    margin-top: 25px;
    background: #ffffff;
    padding: 20px;
    border: 1px solid #e1e9e4;
    border-radius: 10px;
}

.contact h3 {
    font-size: 18px;
    color: #164c38;
    margin-bottom: 17px;
}

.contact-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 12px;
    background: #e5f4ec;
    border-radius: 8px;
    text-decoration: none;
    color: #164c38;
    transition: 0.2s;
    min-width: 0;
}

.contact-item:hover {
    background: #c4e9d9;
    transform: translateX(3px);
}

.contact-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    background: #15966b;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.contact-info {
    min-width: 0;
}

.contact-info h4 {
    font-size: 13px;
    margin-bottom: 4px;
    color: #164c38;
}

.contact-info span {
    font-size: 13px;
    color: #52665b;
    overflow-wrap: anywhere;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 22px 10px 12px;
    color: #52665b;
    font-size: 12px;
    margin-top: 10px;
}

/* TABLET */
@media (max-width: 900px) {
    .sidebar {
        width: 175px;
    }

    .content {
        padding: 25px 20px;
    }
}

/* HP */
@media (max-width: 650px) {
    .layout {
        display: block;
    }

    .sidebar {
        width: 100%;
        padding: 12px 10px;
    }

    .brand {
        margin-bottom: 12px;
    }

    .sidebar nav {
        flex-direction: row;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
    }

    .sidebar nav a {
        font-size: 12px;
        padding: 10px;
        gap: 6px;
    }

    .content {
        padding: 22px 15px;
    }

    .page-title {
        font-size: 24px;
    }

    .about-card {
        padding: 22px 18px;
    }

    .detail {
        padding: 15px;
    }

    .detail strong {
        width: 100px;
    }

    .contact {
        padding: 15px;
    }
}

/* HP KECIL */
@media (max-width: 380px) {
    .detail p {
        font-size: 12px;
    }

    .detail strong {
        width: 85px;
    }

    .contact-info span {
        font-size: 12px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<header class="top-header">
    <button class="menu-button"
            onclick="toggleSidebar()"
            aria-label="Tampilkan atau sembunyikan menu">
        ☰
    </button>
</header>

<div class="layout" id="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">

            <img
                src="<?php echo e(asset('images/logo-sekolah.png')); ?>"
                alt="Logo SMKN 4 Tasikmalaya"
                class="brand-logo"
            >

            <h3>SMKN 4 TASIKMALAYA</h3>
            <p>JURUSAN PPLG</p>

        </div>

        <nav>

            <a href="/dashboard">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="/guru">
                <span class="nav-icon">♟</span>
                Data Guru
            </a>

            <a href="/about" class="active">
                <span class="nav-icon">ⓘ</span>
                About
            </a>

        </nav>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="content">

        <h1 class="page-title">About</h1>

        <p class="subtitle">
            Informasi profil pembuat website PPLG
        </p>

        <section class="about-card">

            <!-- FOTO DAN PROFIL -->
            <div class="profile">

                <img
                    src="<?php echo e(asset('images/FOTO-FOTOKU.png')); ?>"
                    alt="Foto Mulyani Rosna"
                    class="profile-photo"
                >

                <h2>Mulyani Rosna</h2>

                <p>Siswa PPLG</p>

            </div>

            <!-- TENTANG SAYA -->
            <div class="about-info">

                <h3>Tentang Saya</h3>

                <p>
                    Halo! Saya Mulyani Rosna, siswi jurusan
                    Pengembangan Perangkat Lunak dan Gim (PPLG)
                    di SMKN 4 Tasikmalaya. Saya tertarik dengan
                    dunia teknologi, khususnya dalam pembuatan
                    website dan pengembangan aplikasi.
                </p>

                <!-- INFORMASI PROFIL -->
                <div class="detail">

                    <h3>Informasi Profil</h3>

                    <p>
                        <strong>Nama</strong>
                        <span>: Mulyani Rosna</span>
                    </p>

                    <p>
                        <strong>Status</strong>
                        <span>: Siswa</span>
                    </p>

                    <p>
                        <strong>Kelas</strong>
                        <span>: XI PPLG 4</span>
                    </p>

                    <p>
                        <strong>Sekolah</strong>
                        <span>: SMKN 4 Tasikmalaya</span>
                    </p>

                    <p>
                        <strong>Jurusan</strong>
                        <span>: PPLG</span>
                    </p>

                </div>

                <!-- KONTAK -->
                <div class="contact">

                    <h3>Kontak Saya</h3>

                    <div class="contact-list">

                        <!-- EMAIL -->
                        <a
                            href="mailto:rosnamulyani8@gmail.com"
                            class="contact-item"
                        >
                            <div class="contact-icon">
                                ✉
                            </div>

                            <div class="contact-info">
                                <h4>Email</h4>
                                <span>rosnamulyani8@gmail.com</span>
                            </div>
                        </a>

                        <!-- INSTAGRAM -->
                        <a
                            href="https://www.instagram.com/rosna.23/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="contact-item"
                        >
                            <div class="contact-icon">
                                ◎
                            </div>

                            <div class="contact-info">
                                <h4>Instagram</h4>
                                <span>@rosna.23</span>
                            </div>
                        </a>

                        <!-- WHATSAPP -->
                        <a
                            href="https://wa.me/6289528912482"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="contact-item"
                        >
                            <div class="contact-icon">
                                ☎
                            </div>

                            <div class="contact-info">
                                <h4>WhatsApp</h4>
                                <span>0895-2891-2482</span>
                            </div>
                        </a>

                    </div>

                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer>
            © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
        </footer>

    </main>

</div>

<!-- JAVASCRIPT -->
<script>
function toggleSidebar() {
    document.getElementById('layout')
        .classList.toggle('sidebar-hidden');
}
</script>

</body>
</html><?php /**PATH C:\laragon\www\projek-rosna-laravel13\resources\views/about.blade.php ENDPATH**/ ?>