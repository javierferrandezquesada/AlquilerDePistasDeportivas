<?php
session_start();
include 'conexion.php';

$loginCorrecto = false;
$rolUsuario = 'usuario';
$usuarioLogeado = null;

if (isset($_SESSION['usuario'])) {
    $loginCorrecto = true;
    $usuarioLogeado = $_SESSION['usuario'];
    $rolUsuario = $_SESSION['rol'];
}

if (isset($_SESSION['carrito_reserva'])) {
    try {
        $idReservaAEliminar = $_SESSION['carrito_reserva']['id_reserva'];
        $sqlBorrarTmp = "DELETE FROM reservas WHERE id = :id AND pagado = 0";
        $stmtBorrarTmp = $pdo->prepare($sqlBorrarTmp);
        $stmtBorrarTmp->execute([':id' => $idReservaAEliminar]);
    } catch (PDOException $e) {

    }
    unset($_SESSION['carrito_reserva']);
}

$idDeporteActual = 2; 
try {
    $sqlPistas = "SELECT * FROM pistas WHERE id_deporte = :idDeporte";
    $stmtPistas = $pdo->prepare($sqlPistas);
    $stmtPistas->execute([':idDeporte' => $idDeporteActual]);
    $pistasDisponibles = $stmtPistas->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    echo "Error al cargar pistas: " . $e->getMessage();
}

$mesesAño = [
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril",
    5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
    9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
];

$añoActual = (int)date('Y');
$mesActual = (int)date('n');
$semanaActual = (int)date('W');

$mesSeleccionado = isset($_GET['mes']) ? (int)$_GET['mes'] : $mesActual;
if ($mesSeleccionado < $mesActual) {
    $mesSeleccionado = $mesActual;
}

$pistaSeleccionada = isset($_GET['pista']) ? (int)$_GET['pista'] : ($pistasDisponibles[0]['id'] ?? 1);

$semanasDelMes = [];
$primerDiaMes = new DateTime("$añoActual-$mesSeleccionado-01");
$ultimoDiaMes = new DateTime("$añoActual-$mesSeleccionado-" . $primerDiaMes->format('t'));

$intervaloDia = new DateInterval('P1D');
$periodoDias = new DatePeriod($primerDiaMes, $intervaloDia, $ultimoDiaMes->modify('+1 day'));

foreach ($periodoDias as $dia) {
    $numSemana = (int)$dia->format('W');
    if ($mesSeleccionado == $mesActual && $numSemana < $semanaActual) {
        continue;
    }
    if (!isset($semanasDelMes[$numSemana])) {
        $lunesSemana = new DateTime();
        $lunesSemana->setISODate($añoActual, $numSemana, 1);
        $domingoSemana = new DateTime();
        $domingoSemana->setISODate($añoActual, $numSemana, 7);
        
        if ((int)$lunesSemana->format('n') == $mesSeleccionado || (int)$domingoSemana->format('n') == $mesSeleccionado) {
            $semanasDelMes[$numSemana] = "Del " . $lunesSemana->format('d/m') . " al " . $domingoSemana->format('d/m');
        }
    }
}

$semanaSeleccionada = isset($_GET['semana']) ? (int)$_GET['semana'] : null;
if (!$semanaSeleccionada && !empty($semanasDelMes)) {
    reset($semanasDelMes);
    $semanaSeleccionada = key($semanasDelMes);
}

$fechasSemana = [];
for ($i = 1; $i <= 7; $i++) {
    $d = new DateTime();
    $d->setISODate($añoActual, $semanaSeleccionada, $i);
    $fechasSemana[$i] = $d->format('Y-m-d');
}

