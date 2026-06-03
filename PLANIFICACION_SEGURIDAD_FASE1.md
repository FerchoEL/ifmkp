# Planificacion Seguridad Fase 1

## Acuerdo de trabajo

Este documento es la fuente de verdad para los cambios de seguridad y autenticacion del proyecto.

Reglas de trabajo:

- No inventaremos cambios fuera de este plan sin revisarlo primero.
- Ante cualquier duda tecnica o funcional, se consultara este documento antes de modificar codigo.
- La meta es mejorar seguridad con el minimo impacto posible sobre la operacion actual.
- No se usara Laravel.
- El hashing de contraseñas se hara con `bcrypt` nativo de PHP usando `password_hash()` y `password_verify()`.
- Se reutilizara la mayor cantidad posible del codigo existente.
- No se hara una reestructuracion completa del sistema en esta fase.
- Aunque no se reescribiran todos los formularios en esta primera fase, si se priorizara el uso de sesiones para dejar de depender de `hidden fields` para `user` y `ubicacion`.

## Objetivo general

Mantener el funcionamiento actual del sistema, pero introducir una capa minima de seguridad que cubra:

- contraseñas cifradas con `bcrypt`
- migracion gradual desde contraseñas en texto plano
- sesiones de aplicacion
- credenciales centralizadas en `.env`
- reduccion fuerte del uso de `hidden fields` para identidad y contexto
- mitigacion de inyecciones SQL en autenticacion, usuarios y navegacion base
- base lista para un CRUD basico de usuarios

## Diagnostico actual

### Autenticacion

- `index.php` compara `usuario` y `password` directamente contra SQL en texto plano.
- `index.php` vuelve a imprimir la contraseña capturada si falla el login.
- `index.php` tiene una opcion de ayuda que envia usuario y contraseña por correo.
- No existe una autenticacion centralizada por sesion.

### Navegacion

- `ubicacion.php`, `menu.php` y `opc.php` dependen de `GET` y `POST` para pasar `user` y `ubicacion`.
- Muchas pantallas usan `hidden fields` para propagar identidad y contexto.
- Eso permite manipulacion de identidad por cliente y hace fragile la navegacion.

### Usuarios

- La tabla `Usuario.password` hoy usa `VARCHAR(20)`, lo cual no soporta hashes bcrypt.
- Las contraseñas actuales estan en texto plano.
- No existe un CRUD formal de usuarios.
- El cambio de contraseña actual:
  - muestra la contraseña guardada
  - permite reescribirla en texto plano

### Base de datos y configuracion

- Las credenciales de base estan repartidas por varios archivos.
- Existen consultas construidas con concatenacion directa.
- Hay riesgo real de SQL injection en login, cambio de contraseña y navegacion base.

## Principios de la fase 1

1. No romper flujos actuales de negocio.
2. Cambiar primero autenticacion y navegacion principal.
3. Mantener compatibilidad con usuarios existentes.
4. Introducir sesiones sin reescribir toda la aplicacion.
5. Usar `password_hash()` y `password_verify()` nativos de PHP.
6. Usar consultas preparadas al menos en auth, usuario y navegacion base.
7. Centralizar configuracion sin framework.

## Arquitectura minima nueva

Se agregara una capa pequena y no invasiva.

### Archivos nuevos

- `bootstrap/app.php`
- `config/app.php`
- `config/database.php`
- `lib/Env.php`
- `lib/Db.php`
- `lib/Session.php`
- `lib/Auth.php`
- `lib/UserRepository.php`
- `.env.example`
- `logout.php`

### Responsabilidad de cada archivo

#### `bootstrap/app.php`

- cargar `.env`
- cargar configuracion
- inicializar sesion
- cargar helpers comunes

#### `config/app.php`

- configuracion general de aplicacion
- nombre de sesion
- modo debug
- URL base

#### `config/database.php`

- host
- puerto
- base
- usuario
- contraseña

#### `lib/Env.php`

- lectura simple de variables de entorno desde `.env`

#### `lib/Db.php`

- construccion de conexion mysqli centralizada
- charset y opciones comunes

#### `lib/Session.php`

