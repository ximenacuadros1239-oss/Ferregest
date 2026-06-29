<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FerreGest – Sistema de Gestión</title>

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f4f4;
            color: #1f2933;
            min-height: 100vh;
        }

        .top-bar {
            height: 6px;
            background: #ff8500;

            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        header {
            background: #111;
            color: #fff;

            position: fixed;
            top: 6px;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 900;
            letter-spacing: 2px;
            text-decoration: none;
            color: #fff;
        }

        .logo span {
            color: #ff8500;
        }

        .sistema-label {
            font-size: 0.75rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #aaa;
        }

        nav {
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            
            position: fixed;
            top: 102px;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: #ff8500;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-user span {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .btn-salir {
            background: #ff8500;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-salir:hover {
            background: #e07200;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 180px 32px 40px 32px;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 24px;
            color: #1f2933;
        }

        .demo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .demo-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 6px rgba(0,0,0,.07);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .demo-card h3 {
            font-size: 1rem;
            color: #374151;
        }

        .price {
            font-size: 1.6rem;
            font-weight: 900;
            color: #ff8500;
        }

        .demo-card p {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .badge {
            display: inline-block;
            background: #fff7ed;
            color: #ff8500;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 6px;
            padding: 3px 9px;
            width: fit-content;
        }

        .btn-primary {
            background: #ff8500;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-dark {
            background: #111;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-danger{
            background:#ef4444;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:10px;
            cursor:pointer;
            font-weight:700;
            transition:.2s;
        }
        
        .btn-danger:hover{
            background:#dc2626;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 6px rgba(0,0,0,.07);
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f9fafb;
            color: #374151;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-top: 6px;
            margin-bottom: 14px;
        }

        label {
            font-weight: 700;
            color: #374151;
        }

        @media (max-width: 768px) {
            .header-inner, .nav-inner {
                flex-direction: column;
                gap: 14px;
                align-items: flex-start;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 14px;
            }

            .logo {
                font-size: 1.5rem;
            }

            main {
                padding: 24px 16px;
            }
        }
    </style>
</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>

    <div class="top-bar"></div>

    <header>
        <div class="header-inner">
            <a href="{{ route('dashboard') }}" class="logo">
                FERRE<span>GEST</span>
            </a>

            <div class="sistema-label">
                Sistema de Gestión
            </div>
        </div>
    </header>

    <nav>
        <div class="nav-inner">
            <ul class="nav-links">
                <li>
                    <a href="{{ route('dashboard') }}">Inicio</a>
                </li>

                <li>
                    <a href="{{ route('productos.index') }}">Productos</a>
                </li>

                @if(Auth::user()->role_id == 1)
                    <li>
                        <a href="{{ route('categorias.index') }}">Categorías</a>
                    </li>

                    <li>
                        <a href="{{ route('proveedores.index') }}">Proveedores</a>
                    </li>

                    <li>
                        <a href="{{ route('vendedores.index') }}">Personal</a>
                    </li>

                    <li>
                        <a href="{{ route('reportes.ventas') }}">Ventas</a>
                    </li>
                @endif

                @if(Auth::user()->role_id == 3)
                    <li>
                        <a href="{{ route('carrito.index') }}">Carrito</a>
                    </li>

                    <li>
                        <a href="{{ route('pedidos.index') }}">Mis Pedidos</a>
                    </li>
                @endif
            </ul>

            <div class="nav-user">
                <span>
                    @if(Auth::user()->role_id == 1)
                        Administrador
                    @elseif(Auth::user()->role_id == 2)
                        Vendedor
                    @else
                        Cliente
                    @endif
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-salir">Salir</button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        @yield('contenido')
    </main>

</body>

</html>