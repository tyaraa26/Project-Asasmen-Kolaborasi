
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | ARAVERSE</title>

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
            background: linear-gradient(90deg, #151515, #241010, #151515);
            border-bottom: 1px solid #492020;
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

        /* CONTAINER */
        .container {
            width: 84%;
            max-width: 1100px;
            margin: auto;
            padding: 60px 0;
        }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            padding: 65px 45px;
            border: 1px solid #492020;
            border-left: 4px solid #b91c1c;
            border-radius: 14px;
            background:
                radial-gradient(circle at 90% 20%, rgba(139, 17, 17, 0.3), transparent 35%),
                linear-gradient(120deg, #211414, #151515, #1b1010);
            margin-bottom: 45px;
            box-shadow: 0 0 40px rgba(139, 17, 17, 0.08);
        }

        .label {
            color: #ef4444;
            letter-spacing: 4px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 50px);
            line-height: 1.2;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #b91c1c;
            text-shadow: 0 0 25px rgba(185, 28, 28, 0.2);
        }

        .hero p {
            color: #aaa;
            line-height: 1.8;
            max-width: 700px;
            font-size: 15px;
        }

        /* ABOUT */
        .section {
            margin-bottom: 45px;
        }

        .section h2 {
            font-size: 27px;
            margin-bottom: 20px;
            padding-left: 15px;
            border-left: 3px solid #b91c1c;
        }

        .section p {
            color: #aaa;
            font-size: 15px;
            line-height: 1.8;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .card {
            background: linear-gradient(150deg, #211717, #171515, #111111);
            border: 1px solid #382020;
            border-radius: 10px;
            padding: 28px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #b91c1c, transparent);
            opacity: 0;
            transition: 0.3s;
        }

        .card:hover {
            border-color: #7f1d1d;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(139, 17, 17, 0.12);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card h3 {
            color: #e8e3df;
            font-size: 19px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .card:hover h3 {
            color: #ef4444;
        }

        .card p {
            color: #999;
            font-size: 14px;
            line-height: 1.8;
        }

        /* EXPLORE */
        .explore-section {
            padding: 35px;
            border: 1px solid #382020;
            border-radius: 10px;
            background: linear-gradient(120deg, #1b1111, #151515, #211010);
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 24px;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            text-decoration: none;
            border: 1px solid #8b2222;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(185, 28, 28, 0.25);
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

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 25px;
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 20px 5%;
                flex-direction: column;
                gap: 18px;
            }

            nav {
                gap: 5px;
                justify-content: center;
            }

            nav a {
                padding: 9px 12px;
                font-size: 13px;
            }

            .container {
                width: 90%;
                padding: 40px 0;
            }

            .hero {
                padding: 40px 25px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .section h2 {
                font-size: 23px;
            }

            .explore-section {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <a href="/" class="logo">ARAVERSE</a>

        <nav>
            <a href="/">Home</a>
            <a href="/#games">Games</a>
            <a href="{{ route('about') }}">Tentang Kami</a>
        </nav>
    </header>

    <main class="container">

        <!-- HERO -->
        <section class="hero">
            <p class="label">ABOUT ARAVERSE</p>

            <h1>
                Welcome to<br>
                <span>ARAVERSE.</span>
            </h1>

            <p>
                ARAVERSE merupakan website yang menyediakan informasi
                berbagai game. Pengunjung dapat menemukan game,
                melihat kategori, dan mengenal game yang tersedia
                melalui satu platform.
            </p>
        </section>

        <!-- ABOUT -->
        <section class="section">
            <h2>Tentang ARAVERSE</h2>

            <p>
                ARAVERSE dibuat sebagai Game Release Center untuk
                menampilkan informasi game dengan tampilan yang
                sederhana dan mudah digunakan. Website ini menyediakan
                katalog game, pencarian, filter kategori, serta
                halaman detail untuk membantu pengunjung mengenal
                setiap game lebih lanjut.
            </p>
        </section>

        <!-- FEATURES -->
        <section class="section">
            <h2>Apa yang Bisa Kamu Temukan?</h2>

            <div class="cards">

                <div class="card">
                    <h3>Katalog Game</h3>

                    <p>
                        Temukan berbagai game yang tersedia di
                        ARAVERSE dan lihat informasi game
                        dengan mudah.
                    </p>
                </div>

                <div class="card">
                    <h3>Berbagai Kategori</h3>

                    <p>
                        Game dikelompokkan berdasarkan kategori
                        agar pengunjung lebih mudah mencari
                        game yang diinginkan.
                    </p>
                </div>

                <div class="card">
                    <h3>Informasi Game</h3>

                    <p>
                        Lihat detail game seperti deskripsi,
                        developer, kategori, dan platform
                        melalui halaman detail.
                    </p>
                </div>

            </div>
        </section>

        <!-- BUTTON -->
        <section class="section explore-section">
            <h2>Explore Our Games</h2>

            <p>
                Yuk, lihat game yang tersedia dan temukan
                game yang menarik untuk kamu!
            </p>

            <a href="/" class="btn">Explore Games</a>
        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; 2026 <span>ARAVERSE</span> | Game Release Center
        </p>
        <p style="margin-top: 10px;">
            Explore. Play. Discover.
        </p>
    </footer>

</body>
</html>
