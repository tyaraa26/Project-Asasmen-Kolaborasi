
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | ARAVERSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0b0b0b, #190d0d, #111111);
            color: #f1f1f1;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        /* NAVBAR */
        header {
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #492020;
            background: linear-gradient(100deg, #151515, #2b1111, #151515);
            box-shadow: 0 4px 20px rgba(120, 20, 20, 0.12);
        }

        .logo {
            color: #e04444;
            font-size: 29px;
            font-weight: bold;
            letter-spacing: 4px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logo:hover {
            color: #ff6666;
            text-shadow: 0 0 15px rgba(220, 50, 50, 0.3);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav a {
            color: #d0d0d0;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 6px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffffff;
            background: linear-gradient(135deg, #381515, #641d1d);
            border-color: #7f2929;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(120, 20, 20, 0.2);
        }

        /* MAIN */
        .container {
            width: 84%;
            max-width: 1200px;
            margin: auto;
            padding: 45px 0;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #191919, #211414, #191919);
            border: 1px solid #382020;
            border-left: 4px solid #b91c1c;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .label {
            color: #c62828;
            font-size: 12px;
            letter-spacing: 3px;
            margin-bottom: 12px;
            font-weight: bold;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome p:last-child {
            color: #999999;
            font-size: 14px;
            line-height: 1.6;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(145deg, #1d1a1a, #151515, #111111);
            border: 1px solid #292929;
            border-top: 3px solid #8b1a1a;
            border-radius: 8px;
            padding: 25px;
            transition: 0.3s;
        }

        .stat-card:hover {
            border-color: #7f1d1d;
            transform: translateY(-3px);
        }

        .stat-card h3 {
            color: #aaaaaa;
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 15px;
        }

        .stat-card .number {
            color: #e05252;
            font-size: 36px;
            font-weight: bold;
        }

        /* MANAGEMENT */
        .section-title {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .section-description {
            color: #888888;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .management {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .management-card {
            background: linear-gradient(160deg, #1d1a1a, #151515, #111111);
            border: 1px solid #292929;
            border-radius: 8px;
            padding: 25px;
            transition: 0.3s;
        }

        .management-card:hover {
            background: linear-gradient(160deg, #241818, #1a1515, #111111);
            border-color: #7f1d1d;
            transform: translateY(-3px);
        }

        .management-card h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .management-card p {
            color: #999999;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.2);
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .management {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 20px 5%;
                flex-direction: column;
                gap: 18px;
            }

            .logo {
                font-size: 27px;
            }

            nav {
                gap: 8px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                font-size: 13px;
                padding: 9px 12px;
            }

            .container {
                width: 90%;
                padding: 30px 0;
            }

            .welcome {
                padding: 24px;
            }

            .welcome h1 {
                font-size: 27px;
            }

            .stats,
            .management {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">ARAVERSE</a>

        <nav>
            <a href="/">Lihat Website</a>
            <a href="<?php echo e(route('admin.games.index')); ?>">Kelola Game</a>
            <a href="<?php echo e(route('admin.categories.index')); ?>">Kelola Kategori</a>
            <a href="<?php echo e(route('admin.reports')); ?>">Pelaporan</a>
        </nav>
    </header>

    <main class="container">

        <!-- WELCOME -->
        <section class="welcome">
            <p class="label">ADMIN PANEL</p>

            <h1>Dashboard</h1>

            <p>
                Selamat datang di halaman pengelolaan ARAVERSE.
                Kelola game, kategori, dan laporan data yang tersedia di website.
            </p>
        </section>

        <!-- STATISTICS -->
        <section class="stats">

            <div class="stat-card">
                <h3>Total Game</h3>
                <div class="number"><?php echo e($totalGames); ?></div>
            </div>

            <div class="stat-card">
                <h3>Total Kategori</h3>
                <div class="number"><?php echo e($totalCategories); ?></div>
            </div>

        </section>

        <!-- MANAGEMENT -->
        <section>

            <h2 class="section-title">Pengelolaan</h2>

            <p class="section-description">
                Pilih menu di bawah untuk mengelola data website.
            </p>

            <div class="management">

                <!-- GAME MANAGEMENT -->
                <div class="management-card">
                    <h3>Game Management</h3>

                    <p>
                        Tambah game baru, edit informasi game,
                        hapus game, dan kelola game yang ditampilkan
                        di website ARAVERSE.
                    </p>

                    <a href="<?php echo e(route('admin.games.index')); ?>" class="btn">
                        Kelola Game
                    </a>
                </div>

                <!-- CATEGORY MANAGEMENT -->
                <div class="management-card">
                    <h3>Category Management</h3>

                    <p>
                        Tambah kategori, edit nama kategori,
                        dan kelola kategori yang digunakan
                        untuk mengelompokkan game.
                    </p>

                    <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn">
                        Kelola Kategori
                    </a>
                </div>

                <!-- REPORT -->
                <div class="management-card">
                    <h3>Pelaporan</h3>

                    <p>
                        Lihat ringkasan jumlah game, kategori,
                        dan daftar game yang terdaftar di ARAVERSE.
                    </p>

                    <a href="<?php echo e(route('admin.reports')); ?>" class="btn">
                        Lihat Laporan
                    </a>
                </div>

            </div>

        </section>

    </main>

</body>
</html>
<?php /**PATH C:\Users\Tyara kasih\dusat-out\web\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>