@extends('layouts.ferregest')

@section('contenido')

<h2 class="section-title">
    Confirmar Pago
</h2>

<div style="display:grid;grid-template-columns:1fr 360px;gap:25px;align-items:start;">

    <div class="card">

        <h3 style="font-size:1.3rem;margin-bottom:20px;color:#1f2933;">
            Información de pago
        </h3>

        <form id="formPago" method="POST">
            @csrf

            <label>Correo electrónico</label>
            <input type="email"
                   value="{{ Auth::user()->email }}"
                   readonly>

            <label>Nombre completo</label>
            <input type="text"
                   value="{{ Auth::user()->name }}"
                   readonly>

            <label>Dirección</label>
            <input type="text"
                   value="{{ Auth::user()->direccion }}"
                   placeholder="Ingrese su dirección">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div>
                    <label>Ciudad</label>
                    <input type="text" placeholder="Ciudad">
                </div>

                <div>
                    <label>DNI</label>
                    <input type="text"
                           value="{{ Auth::user()->documento }}"
                           placeholder="DNI">
                </div>
            </div>

            <label>Método de pago</label>

            <select name="metodo_pago"
                    id="metodo_pago"
                    required
                    onchange="mostrarPago()">
                <option value="">Seleccione</option>
                <option value="Tarjeta">💳 Tarjeta</option>
                <option value="Yape">📱 Yape</option>
                <option value="Transferencia">🏦 Transferencia</option>
            </select>

            <div id="pago_tarjeta" class="pago-box">
    <label>Datos de tarjeta</label>

    <div id="card-element" style="
        padding:14px;
        border:1px solid #d1d5db;
        border-radius:8px;
        background:white;
        margin-bottom:12px;
    "></div>

    <div id="card-errors" style="color:#dc2626;font-size:14px;"></div>

    <p style="font-size:13px;color:#6b7280;margin-top:10px;">
        Tarjeta de prueba: 4242 4242 4242 4242, fecha futura y CVV cualquiera.
    </p>
</div>  

            <div id="pago_yape" class="pago-box">
                <label>Número Yape</label>
                <input type="text" placeholder="Ej. 999 888 777">

                <label>Código de operación</label>
                <input type="text" placeholder="Código de pago Yape">
            </div>

            <div id="pago_transferencia" class="pago-box">
                <label>Banco</label>
                <select>
                    <option value="">Seleccione banco</option>
                    <option>BCP</option>
                    <option>Interbank</option>
                    <option>BBVA</option>
                    <option>Scotiabank</option>
                </select>

                <label>Número de operación</label>
                <input type="text" placeholder="Código de transferencia">
            </div>

            <button type="button"
        id="btnPagar"
        onclick="pagarStripe()"
        class="btn-primary"
        style="width:100%;margin-top:18px;">
    Pagar ahora
</button>

        </form>

    </div>

    <div class="card">

        <h3 style="font-size:1.3rem;margin-bottom:20px;color:#1f2933;">
            Resumen del pedido
        </h3>

        @foreach($pedido->detalles as $detalle)

            <div style="
                display:grid;
                grid-template-columns:60px 1fr auto;
                gap:12px;
                align-items:center;
                padding:12px 0;
                border-bottom:1px solid #e5e7eb;
            ">

                @if($detalle->producto->imagen)
                    <img src="{{ asset('storage/' . $detalle->producto->imagen) }}"
                         style="width:55px;height:55px;object-fit:cover;border-radius:8px;">
                @else
                    <div style="
                        width:55px;
                        height:55px;
                        background:#f3f4f6;
                        border-radius:8px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size:10px;
                        color:#9ca3af;
                    ">
                        Sin img
                    </div>
                @endif

                <div>
                    <strong>{{ $detalle->producto->nombre }}</strong>
                    <p style="font-size:12px;color:#6b7280;">
                        Cantidad: {{ $detalle->cantidad }}
                    </p>
                </div>

                <strong style="color:#ff8500;">
                    S/. {{ number_format($detalle->subtotal, 2) }}
                </strong>

            </div>

        @endforeach

        @php
            $subtotal = $pedido->detalles->sum('subtotal');
            $igv = $subtotal * 0.18;
            $envio = $subtotal >= 90 ? 0 : 20;
            $total = $subtotal + $igv + $envio;
        @endphp

        <div style="margin-top:20px;">

            <div class="resumen-row">
                <span>Subtotal</span>
                <strong>S/. {{ number_format($subtotal, 2) }}</strong>
            </div>

            <div class="resumen-row">
                <span>IGV (18%)</span>
                <strong>S/. {{ number_format($igv, 2) }}</strong>
            </div>

            <div class="resumen-row">
                <span>Envío</span>
                <strong>
                    @if($envio == 0)
                        Gratis
                    @else
                        S/. {{ number_format($envio, 2) }}
                    @endif
                </strong>
            </div>

            <hr>

            <div class="resumen-row total">
                <span>Total</span>
                <strong>S/. {{ number_format($total, 2) }}</strong>
            </div>

        </div>

    </div>

</div>

<style>
.pago-box{
    display:none;
    margin-top:15px;
    padding:15px;
    border:1px solid #f3d7b3;
    border-radius:10px;
    background:#fff7ed;
}

.resumen-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
    color:#374151;
}

.resumen-row.total{
    font-size:1.3rem;
    font-weight:900;
    color:#ff8500;
    margin-top:15px;
}
</style>

<script>
function mostrarPago(){
    let metodo = document.getElementById('metodo_pago').value;

    document.getElementById('pago_tarjeta').style.display = 'none';
    document.getElementById('pago_yape').style.display = 'none';
    document.getElementById('pago_transferencia').style.display = 'none';

    if(metodo === 'Tarjeta'){
        document.getElementById('pago_tarjeta').style.display = 'block';
    }

    if(metodo === 'Yape'){
        document.getElementById('pago_yape').style.display = 'block';
    }

    if(metodo === 'Transferencia'){
        document.getElementById('pago_transferencia').style.display = 'block';
    }
}
</script>

<script src="https://js.stripe.com/v3/"></script>

<script>
const stripe = Stripe("{{ config('services.stripe.key') }}");
const elements = stripe.elements();

const card = elements.create('card', {
    style: {
        base: {
            fontSize: '16px',
            color: '#111827',
            '::placeholder': {
                color: '#9ca3af'
            }
        }
    }
});

card.mount('#card-element');

async function pagarStripe(){
    let metodo = document.getElementById('metodo_pago').value;

    if(metodo !== 'Tarjeta'){
    alert('Por ahora solo está habilitado el pago con Tarjeta mediante Stripe.');
    return;
}

    const btn = document.getElementById('btnPagar');
    btn.disabled = true;
    btn.innerText = 'Procesando pago...';

    const response = await fetch("{{ route('pagos.crearIntento', $pedido->id) }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        }
    });

    const data = await response.json();

    const result = await stripe.confirmCardPayment(data.clientSecret, {
        payment_method: {
            card: card,
            billing_details: {
                name: "{{ Auth::user()->name }}",
                email: "{{ Auth::user()->email }}"
            }
        }
    });

    if(result.error){
        document.getElementById('card-errors').innerText = result.error.message;
        btn.disabled = false;
        btn.innerText = 'Pagar ahora';
        return;
    }

    if(result.paymentIntent.status === 'succeeded'){
        const confirmacion = await fetch("{{ route('pagos.confirmarStripe', $pedido->id) }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            }
        });

        const respuesta = await confirmacion.json();

        if(respuesta.success){
            window.location.href = respuesta.redirect;
        }
    }
}
</script>

@endsection