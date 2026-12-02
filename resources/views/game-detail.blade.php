
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->title }} | ARAVERSE</title>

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
            background:
                radial-gradient(circle at top right, rgba(80, 10, 10, 0.18), transparent 35%),
                #0b0b0b;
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
            color: #ef4444;
            font-size: 29px;
            font-weight: bold;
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
            gap: 10px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            transition: 0.3s;
        }

        nav a:hover {
            color: white;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            transform: translateY(-2px);
        }

        /* MAIN */
        .container {
            padding: 55px 8%;
            max-width: 1400px;
            margin: auto;
        }

        .back {
            color: #999;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 30px;
            transition: 0.3s;
        }

        .back:hover {
            color: #ef4444;
            transform: translateX(-3px);
        }

        /* GAME BANNER */
        .game-banner {
            width: 100%;
            max-width: 1000px;
            aspect-ratio: 16 / 9;
            height: auto;
            margin: 0 auto 40px;
            background: linear-gradient(135deg, #300909, #111);
            border: 1px solid #492020;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 0 45px rgba(139, 17, 17, 0.15);
            transition: 0.3s;
        }

        .game-banner:hover {
            border-color: #8b2222;
            box-shadow: 0 0 55px rgba(139, 17, 17, 0.25);
        }

        .game-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .banner-placeholder {
            font-size: 80px;
            color: #b91c1c;
        }

        /* TITLE */
        .label {
            display: inline-block;
            color: #ef4444;
            letter-spacing: 4px;
            font-size: 13px;
            margin-bottom: 18px;
            padding: 9px 14px;
            background: rgba(120, 20, 20, 0.12);
            border: 1px solid #3a1b1b;
            border-radius: 5px;
        }

        h1 {
            font-size: clamp(35px, 5vw, 55px);
            margin-bottom: 25px;
            word-break: break-word;
            line-height: 1.15;
        }

        .description {
            color: #aaa;
            line-height: 1.8;
            max-width: 900px;
            margin-bottom: 30px;
            white-space: pre-line;
            font-size: 15px;
        }

        /* GAME INFO */
        .info {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .tag {
            padding: 10px 16px;
            background: linear-gradient(135deg, #1b1b1b, #250d0d);
            border: 1px solid #442020;
            border-radius: 7px;
            color: #ddd;
            font-size: 13px;
            transition: 0.3s;
        }

        .tag:hover {
            border-color: #8b2222;
            color: #ef4444;
        }

        .section-title {
            font-size: 27px;
            margin: 40px 0 18px;
            padding-left: 15px;
            border-left: 3px solid #b91c1c;
        }

        .story {
            color: #aaa;
            line-height: 1.8;
            max-width: 900px;
            white-space: pre-line;
            font-size: 15px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            padding: 14px 27px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 30px;
            border: 1px solid #8b2222;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(185, 28, 28, 0.25);
        }

        .coming-soon {
            display: inline-block;
            background: linear-gradient(135deg, #292929, #333);
            color: #aaa;
            padding: 14px 27px;
            border-radius: 7px;
            border: 1px solid #444;
            font-weight: bold;
            margin-top: 30px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid #492020;
            color: #777;
            margin-top: 60px;
            background: linear-gradient(90deg, #111, #1a0c0c, #111);
            font-size: 13px;
        }

        footer span {
            color: #b91c1c;
            font-weight: bold;
            letter-spacing: 2px;
        }

        /* RESPONSIVE */
        @media (max-width: 750px) {
            header {
                padding: 20px 5%;
            }

            .container {
                padding: 40px 5%;
            }

            .game-banner {
                max-width: 100%;
            }
        }

        @media (max-width: 500px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav {
                gap: 5px;
            }

            nav a {
                padding: 9px 12px;
                font-size: 13px;
            }

            .container {
                padding: 35px 5%;
            }

            h1 {
                font-size: 35px;
            }

            .game-banner {
                border-radius: 9px;
            }

            .banner-placeholder {
                font-size: 60px;
            }

            .section-title {
                font-size: 23px;
            }

            .info {
                gap: 8px;
            }

            .tag {
                padding: 8px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <a href="/" class="logo">ARAVERSE</a>

        <nav>
            <a href="/">Home</a>
            <a href="/#games">Games</a>
        </nav>
    </header>

    <!-- GAME DETAIL -->
    <main class="container">

        <a href="/#games" class="back">
            &larr; Kembali ke Games
        </a>

        <!-- BANNER -->
        <div class="game-banner">

            @if ($game->image)

                <img
                    src="{{ asset('storage/' . $game->image) }}"
                    alt="Poster {{ $game->title }}"
                >

            @else

                <div class="banner-placeholder">
                    🎮
                </div>

            @endif

        </div>

        <!-- TITLE -->
        <p class="label">GAME DETAIL</p>

        <h1>{{ $game->title }}</h1>

        <!-- GAME TAGS -->
        <div class="info">

            <span class="tag">
                {{ $game->category->name ?? 'Uncategorized' }}
            </span>

            <span class="tag">
                {{ $game->platform ?? 'Platform belum ditentukan' }}
            </span>

            @if ($game->developer)

                <span class="tag">
                    {{ $game->developer }}
                </span>

            @endif

        </div>

        <!-- DESCRIPTION -->
        <p class="description">
            {{ $game->description }}
        </p>

        <!-- ABOUT -->
        <h2 class="section-title">About The Game</h2>

        <p class="story">
            {{ $game->description }}
        </p>

        <!-- PLAY BUTTON -->
        @if ($game->game_link)

            <a
                href="{{ $game->game_link }}"
                class="btn"
                target="_blank"
                rel="noopener noreferrer"
            >
                PLAY GAME
            </a>

        @else

            <span class="coming-soon">
                COMING SOON
            </span>

        @endif

    </main>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; 2026 <span>ARAVERSE</span> Game Release Center
        </p>
        <p style="margin-top: 10px;">
            Explore. Play. Discover.
        </p>
    </footer>

</body>
</html>
