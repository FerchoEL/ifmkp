<?php

class UserRepository
{
    public function findByUsername(string $username): ?array
    {
        $conn = Db::connection();
        $stmt = mysqli_prepare($conn, 'SELECT `id_Usuario`, `usuario`, `password`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo` FROM `Usuario` WHERE `usuario` = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $conn = Db::connection();
        $stmt = mysqli_prepare($conn, 'SELECT `id_Usuario`, `usuario`, `password`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo` FROM `Usuario` WHERE `id_Usuario` = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        return $user ?: null;
    }

    public function updatePassword(int $id, string $hash): bool
    {
        $conn = Db::connection();
        $stmt = mysqli_prepare($conn, 'UPDATE `Usuario` SET `password` = ? WHERE `id_Usuario` = ?');
        mysqli_stmt_bind_param($stmt, 'si', $hash, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }
}
