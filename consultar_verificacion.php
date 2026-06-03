<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("dbcontroller.php");

$db_handle = new DBController();
$link = $db_handle->getConnection();

if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

function safeDateTime($value)
{
    if (!$value) {
        return '';
    }

    $timestamp = strtotime($value);
    if ($timestamp === false) {
        return $value;
    }

    return date('d/m/Y H:i', $timestamp);
}

function safeCoord($value)
{
    return is_string($value) || is_numeric($value) ? trim((string)$value) : '';
}

function isValidLatLng($lat, $lng)
{
    if (!is_numeric($lat) || !is_numeric($lng)) {
        return false;
    }

    $lat = (float)$lat;
    $lng = (float)$lng;

    return $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180;
}

function normalizeSearchTerm($term)
{
    $term = trim((string)$term);
    $term = preg_replace('/\s+/u', ' ', $term);

    return strtoupper($term);
}

function getLastVerificationByPlate($link, $term)
{
    $term = mysqli_real_escape_string($link, normalizeSearchTerm($term));

    $sql = "
        SELECT *
        FROM Verificacion
        WHERE UPPER(TRIM(COALESCE(p_motriz, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(s_motriz, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(p_semirremolque, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(s_semirremolque, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(p_convertidor, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(s_convertidor, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(p_remolque, ''))) = '$term'
           OR UPPER(TRIM(COALESCE(s_remolque, ''))) = '$term'
        ORDER BY fecha DESC, ID_verificacion DESC
        LIMIT 1
    ";

    $rows = $GLOBALS['db_handle']->runQuery($sql);
    return $rows ? $rows[0] : null;
}

function getVerificationById($link, $folio)
{
    $folio = (int)$folio;
    if ($folio <= 0) {
        return null;
    }

    $sql = "SELECT * FROM Verificacion WHERE ID_verificacion = $folio LIMIT 1";
    $rows = $GLOBALS['db_handle']->runQuery($sql);
    return $rows ? $rows[0] : null;
}

function getDetalleVerificacion($link, $folio)
{
    $folio = (int)$folio;
    if ($folio <= 0) {
        return [];
    }

    $sql = "
        SELECT
            t1.ID_verificacion,
            t2.categoria,
            t2.subcategoria,
            t2.campo,
            t1.comentario,
            t1.estatus,
            t1.criticidad,
            t3.descripcion
        FROM Detalle AS t1
        INNER JOIN Campo AS t2
            ON t1.ID_campo = t2.ID_campo
        LEFT OUTER JOIN Valor_Detalle AS t3
            ON t1.ID_valor = t3.ID_valor
        WHERE t1.ID_verificacion = $folio
        ORDER BY t1.ID_detalle ASC
    ";

    return $GLOBALS['db_handle']->runQuery($sql);
}

$user = $_POST['user'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';
$tipoBusqueda = $_POST['tipo_busqueda'] ?? 'folio';
$busqueda = trim($_POST['busqueda'] ?? '');

$verificacion = null;
$detalle = [];
$mensaje = '';
$tipoMapa = '';
$coordenadasValidas = false;
$latitud = '';
$longitud = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buscar'])) {
    if ($busqueda === '') {
        $mensaje = 'Debes ingresar un valor para realizar la consulta.';
    } else {
        if ($tipoBusqueda === 'folio') {
            if (!ctype_digit($busqueda)) {
                $mensaje = 'El folio de verificación debe contener solo números.';
            } else {
                $verificacion = getVerificationById($link, $busqueda);
            }
        } elseif ($tipoBusqueda === 'placa') {
            $verificacion = getLastVerificationByPlate($link, $busqueda);
        } else {
            $mensaje = 'Tipo de búsqueda no válido.';
        }

        if ($verificacion) {
            $detalle = getDetalleVerificacion($link, $verificacion['ID_verificacion']);
            $latitud = safeCoord($verificacion['latitud']);
            $longitud = safeCoord($verificacion['longitud']);
            $coordenadasValidas = isValidLatLng($latitud, $longitud);
        } elseif ($mensaje === '') {
            $mensaje = 'No se encontró ninguna verificación con los datos ingresados';
        }
    }
}

$folioMap = $verificacion ? (int)$verificacion['ID_verificacion'] : 0;
$estatusMap = $verificacion ? (string)$verificacion['estatus'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Consultar verificación</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Passion+One" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Oxygen" rel="stylesheet" type="text/css">
    <style>
        body, html {
            min-height: 100%;
        }
        .consulta-shell {
            max-width: 1100px;
            margin-top: 30px;
            color: #333;
        }
        .consulta-shell .main-center {
            max-width: 1100px;
            width: 100%;
            color: #333;
        }
        .consulta-title {
            margin: 0 0 15px 0;
            font-family: 'Passion One', cursive;
            font-size: 38px;
            color: #fff;
            text-align: center;
        }
        .panel-heading strong {
            font-size: 14px;
        }
        .summary-table > tbody > tr > td {
            vertical-align: middle;
        }
        .label-block {
            display: inline-block;
            min-width: 145px;
            font-weight: bold;
        }
        #mapa-verificacion {
            width: 100%;
            min-height: 340px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .table-detail thead th {
            background: #d9edf7;
        }
        .help-block {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container consulta-shell">
        <div class="row main">
            <div class="main-login main-center">
                <div class="form-group">
                    <h1 class="consulta-title">Consulta de Verificaciones Capturadas</h1>
                </div>

                <form action="consultar_verificacion.php" method="post">
                    <input type="hidden" name="user" value="<?php echo h($user); ?>">
                    <input type="hidden" name="ubicacion" value="<?php echo h($ubicacion); ?>">

                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <strong><i class="fa fa-search"></i> Formulario de búsqueda</strong>
                        </div>
                        <div class="panel-body">
                            <?php if ($mensaje !== ''): ?>
                                <div class="alert alert-warning" role="alert">
                                    <?php echo h($mensaje); ?>
                                </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="tipo_busqueda" class="control-label">Tipo de búsqueda</label>
                                        <select name="tipo_busqueda" id="tipo_busqueda" class="form-control" required>
                                            <option value="folio" <?php echo $tipoBusqueda === 'folio' ? 'selected' : ''; ?>>Por folio de verificación</option>
                                            <option value="placa" <?php echo $tipoBusqueda === 'placa' ? 'selected' : ''; ?>>Por placa o calcomanía</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="busqueda" class="control-label">Valor a buscar</label>
                                        <input
                                            type="text"
                                            name="busqueda"
                                            id="busqueda"
                                            class="form-control"
                                            value="<?php echo h($busqueda); ?>"
                                            placeholder="Ingresa el folio, placa o calcomanía"
                                            autocomplete="off"
                                            required
                                        >
                                        <span class="help-block">Para folio se consulta por <code>ID_verificacion</code>; para placa/calcomanía se toma el último registro capturado coincidente.</span>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label class="control-label">&nbsp;</label>
                                        <button type="submit" name="buscar" class="btn btn-primary btn-block login-button" id="continuar">
                                            <i class="fa fa-search"></i> Consultar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <?php if ($verificacion): ?>
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <strong><i class="fa fa-file-text-o"></i> Resumen de verificación</strong>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped summary-table">
                                    <tbody>
                                        <tr>
                                            <td><span class="label-block">Folio de verificación</span><?php echo h($verificacion['ID_verificacion']); ?></td>
                                            <td><span class="label-block">Fecha</span><?php echo h(safeDateTime($verificacion['fecha'])); ?></td>
                                            <td><span class="label-block">Fecha real</span><?php echo h(safeDateTime($verificacion['fecha_real'])); ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="label-block">Fecha próxima</span><?php echo h(safeDateTime($verificacion['fecha_prox'])); ?></td>
                                            <td><span class="label-block">Tipo</span><?php echo h($verificacion['tipo']); ?></td>
                                            <td><span class="label-block">Usuario / verificador</span><?php echo h($verificacion['usuario']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="label-block">Ubicación</span><?php echo h($verificacion['ubicacion']); ?></td>
                                            <td><span class="label-block">Cadena</span><?php echo h($verificacion['cadena']); ?></td>
                                            <td><span class="label-block">Operador</span><?php echo h($verificacion['operador']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="label-block">Configuración</span><?php echo h($verificacion['configuracion']); ?></td>
                                            <td><span class="label-block">Transportista</span><?php echo h($verificacion['transportista']); ?></td>
                                            <td><span class="label-block">Estatus / resultado</span><?php echo h($verificacion['estatus']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="label-block">Motriz</span><?php echo h(trim(($verificacion['p_motriz'] ?? '') . ' / ' . ($verificacion['s_motriz'] ?? ''), ' /')); ?></td>
                                            <td><span class="label-block">Semirremolque</span><?php echo h(trim(($verificacion['p_semirremolque'] ?? '') . ' / ' . ($verificacion['s_semirremolque'] ?? ''), ' /')); ?></td>
                                            <td><span class="label-block">Convertidor</span><?php echo h(trim(($verificacion['p_convertidor'] ?? '') . ' / ' . ($verificacion['s_convertidor'] ?? ''), ' /')); ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="label-block">Remolque</span><?php echo h(trim(($verificacion['p_remolque'] ?? '') . ' / ' . ($verificacion['s_remolque'] ?? ''), ' /')); ?></td>
                                            <td><span class="label-block">Device</span><?php echo h($verificacion['device']); ?></td>
                                            <td><span class="label-block">Coordenadas</span><?php echo h($verificacion['latitud']); ?>, <?php echo h($verificacion['longitud']); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="well well-sm">
                                <strong>Comentarios:</strong><br>
                                <?php echo nl2br(h($verificacion['comentarios'])); ?>
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <strong><i class="fa fa-map-marker"></i> Ubicación en mapa</strong>
                        </div>
                        <div class="panel-body">
                            <?php if ($coordenadasValidas): ?>
                                <div id="mapa-verificacion"></div>
                                <p style="margin-top: 12px;">
                                    <a class="btn btn-success" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps?q=<?php echo h($latitud); ?>,<?php echo h($longitud); ?>">
                                        <i class="fa fa-google"></i> Abrir en Google Maps
                                    </a>
                                </p>
                            <?php else: ?>
                                <div class="alert alert-info" role="alert">
                                    Esta verificación no cuenta con geolocalización registrada.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <strong><i class="fa fa-list"></i> Detalle de defectos / validaciones</strong>
                        </div>
                        <div class="panel-body">
                            <?php if (!empty($detalle)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-detail">
                                        <thead>
                                            <tr>
                                                <th>Componente / Categoría</th>
                                                <th>Sección / Subcategoría</th>
                                                <th>Concepto</th>
                                                <th>Criticidad</th>
                                                <th>Estatus</th>
                                                <th>Comentario</th>
                                                <th>Medida / Descripción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($detalle as $row): ?>
                                                <tr>
                                                    <td><?php echo h($row['categoria']); ?></td>
                                                    <td><?php echo h($row['subcategoria']); ?></td>
                                                    <td><?php echo h($row['campo']); ?></td>
                                                    <td class="text-center"><?php echo h($row['criticidad']); ?></td>
                                                    <td><?php echo h($row['estatus']); ?></td>
                                                    <td><?php echo h($row['comentario']); ?></td>
                                                    <td><?php echo h($row['descripcion']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info" role="alert">
                                    No se encontraron defectos o detalle registrado para esta verificación.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buscar']) && $mensaje !== ''): ?>
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <a href="menu.php" class="btn btn-default">
                                <i class="fa fa-arrow-left"></i> Volver al menú
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-center" style="margin-bottom: 30px;">
                    <form action="menu.php" method="post" style="display:inline-block;">
                        <input type="hidden" name="user" value="<?php echo h($user); ?>">
                        <input type="hidden" name="ubicacion" value="<?php echo h($ubicacion); ?>">
                        <button type="submit" class="btn btn-default">
                            <i class="fa fa-home"></i> Volver al menú principal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($verificacion && $coordenadasValidas): ?>
    <script>
        (function () {
            var latitud = <?php echo json_encode((float)$latitud); ?>;
            var longitud = <?php echo json_encode((float)$longitud); ?>;
            var folio = <?php echo json_encode((int)$folioMap); ?>;
            var estatus = <?php echo json_encode((string)$estatusMap); ?>;

            var map = L.map('mapa-verificacion').setView([latitud, longitud], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var marker = L.marker([latitud, longitud]).addTo(map);
            marker.bindPopup('Folio: ' + folio + ' - ' + estatus).openPopup();
        })();
    </script>
    <?php endif; ?>
</body>
</html>
