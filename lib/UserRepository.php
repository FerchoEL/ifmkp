<?php

class UserRepository
{
    private const TABLE_CANDIDATES = ['Usuario', 'USUARIO', 'usuario'];

    public function findByUsername(string $username): ?array
    {
        $conn = Db::connection();
        foreach (self::TABLE_CANDIDATES as $table) {
            $stmt = mysqli_prepare($conn, 'SELECT `id_Usuario`, `usuario`, `password`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo` FROM `' . $table . '` WHERE `usuario` = ? LIMIT 1');
            if (!$stmt) {
                continue;
            }

            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $user = $result ? mysqli_fetch_assoc($result) : null;
            mysqli_stmt_close($stmt);

            if ($user) {
                return $user;
            }
        }

        return null;
    }

    public function findById(int $id): ?array
    {
        $conn = Db::connection();
        foreach (self::TABLE_CANDIDATES as $table) {
            $stmt = mysqli_prepare($conn, 'SELECT `id_Usuario`, `usuario`, `password`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo` FROM `' . $table . '` WHERE `id_Usuario` = ? LIMIT 1');
            if (!$stmt) {
                continue;
            }

            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $user = $result ? mysqli_fetch_assoc($result) : null;
            mysqli_stmt_close($stmt);

            if ($user) {
                return $user;
            }
        }

        return null;
    }

    public function updatePassword(int $id, string $hash): bool
    {
        $conn = Db::connection();
        foreach (self::TABLE_CANDIDATES as $table) {
            $stmt = mysqli_prepare($conn, 'UPDATE `' . $table . '` SET `password` = ? WHERE `id_Usuario` = ?');
            if (!$stmt) {
                continue;
            }

            mysqli_stmt_bind_param($stmt, 'si', $hash, $id);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                return true;
            }
        }

        return false;
    }
}