$reservasOcupadas = [];
try {
    $sqlLimpieza = "DELETE FROM reservas WHERE pagado = 0 AND fecha_creacion < NOW() - INTERVAL 15 MINUTE";
    $pdo->query($sqlLimpieza);

    $sqlReservas = "SELECT fecha, hora_inicio FROM reservas 
                    WHERE id_pista = :idPista 
                    ANd fecha BETWEEN :inicio AND :fin";
    $stmtReservas = $pdo->prepare($sqlReservas);
    $stmtReservas->execute([
        ':idPista' => $pistaSeleccionada,
        ':inicio' => $fechasSemana[1],
        ':fin' => $fechasSemana[7]
    ]);
    
    while ($row = $stmtReservas->fetch(PDO::FETCH_ASSOC)) {
        $horaCorto = date('H:i', strtotime($row['hora_inicio']));
        $reservasOcupadas[$row['fecha']][$horaCorto] = true;
    }
} catch(PDOException $e) {
    echo "Error al cargar reservas: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva</title>
    <link rel="stylesheet" href="../css/calendarioReservaTenis.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header>
        <div id="logodiv"><img src="../img/Logo.jpg" id="logo" alt=""></div>
        
        <svg id="iconoMenu" fill="#000000" version="1.1" id="Layer_1" xmlns:x="&ns_extend;" xmlns:i="&ns_ai;" xmlns:graph="&ns_graphs;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="64px" height="64px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <metadata> <sfw xmlns="&ns_sfw;"> <slices> </slices> <slicesourcebounds width="505" height="984" bottomleftorigin="true" x="0" y="-552"> </slicesourcebounds> </sfw> </metadata> <g> <g> <g> <path d="M20,5H4C3.4,5,3,4.6,3,4s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,5,20,5z"></path> </g> </g> <g> <g> <path d="M20,21H4c-0.6,0-1-0.4-1-1s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,21,20,21z"></path> </g> </g> <g> <g> <path d="M20,13H4c-0.6,0-1-0.4-1-1s0.4-1,1-1h16c0.6,0,1,0.4,1,1S20.6,13,20,13z"></path> </g> </g> </g> </g></svg>
        
        <nav id="navegacion">
            <div><a class="enlace" href="index.php">INICIO</a></div>
            <div><a class="enlace" href="reserva.php">RESERVA DE PISTAS</a></div>
            <div><a class="enlace" href="competiciones.php">COMPETICIONES</a></div>
            <div><a class="enlace" href="historialReservas.php">HISTORIAL DE RESERVAS</a></div>
            <div><a class="enlace" href="contacto.php">CONTACTO</a></div>
            
            <div class="zonaUsuario">
                <?php
                if ($loginCorrecto) {
                    if ($rolUsuario === 'admin') {
                        echo "<a class='enlace' href='panelAdministrador.php'><i class='fa-solid fa-gear'></i> Panel Admin</a>";
                    } 
                    else {
                        echo "<a class='enlace' href='informacionDelUsuario.php'><i class='fa-solid fa-address-card'></i> Mis Datos (" . htmlspecialchars($usuarioLogeado) . ")</a>";
                    }
                    echo "<a class='enlace enlaceLogout' href='cerrarSesion.php'><i class='fa-solid fa-right-from-bracket'></i> Salir</a>";
                } else {
                    echo "<a class='enlace' href='../html/inicioSesion.html'><i class='fa-solid fa-user'></i></a>";
                }
                ?>
            </div>
        </nav>
    </header>
    
    <section id="padel">
        <div><h1>PÁDEL</h1></div>
        <div><p>El pádel es dinamismo y estrategia en cada rincón. En nuestra página, celebramos la agilidad, el compañerismo y la energía de cada rebote en el cristal.</p></div>
    </section>

    <section id="calendarioReservas">
        <div id="divCalendario">
            <h2>RESERVA TU PISTA</h2>
            
            <form action="calendarioReservaPadel.php" method="get">
                <div id="selectores">
                    
                    <div class="cajaSelector">
                        <label for="selectPista">Selecciona Pista:</label>
                        <select id="selectPista" name="pista" onchange="this.form.submit()" class="customSelect">
                            <?php 
                            foreach ($pistasDisponibles as $pista) {
                                $selected = ($pista['id'] == $pistaSeleccionada) ? "selected" : "";
                                echo "<option value='" . $pista['id'] . "' $selected>" . $pista['nombre'] . " (" . $pista['precio_hora'] . "€/h)</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="cajaSelector">
                        <label for="selectMes">Mes:</label>
                        <select id="selectMes" name="mes" onchange="this.form.submit()" class="customSelect">
                            <?php 
                            foreach ($mesesAño as $num => $nombre) {
                                if ($num >= $mesActual) {
                                    $selected = ($num == $mesSeleccionado) ? "selected" : "";
                                    echo "<option value='" . $num . "' $selected>" . $nombre . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="cajaSelector">
                        <label for="selectSemana">Semana del mes:</label>
                        <select id="selectSemana" name="semana" onchange="this.form.submit()" class="customSelect">
                            <?php 
                            foreach ($semanasDelMes as $numSemana => $rangoFechas) {
                                $selected = ($numSemana == $semanaSeleccionada) ? "selected" : "";
                                echo "<option value='" . $numSemana . "' $selected>Semana: $rangoFechas</option>";
                            }
                            ?>
                        </select>
                    </div>

                </div>
            </form>

            <div id="calendario">
                <div class="hora"></div>
                <div class="dia">LUN<br><small><?php echo date('d/m', strtotime($fechasSemana[1])); ?></small></div>
                <div class="dia">MAR<br><small><?php echo date('d/m', strtotime($fechasSemana[2])); ?></small></div>
                <div class="dia">MIÉ<br><small><?php echo date('d/m', strtotime($fechasSemana[3])); ?></small></div>
                <div class="dia">JUE<br><small><?php echo date('d/m', strtotime($fechasSemana[4])); ?></small></div>
                <div class="dia">VIE<br><small><?php echo date('d/m', strtotime($fechasSemana[5])); ?></small></div>
                <div class="dia">SÁB<br><small><?php echo date('d/m', strtotime($fechasSemana[6])); ?></small></div>
                <div class="dia">DOM<br><small><?php echo date('d/m', strtotime($fechasSemana[7])); ?></small></div>

                <?php
                $hoyStr = date('Y-m-d');
                $horaActualStr = date('H:i');
                for ($h = 9; $h <= 21; $h++) {
                    $horaStr = sprintf('%02d:00', $h);
                    echo "<div class='hora'>$horaStr</div>";

                    for ($d = 1; $d <= 7; $d++) {
                        $fechaDia = $fechasSemana[$d];

                        if (isset($reservasOcupadas[$fechaDia][$horaStr]) || $fechaDia < $hoyStr || ($fechaDia == $hoyStr && $horaStr <= $horaActualStr)) {
                            echo "<div class='reservado'>Ocupado</div>";
                        } else {
                            echo "<div class='disponible'>";
                            echo "<a href='procesarSeleccion.php?pista=$pistaSeleccionada&fecha=$fechaDia&hora=$horaStr' class='enlace-celda'>Libre</a>";
                            echo "</div>";
                        }
                    }
                }
                ?>
            </div>
    </section>

    <footer id="pieDePagina">
        <div id="footerDivPrincipal">
            <div class="columnasFooter">
                <h3>Nuestras Pistas</h3>
                <ul>
                    <li><a href="calendarioReservaTenis.php">Tenis</a></li>
                    <li><a href="calendarioReservaPadel.php">Pádel</a></li>
                    <li><a href="calendarioReservaFutbol.php">Fútbol</a></li>
                </ul>
            </div>
            <div class="columnasFooter">
                <h3>Club</h3>
                <ul>
                    <li><a href="index.php">Sobre nosotros</a></li>
                    <li><a href="competiciones.php">Competiciones</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </div>
            <div class="columnasFooter">
                <h3>Redes Sociales</h3>
                <ul>
                    <li><a href="">Instagram</a></li>
                    <li><a href="">Facebook</a></li>
                    <li><a href="">Twitter (X)</a></li>
                </ul>
            </div>
            <div class="columnasFooter">
                <h3>Legal</h3>
                <ul>
                    <li><a href="">Política de Privacidad</a></li>
                    <li><a href="">Términos de Servicio</a></li>
                </ul>
            </div>
        </div>
        <hr id="lineaDivisoria">
        <div id="finalFooter">
            <p>2026 © Tu Club Deportivo. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>