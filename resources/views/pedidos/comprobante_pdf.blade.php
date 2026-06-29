<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<title>Orden de Compra</title>

<style>

body{
    font-family: Arial, sans-serif;
    font-size:12px;
    color:#222;
}

.header{
    width:100%;
    margin-bottom:20px;
}

.logo{
    width:60%;
    float:left;
}

.numero{
    width:35%;
    float:right;
    border:1px solid #ccc;
}

.numero table{
    width:100%;
    border-collapse:collapse;
}

.numero td{
    border:1px solid #ccc;
    padding:8px;
    text-align:center;
}

.orange{
    background:#ff6b00;
    color:white;
    font-weight:bold;
}

.clear{
    clear:both;
}

.bloque{
    width:48%;
    float:left;
    margin-top:15px;
}

.bloque-right{
    width:48%;
    float:right;
    margin-top:15px;
}

.titulo-bloque{
    background:#ff6b00;
    color:white;
    padding:8px;
    font-weight:bold;
}

.contenido{
    border:1px solid #ddd;
    padding:10px;
    min-height:120px;
}

.info-extra{
    margin-top:15px;
}

.info-extra table{
    width:100%;
    border-collapse:collapse;
}

.info-extra th{
    background:#222;
    color:white;
    padding:8px;
}

.info-extra td{
    border:1px solid #ddd;
    padding:8px;
    text-align:center;
}

.productos{
    margin-top:20px;
}

.productos table{
    width:100%;
    border-collapse:collapse;
}

.productos th{
    background:#ff6b00;
    color:white;
    padding:8px;
}

.productos td{
    border:1px solid #ddd;
    padding:8px;
}

.observaciones{
    width:55%;
    float:left;
    margin-top:20px;
}

.observaciones-box{
    border:1px solid #ddd;
    height:120px;
}

.totales{
    width:40%;
    float:right;
    margin-top:20px;
}

.totales table{
    width:100%;
    border-collapse:collapse;
}

.totales td{
    border:1px solid #ddd;
    padding:10px;
}

.total-final{
    background:#ff6b00;
    color:white;
    font-size:20px;
    font-weight:bold;
}

.footer{
    clear:both;
    margin-top:40px;
    text-align:center;
    color:#666;
}

</style>
</head>

<body>

<div class="header">

    <div class="logo">

        <h1 style="margin:0;">
            FERRE<span style="color:#ff6b00;">GEST</span>
        </h1>

        <h3 style="margin-top:5px;">
            FERRETERÍA Y MATERIALES
        </h3>

        <p>
            Av. Los Constructores 1234<br>
            Arequipa - Perú<br>
            RUC: 20481234567
        </p>

    </div>

    <div class="numero">

        <table>

            <tr>
                <td><strong>FECHA</strong></td>
                <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
            </tr>

            <tr>
                <td><strong>N° ORDEN</strong></td>
                <td>{{ str_pad($pedido->id,5,'0',STR_PAD_LEFT) }}</td>
            </tr>

        </table>

    </div>

</div>

<div class="clear"></div>

<div class="bloque">

    <div class="titulo-bloque">
        EMITIDO POR
    </div>

    <div class="contenido">

        <strong>FerreGest S.A.C.</strong><br><br>

        RUC: 20481234567<br>
        Av. Los Constructores 1234<br>
        Arequipa - Perú<br>
        Teléfono: (054) 123456

    </div>

</div>

<div class="bloque-right">

    <div class="titulo-bloque">
        CLIENTE
    </div>

    <div class="contenido">

        <strong>Nombre:</strong>
        {{ $pedido->usuario->name }}<br><br>

        <strong>Email:</strong>
        {{ $pedido->usuario->email }}

    </div>

</div>

<div class="clear"></div>

<div class="info-extra">

<table>

    <tr>
        <th>REALIZADO POR</th>
        <th>PAGADO VÍA</th>
        <th>F. PAGO</th>
        <th>CONDICIÓN</th>
    </tr>

    <tr>
        <td>Cliente Web</td>
        <td>{{ $pedido->pago->metodo_pago ?? 'Stripe' }}</td>
        <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
        <td>Pago aprobado</td>
    </tr>

</table>

</div>

<div class="productos">

<table>

    <tr>
        <th>ARTÍCULO</th>
        <th>DESCRIPCIÓN</th>
        <th>CANT.</th>
        <th>P. UNIT.</th>
        <th>SUBTOTAL</th>
    </tr>

@foreach($pedido->detalles as $detalle)

<tr>
    <td>{{ $detalle->producto->id }}</td>
    <td>{{ $detalle->producto->nombre }}</td>
    <td>{{ $detalle->cantidad }}</td>
    <td>S/. {{ number_format($detalle->precio_unitario,2) }}</td>
    <td>S/. {{ number_format($detalle->subtotal,2) }}</td>
</tr>

@endforeach

</table>

</div>

<div class="observaciones">

    <div class="titulo-bloque">
        OBSERVACIONES
    </div>

    <div class="observaciones-box"></div>

</div>

<div class="totales">

<table>

<tr>
    <td><strong>SUBTOTAL</strong></td>
    <td>S/. {{ number_format($pedido->subtotal,2) }}</td>
</tr>

<tr>
    <td><strong>IGV (18%)</strong></td>
    <td>S/. {{ number_format($pedido->igv,2) }}</td>
</tr>

<tr>
    <td><strong>ENVÍO</strong></td>
    <td>S/. {{ number_format($pedido->envio,2) }}</td>
</tr>

<tr class="total-final">
    <td>TOTAL</td>
    <td>S/. {{ number_format($pedido->total,2) }}</td>
</tr>

</table>

</div>

<div class="footer">

    <h2 style="color:#ff6b00;">
        ¡Gracias por su compra!
    </h2>

    FERREGEST - Calidad que construye tu proyecto

</div>

</body>
</html>