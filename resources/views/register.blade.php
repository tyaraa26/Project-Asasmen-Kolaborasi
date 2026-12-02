
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | ARAVERSE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top left, #2b1010, transparent 40%),
                radial-gradient(circle at bottom right, #1a0808, transparent 40%),
                #0b0b0b;
            color: #f1ede7;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 460px;
            background: linear-gradient(
                145deg,
                #1c1c1c,
                #111111,
                #1b0b0b
            );
            border: 1px solid #3a2929;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 15px 50px rgba(120, 0, 0, 0.15);
        }

        .logo {
            color: #ef4444;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 12px;
            letter-spacing: 4px;
            text-shadow: 0 0 20px rgba(185, 28, 28, 0.3);
        }

        .subtitle {
            color: #999;
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 25px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #ddd;
        }

        input {
            width: 100%;
            padding: 13px;
            background: #0b0b0b;
            border: 1px solid #383838;
            border-radius: 8px;
            color: white;
            margin-bottom: 20px;
            font-size: 14px;
            transition: 0.3s;
        }

        input::placeholder {
            color: #666;
        }

        input:focus {
            outline: none;
            border-color: #b91c1c;
            box-shadow: 0 0 10px rgba(185, 28, 28, 0.15);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #991b1b, #dc2626);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(185, 28, 28, 0.25);
        }

        .login-text {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #aaa;
        }

        a {
            color: #ef4444;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover {
            color: #ff7777;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #888;
            font-size: 14px;
        }

        .back:hover {
            color: #ef4444;
        }

        .errors {
            background: #351414;
            border: 1px solid #8b2222;
            color: #ffbaba;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.6;
        }

        .errors ul {
            padding-left: 20px;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 28px 22px;
            }

            .logo {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

    <div class="register-container">

        <div class="logo">ARAVERSE</div>
        <p class="subtitle">Create your account</p>

        <h2>Register</h2>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                value="{{ old('name') }}"
                required
            >

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password (min. 8 characters)"
                required
            >

            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm your password"
                required
            >

            <button type="submit">REGISTER</button>
        </form>

        <p class="login-text">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </p>

        <a href="/" class="back">← Back to Home</a>

    </div>

</body>
</html>
