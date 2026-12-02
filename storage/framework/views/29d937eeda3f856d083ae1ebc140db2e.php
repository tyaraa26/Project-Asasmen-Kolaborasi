
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Game | ARAVERSE</title>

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

        /* HEADER / NAVBAR */
        header {
            background: linear-gradient(100deg, #151515, #2b1111, #151515);
            padding: 18px 8%;
            border-bottom: 1px solid #492020;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .back-btn {
            color: #eeeeee;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            padding: 10px 17px;
            background: linear-gradient(135deg, #381515, #641d1d);
            border: 1px solid #7f2929;
            border-radius: 6px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            border-color: #c62828;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(120, 20, 20, 0.2);
        }

        /* CONTAINER */
        .container {
            width: 84%;
            max-width: 1200px;
            margin: auto;
            padding: 40px 0;
        }

        /* PAGE TITLE */
        .title {
            border-left: 4px solid #b91c1c;
            padding: 18px 20px;
            margin-bottom: 28px;
            background: linear-gradient(90deg, #241212, #171515, transparent);
            border-radius: 0 8px 8px 0;
        }

        .title h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .title p {
            color: #999999;
            font-size: 14px;
            line-height: 1.6;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: linear-gradient(135deg, #8b1a1a, #b91c1c);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #a91b1b, #d32f2f);
            transform: translateY(-2px);
        }

        .add-btn {
            margin-bottom: 25px;
        }

        /* SUCCESS MESSAGE */
        .success {
            background: #192b1e;
            color: #a6e6b4;
            border: 1px solid #294b32;
            padding: 14px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* GAME GRID */
        .game-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        /* GAME CARD */
        .game-card {
            background: linear-gradient(160deg, #1d1a1a, #151515, #111111);
            border: 1px solid #302727;
            border-radius: 8px;
            overflow: hidden;
            transition: 0.25s;
        }

        .game-card:hover {
            border-color: #7f1d1d;
            background: linear-gradient(160deg, #271919, #171515, #111111);
            transform: translateY(-3px);
        }

        .poster {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
            background: #222222;
        }

        .no-poster {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #292020, #222222);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #888888;
            font-size: 13px;
        }

        /* CARD CONTENT */
        .card-content {
            padding: 16px;
        }

        .game-title {
            font-size: 17px;
            margin-bottom: 12px;
            color: #ffffff;
            line-height: 1.4;
            word-break: break-word;
        }

        .category {
            display: inline-block;
            background: #351919;
            color: #e58b8b;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 11px;
            margin-bottom: 14px;
        }

        .info {
            color: #999999;
            font-size: 13px;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .info strong {
            color: #dddddd;
            font-weight: normal;
        }

        /* ACTION BUTTONS */
        .action {
            display: flex;
            gap: 8px;
            margin-top: 18px;
        }

        .action .btn {
            flex: 1;
            text-align: center;
        }

        .edit {
            background: linear-gradient(135deg, #393939, #505050);
        }

        .edit:hover {
            background: linear-gradient(135deg, #505050, #666666);
        }

        .delete {
            background: linear-gradient(135deg, #701717, #8b1a1a);
        }

        .delete:hover {
            background: linear-gradient(135deg, #a91b1b, #c62828);
        }

        /* EMPTY STATE */
        .empty {
            background: linear-gradient(135deg, #1d1a1a, #151515);
            border: 1px solid #302727;
            padding: 45px 20px;
            border-radius: 8px;
            text-align: center;
            color: #999999;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .game-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .container {
                width: 90%;
            }

            .game-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            header {
                padding: 18px 5%;
            }

            .logo {
                font-size: 23px;
            }

            .back-btn {
                font-size: 12px;
                padding: 9px 12px;
            }

            .container {
                padding: 30px 0;
            }

            .title h2 {
                font-size: 24px;
            }

            .game-grid {
                grid-template-columns: 1fr;
            }

            .poster,
            .no-poster {
                height: 220px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">ARAVERSE</a>

    <a href="/" class="back-btn">
        ← Kembali ke Website
    </a>
</header>

<main class="container">

    <div class="title">
        <h2>Kelola Game</h2>
        <p>Tambah, edit, dan hapus game yang tersedia di ARAVERSE.</p>
    </div>

    <?php if(session('success')): ?>
        <div class="success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.games.create')); ?>" class="btn add-btn">
        + Tambah Game
    </a>

    <?php if($games->count() > 0): ?>

        <div class="game-grid">

            <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="game-card">

                    <?php if($game->image): ?>
                        <img
                            src="<?php echo e(asset('storage/' . $game->image)); ?>"
                            alt="Poster <?php echo e($game->title); ?>"
                            class="poster"
                        >
                    <?php else: ?>
                        <div class="no-poster">
                            Belum ada poster
                        </div>
                    <?php endif; ?>

                    <div class="card-content">

                        <h3 class="game-title">
                            <?php echo e($game->title); ?>

                        </h3>

                        <span class="category">
                            <?php echo e($game->category->name ?? 'Uncategorized'); ?>

                        </span>

                        <p class="info">
                            <strong>Developer:</strong>
                            <?php echo e($game->developer ?? '-'); ?>

                        </p>

                        <p class="info">
                            <strong>Platform:</strong>
                            <?php echo e($game->platform); ?>

                        </p>

                        <div class="action">

                            <a href="<?php echo e(route('admin.games.edit', $game->id)); ?>"
                               class="btn edit">
                                Edit
                            </a>

                            <form
                                action="<?php echo e(route('admin.games.destroy', $game->id)); ?>"
                                method="POST"
                                style="flex: 1;"
                                onsubmit="return confirm('Yakin ingin menghapus game ini?')"
                            >
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button type="submit" class="btn delete" style="width: 100%;">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    <?php else: ?>

        <div class="empty">
            <p>Belum ada game yang ditambahkan.</p>
        </div>

    <?php endif; ?>

</main>

</body>
</html>
<?php /**PATH C:\Users\Tyara kasih\dusat-out\web\resources\views/admin/games/index.blade.php ENDPATH**/ ?>