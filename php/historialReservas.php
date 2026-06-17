<?php
session_start();
include 'conexion.php';

$loginCorrecto = false;
$rolUsuario = 'usuario';
$usuarioLogeado = null;
$reservas = []; 
$deportes = [];

if (isset($_SESSION['usuario'])) {
    $loginCorrecto = true;
    $usuarioLogeado = $_SESSION['usuario'];
    $rolUsuario = $_SESSION['rol'];
    $idUsuario = $_SESSION['id_usuario']; 

    try {
        $sqlDeportes = "SELECT * FROM deportes ORDER BY nombre ASC";
        $stmtDeportes = $pdo->query($sqlDeportes);
        $deportes = $stmtDeportes->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $deportes = [];
    }

    $deporteFiltrado = isset($_GET['deporte']) && $_GET['deporte'] !== '' ? (int)$_GET['deporte'] : null;

    $porPagina = 5;
    $paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    if ($paginaActual < 1) {
        $paginaActual = 1;
    }
    $offset = ($paginaActual - 1) * $porPagina;

    try {
        $whereConditions = "WHERE r.id_usuario = :id_usuario";
        $params = [':id_usuario' => $idUsuario];

        if ($deporteFiltrado) {
            $whereConditions .= " AND p.id_deporte = :id_deporte";
            $params[':id_deporte'] = $deporteFiltrado;
        }

        $sqlCount = "SELECT COUNT(*) FROM reservas r LEFT JOIN pistas p ON r.id_pista = p.id $whereConditions";
        $stmtCount = $pdo->prepare($sqlCount);
        $stmtCount->execute($params);
        $totalRegistros = $stmtCount->fetchColumn();
        
        $totalPaginas = ceil($totalRegistros / $porPagina);

        $sql = "SELECT r.*, d.nombre AS nombre_deporte 
                FROM reservas r
                LEFT JOIN pistas p ON r.id_pista = p.id
                LEFT JOIN deportes d ON p.id_deporte = d.id
                $whereConditions 
                ORDER BY r.fecha DESC, r.hora_inicio DESC
                LIMIT :limit OFFSET :offset";
                
        $stmt = $pdo->prepare($sql);
        
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $reservas = [];
    }
} else {
    header("Location: ../html/inicioSesion.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Reservas</title>
    <link rel="stylesheet" href="../css/historialReservas.css">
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

    <section id="seccionHistorial">
        <h1>Historial de reservas</h1>

        <div class="contenedor-filtros">
            <form method="GET" action="historialReservas.php">
                <label for="deporte" class="label-filtro">Filtrar por deporte: </label>
                <select name="deporte" id="deporte" class="select-filtro" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <?php foreach ($deportes as $dep): ?>
                        <option value="<?php echo $dep['id']; ?>" <?php echo $deporteFiltrado == $dep['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dep['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <table id="tablaHistorial">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Deporte</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reservas)): ?>
                    <?php foreach ($reservas as $reserva): ?>
                       <tr>
                            <td><?php echo htmlspecialchars($reserva['id']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['fecha']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['hora_inicio'] . " - " . $reserva['hora_fin']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['nombre_deporte']); ?></td>
                            <td><?php echo isset($reserva['estado']) ? htmlspecialchars($reserva['estado']) : ($reserva['pagado'] == 1 ? 'Pagado' : 'Pendiente'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #aaa;">No se encontraron reservas con los filtros aplicados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if (isset($totalPaginas) && $totalPaginas > 1): ?>
            <div class="paginacion">
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <a href="historialReservas.php?pagina=<?php echo $i; ?><?php echo $deporteFiltrado ? '&deporte=' . $deporteFiltrado : ''; ?>" 
                       class="<?php echo $paginaActual == $i ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

        <div class="contenedor-exportar">
            <a href="exportarExcel.php?deporte=<?php echo $deporteFiltrado; ?>" class="btn-exportar btn-excel">
                <i class="fa-solid fa-file-excel"></i> Exportar a Excel
            </a>
            <a href="exportarPDF.php?deporte=<?php echo $deporteFiltrado; ?>" class="btn-exportar btn-pdf">
                <i class="fa-solid fa-file-pdf"></i> Exportar a PDF
            </a>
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