- iniciar sesion
- leer y escribir datos de sesion
- regenerar id al autenticar
- destruir sesion en logout

#### `lib/Auth.php`

- `attemptLogin($usuario, $password)`
- `check()`
- `user()`
- `id()`
- `setUbicacion($ubicacion)`
- `ubicacion()`
- `logout()`
- `requireAuth()`

#### `lib/UserRepository.php`

- obtener usuario por `usuario`
- obtener usuario por `id`
- actualizar password
- guardar usuario nuevo
- editar usuario existente

## Cambio de base de datos

### Cambios obligatorios

```sql
ALTER TABLE Usuario
MODIFY password VARCHAR(255) NOT NULL;
```

### Cambios recomendados

Solo si no existen duplicados:

```sql
ALTER TABLE Usuario
ADD UNIQUE KEY uq_usuario (usuario);
```

Opcional util:

```sql
ALTER TABLE Usuario
ADD COLUMN updated_at DATETIME NULL;
```

## Fases de implementacion

## Fase 1. Configuracion central y `.env`

### Objetivo

Sacar credenciales del codigo y unificar acceso a configuracion.

### Archivos nuevos

- `.env.example`
- `bootstrap/app.php`
- `config/app.php`
- `config/database.php`
- `lib/Env.php`
- `lib/Db.php`

### Archivos a modificar

- `dbcontroller.php`
- `reportes/dbcontroller.php`
- `backend-search.php`

### Modificaciones detalladas

#### `dbcontroller.php`

- quitar host, usuario, password y base hardcodeados
- reutilizar la conexion creada por `lib/Db.php`
- conservar metodos actuales:
  - `runQuery`
  - `runInsert`
  - `numRows`
- preparar posibilidad de agregar consultas preparadas despues

#### `reportes/dbcontroller.php`

- dejar de usar credenciales propias
- usar la misma configuracion central

#### `backend-search.php`

- eliminar `mysqli_connect()` directo con credenciales embebidas
- usar la conexion comun

### Resultado esperado

- una sola fuente de configuracion
- menos riesgo de fugas de credenciales
- facilidad para mover local, QA y produccion

### Commit al terminar esta fase

Nombre de commit obligatorio:

`Arquitectura Mínima Nueva`

## Fase 2. Cambio de base de datos

### Objetivo

Preparar la tabla `Usuario` para soportar hashes bcrypt.

### Cambios

- ampliar `Usuario.password` a `VARCHAR(255)`
- revisar si `usuario` puede ser unico

### Resultado esperado

- tabla compatible con `password_hash()`
- sin truncamiento de hashes

### Commit al terminar esta fase

Nombre de commit obligatorio:

`Cambio de Base de Datos`

## Fase 3. Login seguro con migracion gradual

### Objetivo

Dejar de autenticar por texto plano sin romper accesos existentes.

### Archivo principal

- `index.php`

### Modificaciones detalladas

#### `index.php`

- reemplazar consulta:
  - de `SELECT * FROM Usuario where usuario='$user' and password='$password'`
  - a consulta preparada por `usuario`
- validar `activo`
- detectar si la contraseña guardada ya es hash bcrypt
- si es hash:
  - usar `password_verify($passwordIngresada, $hash)`
- si no es hash:
  - comparar texto plano
  - si coincide:
    - actualizar inmediatamente con `password_hash($passwordIngresada, PASSWORD_BCRYPT)`
- regenerar session id al login exitoso
- crear sesion del usuario autenticado
- redirigir a `ubicacion.php` sin pasar usuario por query string

### Compatibilidad con usuarios existentes

- si el usuario tiene contraseña en texto plano y el login es correcto:
  - convertir automaticamente a bcrypt
  - guardar el hash
- en logins posteriores:
  - usar solo `password_verify`

### Limpieza obligatoria en `index.php`

- no volver a imprimir contraseña en el input
- eliminar envio de contraseña por correo
- si se conserva la ayuda, solo enviar un mensaje generico sin password

### Resultado esperado

- usuarios actuales siguen entrando
- las contraseñas viejas se migran solas
- el sistema deja de depender de texto plano

