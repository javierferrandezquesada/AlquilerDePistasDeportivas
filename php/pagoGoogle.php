<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con Google Pay</title>
    <link rel="stylesheet" href="../css/pagoGoogle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div id="formulario">
        <div id="texto">
            <i class="fa-brands fa-google-pay" style="font-size: 4rem; color: #5f6368;"></i>
            <h2>Confirmar Pago</h2>
        </div>

        <div id="resumenPago">
            <div>
                <span>Reserva de Pista</span>
                <span>20,00€</span>
            </div>
            <div id="total">
                <span>Total a pagar</span>
                <span>20,00€</span>
            </div>
        </div>

        <div id="tarjetaSeleccionada">
            <i class="fa-solid fa-credit-card"></i>
            <div>
                <p>Visa **** 1234</p>
                <span>usuario@gmail.com</span>
            </div>
        </div>

        <div id="botonDiv">
            <button id="botonPagar">Pagar 20,00€ ahora</button>
        </div>

        <div id="enlaces">
            <a href="metodoDePago.html"><i class="fa-solid fa-arrow-left"></i> Volver atrás</a>
        </div>
    </div>
</body>
</html>