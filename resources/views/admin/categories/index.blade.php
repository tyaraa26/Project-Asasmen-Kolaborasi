
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | ARAVERSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0b0b0b, #190d0d, #111111);
            color: #f1ede7;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        /* HEADER / NAVBAR */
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

        /* CONTAINER */
        .container {
            padding: 45px 8%;
        }

        .back {
            color: #dddddd;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 25px;
            padding: 10px 15px;
            background: linear-gradient(135deg, #241515, #351919);
            border: 1px solid #512525;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
            font-weight: bold;
        }

        .back:hover {
            color: white;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            border-color: #8b2929;
            transform: translateY(-2px);
        }

        .label {
            color: #b91c1c;
            font-size: 13px;
            letter-spacing: 4px;
            margin-bottom: 12px;
            font-weight: bold;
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

        /* ALERT */
        .alert {
            padding: 15px 18px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .success {
            background: #14251a;
            border: 1px solid #285638;
            color: #8bd5a0;
        }

        .error {
            background: #2b1111;
            border: 1px solid #6b2222;
            color: #ffaaaa;
        }

        /* TOP BAR */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .total {
            color: #aaa;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(120, 20, 20, 0.2);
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
            background: linear-gradient(90deg, #241212, #191515);
            color: #bbb;
            text-align: left;
            padding: 16px;
            font-size: 13px;
        }

        td {
            padding: 16px;
            border-top: 1px solid #292929;
            color: #ddd;
        }

        tr:hover td {
            background: rgba(120, 20, 20, 0.12);
        }

        .category-name {
            font-weight: bold;
            color: #f1ede7;
        }

        .description {
            color: #999;
            max-width: 350px;
        }

        .count {
            display: inline-block;
            padding: 6px 12px;
            background: linear-gradient(135deg, #292020, #1b1b1b);
            border: 1px solid #3b2929;
            border-radius: 20px;
            color: #ccc;
            font-size: 13px;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: linear-gradient(135deg, #333, #222);
            color: #ddd;
            padding: 8px 13px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #505050, #666666);
            transform: translateY(-2px);
        }

        .btn-delete {
            background: linear-gradient(135deg, #651111, #8b1111);
            color: white;
            padding: 8px 13px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #a51b1b, #c62828);
            transform: translateY(-2px);
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 35px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            header {
                padding: 20px 5%;
                flex-direction: column;
                gap: 16px;
            }

            .logo {
                font-size: 25px;
            }

            nav {
                justify-content: center;
                flex-wrap: wrap;
            }

            nav a {
                font-size: 13px;
                padding: 9px 12px;
            }

            .container {
                padding: 35px 5%;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <a href="{{ route('admin.dashboard') }}" class="logo">ARAVERSE</a>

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

        <h1>Kelola Kategori</h1>

        <p class="subtitle">
            Kelola kategori game yang tersedia di ARAVERSE.
        </p>

        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <!-- TOP BAR -->
        <div class="top-bar">

            <p class="total">
                Total Kategori: <strong>{{ $categories->count() }}</strong>
            </p>

            <a href="{{ route('admin.categories.create') }}" class="btn">
                + Tambah Kategori
            </a>

        </div>

        <!-- CATEGORY TABLE -->
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Total Game</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categories as $category)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="category-name">
                                {{ $category->name }}
                            </td>

                            <td class="description">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td>
                                <span class="count">
                                    {{ $category->games_count }} Game
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada kategori.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </main>

</body>
</html>
