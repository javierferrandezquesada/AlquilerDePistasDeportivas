<?php
include 'conexion.php';

$nombreDeporte = isset($_POST["nombreDeporte"]) ? $_POST["nombreDeporte"] : null;
$colorDeporte = isset($_POST["colorDeporte"]) ? $_POST["colorDeporte"] : null;

if ($_POST && isset($_POST["botonDeporte"]) && !empty($nombreDeporte) && !empty($colorDeporte)) {
    try {
        $sql = "INSERT INTO deportes (nombre, color) VALUES (:nombre, :color)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":nombre" => $nombreDeporte,
            ":color" => $colorDeporte
        ]);

        echo "<script>
                alert('¡Nuevo deporte añadido con éxito!');
                window.location.href = 'panelAdministrador.php';
              </script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Control</title>
    <link rel="stylesheet" href="../css/panelAdministrador.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <header id="cabeceraAdmin">
        <h1>Panel de Administración</h1>
        <a href="index.html" id="enlaceVolver">Volver a Inicio</a>
    </header>

    <section id="panelPrincipal">
        <section id="seccionPistas">
            <h2 id="tituloPistas">Configuración de Pistas</h2>
            <div id="contenedorPistas">
                
                <div class="cajaPista">
                    <div id="headerTenis">Tenis</div>
                    <div class="contenidoPista">
                        <label>Seleccionar Pista:</label>
                        <select class="selectPista">
                            <option>Pista Central</option>
                            <option>Pista 2</option>
                        </select>
                        <label>Nombre:</label>
                        <input type="text" value="Pista Central">
                        <label>Precio (€/h):</label>
                        <input type="number" value="15">
                        <button class="botonActualizar">Guardar Cambios</button>
                    </div>
                </div>

                <div class="cajaPista">
                    <div id="headerPadel">Pádel</div>
                    <div class="contenidoPista">
                        <label>Seleccionar Pista:</label>
                        <select class="selectPista">
                            <option>Pista Cristal 1</option>
                            <option>Pista 2</option>
                        </select>
                        <label>Nombre:</label>
                        <input type="text" value="Pista Cristal 1">
                        <label>Precio (€/h):</label>
                        <input type="number" value="20">
                        <button class="botonActualizar">Guardar Cambios</button>
                    </div>
                </div>

                <div class="cajaPista">
                    <div id="headerFutbol">Fútbol</div>
                    <div class="contenidoPista">
                        <label>Seleccionar Pista:</label>
                        <select class="selectPista">
                            <option>Campo Municipal</option>
                        </select>
                        <label>Nombre:</label>
                        <input type="text" value="Campo Municipal">
                        <label>Precio (€/h):</label>
                        <input type="number" value="45">
                        <button class="botonActualizar">Guardar Cambios</button>
                    </div>
                </div>

            </div>
        </section>

        <section id="seccionHorarios">
            <h2 id="tituloHorarios">Horarios del Club (9:00 - 21:00)</h2>
            <div id="tablaContenedor">
                <table id="tablaHorarios">
                    <thead>
                        <tr>
                            <th>Franja Horaria</th>
                            <th>Estado Actual</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Mañanas (09:00 - 15:00)</td>
                            <td><span class="tagVerde">Abierto</span></td>
                            <td><button class="botonTabla">Modificar</button></td>
                        </tr>
                        <tr>
                            <td>Tardes (15:00 - 21:00)</td>
                            <td><span class="tagVerde">Abierto</span></td>
                            <td><button class="botonTabla">Modificar</button></td>
                        </tr>
                        <tr>
                            <td>Noches (22:00 - 00:00)</td>
                            <td><span class="tagRojo">Cerrado</span></td>
                            <td><button class="botonTabla">Modificar</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="seccionCreacion">
            
            <div class="cajaPista cajaCrear">
                <div id="headerNuevo">Nueva Pista</div>
                <div class="contenidoPista">
                    <label>Deporte:</label>
                    <select class="selectPista">
                        <option>Tenis</option>
                        <option>Pádel</option>
                        <option>Fútbol</option>
                    </select>
                    <label>Nombre de la pista:</label>
                    <input type="text" placeholder="Ej: Pista 3">
                    <label>Precio (€/h):</label>
                    <input type="number" placeholder="20">
                    <button id="botonCrearPista" class="botonActualizar">Crear Pista</button>
                </div>
            </div>

            <div class="cajaPista cajaCrear">
                <div id="headerDeporteNuevo">Nuevo Deporte</div>
                <div class="contenidoPista">
                    <form action="panelAdministrador.php" method="post">
                        <label>Nombre del Deporte:</label>
                        <input type="text" name="nombreDeporte" placeholder="Ej: Baloncesto" required>
                        
                        <label>Color de Referencia:</label>
                        <input id="selectorColor" type="color" name="colorDeporte" value="#4e60e8" required>
                        
                        <button type="submit" name="botonDeporte" id="botonAñadirDeporte" class="botonActualizar">Añadir Deporte</button>
                    </form>
                </div>
            </div>

        </section>
    </section>

</body>
</html>