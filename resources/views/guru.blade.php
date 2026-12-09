<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Guru | PPLG SMKN 4 Tasikmalaya</title>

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

.layout.sidebar-hidden .sidebar {
    display: none;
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
    margin-bottom: 20px;
}

/* TOMBOL */
.btn-add {
    display: inline-block;
    background: #15966b;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 20px;
}

.btn-add:hover {
    background: #08734e;
}

.teacher-actions {
    display: flex;
    gap: 8px;
    margin-top: 10px;
    flex-wrap: wrap;
}

.btn-edit,
.btn-delete {
    border: none;
    padding: 8px 13px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
}

.btn-edit {
    background: #08734e;
    color: white;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-edit:hover,
.btn-delete:hover {
    opacity: 0.85;
}

/* NOTIFIKASI */
.alert-success {
    background: #d1fae5;
    color: #065f46;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
}

/* PENCARIAN */
.search {
    display: block;
    width: 100%;
    padding: 13px 20px;
    border: 1px solid #e1e9e4;
    outline: none;
    border-radius: 25px;
    background: #eeeeee;
    margin-bottom: 20px;
    font-size: 14px;
}

.search:focus {
    border-color: #15966b;
    background: white;
}

/* MATA PELAJARAN */
.subjects {
    background: #b9e5d2;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 22px;
}

.subjects h2 {
    font-size: 18px;
    color: #164c38;
    margin-bottom: 15px;
}

.subject-list {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px 15px;
}

.subject {
    display: block;
    width: 100%;
    border: none;
    background: #15966b;
    color: white;
    padding: 9px 12px;
    border-radius: 20px;
    text-align: center;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.subject:hover,
.subject.active {
    background: #08734e;
    transform: translateY(-2px);
}

/* KARTU GURU */
.teacher-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 20px;
}

.teacher {
    background: #c4e9d9;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    min-height: 112px;
    border-radius: 5px;
    transition: 0.2s;
}

.teacher:hover {
    background: #b3e1cc;
    transform: translateY(-2px);
}

/* FOTO GURU */
.avatar {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    display: block;
    flex-shrink: 0;
    border: 2px solid white;
    background: #f5f5f5;
}

.teacher-info {
    min-width: 0;
    flex: 1;
}

.teacher h3 {
    font-size: 14px;
    margin-bottom: 5px;
    color: #164c38;
    overflow-wrap: anywhere;
}

.teacher p {
    font-size: 11px;
    line-height: 1.6;
    overflow-wrap: anywhere;
    color: #344c40;
}

.subject-tag {
    display: inline-block;
    background: #15966b;
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    margin-top: 6px;
    font-size: 11px;
    font-weight: bold;
}

.empty {
    padding: 25px;
    background: #e5f4ec;
    border-radius: 8px;
    text-align: center;
    color: #52665b;
    grid-column: 1 / -1;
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

    .teacher {
        padding: 12px;
        gap: 10px;
    }

    .avatar {
        width: 55px;
        height: 55px;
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

    .subjects {
        padding: 15px;
    }

    .subject-list {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .teacher-list {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 380px) {
    .subject-list {
        grid-template-columns: 1fr;
    }

    .teacher {
        gap: 10px;
        padding: 10px;
    }

    .avatar {
        width: 48px;
        height: 48px;
    }
}
</style>
</head>

<body>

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
                src="{{ asset('images/logo-sekolah.png') }}"
                alt="Logo SMKN 4 Tasikmalaya"
                class="brand-logo"
            >

            <h3>SMKN 4 TASIKMALAYA</h3>
            <p>JURUSAN PPLG</p>
        </div>

        <nav>
            <a href="{{ route('dashboard') }}">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ route('guru') }}" class="active">
                <span class="nav-icon">♟</span>
                Data Guru
            </a>

            <a href="{{ route('about') }}">
                <span class="nav-icon">ⓘ</span>
                About
            </a>
        </nav>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="content">

        <h1 class="page-title">Data Guru</h1>

        <p class="subtitle">
            Daftar guru jurusan PPLG
        </p>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- TOMBOL TAMBAH -->
        <a href="{{ route('guru.create') }}" class="btn-add">
            + Tambah Guru
        </a>

        <!-- PENCARIAN -->
        <form action="{{ route('guru') }}" method="GET">
            <input
                class="search"
                type="text"
                name="cari"
                placeholder="⌕ Cari nama guru..."
                value="{{ request('cari') }}"
            >

            <input
                type="hidden"
                name="mapel"
                value="{{ request('mapel') }}"
            >
        </form>

        <!-- DAFTAR MATA PELAJARAN -->
        <section class="subjects">

            <h2>Daftar Mata Pelajaran</h2>

            <div class="subject-list">

                <button type="button"
                        class="subject active"
                        onclick="filterGuru('semua', this)">
                    Semua Mata Pelajaran
                </button>

                @forelse($mapel as $m)

                    <button type="button"
                            class="subject"
                            onclick="filterGuru(@js($m->nama_mapel), this)">
                        {{ $m->nama_mapel }}
                    </button>

                @empty

                    <p>Belum ada mata pelajaran.</p>

                @endforelse

            </div>

        </section>

        <!-- DATA GURU -->
        <section class="teacher-list" id="teacherList">

            @forelse($guru as $g)

                @php
                    $gender = strtolower(trim($g->jenis_kelamin ?? ''));

                    if (
                        str_contains($gender, 'perempuan') ||
                        str_contains($gender, 'wanita') ||
                        $gender == 'p'
                    ) {
                        $foto = 'images/perempuan.jpg';
                    } else {
                        $foto = 'images/laki-laki.jpg';
                    }
                @endphp

                <div class="teacher"
                     data-mapel="{{ $g->nama_mapel ?? '' }}">

                    <img
                        src="{{ asset($foto) }}"
                        alt="Foto {{ $g->nama_guru }}"
                        class="avatar"
                    >

                    <div class="teacher-info">

                        <h3>{{ $g->nama_guru }}</h3>

                        <p>
                            NIP: {{ $g->nip ?? '-' }}
                        </p>

                        <p>
                            Jenis Kelamin:
                            {{ $g->jenis_kelamin ?? '-' }}
                        </p>

                        <p>
                            No. HP:
                            {{ $g->no_hp ?? '-' }}
                        </p>

                        <span class="subject-tag">
                            {{ $g->nama_mapel ?? '-' }}
                        </span>

                        <!-- TOMBOL EDIT DAN HAPUS -->
                        <div class="teacher-actions">

                            <a href="{{ route('guru.edit', $g->id_guru) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form
                                action="{{ route('guru.destroy', $g->id_guru) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <p class="empty">
                    Data guru belum tersedia atau tidak ditemukan.
                </p>

            @endforelse

        </section>

        <footer>
            © 2026 Jurusan PPLG - SMKN 4 Tasikmalaya
        </footer>

    </main>

</div>

<script>
function toggleSidebar() {
    document.getElementById('layout')
        .classList.toggle('sidebar-hidden');
}

function filterGuru(mapel, tombol) {

    const semuaGuru = document.querySelectorAll('.teacher');
    const semuaTombol = document.querySelectorAll('.subject');

    semuaGuru.forEach(function(guru) {

        const namaMapel = guru.dataset.mapel
            .trim()
            .toLowerCase();

        if (
            mapel === 'semua' ||
            namaMapel === mapel.trim().toLowerCase()
        ) {
            guru.style.display = 'flex';
        } else {
            guru.style.display = 'none';
        }

    });

    semuaTombol.forEach(function(btn) {
        btn.classList.remove('active');
    });

    tombol.classList.add('active');
}
</script>

</body>
</html>