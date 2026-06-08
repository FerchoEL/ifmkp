<?php

class Auth
{
    public static function verifyPassword(string $plainPassword, ?string $storedPassword): bool
    {
        $storedPassword = self::normalizeStoredPassword($storedPassword);

        if ($plainPassword === '' || $storedPassword === '') {
            return false;
        }

        if (self::isHashedPassword($storedPassword)) {
            return password_verify($plainPassword, $storedPassword);
        }

        if (!hash_equals($storedPassword, $plainPassword)) {
            return false;
        }

        return true;
    }

    public static function verifyPasswordAndMigrate(string $plainPassword, ?string $storedPassword, UserRepository $repository, int $userId): bool
    {
        $storedPassword = self::normalizeStoredPassword($storedPassword);

        if ($plainPassword === '' || $storedPassword === '') {
            return false;
        }

        if (self::isHashedPassword($storedPassword)) {
            return password_verify($plainPassword, $storedPassword);
        }

        if (!hash_equals($storedPassword, $plainPassword)) {
            return false;
        }

        $hash = password_hash($plainPassword, PASSWORD_BCRYPT);
        if (is_string($hash) && $hash !== '') {
            if (!$repository->updatePassword($userId, $hash)) {
                error_log('Auth: no fue posible migrar la contraseña legacy del usuario ID ' . $userId . '.');
            }
        } else {
            error_log('Auth: no fue posible generar un hash bcrypt para el usuario ID ' . $userId . '.');
        }

        return true;
    }

    public static function check(): bool
    {
        return Session::get('auth.user_id') !== null;
    }

    public static function id(): ?int
    {
        $id = Session::get('auth.user_id');
        return $id === null ? null : (int) $id;
    }

    public static function user(): ?array
    {
        return Session::get('auth.user');
    }

    public static function setUser(array $user): void
    {
        Session::put('auth.user_id', (int) $user['id_Usuario']);
        Session::put('auth.user', [
            'id_Usuario' => (int) $user['id_Usuario'],
            'usuario' => $user['usuario'],
            'nombre' => $user['nombre'],
            'tipo' => $user['tipo'],
            'ubicacion' => $user['ubicacion'],
            'direccion' => $user['direccion'],
            'gerencia' => $user['gerencia'],
            'activo' => $user['activo'],
        ]);
    }

    public static function attemptLogin(string $username, string $password): ?array
    {
        $repository = new UserRepository();
        $user = $repository->findByUsername($username);

        if (!$user) {
            error_log('Auth: usuario no encontrado o tabla incompatible para el login.');
            return null;
        }

        if (!self::isActiveUser($user['activo'] ?? null)) {
            error_log('Auth: usuario encontrado pero marcado como inactivo.');
            return null;
        }

        $stored = $user['password'] ?? null;
        $verified = self::verifyPasswordAndMigrate(
            $password,
            is_string($stored) ? $stored : null,
            $repository,
            (int) $user['id_Usuario']
        );

        if (!$verified) {
            error_log('Auth: contraseña incorrecta para el usuario "' . $username . '".');
            return null;
        }

        Session::regenerate();
        self::setUser($user);

        return $user;
    }

    public static function setUbicacion(string $ubicacion): void
    {
        Session::put('auth.ubicacion_actual', $ubicacion);
    }

    public static function ubicacion(): ?string
    {
        $ubicacion = Session::get('auth.ubicacion_actual');
        return $ubicacion === null ? null : (string) $ubicacion;
    }

    public static function requireAuth(): void
    {
        if (self::check()) {
            return;
        }

        header('Location: index.php');
        exit;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        if (!is_array($user)) {
            return false;
        }

        $tipo = trim((string) ($user['tipo'] ?? ''));
        if ($tipo === '0') {
            return true;
        }

        $normalized = strtolower($tipo);

        return in_array($normalized, ['admin', 'administrador', 'administrator', 'root', 'superadmin', 'super usuario', 'superusuario'], true);
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();

        if (self::isAdmin()) {
            return;
        }

        http_response_code(403);
        echo 'Acceso restringido.';
        exit;
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    private static function normalizeStoredPassword(?string $storedPassword): string
    {
        return is_string($storedPassword) ? $storedPassword : '';
    }

    private static function isHashedPassword(string $storedPassword): bool
    {
        if ($storedPassword === '') {
            return false;
        }

        $info = password_get_info($storedPassword);
        if (($info['algo'] ?? 0) !== 0) {
            return true;
        }

        if (preg_match('/^\$2[aby]\$\d{2}\$/', $storedPassword) === 1) {
            error_log('Auth: la contraseña almacenada parece un hash bcrypt truncado o inválido.');
        }

        return false;
    }

    private static function isActiveUser($value): bool
    {
        if ($value === null) {
            return false;
        }

        if (is_bool($value)) {
            return $value;
        }

        $normalized = strtoupper(trim((string) $value));

        return in_array($normalized, ['1', 'SI', 'SÍ', 'TRUE', 'ACTIVO', 'A', 'Y', 'YES'], true);
    }
}
