<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo e(ucfirst($halaman)); ?> | Admin PPLG</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f4f7f5;
            color: #18372d;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000010;
        }

        h2 {
            color: #08764f;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd9d2;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #15966b;
            color: white;
        }

        .back {
            background: #e8eee9;
            color: #18372d;
        }

        button:hover {
            background: #08764f;
        }

        .error {
            color: #d32f2f;
            font-size: 13px;
            margin-top: 5px;
        }

        .success {
            padding: 12px;
            background: #d7f2e7;
            color: #08764f;
            border-radius: 7px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Halaman <?php echo e(ucfirst($halaman)); ?></h2>

    <p>Silakan ubah informasi halaman di bawah ini.</p>

    <?php if(session('success')): ?>
        <div class="success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="error">
            Periksa kembali data yang dimasukkan.
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('halaman.update', $halaman)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <?php if($halaman === 'dashboard'): ?>

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul"
                    value="<?php echo e(old('judul', $data->judul)); ?>">
            </div>

            <div class="form-group">
                <label>Subjudul</label>
                <input type="text" name="subjudul"
                    value="<?php echo e(old('subjudul', $data->subjudul)); ?>">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"><?php echo e(old('deskripsi', $data->deskripsi)); ?></textarea>
            </div>

            <div class="form-group">
                <label>Informasi Jurusan</label>
                <textarea name="informasi"><?php echo e(old('informasi', $data->informasi)); ?></textarea>
                <small>Pisahkan setiap informasi dengan baris baru.</small>
            </div>

            <div class="form-group">
                <label>Fasilitas</label>
                <input type="text" name="fasilitas"
                    value="<?php echo e(old('fasilitas', $data->fasilitas)); ?>">
            </div>

            <div class="form-group">
                <label>Visi</label>
                <textarea name="visi"><?php echo e(old('visi', $data->visi)); ?></textarea>
            </div>

            <div class="form-group">
                <label>Misi</label>
                <textarea name="misi"><?php echo e(old('misi', $data->misi)); ?></textarea>
            </div>

        <?php else: ?>

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul"
                    value="<?php echo e(old('judul', $data->judul)); ?>">
            </div>

            <div class="form-group">
                <label>Subjudul</label>
                <input type="text" name="subjudul"
                    value="<?php echo e(old('subjudul', $data->subjudul)); ?>">
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama"
                    value="<?php echo e(old('nama', $data->nama)); ?>">
            </div>

            <div class="form-group">
                <label>Status</label>
                <input type="text" name="status"
                    value="<?php echo e(old('status', $data->status)); ?>">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas"
                    value="<?php echo e(old('kelas', $data->kelas)); ?>">
            </div>

            <div class="form-group">
                <label>Sekolah</label>
                <input type="text" name="sekolah"
                    value="<?php echo e(old('sekolah', $data->sekolah)); ?>">
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan"
                    value="<?php echo e(old('jurusan', $data->jurusan)); ?>">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"><?php echo e(old('deskripsi', $data->deskripsi)); ?></textarea>
            </div>

            <div class="form-group">
                <label>Informasi</label>
                <textarea name="informasi"><?php echo e(old('informasi', $data->informasi)); ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto (lokasi file gambar)</label>
                <input type="text" name="foto"
                    value="<?php echo e(old('foto', $data->foto)); ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    value="<?php echo e(old('email', $data->email)); ?>">
            </div>

            <div class="form-group">
                <label>Instagram</label>
                <input type="text" name="instagram"
                    value="<?php echo e(old('instagram', $data->instagram)); ?>">
            </div>

            <div class="form-group">
                <label>WhatsApp</label>
                <input type="text" name="whatsapp"
                    value="<?php echo e(old('whatsapp', $data->whatsapp)); ?>">
            </div>

        <?php endif; ?>

        <div class="buttons">
            <button type="submit">Simpan Perubahan</button>

            <a href="<?php echo e($halaman === 'dashboard' ? route('dashboard') : route('about')); ?>"
               class="back">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html><?php /**PATH C:\laragon\www\projek-rosna-laravel13\resources\views/halaman-edit.blade.php ENDPATH**/ ?>