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

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 190px;
            height: 100vh;
            background: var(--hijau);
            padding: 25px 15px;
            color: white;
            z-index: 10;
            overflow-y: auto;
        }

        .sidebar-brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #ffffff55;
        }

        .sidebar-brand .logo-sekolah {
            display: block !important;
            width: 55px !important;
            height: 55px !important;
            max-width: 55px !important;
            object-fit: contain;
            margin: 0 auto 8px;
        }

        .sidebar-brand h3 {
            font-size: 15px;
            margin-top: 5px;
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
            padding: 13px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--hijau-tua);
        }

        .menu form {
            margin-top: 25px;
        }

        .logout {
            width: 100%;
            padding: 12px;
            background: white;
            color: var(--hijau-tua);
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        /* AREA UTAMA */
        .main {
            margin-left: 190px;
            min-height: 100vh;
        }

        /* HEADER */
        .topbar {
            width: 100%;
            height: 65px;
            min-height: 65px;
            background: var(--hijau);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 30px;
            margin: 0;
            border: none;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-button {
            background: white;
            color: var(--hijau-tua);
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .edit-button:hover {
            background: var(--hijau-muda);
        }

        /* KONTEN */
        .content {
            max-width: 1300px;
            margin: 25px auto;
            padding: 0 25px 35px;
        }

        /* HERO */
        .hero {
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 25px;
        }

        .logo-pplg {
            width: 150px;
            height: 150px;
            object-fit: contain;
            flex-shrink: 0;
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

        /* GRID DASHBOARD */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 22px;
            align-items: start;
        }

        .section-title {
            font-size: 21px;
            margin: 10px 0 15px;
            color: var(--hijau-tua);
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            border: 1px solid #e3eee8;
            margin-bottom: 20px;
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

        /* TOMBOL SELENGKAPNYA */
        .tag {
            display: inline-block;
            background: var(--hijau);
            color: white;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 12px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .tag:hover {
            background: var(--hijau-tua);
            transform: translateY(-2px);
        }

        /* FASILITAS */
        .facility {
            background: var(--hijau-muda);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .facility img {
            display: block;
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 8px;
        }

        .facility p {
            font-weight: bold;
            font-size: 13px;
            margin-top: 10px;
        }

        /* VISI MISI */
        .vision-section {
            margin-top: 10px;
        }

        .vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            width: 100%;
            padding: 15px;
        }

        /* NAVIGASI HP */
        .mobile-nav {
            display: none;
        }

        /* RESPONSIVE HP */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding-bottom: 75px;
            }

            .topbar {
                min-height: 65px;
                padding: 10px 15px;
            }

            .topbar-actions {
                gap: 8px;
            }

            .edit-button {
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

            .logo-pplg {
                width: 85px;
                height: 85px;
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

            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .section-title {
                font-size: 19px;
            }

            .vision {
                grid-template-columns: 1fr;
            }

            .facility img {
                max-height: 250px;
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

            footer {
                font-size: 10px;
            }
        }

        @media (max-width: 380px) {
            .logo-pplg {
                width: 70px;
                height: 70px;
            }

            .hero h1 {
                font-size: 20px;
            }

            .hero h3 {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR DESKTOP -->
    <aside class="sidebar">

        <div class="sidebar-brand">

            <img
                src="<?php echo e(asset('images/logo-sekolah.png')); ?>"
                alt="Logo SMKN 4 Tasikmalaya"
                class="logo-sekolah"
            >

            <h3>SMKN 4 TASIKMALAYA</h3>
            <p>JURUSAN PPLG</p>

        </div>

        <div class="menu">

            <a href="/dashboard" class="active">
                ▦ Dashboard
            </a>

            <a href="/guru">
                ♟ Data Guru
            </a>

            <a href="/about">
                ⓘ About
            </a>

            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- AREA UTAMA -->
    <main class="main">

        <!-- HEADER -->
        <header class="topbar">

            <div class="topbar-actions">

                <a href="<?php echo e(route('halaman.edit', 'dashboard')); ?>"
                   class="edit-button">
                    ✎ Edit Dashboard
                </a>

            </div>

        </header>

        <div class="content">

            <!-- IDENTITAS PPLG -->
            <section class="hero">

                <img
                    src="<?php echo e(asset('images/logo-pplg.png')); ?>"
                    alt="Logo PPLG"
                    class="logo-pplg"
                >

                <div>
                    <h1><?php echo e($data->judul ?? 'PPLG'); ?></h1>

                    <h3>
                        <?php echo e($data->subjudul ?? 'Pengembangan Perangkat Lunak & Gim'); ?>

                    </h3>

                    <p>
                        <?php echo e($data->deskripsi ?? 'Generasi Digital, Pelopor Inovasi.'); ?>

                    </p>
                </div>

            </section>

            <!-- GRID UTAMA -->
            <div class="dashboard-grid">

                <!-- KOLOM KIRI -->
                <div class="left-column">

                    <h2 class="section-title">
                        Profil
                    </h2>

                    <section class="card">

                        <p>
                            PPLG adalah singkatan dari Pengembangan
                            Perangkat Lunak dan Gim, yaitu jurusan
                            di Sekolah Menengah Kejuruan (SMK) yang
                            berfokus pada pembuatan, pengelolaan,
                            pemeliharaan, dan pengujian perangkat
                            lunak (software), aplikasi, situs web,
                            serta gim.
                        </p>

                        <a href="/guru" class="tag">
                            Selengkapnya
                        </a>

                    </section>

                    <!-- INFORMASI JURUSAN -->
                    <h2 class="section-title">
                        Informasi Jurusan / Dipelajarinya
                    </h2>

                    <?php
                        $informasi = $data->informasi ?? "Pemrograman & Algoritma: Membuat kode program untuk aplikasi web, mobile, maupun desktop.
Pengembangan Gim: Merancang konsep hingga membangun gim 2D dan 3D.
Desain & UI/UX: Merancang antarmuka dan pengalaman pengguna.
Basis Data & Pengujian: Mengelola penyimpanan data serta menguji sistem.
Fasilitas PPLG: Didukung praktik laboratorium komputer dan proyek industri.";

                        $daftarInformasi = preg_split('/\r\n|\r|\n/', $informasi);
                    ?>

                    <section class="card">

                        <ul>
                            <?php $__currentLoopData = $daftarInformasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(trim($item) !== ''): ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                    </section>

                </div>

                <!-- KOLOM KANAN -->
                <div class="right-column">

                    <h2 class="section-title">
                        Fasilitas Jurusan
                    </h2>

                    <section class="facility">

                        <img
                            src="<?php echo e(asset('images/laboratorium.jpg')); ?>"
                            alt="Laboratorium Komputer PPLG"
                        >

                        <p>
                            <?php echo e($data->fasilitas ?? 'Laboratoriumnya'); ?>

                        </p>

                    </section>

                </div>

            </div>

            <!-- VISI DAN MISI -->
            <section class="vision-section">

                <h2 class="section-title">
                    Visi & Misi
                </h2>

                <div class="vision">

                    <div class="card">

                        <h3>Visi</h3>

                        <p>
                            <?php echo e($data->visi ?? 'Terwujudnya lulusan yang cerdas, kompetitif, adaptif, produktif, dan ber-IMTAK.'); ?>

                        </p>

                    </div>

                    <div class="card">

                        <h3>Misi</h3>

                        <p>
                            <?php echo e($data->misi ?? 'Membekali siswa dengan kompetensi pemrograman, perancangan, pengembangan aplikasi, serta pembuatan gim sesuai kebutuhan industri teknologi informasi.'); ?>

                        </p>

                    </div>

                </div>

            </section>

        </div>

        <!-- FOOTER -->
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