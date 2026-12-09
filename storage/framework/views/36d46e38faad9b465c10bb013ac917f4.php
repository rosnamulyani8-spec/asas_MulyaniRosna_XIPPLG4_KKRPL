<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website PPLG SMKN 4 Tasikmalaya</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f0faf5, #e3f4eb);
            padding: 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 750px;
            padding: 40px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(20, 90, 65, 0.10);
        }

        h1 {
            color: #176b50;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 35px;
        }

        .pilihan {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            border: 1px solid #d5e9dd;
            border-radius: 12px;
            padding: 25px 15px;
            transition: 0.3s;
        }

        .card:hover {
            border-color: #239b70;
            box-shadow: 0 5px 15px rgba(20, 90, 65, 0.10);
            transform: translateY(-3px);
        }

        .card h2 {
            color: #176b50;
        }

        .card p {
            color: #666;
            min-height: 55px;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            background: #087f5b;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #066b4d;
        }

        @media(max-width: 550px) {
            .pilihan {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 25px 18px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>WEBSITE JURUSAN PPLG</h1>
        <p class="subtitle">SMKN 4 TASIKMALAYA</p>

        <h2>Selamat Datang!</h2>
        <p>Silakan pilih akses untuk melanjutkan.</p>

        <div class="pilihan">
            <div class="card">
                <h2>Login Admin</h2>
                <p>Masuk untuk mengelola informasi website PPLG.</p>
                <a href="<?php echo e(route('login')); ?>" class="btn">Masuk Admin</a>
            </div>

            <div class="card">
                <h2>Pengunjung</h2>
                <p>Lihat informasi jurusan PPLG tanpa perlu login.</p>
                <a href="<?php echo e(url('/pengunjung')); ?>" class="btn">Masuk Pengunjung</a>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\projek-rosna-laravel13\resources\views/akses.blade.php ENDPATH**/ ?>