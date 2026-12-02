
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | ARAVERSE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #0b0b0b;
            color: #f1ede7;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        header {
            padding: 22px 7%;
            border-bottom: 1px solid #292929;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(
                90deg,
                #0b0b0b,
                #180909,
                #0b0b0b
            );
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
            text-shadow: 0 0 15px rgba(185, 28, 28, 0.6);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 7px;
            transition: 0.3s;
        }

        nav a:hover {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            color: white;
            transform: translateY(-2px);
        }

        main {
            max-width: 700px;
            margin: 60px auto;
            padding: 0 20px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #999;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .form-box {
            background: linear-gradient(
                145deg,
                #191919,
                #111111,
                #1b0b0b
            );
            border: 1px solid #333;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #f1ede7;
        }

        input, textarea {
            width: 100%;
            padding: 14px;
            background: #0b0b0b;
            border: 1px solid #333;
            border-radius: 8px;
            color: white;
            margin-bottom: 25px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #b91c1c;
            box-shadow: 0 0 10px rgba(185, 28, 28, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input::placeholder,
        textarea::placeholder {
            color: #666;
        }

        .error {
            color: #ff7777;
            font-size: 14px;
            margin-top: -18px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        button, .cancel {
            padding: 13px 22px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        button {
            background: linear-gradient(135deg, #991b1b, #dc2626);
            color: white;
        }

        button:hover {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.3);
        }

        .cancel {
            background: #292929;
            color: white;
            border: 1px solid #444;
        }

        .cancel:hover {
            background: #3a3a3a;
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            color: #aaa;
            text-decoration: none;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #ef4444;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
                flex-direction: column;
                gap: 18px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            main {
                margin: 35px auto;
            }

            h1 {
                font-size: 27px;
            }

            .form-box {
                padding: 22px;
            }

            .buttons {
                flex-direction: column;
            }

            button, .cancel {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">ARAVERSE</a>

    <nav>
        <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('admin.categories.index')); ?>">Kategori</a>
    </nav>
</header>

<main>
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="back-link">
        ← Kembali ke Kategori
    </a>

    <h1>Edit Kategori</h1>
    <p class="subtitle">
        Ubah informasi kategori game yang sudah tersedia.
    </p>

    <div class="form-box">
        <form action="<?php echo e(route('admin.categories.update', $category->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <label for="name">Nama Kategori</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?php echo e(old('name', $category->name)); ?>"
                placeholder="Masukkan nama kategori"
                required
            >

            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="error"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <label for="description">Deskripsi (Opsional)</label>
            <textarea
                id="description"
                name="description"
                placeholder="Masukkan deskripsi kategori"
            ><?php echo e(old('description', $category->description)); ?></textarea>

            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="error"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <div class="buttons">
                <button type="submit">Simpan Perubahan</button>
                <a href="<?php echo e(route('admin.categories.index')); ?>" class="cancel">
                    Batal
                </a>
            </div>
        </form>
    </div>
</main>

</body>
</html>
<?php /**PATH C:\Users\Tyara kasih\dusat-out\web\resources\views/admin/categories/edit.blade.php ENDPATH**/ ?>