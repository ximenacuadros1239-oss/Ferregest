<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FerreGest</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:#f5f5f5;
    color:#1f2937;
}

.header{
    background:#111;
    color:white;
    padding:18px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:2rem;
    font-weight:900;
}

.logo span{
    color:#ff8500;
}

.menu{
    display:flex;
    gap:15px;
}

.btn-login,
.btn-register{
    text-decoration:none;
    padding:10px 20px;
    border-radius:8px;
    font-weight:600;
}

.btn-login{
    color:white;
    border:1px solid #444;
}

.btn-register{
    background:#ff8500;
    color:white;
}

.hero{
    height:500px;
    background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
    url('https://images.unsplash.com/photo-1504307651254-35680f356dfd');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
}

.hero h1{
    font-size:3.5rem;
    margin-bottom:15px;
}

.hero p{
    font-size:1.2rem;
    margin-bottom:25px;
}

.btn-main{
    background:#ff8500;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:10px;
    font-weight:bold;
}

.section{
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
}

.section h2{
    margin-bottom:25px;
    font-size:2rem;
}

.categories{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.category{
    background:white;
    border-radius:12px;
    padding:30px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.category span{
    font-size:3rem;
}

.products{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.product{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.product img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.product-body{
    padding:15px;
}

.price{
    color:#ff8500;
    font-size:1.5rem;
    font-weight:900;
}

.empty-box{
    background:white;
    border-radius:12px;
    padding:30px;
    text-align:center;
    color:#6b7280;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.footer{
    background:#111;
    color:white;
    text-align:center;
    padding:30px;
    margin-top:60px;
}

@media(max-width:900px){
    .categories,
    .products{
        grid-template-columns:1fr 1fr;
    }

    .hero h1{
        font-size:2.5rem;
    }

    .header{
        padding:18px 25px;
        flex-direction:column;
        gap:15px;
    }
}
</style>
</head>

<body>

<header class="header">
    <div class="logo">
        FERRE<span>GEST</span>
    </div>

    <div class="menu">
        <a href="{{ route('login') }}" class="btn-login">
            Iniciar Sesión
        </a>

        <a href="{{ route('register') }}" class="btn-register">
            Registrarse
        </a>
    </div>
</header>

<section class="hero">
    <div>
        <h1>Bienvenido a FerreGest</h1>

        <p>
            Herramientas, materiales y equipos para construcción y hogar.
        </p>

        <a href="{{ route('login') }}" class="btn-main">
            Explorar Catálogo
        </a>
    </div>
</section>

<section class="section">
    <h2>Categorías destacadas</h2>

    <div class="categories">
        @forelse($categorias as $categoria)

            <div class="category">
                <span>🔧</span>

                <h3>
                    {{ $categoria->nombre }}
                </h3>
            </div>

        @empty

            <div class="empty-box" style="grid-column:1 / -1;">
                Aún no hay categorías registradas.
            </div>

        @endforelse
    </div>
</section>

<section class="section">
    <h2>Productos destacados</h2>

    <div class="products">
        @forelse($productos as $producto)

            <div class="product">
                @if($producto->imagen)
                    <img src="{{ str_starts_with($producto->imagen, 'http')
                        ? $producto->imagen
                        : asset('storage/' . $producto->imagen) }}"
                         alt="{{ $producto->nombre }}">
                @else
                    <div style="
                        height:220px;
                        background:#f3f4f6;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        color:#9ca3af;
                    ">
                        Sin imagen
                    </div>
                @endif

                <div class="product-body">
                    <h3>
                        {{ $producto->nombre }}
                    </h3>

                    <p style="color:#6b7280;font-size:.9rem;margin:8px 0;">
                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                    </p>

                    <div class="price">
                        S/. {{ number_format($producto->precio, 2) }}
                    </div>
                </div>
            </div>

        @empty

            <div class="empty-box" style="grid-column:1 / -1;">
                Aún no hay productos destacados.
            </div>

        @endforelse
    </div>
</section>

<footer class="footer">
    © 2026 FerreGest - Sistema de Gestión para Ferreterías
</footer>

</body>
</html>