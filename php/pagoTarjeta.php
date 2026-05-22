<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago con Tarjeta</title>
    <link rel="stylesheet" href="../css/pagoTarjeta.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div id="formulario">
        <div id="texto">
            <i class="fa-solid fa-credit-card" style="font-size: 2.5rem; color: #444; margin-bottom: 10px;"></i>
            <h2>Pago con Tarjeta</h2>
        </div>

        <div class="resumenPago">
            <div>
                <span>Reserva de Pista</span>
                <span>20,00€</span>
            </div>
            <div class="total">
                <span>Total a pagar</span>
                <span>20,00€</span>
            </div>
        </div>

        <div class="campoEntrada">
            <label for="titular">Nombre del titular</label>
            <input type="text" id="titular" placeholder="Nombre completo" required>
        </div>

        <div class="campoEntrada">
            <label for="numero">Número de tarjeta</label>
            <input type="text" id="numero" placeholder="0000 0000 0000 0000" inputmode="numeric" maxlength="19" required>
        </div>

        <div class="filaDoble">
            <div class="campoEntrada">
                <label for="caducidad">Caducidad</label>
                <input type="text" id="caducidad" placeholder="MM/AA" maxlength="5" required>
            </div>
            <div class="campoEntrada">
                <label for="cvv">CVC/CVV</label>
                <input type="password" id="cvv" placeholder="000" maxlength="3" required>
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