## Fase 4. Sesiones en ubicacion, menu y opcion

### Objetivo

Sustituir el flujo base de identidad por `$_SESSION`.

### Archivos a modificar

- `ubicacion.php`
- `ubicacion1.php` si sigue usandose
- `menu.php`
- `opc.php`

### Modificaciones detalladas

#### `ubicacion.php`

- dejar de leer `$_GET['usuario']`
- tomar usuario autenticado desde `Auth::user()`
- leer ubicaciones autorizadas desde sesion o BD
- guardar `ubicacion_actual` en sesion al confirmar

#### `menu.php`

- requerir usuario autenticado
- leer `usuario`, `nombre`, `tipo` desde sesion
- leer `ubicacion_actual` desde sesion
- dejar de depender de `$_POST['user']` y `$_POST['ubicacion']`

#### `opc.php`

- requerir sesion activa
- resolver opcion con usuario de sesion
- dejar de confiar en hidden fields para identidad

### Resultado esperado

- la identidad deja de depender del cliente
- el flujo base queda protegido

## Fase 5. Cambio de contraseña seguro

### Objetivo

Eliminar la exposicion de contraseñas y guardar siempre bcrypt.

### Archivo a modificar

- `contrasena.php`

### Modificaciones detalladas

- no consultar ni mostrar la contraseña actual en el formulario
- cambiar el formulario para capturar:
  - `password_actual`
  - `password_nueva`
  - `password_confirmacion`
- validar:
  - usuario autenticado
  - contraseña actual correcta
  - nueva y confirmacion coinciden
  - longitud minima razonable
- guardar con:
  - `password_hash($passwordNueva, PASSWORD_BCRYPT)`

### Compatibilidad

- si la contraseña actual almacenada aun esta en texto plano:
  - permitir validarla una sola vez
  - reescribirla ya en hash

### Resultado esperado

- no se muestra password en UI
- no se guarda password en texto plano

## Fase 6. CRUD basico de usuarios

### Objetivo

Agregar alta y edicion de usuarios sin reestructurar todo el sistema.

### Archivos nuevos

- `usuarios.php`
- `usuario_form.php`
- `usuario_guardar.php`
- `usuario_eliminar.php` opcional
- `lib/UserRepository.php`

### Funcionalidad

#### `usuarios.php`

- listado simple
- usuario
- nombre
- tipo
- ubicacion
- activo
- crear
- editar

#### `usuario_form.php`

- alta y edicion
- campos:
  - usuario
  - nombre
  - tipo
  - ubicacion
  - direccion
  - gerencia
  - activo
  - contraseña
  - confirmacion

#### `usuario_guardar.php`

- alta:
  - contraseña obligatoria
  - guardar bcrypt
- edicion:
  - si contraseña vacia, conservar la existente
  - si hay nueva contraseña, guardar bcrypt

### Reglas de seguridad

- nunca mostrar contraseñas existentes
- nunca devolver contraseñas en JSON o respuestas
- acceso restringido al perfil definido como administrador

## Fase 7. Sustitucion gradual de `hidden fields` por sesion

### Objetivo

Reducir manipulacion de identidad sin reescribir toda la aplicacion de golpe.

### Primera tanda de archivos a modificar

- `registro.php`
- `nva_verif.php`
- `verif.php`
- `documentos.php`
- `consulta_documentos.php`
- `comprobar_datos.php`
- `guardar.php`
- `guardar_v.php`
- `guardar_doc.php`
- `guardar_comp.php`
- `guardar_mod.php`
- `edicion.php`
- `modificacion.php`

### Modificaciones detalladas

- leer `user` desde sesion
- leer `ubicacion` desde sesion
- si no hay sesion:
  - redirigir a login
- mantener temporalmente algunos hidden fields solo para no romper formularios
- no confiar en valores que vengan del navegador si contradicen la sesion

### Resultado esperado

- menor riesgo de suplantacion por cliente
- menor dependencia de `hidden fields`

## Fase 8. Mitigacion de SQL injection en puntos criticos

### Prioridad alta

- `index.php`
- `contrasena.php`
- `ubicacion.php`
- `ubicacion1.php`
- `menu.php`
- `opc.php`
- `usuario_guardar.php`
- endpoints activos relacionados con usuario o login

