<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Guru | PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4faf7;
    color: #263b32;
}

header {
    background: #15966b;
    color: white;
    padding: 20px 7%;
}

header h2 {
    font-size: 23px;
}

header p {
    margin-top: 5px;
}

nav {
    background: white;
    padding: 16px 7%;
    display: flex;
    gap: 25px;
}

nav a {
    color: #176b4b;
    text-decoration: none;
    font-weight: bold;
}

.container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 0 20px;
}

h1 {
    color: #176b4b;
    margin-bottom: 8px;
}

.subtitle {
    margin-bottom: 20px;
}

.search {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 20px;
    margin-bottom: 25px;
}

.subjects {
    background: #dff3e8;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.subject-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 15px;
}

.subject {
    background: #15966b;
    color: white;
    padding: 9px 22px;
    border-radius: 20px;
    font-size: 14px;
}

.teacher-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.teacher {
    background: #dff3e8;
    padding: 18px;
    border-radius: 12px;
    display: flex;
    gap: 18px;
    align-items: center;
}

.avatar {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #15966b;
    font-size: 25px;
    font-weight: bold;
    flex-shrink: 0;
}

.teacher h3 {
    color: #176b4b;
    margin-bottom: 7px;
}

.subject-tag {
    display: inline-block;
    background: #15966b;
    color: white;
    padding: 5px 14px;
    border-radius: 15px;
    margin-top: 8px;
    font-size: 12px;
}

footer {
    background: #176b4b;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 40px;
}

@media(max-width: 650px) {
    .teacher-list {
        grid-template-columns: 1fr;
    }

    nav {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

<header>
    <h2>SMKN 4 TASIKMALAYA</h2>
    <p>JURUSAN PPLG</p>
</header>

<nav>
    <a href="/dashboard">Dashboard</a>
    <a href="/guru">Data Guru</a>
    <a href="/about">About</a>
</nav>

<div class="container">

    <h1>Data Guru</h1>
    <p class="subtitle">Daftar guru jurusan PPLG</p>

    <form action="/guru" method="GET">
        <input class="search" type="text" name="cari"
        placeholder="Cari nama guru atau mata pelajaran..."
        value="<?php echo e(request('cari')); ?>">
    </form>

    <section class="subjects">
        <h2>Daftar Mata Pelajaran</h2>
        <div class="subject-list">
            <?php $__currentLoopData = $mapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="subject"><?php echo e($m->nama_mapel); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <div class="teacher-list">
        <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="teacher">
                <div class="avatar">
                    <?php echo e(strtoupper(substr($g->nama_guru, 0, 1))); ?>

                </div>

                <div>
                    <h3><?php echo e($g->nama_guru); ?></h3>
                    <p>NIP: <?php echo e($g->nip); ?></p>
                    <p>Mata Pelajaran: <?php echo e($g->nama_mapel); ?></p>
                    <p>No. HP: <?php echo e($g->no_hp); ?></p>
                    <span class="subject-tag">
                        <?php echo e($g->nama_mapel); ?>

                    </span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Data guru belum tersedia.</p>
        <?php endif; ?>
    </div>

</div>

<footer>
    © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
</footer>

</body>
</html><?php /**PATH C:\laragon\www\projek-rosna-laravel13\resources\views/guru.blade.php ENDPATH**/ ?>