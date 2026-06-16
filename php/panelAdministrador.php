<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: index.php');
    exit();
}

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
        echo "<script>alert('¡Nuevo deporte añadido con éxito!'); window.location.href = 'panelAdministrador.php';</script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

$idDeporte = isset($_POST["idDeporte"]) ? $_POST["idDeporte"] : null;
$nombrePista = isset($_POST["nombrePista"]) ? $_POST["nombrePista"] : null;
$precioHora = isset($_POST["precioHora"]) ? $_POST["precioHora"] : null;

if ($_POST && isset($_POST["botonPista"]) && !empty($idDeporte) && !empty($nombrePista) && !empty($precioHora)) {
    try {
        $sql = "INSERT INTO pistas (id_deporte, nombre, precio_hora) VALUES (:idDeporte, :nombrePista, :precioHora)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":idDeporte" => $idDeporte,
            ":nombrePista" => $nombrePista,
            ":precioHora" => $precioHora
        ]);
        echo "<script>alert('¡Nueva pista creada con éxito!'); window.location.href = 'panelAdministrador.php';</script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

$idHorario = isset($_POST["idHorario"]) ? $_POST["idHorario"] : null;
$estadoActual = isset($_POST["estadoActual"]) ? $_POST["estadoActual"] : null;

if ($_POST && isset($_POST["botonHorario"]) && !empty($idHorario)) {
    try {
        $nuevoEstado = ($estadoActual === 'Abierto') ? 'Cerrado' : 'Abierto';
        $sql = "UPDATE horarios SET estado = :nuevoEstado WHERE id = :idHorario";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":nuevoEstado" => $nuevoEstado,
            ":idHorario" => $idHorario
        ]);
        echo "<script>window.location.href = 'panelAdministrador.php';</script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

try {
    $consultaDeportes = $pdo->query("SELECT * FROM deportes");
    $listaDeportes = $consultaDeportes->fetchAll(PDO::FETCH_ASSOC);

    $consultaHorarios = $pdo->query("SELECT * FROM horarios");
    $listaHorarios = $consultaHorarios->fetchAll(PDO::FETCH_ASSOC);

    $consultaTenis = $pdo->query("SELECT * FROM pistas WHERE id_deporte = 1");
    $pistasTenis = $consultaTenis->fetchAll(PDO::FETCH_ASSOC);

    $consultaPadel = $pdo->query("SELECT * FROM pistas WHERE id_deporte = 2");
    $pistasPadel = $consultaPadel->fetchAll(PDO::FETCH_ASSOC);

    $consultaFutbol = $pdo->query("SELECT * FROM pistas WHERE id_deporte = 3");
    $pistasFutbol = $consultaFutbol->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    echo "Error al cargar datos: " . $e->getMessage();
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
        <a href="index.php" id="enlaceVolver">Volver a Inicio</a>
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
                            <?php 
                            foreach ($pistasTenis as $pista) {
                                echo "<option value='" . $pista['id'] . "'>" . $pista['nombre'] . " (" . $pista['precio_hora'] . "€/h)</option>";
                            }
                            ?>
                        </select>
                        <label>Nombre:</label>
                        <input type="text" placeholder="Selecciona una pista arriba">
                        <label>Precio (€/h):</label>
                        <input type="number" placeholder="0">
                        <button class="botonActualizar">Guardar Cambios</button>
                    </div>
                </div>

                <div class="cajaPista">
                    <div id="headerPadel">Pádel</div>
                    <div class="contenidoPista">
                        <label>Seleccionar Pista:</label>
                        <select class="selectPista">
                            <?php 
                            foreach ($pistasPadel as $pista) {
                                echo "<option value='" . $pista['id'] . "'>" . $pista['nombre'] . " (" . $pista['precio_hora'] . "€/h)</option>";
                            }
                            ?>
                        </select>
                        <label>Nombre:</label>
                        <input type="text" placeholder="Selecciona una pista arriba">
                        <label>Precio (€/h):</label>
                        <input type="number" placeholder="0">
                        <button class="botonActualizar">Guardar Cambios</button>
                    </div>
                </div>

                <div class="cajaPista">
                    <div id="headerFutbol">Fútbol</div>
                    <div class="contenidoPista">
                        <label>Seleccionar Pista:</label>
                        <select class="selectPista">
                            <?php 
                            foreach ($pistasFutbol as $pista) {
                                echo "<option value='" . $pista['id'] . "'>" . $pista['nombre'] . " (" . $pista['precio_hora'] . "€/h)</option>";
                            }
                            ?>
                        </select>
                        <label>Nombre:</label>
                        <input type="text" placeholder="Selecciona una pista arriba">
                        <label>Precio (€/h):</label>
                        <input type="number" placeholder="0">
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
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach ($listaHorarios as $horario) { 
                        ?>
                            <tr>
                                <td><?php echo $horario['franja']; ?></td>
                                <td>
                                    <span class="<?php echo ($horario['estado'] === 'Abierto') ? 'tagVerde' : 'tagRojo'; ?>">
                                        <?php echo $horario['estado']; ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="panelAdministrador.php" method="post" class="formularioTabla">
                                        <input type="hidden" name="idHorario" value="<?php echo $horario['id']; ?>">
                                        <input type="hidden" name="estadoActual" value="<?php echo $horario['estado']; ?>">
                                        <button type="submit" name="botonHorario" class="botonTabla">Modificar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php 
                        } 
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="seccionCreacion">
            
            <div class="cajaPista cajaCrear">
                <div id="headerNuevo">Nueva Pista</div>
                <div class="contenidoPista">
                    <form action="panelAdministrador.php" method="post">
                        <label>Deporte:</label>
                        <select class="selectPista" name="idDeporte" required>
                            <?php
                            foreach ($listaDeportes as $deporte) {
                                echo "<option value='" . $deporte['id'] . "'>" . $deporte['nombre'] . "</option>";
                            }
                            ?>
                        </select>
                        
                        <label>Nombre de la pista:</label>
                        <input type="text" name="nombrePista" placeholder="Ej: Pista 3" required>
                        
                        <label>Precio (€/h):</label>
                        <input type="number" name="precioHora" placeholder="20" required>
                        
                        <button type="submit" name="botonPista" id="botonCrearPista" class="botonActualizar">Crear Pista</button>
                    </form>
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