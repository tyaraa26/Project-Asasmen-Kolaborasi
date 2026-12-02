
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game | ARAVERSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0b0b0b, #190d0d, #111111);
            color: #f1ede7;
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* CONTAINER */
        .container {
            max-width: 750px;
            margin: auto;
            padding: 35px;
            background: linear-gradient(145deg, #241515, #191414, #111111);
            border: 1px solid #492020;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(120, 20, 20, 0.12);
        }

        /* BACK BUTTON */
        .back-top {
            display: inline-block;
            margin-bottom: 28px;
            color: #ccc;
            text-decoration: none;
            padding: 10px 15px;
            border: 1px solid #382020;
            border-radius: 7px;
            background: linear-gradient(135deg, #1c1515, #151515);
            transition: 0.3s;
        }

        .back-top:hover {
            color: white;
            border-color: #8b2525;
            background: linear-gradient(135deg, #541818, #241212);
            transform: translateX(-3px);
        }

        /* HEADING */
        h1 {
            color: #ef4444;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #999;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* FORM */
        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #e8e3df;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            background: #211818;
            color: white;
            border: 1px solid #493333;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.12);
            background: #291919;
        }

        input::placeholder, textarea::placeholder {
            color: #777;
        }

        select option {
            background: #211818;
            color: white;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.6;
        }

        /* CURRENT POSTER */
        .current-poster {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
            margin-bottom: 12px;
            border: 1px solid #492020;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .no-poster {
            color: #999;
            margin-bottom: 10px;
            padding: 15px;
            background: #211818;
            border: 1px dashed #493333;
            border-radius: 8px;
        }

        .file-info {
            color: #999;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }

        input[type="file"] {
            cursor: pointer;
            padding: 10px;
        }

        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            margin-right: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="file"]::file-selector-button:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444);
        }

        /* ERROR */
        .error {
            color: #ff9999;
            font-size: 13px;
            margin-top: 7px;
        }

        /* BUTTONS */
        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }

        .save-btn {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            border-color: #8b2525;
        }

        .save-btn:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.25);
        }

        .back-btn {
            background: linear-gradient(135deg, #292929, #171717);
            color: #ddd;
            border-color: #444;
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #444, #252525);
            color: white;
            transform: translateY(-2px);
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .container {
                padding: 25px 20px;
            }

            h1 {
                font-size: 27px;
            }

            .current-poster {
                width: 100%;
                max-width: 250px;
                height: 250px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.games.index') }}" class="back-top">
        &larr; Kembali ke Kelola Game
    </a>

    <h1>Edit Game</h1>
    <p class="subtitle">Ubah informasi game yang sudah ditambahkan.</p>

    <form action="{{ route('admin.games.update', $game->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Game</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $game->title) }}"
                   placeholder="Masukkan judul game"
                   required>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $game->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Developer</label>
            <input type="text"
                   name="developer"
                   value="{{ old('developer', $game->developer) }}"
                   placeholder="Nama developer">
        </div>

        <div class="form-group">
            <label>Deskripsi Game</label>
            <textarea name="description"
                      placeholder="Masukkan deskripsi game"
                      required>{{ old('description', $game->description) }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Poster Saat Ini</label>

            @if ($game->image)
                <img src="{{ asset('storage/' . $game->image) }}"
                     alt="Poster {{ $game->title }}"
                     class="current-poster">
            @else
                <p class="no-poster">
                    Belum ada poster.
                </p>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti Poster / Gambar Game</label>
            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp">

            <p class="file-info">
                Kosongkan jika tidak ingin mengganti poster.
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            @error('image')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Game Link</label>
            <input type="url"
                   name="game_link"
                   value="{{ old('game_link', $game->game_link) }}"
                   placeholder="https://...">
        </div>

        <div class="form-group">
            <label>Platform</label>
            <input type="text"
                   name="platform"
                   value="{{ old('platform', $game->platform) }}"
                   placeholder="PC, Android, Web, dll."
                   required>
            @error('platform')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="button-group">
            <button type="submit" class="btn save-btn">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.games.index') }}" class="btn back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

</body>
</html>
