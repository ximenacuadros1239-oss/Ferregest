<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - FerreGest</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f4f4;
        }

        .top-bar {
            height: 6px;
            background: #ff8500;
        }

        .login-container {
            min-height: calc(100vh - 6px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 420px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            overflow: hidden;
        }

        .login-header {
            background: #111;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-header h1 {
            margin: 0;
            font-size: 2rem;
            letter-spacing: 2px;
        }

        .login-header span {
            color: #ff8500;
        }

        .login-header p {
            margin-top: 8px;
            color: #aaa;
            font-size: .8rem;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .login-body {
            padding: 30px;
        }

        label {
            font-weight: 700;
            color: #374151;
            display: block;
            margin-bottom: 6px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: #6b7280;
            font-size: .9rem;
        }

        .btn-login {
            width: 100%;
            background: #ff8500;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #e07200;
        }

        .links {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            font-size: .9rem;
        }

        .links a {
            color: #ff8500;
            text-decoration: none;
            font-weight: 700;
        }

        .error {
            color: #b91c1c;
            font-size: .85rem;
            margin-bottom: 10px;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: .9rem;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<div class="login-container">

    <div class="login-card">

        <div class="login-header">
            <h1>FERRE<span>GEST</span></h1>
            <p>Sistema de Gestión</p>
        </div>

        <div class="login-body">

            @if (session('status'))
                <div class="status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label>Correo electrónico</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label>Contraseña</label>
                <input type="password"
                       name="password"
                       required>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

                <label class="remember">
                    <input type="checkbox" name="remember">
                    Recordarme
                </label>

                <button type="submit" class="btn-login">
                    Iniciar Sesión
                </button>

                <div class="links">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif

                    <a href="{{ route('register') }}">
                        Crear cuenta
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>