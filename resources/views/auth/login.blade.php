<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Blossom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap');

        :root {
            --primary: #d4608a;
            --secondary: #f7d6e4;
            --light-bg: #fce8f0;
            --dark-text: #a04070;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Jost', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff0f6;
            border: 1px solid #f0c0d8;
            border-radius: 18px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 8px 32px rgba(212,96,138,0.10);
        }

        .login-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--dark-text);
            text-align: center;
            margin-bottom: 0.2rem;
        }

        .login-sub {
            text-align: center;
            font-size: 0.8rem;
            color: #c090a8;
            margin-bottom: 1.8rem;
        }

        .m-label {
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 1px;
            color: #c07090;
            display: block;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .m-input {
            width: 100%;
            border: 1px solid #f0c0d8;
            border-radius: 9px;
            background: #fff5f9;
            color: #7a3058;
            font-family: 'Jost', sans-serif;
            font-size: 0.9rem;
            padding: 10px 14px;
            margin-bottom: 1.1rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .m-input:focus { border-color: #d080a8; }

        .btn-login {
            width: 100%;
            background: var(--primary);
            color: #fff5f9;
            border: none;
            border-radius: 10px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 11px;
            cursor: pointer;
            transition: background 0.18s;
            margin-bottom: 0.8rem;
        }

        .btn-login:hover { background: #b8507a; }

        .btn-signup {
            width: 100%;
            background: transparent;
            color: var(--primary);
            border: 1.5px solid #f0c0d8;
            border-radius: 10px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 10px;
            cursor: pointer;
            transition: all 0.18s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .btn-signup:hover {
            background: #f7d6e4;
            color: var(--dark-text);
            border-color: #d4608a;
        }

        .error-msg {
            background: #fde8ee;
            border: 1px solid #f0b0c0;
            border-radius: 8px;
            color: #c04060;
            font-size: 0.8rem;
            padding: 8px 12px;
            margin-bottom: 1rem;
        }

        .divider {
            text-align: center;
            font-size: 0.75rem;
            color: #d0a8b8;
            margin: 0.8rem 0;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">🌸 Blossom</div>
        <div class="login-sub">Sign in to your dashboard</div>

        @if($errors->any())
            <div class="error-msg">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label class="m-label">Email Address</label>
            <input class="m-input" type="email" name="email" value="{{ old('email') }}" placeholder="momonga@gmail.com" required autofocus />
            <label class="m-label">Password</label>
            <input class="m-input" type="password" name="password" placeholder="••••••••" required />

            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <div class="divider">— or —</div>

        <a href="{{ route('register') }}" class="btn-signup">Create an Account</a>
    </div>
</body>
</html>