### Acciones

- usar consultas preparadas
- validar tipos y whitelists
- evitar `SELECT *` cuando no sea necesario

### Prioridad media

- reportes legacy no migrados
- consultas secundarias de apoyo

## Fase 9. Limpieza de exposicion de datos sensibles

### Acciones

- eliminar envio de password por correo
- quitar cualquier render de password existente
- evitar respuestas JSON con datos sensibles
- evitar trazas o logs que expongan credenciales

## Archivos que cambian en esta fase 1

### Nuevos

- `.env.example`
- `bootstrap/app.php`
- `config/app.php`
- `config/database.php`
- `lib/Env.php`
- `lib/Db.php`
- `lib/Session.php`
- `lib/Auth.php`
- `lib/UserRepository.php`
- `logout.php`
- `usuarios.php`
- `usuario_form.php`
- `usuario_guardar.php`

### Modificados

- `dbcontroller.php`
- `index.php`
- `ubicacion.php`
- `ubicacion1.php` si sigue activo
- `menu.php`
- `opc.php`
- `contrasena.php`
- `backend-search.php`
- `reportes/dbcontroller.php`
- `registro.php`
- `nva_verif.php`
- `verif.php`
- `documentos.php`
- `consulta_documentos.php`
- `comprobar_datos.php`
- `guardar.php`
- `guardar_v.php`
- `guardar_doc.php`
- `guardar_comp.php`
- `guardar_mod.php`
- `edicion.php`
- `modificacion.php`

## Orden obligatorio de implementacion

1. Arquitectura minima nueva
2. Cambio de base de datos
3. Login seguro con migracion gradual
4. Sesiones en ubicacion, menu y opcion
5. Cambio de contraseña seguro
6. CRUD basico de usuarios
7. Sustitucion gradual de hidden fields por sesion
8. Mitigacion de SQL injection en puntos criticos
9. Limpieza de exposicion de datos sensibles

## Criterios de aceptacion

### Login

- un usuario legacy puede iniciar sesion
- si su password era texto plano y entra correctamente, queda hasheada
- un usuario con hash bcrypt valida con `password_verify`
- no se imprime la contraseña ingresada

### Sesiones

- no se puede entrar a `menu.php` sin login
- la ubicacion seleccionada queda en sesion
- el flujo principal funciona sin depender de `hidden user/ubicacion`

### Cambio de contraseña

- no muestra password actual
- valida password actual
- guarda bcrypt

### Usuarios

- alta guarda bcrypt
- edicion sin password conserva hash actual
- edicion con password nueva reemplaza hash
- nunca se devuelve password en respuestas

### Seguridad minima

- no se envian passwords por correo
- auth y usuarios usan consultas preparadas
- credenciales de base ya no estan regadas en archivos activos

## Vulnerabilidades prioritarias a corregir

### Criticas

- passwords en texto plano
- passwords visibles en formularios
- passwords enviadas por correo
- autenticacion sin sesion
- identidad pasada por `hidden fields`
- SQL injection en login y usuarios
- credenciales hardcodeadas

### De prioridad media

- consultas legacy en reportes
- falta de limpieza total de `hidden fields` en todos los formularios
- ausencia de normalizacion de base de datos

## Fuera de alcance en esta fase

- reescribir toda la aplicacion
- normalizar todas las tablas
- migrar a framework
- rehacer todos los formularios desde cero
- corregir toda la deuda historica del sistema

## Estimacion de esfuerzo

- Fase 1 y 2: 1 dia
- Fase 3 y 4: 1 a 1.5 dias
- Fase 5: 0.5 dia
- Fase 6: 1 dia
- Fase 7, 8 y 9: 1 a 1.5 dias

Estimacion total:

- 4 a 5 dias de trabajo cuidadoso

## Instruccion permanente

Mientras esta planificacion siga vigente:

- cualquier cambio debe alinearse con este documento
- si aparece una duda, se revisa aqui antes de modificar
- no se agregaran cambios de arquitectura fuera de este alcance sin acuerdo explicito
