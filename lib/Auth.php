<?php

class Auth
{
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

        if (!$user || (string) $user['activo'] !== '1') {
            return null;
        }

        $stored = (string) $user['password'];
        $verified = password_verify($password, $stored);

        if (!$verified && hash_equals($stored, $password)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $repository->updatePassword((int) $user['id_Usuario'], $hash);
            $user['password'] = $hash;
            $verified = true;
        }

        if (!$verified) {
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

    public static function logout(): void
    {
        Session::destroy();
    }
}

