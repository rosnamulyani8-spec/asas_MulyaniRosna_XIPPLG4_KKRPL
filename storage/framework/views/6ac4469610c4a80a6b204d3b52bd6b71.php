<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Jurusan PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --hijau: #15966b;
            --hijau-tua: #08764f;
            --hijau-muda: #d7f2e7;
            --putih: #ffffff;
            --teks: #18372d;
            --abu: #f4f7f5;
        }

        body {
            background: var(--abu);
            color: var(--teks);
        }

        /* SIDEBAR DESKTOP */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 220px;
            height: 100vh;
            background: var(--hijau);
            padding: 25px 15px;
            color: white;
            z-index: 10;
        }

        .sidebar-brand {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 1px solid #ffffff55;
        }

        .sidebar-brand h3 {
            font-size: 16px;
            margin-top: 10px;
        }

        .sidebar-brand p {
            font-size: 11px;
            margin-top: 5px;
        }

        .menu {
            margin-top: 30px;
        }

        .menu a {
            display: block;
            padding: 14px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .menu a:hover,
        .menu a.active {
            background: #08764f;
        }

        .menu form {
            margin-top: 25px;
        }

        .logout {
            width: 100%;
            padding: 13px;
            background: #ffffff;
            color: var(--hijau-tua);
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        /* AREA UTAMA */
        .main {
            margin-left: 220px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: var(--hijau);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar h2 {
            font-size: 19px;
        }

        .topbar p {
            font-size: 12px;
            margin-top: 4px;
        }

        .topbar form {
            display: none;
        }

        .content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 30px 40px;
        }

        /* HERO */
        .hero {
            background: white;
            padding: 30px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 25px;
        }

        .pplg-logo {
            min-width: 130px;
            font-size: 70px;
            font-weight: bold;
            color: var(--hijau);
            text-align: center;
        }

        .hero h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .hero h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .hero p {
            font-size: 13px;
            line-height: 1.6;
        }

        /* SECTION */
        .section-title {
            font-size: 21px;
            margin: 25px 0 15px;
            color: var(--hijau-tua);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e3eee8;
        }

        .card h3 {
            color: var(--hijau-tua);
            margin-bottom: 12px;
            font-size: 17px;
        }

        .card p,
        .card li {
            font-size: 13px;
            line-height: 1.7;
        }

        .card ul {
            padding-left: 20px;
        }

        .tag {
            display: inline-block;
            background: var(--hijau);
            color: white;
            padding: 7px 18px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 12px;
        }

        /* FASILITAS */
        .facility {
            background: var(--hijau-muda);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .facility img {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }

        .facility p {
            font-weight: bold;
            margin-top: 8px;
        }

        /* VISI MISI */
        .vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        footer {
            background: var(--hijau);
            color: white;
            padding: 18px;
            text-align: center;
            font-size: 12px;
            margin-top: 30px;
        }

        /* NAVIGASI HP */
        .mobile-nav {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding-bottom: 75px;
            }

            .topbar {
                height: 65px;
                padding: 0 15px;
            }

            .topbar h2 {
                font-size: 15px;
            }

            .topbar p {
                font-size: 10px;
            }

            .topbar form {
                display: block;
            }

            .topbar .logout {
                width: auto;
                padding: 9px 12px;
                font-size: 11px;
            }

            .content {
                margin: 20px auto;
                padding: 0 15px 20px;
            }

            .hero {
                padding: 20px 12px;
                gap: 10px;
            }

            .pplg-logo {
                min-width: 85px;
                font-size: 48px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .hero h3 {
                font-size: 12px;
            }

            .hero p {
                font-size: 10px;
            }

            .info-grid,
            .vision {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 19px;
            }

            .mobile-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 65px;
                background: var(--hijau);
                display: flex;
                justify-content: space-around;
                align-items: center;
                z-index: 20;
            }

            .mobile-nav a {
                color: white;
                text-decoration: none;
                text-align: center;
                font-size: 11px;
                font-weight: bold;
            }

            .mobile-nav span {
                display: block;
                font-size: 21px;
                margin-bottom: 3px;
            }
            .logo-pplg {
    width: 150px;
    height: 150px;
    object-fit: contain;
}
        }
    </style>
</head>

<body>

    <!-- SIDEBAR DESKTOP -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h3>SMKN 4 TASIKMALAYA</h3>
            <p>JURUSAN PPLG</p>
        </div>

        <div class="menu">
            <a href="/dashboard" class="active">▦ Dashboard</a>
            <a href="/guru">♟ Data Guru</a>
            <a href="/about">ⓘ About</a>

            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout">Logout</button>
            </form>
        </div>
    </aside>

    <!-- AREA UTAMA -->
    <main class="main">

        <header class="topbar">
    

            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout">Logout</button>
            </form>
        </header>

        <div class="content">

            <!-- IDENTITAS PPLG -->
            <section class="hero">
               <img src="<?php echo e(asset('images/logo-pplg.png')); ?>" 
     alt="Logo PPLG" class="logo-pplg">
                <div>
                    <h1>PPLG</h1>
                    <h3>Pengembangan Perangkat Lunak & Gim</h3>
                    <p>Generasi Digital, Pelopor Inovasi.</p>
                </div>
            </section>

            <!-- PROFIL -->
            <h2 class="section-title">Profil</h2>

            <section class="card">
                <p>
                    PPLG adalah singkatan dari Pengembangan Perangkat
                    Lunak dan Gim, yaitu jurusan di Sekolah Menengah
                    Kejuruan (SMK) yang berfokus pada pembuatan,
                    pengelolaan, pemeliharaan, dan pengujian perangkat
                    lunak (software), aplikasi, situs web, serta gim.
                </p>

                <span class="tag">Selengkapnya</span>
            </section>

            <!-- INFORMASI JURUSAN -->
            <h2 class="section-title">Informasi Jurusan / Dipelajarinya</h2>

            <section class="card">
                <ul>
                    <li>
                        <b>Pemrograman & Algoritma:</b>
                        Membuat kode program untuk aplikasi web, mobile,
                        maupun desktop.
                    </li>
                    <li>
                        <b>Pengembangan Gim:</b>
                        Merancang konsep hingga membangun gim 2D dan 3D.
                    </li>
                    <li>
                        <b>Desain & UI/UX:</b>
                        Merancang antarmuka dan pengalaman pengguna.
                    </li>
                    <li>
                        <b>Basis Data & Pengujian:</b>
                        Mengelola penyimpanan data serta menguji sistem.
                    </li>
                    <li>
                        <b>Fasilitas PPLG:</b>
                        Didukung praktik laboratorium komputer dan
                        proyek industri.
                    </li>
                </ul>
            </section>

            <!-- FASILITAS -->
            <h2 class="section-title">Fasilitas Jurusan</h2>

            <section class="facility">
                <img src="<?php echo e(asset('images/laboratorium.jpg')); ?>"
                     alt="Laboratorium Komputer PPLG">

                <p>Laboratoriumnya</p>
            </section>

            <!-- VISI MISI -->
            <h2 class="section-title">Visi & Misi</h2>

            <section class="vision">
                <div class="card">
                    <h3>Visi</h3>
                    <p>
                        Terwujudnya lulusan yang cerdas, kompetitif,
                        adaptif, produktif, dan ber-IMTAK.
                    </p>
                </div>

                <div class="card">
                    <h3>Misi</h3>
                    <p>
                        Membekali siswa dengan kompetensi pemrograman,
                        perancangan, pengembangan aplikasi, serta
                        pembuatan gim sesuai kebutuhan industri
                        teknologi informasi.
                    </p>
                </div>
            </section>

        </div>

        <footer>
            © 2026 SMKN 4 TASIKMALAYA | JURUSAN PPLG
        </footer>

    </main>

    <!-- NAVIGASI HP -->
    <nav class="mobile-nav">
        <a href="/dashboard">
            <span>▦</span>
            Dashboard
        </a>

        <a href="/guru">
            <span>♟</span>
            Data Guru
        </a>

        <a href="/about">
            <span>ⓘ</span>
            About
        </a>
    </nav>

</body>
</html><?php /**PATH C:\laragon\www\projek-rosna-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>