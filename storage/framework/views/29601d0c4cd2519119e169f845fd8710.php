
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Game | ARAVERSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0b0b0b, #190d0d, #111111);
            color: white;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: linear-gradient(145deg, #241515, #191414, #111111);
            padding: 35px;
            border-radius: 15px;
            border: 1px solid #492020;
            box-shadow: 0 10px 35px rgba(120, 20, 20, 0.12);
        }

        /* BACK BUTTON */
        .back {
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

        .back:hover {
            color: white;
            border-color: #8b2525;
            background: linear-gradient(135deg, #541818, #241212);
            transform: translateX(-3px);
        }

        /* HEADING */
        h1 {
            color: #ef4444;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .subtitle {
            color: #aaa;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* FORM */
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #e8e3df;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            background: #211818;
            color: white;
            border: 1px solid #493333;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus, select:focus {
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
            min-height: 120px;
            resize: vertical;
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

        .file-info {
            color: #999;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        /* SUBMIT BUTTON */
        button {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            padding: 13px 22px;
            border: 1px solid #8b2525;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.25);
        }

        /* ERROR */
        .error {
            background: linear-gradient(135deg, #451818, #2b1515);
            color: #ffbaba;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #7f2929;
            margin-bottom: 25px;
        }

        .error ul {
            margin: 10px 0 0 20px;
            line-height: 1.7;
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

            button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <a href="<?php echo e(route('admin.games.index')); ?>" class="back">
            &larr; Kembali ke Kelola Game
        </a>

        <h1>Tambah Game</h1>
        <p class="subtitle">Tambahkan game baru ke katalog ARAVERSE.</p>

        <?php if($errors->any()): ?>
            <div class="error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.games.store')); ?>"
              method="POST"
              enctype="multipart/form-data">

            <?php echo csrf_field(); ?>

            <label>Nama Game</label>
            <input type="text" name="title"
                   value="<?php echo e(old('title')); ?>"
                   placeholder="Masukkan nama game"
                   required>

            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>"
                        <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?>>
                        <?php echo e($category->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <label>Developer</label>
            <input type="text" name="developer"
                   value="<?php echo e(old('developer')); ?>"
                   placeholder="Nama developer">

            <label>Deskripsi</label>
            <textarea name="description"
                      placeholder="Masukkan deskripsi game"
                      required><?php echo e(old('description')); ?></textarea>

            <label>Poster / Gambar Game</label>
            <input type="file"
                   name="image"
                   accept="image/jpeg,image/png,image/webp">

            <p class="file-info">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            <label>Game Link (opsional)</label>
            <input type="url" name="game_link"
                   value="<?php echo e(old('game_link')); ?>"
                   placeholder="https://...">

            <label>Platform</label>
            <select name="platform" required>
                <option value="">-- Pilih Platform --</option>
                <option value="PC" <?php echo e(old('platform') == 'PC' ? 'selected' : ''); ?>>PC</option>
                <option value="Mobile" <?php echo e(old('platform') == 'Mobile' ? 'selected' : ''); ?>>Mobile</option>
                <option value="Web" <?php echo e(old('platform') == 'Web' ? 'selected' : ''); ?>>Web</option>
                <option value="PC & Mobile" <?php echo e(old('platform') == 'PC & Mobile' ? 'selected' : ''); ?>>PC & Mobile</option>
            </select>

            <button type="submit">Simpan Game</button>

        </form>

    </div>

</body>
</html>
<?php /**PATH C:\Users\Tyara kasih\dusat-out\web\resources\views/admin/games/create.blade.php ENDPATH**/ ?>