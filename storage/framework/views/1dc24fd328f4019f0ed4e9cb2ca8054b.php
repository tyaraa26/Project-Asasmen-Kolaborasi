
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori | ARAVERSE</title>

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
            max-width: 1000px;
            margin: auto;
        }

        .back {
            color: #ccc;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 25px;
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

        /* FORM CARD */
        .form-card {
            background: linear-gradient(145deg, #241515, #191414, #111111);
            border: 1px solid #492020;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(120, 20, 20, 0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #e8e3df;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 15px;
            background: #211818;
            color: #f1ede7;
            border: 1px solid #493333;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input::placeholder,
        textarea::placeholder {
            color: #777;
        }

        input:focus,
        textarea:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.12);
            background: #291919;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.6;
        }

        .hint {
            color: #888;
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.5;
        }

        .error {
            color: #ff9999;
            font-size: 13px;
            margin-top: 8px;
        }

        /* ALERT */
        .alert {
            background: linear-gradient(135deg, #451818, #2b1515);
            border: 1px solid #7f2929;
            color: #ffaaaa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert ul {
            margin-top: 10px;
            padding-left: 20px;
            line-height: 1.7;
        }

        /* BUTTONS */
        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c, #7f1d1d);
            color: white;
            border-color: #8b2525;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #991b1b, #ef4444, #991b1b);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.25);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #292929, #171717);
            color: #ddd;
            border-color: #444;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #444, #252525);
            color: white;
            transform: translateY(-2px);
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 25px;
            border-top: 1px solid #292929;
            color: #777;
            margin-top: 60px;
        }

        /* RESPONSIVE */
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
                margin: 0;
                padding: 9px 12px;
                font-size: 13px;
            }

            .container {
                padding: 35px 5%;
            }

            h1 {
                font-size: 28px;
            }

            .form-card {
                padding: 20px;
            }

            .buttons {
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

    <!-- HEADER -->
    <header>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">
            ARAVERSE
        </a>

        <nav>
            <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
            <a href="/">Website</a>
        </nav>
    </header>

    <!-- FORM CONTENT -->
    <main class="container">

        <a href="<?php echo e(route('admin.categories.index')); ?>" class="back">
            &larr; Kembali ke Kelola Kategori
        </a>

        <p class="label">ADMIN PANEL</p>

        <h1>Tambah Kategori</h1>

        <p class="subtitle">
            Tambahkan kategori baru untuk mengelompokkan game.
        </p>

        <!-- VALIDATION ERROR -->
        <?php if($errors->any()): ?>
            <div class="alert">
                <strong>Periksa kembali data yang kamu masukkan.</strong>

                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <div class="form-card">

            <form action="<?php echo e(route('admin.categories.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <!-- CATEGORY NAME -->
                <div class="form-group">

                    <label for="name">Nama Kategori</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo e(old('name')); ?>"
                        placeholder="Contoh: Horror"
                        required
                    >

                    <p class="hint">
                        Nama kategori tidak boleh sama dengan kategori lainnya.
                    </p>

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

                </div>

                <!-- DESCRIPTION -->
                <div class="form-group">

                    <label for="description">Deskripsi (Opsional)</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Masukkan deskripsi kategori..."
                    ><?php echo e(old('description')); ?></textarea>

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

                </div>

                <!-- BUTTONS -->
                <div class="buttons">

                    <button type="submit" class="btn btn-primary">
                        Simpan Kategori
                    </button>

                    <a
                        href="<?php echo e(route('admin.categories.index')); ?>"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>

    </footer>

</body>
</html>
<?php /**PATH C:\Users\Tyara kasih\dusat-out\web\resources\views/admin/categories/create.blade.php ENDPATH**/ ?>