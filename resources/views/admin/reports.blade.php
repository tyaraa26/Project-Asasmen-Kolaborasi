
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelaporan | ARAVERSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0b0b0b, #190d0d, #111111);
            color: #e8e3df;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        /* HEADER */
        header {
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #492020;
            background: linear-gradient(110deg, #151515, #2a1010, #151515);
            box-shadow: 0 5px 25px rgba(120, 20, 20, 0.12);
        }

        .logo {
            color: #c92735;
            font-size: 29px;
            font-weight: bold;
            letter-spacing: 4px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logo:hover {
            color: #ef4444;
            text-shadow: 0 0 15px rgba(239, 68, 68, 0.5);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.03);
            transition: 0.3s;
        }

        nav a:hover {
            color: white;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            border-color: #9f2525;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(185, 28, 28, 0.2);
        }

        /* CONTENT */
        .container {
            padding: 45px 8%;
        }

        .back {
            color: #aaa;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 25px;
            padding: 9px 15px;
            border: 1px solid #382020;
            border-radius: 7px;
            background: linear-gradient(135deg, #1c1515, #151515);
            transition: 0.3s;
        }

        .back:hover {
            color: #fff;
            border-color: #8b2525;
            background: linear-gradient(135deg, #541818, #241212);
            transform: translateX(-3px);
        }

        .label {
            color: #c92735;
            font-size: 13px;
            letter-spacing: 4px;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #999;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* BUTTONS */
        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .date {
            color: #999;
            font-size: 14px;
        }

        .btn {
            padding: 12px 18px;
            border: 1px solid #8b2525;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-print {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.25);
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            padding: 25px;
            border: 1px solid #382020;
            border-radius: 10px;
            background: linear-gradient(145deg, #281616, #191515, #111111);
            transition: 0.3s;
        }

        .stat-card:hover {
            border-color: #8b2525;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(120, 20, 20, 0.1);
        }

        .stat-card p {
            color: #999;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .stat-card h2 {
            color: #e8e3df;
            font-size: 32px;
        }

        .stat-card span {
            color: #c43b40;
            font-size: 13px;
            margin-top: 8px;
            display: inline-block;
        }

        /* SECTION */
        .section {
            margin-bottom: 35px;
        }

        .section-title {
            font-size: 22px;
            margin-bottom: 18px;
        }

        /* CATEGORY CARDS */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .category-card {
            padding: 20px;
            background: linear-gradient(145deg, #241717, #171515, #111111);
            border: 1px solid #382020;
            border-radius: 8px;
            transition: 0.3s;
        }

        .category-card:hover {
            border-color: #7f1d1d;
            transform: translateY(-3px);
        }

        .category-card h3 {
            color: #e8e3df;
            font-size: 17px;
            margin-bottom: 12px;
        }

        .category-card p {
            color: #999;
            font-size: 14px;
        }

        .category-card strong {
            color: #c43b40;
            font-size: 20px;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #382020;
            border-radius: 8px;
            background: linear-gradient(160deg, #1d1a1a, #151515, #111111);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: linear-gradient(90deg, #2b1515, #191515);
            color: #bbb;
            text-align: left;
            padding: 16px;
            font-size: 13px;
        }

        td {
            padding: 15px 16px;
            border-top: 1px solid #292929;
            color: #ddd;
            font-size: 14px;
        }

        tr:hover td {
            background: rgba(120, 20, 20, 0.12);
        }

        .game-name {
            font-weight: bold;
            color: #f1ede7;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 12px;
            background: linear-gradient(135deg, #351818, #241515);
            border: 1px solid #492020;
            border-radius: 20px;
            color: #d98b8b;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        /* FOOTER */
        .report-footer {
            text-align: center;
            color: #666;
            font-size: 13px;
            padding: 25px 0;
            border-top: 1px solid #292929;
            margin-top: 40px;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 20px 5%;
                flex-direction: column;
                gap: 18px;
            }

            .logo {
                font-size: 25px;
            }

            nav {
                justify-content: center;
                flex-wrap: wrap;
            }

            nav a {
                padding: 9px 12px;
                font-size: 13px;
            }

            .container {
                padding: 35px 5%;
            }

            h1 {
                font-size: 28px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .category-grid {
                grid-template-columns: 1fr;
            }
        }

        /* PRINT */
        @media print {
            body {
                background: white !important;
                color: #222 !important;
            }

            header,
            .back,
            .top-actions button,
            nav,
            .report-footer {
                display: none !important;
            }

            .container {
                padding: 10px;
            }

            .label {
                color: #8b1e24;
            }

            h1,
            .section-title,
            .stat-card h2,
            .category-card h3,
            .game-name {
                color: #222 !important;
            }

            .subtitle,
            .date,
            .stat-card p,
            .category-card p {
                color: #555 !important;
            }

            .stat-card,
            .category-card,
            .table-wrapper {
                background: white !important;
                border: 1px solid #ccc !important;
            }

            th {
                background: #eee !important;
                color: #222 !important;
            }

            td {
                color: #222 !important;
                border-color: #ddd !important;
            }

            .category-badge {
                background: #eee !important;
                color: #333 !important;
                border-color: #ccc !important;
            }

            .stats,
            .category-grid,
            table {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <a href="{{ route('admin.dashboard') }}" class="logo">
            ARAVERSE
        </a>

        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="/">Website</a>
        </nav>
    </header>

    <!-- CONTENT -->
    <main class="container">

        <a href="{{ route('admin.dashboard') }}" class="back">
            &larr; Kembali ke Dashboard
        </a>

        <p class="label">ADMIN PANEL</p>

        <h1>Pelaporan</h1>

        <p class="subtitle">
            Ringkasan data game dan kategori yang tersedia di ARAVERSE.
        </p>

        <!-- TOP ACTIONS -->
        <div class="top-actions">
            <p class="date">
                Tanggal laporan: {{ date('d F Y') }}
            </p>

            <button class="btn btn-print" onclick="window.print()">
                Cetak Laporan
            </button>
        </div>

        <!-- STATISTICS -->
        <div class="stats">

            <div class="stat-card">
                <p>Total Game</p>
                <h2>{{ $totalGames }}</h2>
                <span>Game terdaftar</span>
            </div>

            <div class="stat-card">
                <p>Total Kategori</p>
                <h2>{{ $totalCategories }}</h2>
                <span>Kategori tersedia</span>
            </div>

        </div>

        <!-- CATEGORY REPORT -->
        <section class="section">

            <h2 class="section-title">Game per Kategori</h2>

            <div class="category-grid">

                @forelse ($categories as $category)

                    <div class="category-card">
                        <h3>{{ $category->name }}</h3>

                        <p>
                            Jumlah Game:
                            <strong>{{ $category->games_count }}</strong>
                        </p>
                    </div>

                @empty

                    <div class="category-card">
                        <p>Belum ada kategori tersedia.</p>
                    </div>

                @endforelse

            </div>

        </section>

        <!-- GAME REPORT -->
        <section class="section">

            <h2 class="section-title">Daftar Game</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Game</th>
                            <th>Kategori</th>
                            <th>Developer</th>
                            <th>Platform</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($games as $game)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="game-name">
                                    {{ $game->title }}
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ $game->category->name ?? '-' }}
                                    </span>
                                </td>

                                <td>{{ $game->developer ?: '-' }}</td>

                                <td>{{ $game->platform ?: '-' }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada game yang terdaftar.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </section>

        <div class="report-footer">
            Laporan data ARAVERSE
        </div>

    </main>

</body>
</html>
