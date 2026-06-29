<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Registro - FerreGest</title>

    <style>
        body{
            margin:0;
            font-family:'Poppins',sans-serif;
            background:#f4f4f4;

            overflow:hidden;
        }

        .top-bar{
            height:6px;
            background:#ff8500;
        }

        .container{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:0px;
        }

        .card{
            width:850px;
            max-width:95%;
            background:#fff;
            border-radius:14px;
            overflow:hidden;
            box-shadow:0 4px 18px rgba(0,0,0,.12);
        }

        .card-header{
            background:#111;
            color:#fff;
            text-align:center;
            padding:30px;
        }

        .card-header h1{
            margin:0;
            font-size:2rem;
        }

        .card-header span{
            color:#ff8500;
        }

        .card-header p{
            margin-top:10px;
            color:#d1d5db;
        }

        .card-body{
            padding:30px;
        }

        label{
            font-weight:500;
            color:#666;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:.5px;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            margin-bottom:16px;
            box-sizing:border-box;
        }

        input::placeholder{
            color:#bcbcbc;
            font-size:14px;
            font-weight:400;
        }

        .btn{
            width:100%;
            background:#ff8500;
            color:white;
            border:none;
            padding:12px;
            border-radius:8px;
            font-weight:700;
            cursor:pointer;
            font-size:15px;
        }

        .btn:hover{
            background:#e07200;
        }

        .login-link{
            text-align:center;
            margin-top:18px;
        }

        .login-link a{
            color:#ff8500;
            text-decoration:none;
            font-weight:700;
        }

        .error{
            color:#dc2626;
            font-size:.85rem;
            margin-top:-10px;
            margin-bottom:10px;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:16px;
        }
        
        .full-width{
            grid-column:1 / -1;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<div class="container">

    <div class="card">

        <div class="card-header">
            <h1>FERRE<span>GEST</span></h1>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-grid">
                    <div>
                        <label>NOMBRES Y APELLIDOS</label>
                        <input type="text"
                            name="name"
                            placeholder="Nombre completo"
                            value="{{ old('name') }}"
                            required>
                        
                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>IDENTIFICICACIÓN (DNI/RUC)</label>
                        <input type="text"
                            name="documento"
                            placeholder="Numero de documento"
                            value="{{ old('documento') }}"
                            required>

                        @error('documento')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>TELÉFONO</label>
                        <input type="text"
                            name="telefono"
                            placeholder="Contacto directo"
                            value="{{ old('telefono') }}"
                            required>

                        @error('telefono')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>EMAIL</label>
                        <input type="email"
                            name="email"
                            placeholder="Correo corporativo o personal"
                            value="{{ old('email') }}"
                            required>

                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="full-width">
                        <label>DIRECCIÓN</label>
                        <input type="text"
                            name="direccion"
                            placeholder="Ubicación"
                            value="{{ old('direccion') }}"
                            required>

                        @error('direccion')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>CONTRASEÑA</label>
                        <input type="password"
                            name="password"
                            placeholder="Min. 8 caracteres"
                            required>

                        @error('password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>VERIFICACIÓN</label>
                        <input type="password"
                            name="password_confirmation"
                            placeholder="Contraseña"
                            required>
                        @error('password_confirmation')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <button type="submit" class="btn">
                    Registrarse
                </button>
                
                <div class="login-link">
                    <a href="{{ route('login') }}">
                        ¿Ya tienes cuenta? Inicia sesión
                    </a>
                </div>
            
            </form>

        </div>

    </div>

</div>

</body>
</html>