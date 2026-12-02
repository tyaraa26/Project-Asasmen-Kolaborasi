
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARAVERSE | Game Release Center</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #0b0b0b;
            color: #f1ede7;
            font-family: Arial, sans-serif;
        }

        /* HEADER */
        header {
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #3a2020;
            background: linear-gradient(90deg, #101010, #200d0d, #101010);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 29px;
            font-weight: bold;
            color: #ef4444;
            letter-spacing: 4px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logo:hover {
            color: #ff7777;
            text-shadow: 0 0 18px rgba(185, 28, 28, 0.5);
        }

        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            font-size: 14px;
            padding: 10px 15px;
            border-radius: 7px;
            transition: 0.3s;
        }

        nav a:hover {
            color: white;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            transform: translateY(-2px);
        }

        .nav-user {
            color: #ef4444;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 12px;
            background: #250d0d;
            border: 1px solid #491919;
            border-radius: 7px;
        }

        .logout-btn {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            color: white;
            padding: 10px 17px;
            border: 1px solid #7f1d1d;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.2);
        }

        /* HERO */
        .hero {
            min-height: 75vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            padding: 75px 8%;
            background:
                radial-gradient(circle at 80% 50%, rgba(100, 15, 15, 0.3), transparent 40%),
                linear-gradient(135deg, #0b0b0b, #150909, #0b0b0b);
        }

        .hero-content {
            flex: 1;
            max-width: 600px;
        }

        .label {
            display: inline-block;
            color: #ef4444;
            letter-spacing: 4px;
            font-size: 13px;
            margin-bottom: 22px;
            padding: 9px 14px;
            background: rgba(120, 20, 20, 0.12);
            border: 1px solid #3a1b1b;
            border-radius: 5px;
        }

        h1 {
            font-size: clamp(45px, 6vw, 75px);
            line-height: 1.05;
            margin-bottom: 25px;
            letter-spacing: -2px;
        }

        h1 span {
            color: #ef4444;
            text-shadow: 0 0 25px rgba(185, 28, 28, 0.2);
        }

        .description {
            color: #aaa;
            line-height: 1.8;
            max-width: 500px;
            margin-bottom: 32px;
            font-size: 15px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 7px;
            border: 1px solid #8b2222;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(185, 28, 28, 0.25);
        }

        /* HERO POSTER */
        .hero-feature {
            flex: 1.2;
            max-width: 550px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .featured-card {
            width: 100%;
            max-width: 550px;
            position: relative;
            border: 1px solid #492020;
            border-radius: 15px;
            overflow: hidden;
            background: #171717;
            box-shadow: 0 0 45px rgba(139, 17, 17, 0.2);
            transition: 0.3s;
        }

        .featured-card:hover {
            transform: translateY(-5px);
            border-color: #8b2222;
            box-shadow: 0 0 55px rgba(139, 17, 17, 0.3);
        }

        .featured-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            height: auto;
            object-fit: cover;
            display: block;
        }

        .featured-placeholder {
            width: 100%;
            aspect-ratio: 16 / 9;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle, #501111, #170707 70%);
            color: #b91c1c;
            font-size: 80px;
        }

        .featured-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 28px;
            background: linear-gradient(
                transparent,
                rgba(0, 0, 0, 0.96)
            );
        }

        .featured-label {
            color: #ef4444;
            font-size: 12px;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        .featured-overlay h2 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .featured-overlay p {
            color: #bbb;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .featured-overlay .btn {
            padding: 11px 19px;
            font-size: 13px;
        }

        /* GAME SECTION */
        .section {
            padding: 75px 8%;
            background:
                radial-gradient(circle at bottom left, rgba(80, 10, 10, 0.12), transparent 35%),
                #0b0b0b;
        }

        .section-title {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .section-title span {
            color: #ef4444;
        }

        .section-subtitle {
            color: #888;
            margin-bottom: 30px;
            line-height: 1.7;
        }

        /* SEARCH & FILTER */
        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            max-width: 950px;
            margin-bottom: 35px;
            padding: 18px;
            background: linear-gradient(135deg, #171717, #1b0c0c);
            border: 1px solid #302020;
            border-radius: 12px;
        }

        .search-form input,
        .search-form select {
            padding: 14px 15px;
            background: #0b0b0b;
            border: 1px solid #383838;
            border-radius: 7px;
            color: white;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .search-form input {
            flex: 1;
            min-width: 200px;
        }

        .search-form select {
            min-width: 180px;
            cursor: pointer;
        }

        .search-form input:focus,
        .search-form select:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 10px rgba(185, 28, 28, 0.12);
        }

        .search-form input::placeholder {
            color: #666;
        }

        .search-btn {
            padding: 13px 22px;
        }

        .reset-search {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 21px;
            background: #292929;
            border: 1px solid #444;
            border-radius: 7px;
            color: #ddd;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .reset-search:hover {
            background: #3a3a3a;
            color: white;
            transform: translateY(-2px);
        }

        .search-result {
            color: #aaa;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.7;
            padding: 14px 18px;
            background: #171717;
            border-left: 3px solid #b91c1c;
            border-radius: 5px;
        }

        .search-result strong {
            color: white;
        }

        /* GAME CARDS */
        .game-list {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 25px;
        }

        .game-card {
            background: linear-gradient(160deg, #1d1a1a, #151515, #111111);
            border: 1px solid #333;
            border-radius: 11px;
            overflow: hidden;
            transition: 0.3s;
        }

        .game-card:hover {
            transform: translateY(-6px);
            border-color: #8b2222;
            box-shadow: 0 10px 25px rgba(100, 10, 10, 0.15);
        }

        .game-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            background: #300909;
            transition: 0.4s;
        }

        .game-card:hover .game-image {
            transform: scale(1.03);
        }

        .game-card {
            overflow: hidden;
        }

        .no-image {
            height: 220px;
            background: radial-gradient(circle, #501111, #170707);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 65px;
        }

        .game-info {
            padding: 22px;
        }

        .game-info h3 {
            margin-bottom: 12px;
            font-size: 21px;
            word-break: break-word;
        }

        .game-category {
            display: inline-block;
            background: linear-gradient(135deg, #300909, #4a1010);
            color: #e47878;
            padding: 7px 11px;
            border: 1px solid #4a1c1c;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .game-info p {
            color: #999;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .game-platform {
            color: #777;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .empty-message {
            color: #888;
            padding: 35px;
            background: #151515;
            border: 1px dashed #333;
            border-radius: 10px;
            text-align: center;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid #492020;
            color: #777;
            font-size: 13px;
            background: linear-gradient(90deg, #111, #1a0c0c, #111);
        }

        footer span {
            color: #b91c1c;
            font-weight: bold;
            letter-spacing: 2px;
        }

        /* TABLET */
        @media (max-width: 1000px) {
            .hero {
                gap: 30px;
            }

            .hero-feature {
                flex: 1;
            }

            .game-list {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        /* TABLET KECIL */
        @media (max-width: 750px) {
            header {
                padding: 20px 5%;
            }

            .hero {
                flex-direction: column;
                align-items: flex-start;
                padding: 60px 5%;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero-feature {
                max-width: 100%;
                width: 100%;
            }

            .featured-card {
                max-width: 550px;
            }

            .game-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .section {
                padding: 55px 5%;
            }

            .search-form input {
                flex-basis: 100%;
            }
        }

        /* MOBILE */
        @media (max-width: 500px) {
            header {
                padding: 20px 5%;
                flex-direction: column;
                gap: 18px;
            }

            nav {
                justify-content: center;
                gap: 5px;
            }

            nav a {
                padding: 9px 11px;
                font-size: 13px;
            }

            .hero {
                padding: 50px 5%;
            }

            h1 {
                font-size: 48px;
            }

            .game-list {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-direction: column;
                padding: 15px;
            }

            .search-form input,
            .search-form select,
            .search-form button,
            .search-form .reset-search {
                width: 100%;
            }

            .featured-overlay {
                padding: 18px;
            }

            .featured-overlay h2 {
                font-size: 21px;
            }

            .featured-overlay p {
                font-size: 12px;
            }

            .section-title {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <a href="/" class="logo">ARAVERSE</a>

        <nav>
            <a href="#home">Home</a>
            <a href="#games">Games</a>
            <a href="<?php echo e(route('about')); ?>">Tentang Kami</a>

            <?php if(auth()->guard()->check()): ?>
                <span class="nav-user">
                    Hi, <?php echo e(Auth::user()->name); ?>

                </span>

                <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>">Login</a>
                <a href="<?php echo e(route('register')); ?>">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">

        <div class="hero-content">

            <p class="label">GAME RELEASE CENTER</p>

            <h1>ENTER THE<br><span>ARAVERSE.</span></h1>

            <p class="description">
                Explore berbagai game menarik yang dikembangkan oleh tim kami.
                Temukan petualangan, tantangan, dan pengalaman bermain
                yang berbeda di setiap game.
            </p>

            <a href="#games" class="btn">
                EXPLORE GAMES
            </a>

        </div>

        <!-- FEATURED GAME -->
        <div class="hero-feature">

            <div class="featured-card">

                <?php if($featuredGame && $featuredGame->image): ?>

                    <img
                        src="<?php echo e(asset('storage/' . $featuredGame->image)); ?>"
                        alt="Poster <?php echo e($featuredGame->title); ?>"
                        class="featured-image"
                    >

                <?php else: ?>

                    <div class="featured-placeholder">
                        🎮
                    </div>

                <?php endif; ?>

                <div class="featured-overlay">

                    <p class="featured-label">
                        FEATURED GAME
                    </p>

                    <h2>
                        <?php echo e($featuredGame->title ?? 'DUSAT-OUT'); ?>

                    </h2>

                    <p>
                        <?php echo e($featuredGame->description ?? 'Explore game terbaru dari ARAVERSE.'); ?>

                    </p>

                    <a href="/game/dusat-out" class="btn">
                        VIEW DETAILS
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- GAME CATALOG -->
    <section class="section" id="games">

        <h2 class="section-title">Our <span>Games</span></h2>

        <p class="section-subtitle">
            Temukan berbagai game yang tersedia di ARAVERSE.
        </p>

        <!-- SEARCH & FILTER -->
        <form action="/" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Cari game berdasarkan judul..."
                value="<?php echo e($search ?? ''); ?>"
            >

            <select name="category">

                <option value="">All Categories</option>

                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <option
                        value="<?php echo e($category->id); ?>"
                        <?php echo e((isset($categoryId) && $categoryId == $category->id) ? 'selected' : ''); ?>

                    >
                        <?php echo e($category->name); ?>

                    </option>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </select>

            <button type="submit" class="btn search-btn">
                Search
            </button>

            <a href="/" class="reset-search">
                Reset
            </a>

        </form>

        <!-- SEARCH RESULT -->
        <?php if(!empty($search) || !empty($categoryId)): ?>

            <p class="search-result">

                <?php if(!empty($search)): ?>
                    Hasil pencarian untuk: <strong><?php echo e($search); ?></strong>
                <?php endif; ?>

                <?php if(!empty($categoryId)): ?>
                    <?php
                        $selectedCategory = $categories->firstWhere('id', $categoryId);
                    ?>

                    <?php if(!empty($search)): ?>
                        <br>
                    <?php endif; ?>

                    Kategori:
                    <strong><?php echo e($selectedCategory->name ?? 'Kategori'); ?></strong>
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <!-- GAME LIST -->
        <div class="game-list">

            <?php $__empty_1 = true; $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <div class="game-card">

                    <?php if($game->image): ?>

                        <img
                            src="<?php echo e(asset('storage/' . $game->image)); ?>"
                            alt="Poster <?php echo e($game->title); ?>"
                            class="game-image"
                        >

                    <?php else: ?>

                        <div class="no-image">
                            🎮
                        </div>

                    <?php endif; ?>

                    <div class="game-info">

                        <h3><?php echo e($game->title); ?></h3>

                        <span class="game-category">
                            <?php echo e($game->category->name ?? 'Uncategorized'); ?>

                        </span>

                        <p>
                            <?php echo e($game->description); ?>

                        </p>

                        <div class="game-platform">
                            Platform: <?php echo e($game->platform); ?>

                        </div>

                        <?php if($game->game_link): ?>

                            <a
                                href="<?php echo e($game->game_link); ?>"
                                class="btn"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Play Game
                            </a>

                        <?php elseif(strtolower($game->title) == 'dusat-out'): ?>

                            <a href="/game/dusat-out" class="btn">
                                View Details
                            </a>

                        <?php else: ?>

                            <span
                                class="btn"
                                style="background: #444; cursor: default;"
                            >
                                Coming Soon
                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <p class="empty-message">

                    <?php if(!empty($search) || !empty($categoryId)): ?>

                        Game tidak ditemukan.
                        Coba gunakan kata kunci atau kategori lain.

                    <?php else: ?>

                        Belum ada game yang tersedia.

                    <?php endif; ?>

                </p>

            <?php endif; ?>

        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        <p>
            <span>ARAVERSE</span> &mdash; Game Release Center
        </p>
        <p style="margin-top: 10px;">
            Explore. Play. Discover.
        </p>
    </footer>

</body>
</html>
<?php /**PATH C:\Users\Tyara kasih\dusat-out\web\resources\views/welcome.blade.php ENDPATH**/ ?>