<?php
require_once(__DIR__ . '/bootstrap/app.php');

Auth::requireAdmin();

$repository = new UserRepository();
$usuarios = $repository->findAll();
$mensaje = (string) (Session::get('usuario_list_message', ''));
if ($mensaje !== '') {
    Session::forget('usuario_list_message');
}

$auth_user = Auth::user() ?: [];
$idSesion = (int) ($auth_user['id_Usuario'] ?? 0);

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function textoActivo($value)
{
    $normalized = strtoupper(trim((string) $value));

    if ($normalized === '') {
        return 'No definido';
    }

    if (in_array($normalized, ['1', 'SI', 'SÍ', 'TRUE', 'ACTIVO', 'A', 'Y', 'YES'], true)) {
        return 'Activo';
    }

    return 'Inactivo';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Usuarios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="estilo.css">
  <style>
    #usuariosTable_wrapper .dataTables_filter {
      text-align: right;
      margin-bottom: 12px;
    }

    #usuariosTable_wrapper .dataTables_filter input {
      margin-left: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      padding: 4px 8px;
    }

    #usuariosTable_wrapper .dataTables_length select {
      border: 1px solid #ccc;
      border-radius: 4px;
      padding: 4px 6px;
      margin: 0 6px;
    }

    #usuariosTable_wrapper .dataTables_paginate {
      margin-top: 12px;
    }

    @media (max-width: 767px) {
      #usuariosTable_wrapper .dataTables_filter,
      #usuariosTable_wrapper .dataTables_length {
        text-align: left;
      }
    }
  </style>
</head>
<body>
<div class="container" style="margin-top: 30px;">
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
          <h3 class="panel-title pull-left" style="margin-top: 8px;">Usuarios</h3>
          <a class="btn btn-primary btn-sm pull-right" href="usuario_form.php">Crear usuario</a>
        </div>
        <div class="panel-body">
          <?php if ($mensaje !== ''): ?>
            <div class="alert alert-success"><?php echo h($mensaje); ?></div>
          <?php endif; ?>

          <div class="table-responsive">
            <table id="usuariosTable" class="table table-striped table-bordered table-hover">
              <thead>
                <tr>
                  <th>Usuario</th>
                  <th>Nombre</th>
                  <th>Tipo</th>
                  <th>Ubicación</th>
                  <th>Activo</th>
                  <th style="width: 180px;">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($usuarios)): ?>
                  <tr>
                    <td colspan="6" class="text-center">No hay usuarios registrados.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($usuarios as $usuario): ?>
                    <?php $idUsuario = (int) ($usuario['id_Usuario'] ?? 0); ?>
                    <tr>
                      <td><?php echo h($usuario['usuario'] ?? ''); ?></td>
                      <td><?php echo h($usuario['nombre'] ?? ''); ?></td>
                      <td><?php echo h($usuario['tipo'] ?? ''); ?></td>
                      <td><?php echo h($usuario['ubicacion'] ?? ''); ?></td>
                      <td><?php echo h(textoActivo($usuario['activo'] ?? '')); ?></td>
                      <td>
                        <a class="btn btn-xs btn-warning" href="usuario_form.php?id=<?php echo $idUsuario; ?>">Editar</a>
                        <?php if ($idUsuario > 0 && $idUsuario !== $idSesion): ?>
                          <form action="usuario_eliminar.php" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar este usuario?');">
                            <input type="hidden" name="id" value="<?php echo $idUsuario; ?>">
                            <button type="submit" class="btn btn-xs btn-danger">Eliminar</button>
                          </form>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="panel-footer">
          <a href="menu.php">Volver al menú</a>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
  $(function () {
    $('#usuariosTable').DataTable({
      pageLength: 10,
      lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Todos']],
      language: {
        processing: 'Procesando...',
        search: 'Buscar:',
        lengthMenu: 'Mostrar _MENU_ registros',
        info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
        infoEmpty: 'Mostrando 0 a 0 de 0 registros',
        infoFiltered: '(filtrado de _MAX_ registros totales)',
        loadingRecords: 'Cargando...',
        zeroRecords: 'No se encontraron registros',
        emptyTable: 'No hay datos disponibles en la tabla',
        paginate: {
          first: 'Primero',
          previous: 'Anterior',
          next: 'Siguiente',
          last: 'Último'
        },
        aria: {
          sortAscending: ': activar para ordenar la columna de manera ascendente',
          sortDescending: ': activar para ordenar la columna de manera descendente'
        }
      }
    });
  });
</script>
</body>
</html>
