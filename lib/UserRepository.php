<?php

class UserRepository
{
    private const TABLE_CANDIDATES = ['Usuario', 'USUARIO', 'usuario'];
    private const SELECT_COLUMNS = '`id_Usuario`, `usuario`, `password`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo`';
    private const PUBLIC_SELECT_COLUMNS = '`id_Usuario`, `usuario`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo`';

    private ?string $tableName = null;

    public function findAll(): array
    {
        $conn = Db::connection();
        $table = $this->resolveTable();
        if ($table === null) {
            return [];
        }

        $stmt = mysqli_prepare($conn, 'SELECT ' . self::PUBLIC_SELECT_COLUMNS . ' FROM `' . $table . '` ORDER BY `usuario` ASC');
        if (!$stmt) {
            return [];
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
        mysqli_stmt_close($stmt);

        return $rows;
    }

    public function findByUsername(string $username): ?array
    {
        $conn = Db::connection();
        $table = $this->resolveTable();
        if ($table === null) {
            return null;
        }

        $stmt = mysqli_prepare($conn, 'SELECT ' . self::SELECT_COLUMNS . ' FROM `' . $table . '` WHERE `usuario` = ? LIMIT 1');
        if (!$stmt) {
            return null;
        }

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
        $table = $this->resolveTable();
        if ($table === null) {
            return null;
        }

        $stmt = mysqli_prepare($conn, 'SELECT ' . self::SELECT_COLUMNS . ' FROM `' . $table . '` WHERE `id_Usuario` = ? LIMIT 1');
        if (!$stmt) {
            return null;
        }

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
        $table = $this->resolveTable();
        if ($table === null) {
            return false;
        }

        $stmt = mysqli_prepare($conn, 'UPDATE `' . $table . '` SET `password` = ? WHERE `id_Usuario` = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'si', $hash, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return (bool) $ok;
    }

    public function existsByUsername(string $username, ?int $excludeId = null): bool
    {
        $conn = Db::connection();
        $table = $this->resolveTable();
        if ($table === null) {
            return false;
        }

        if ($excludeId === null) {
            $stmt = mysqli_prepare($conn, 'SELECT `id_Usuario` FROM `' . $table . '` WHERE `usuario` = ? LIMIT 1');
            if (!$stmt) {
                return false;
            }

            mysqli_stmt_bind_param($stmt, 's', $username);
        } else {
            $stmt = mysqli_prepare($conn, 'SELECT `id_Usuario` FROM `' . $table . '` WHERE `usuario` = ? AND `id_Usuario` <> ? LIMIT 1');
            if (!$stmt) {
                return false;
            }

            mysqli_stmt_bind_param($stmt, 'si', $username, $excludeId);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $exists = $result ? (mysqli_fetch_assoc($result) !== null) : false;
        mysqli_stmt_close($stmt);

        return $exists;
    }

    public function save(array $user): ?int
    {
        $conn = Db::connection();
        $table = $this->resolveTable();
        if ($table === null) {
            return null;
        }

        $id = isset($user['id_Usuario']) ? (int) $user['id_Usuario'] : 0;
        $fields = [
            'usuario' => (string) ($user['usuario'] ?? ''),
            'password' => (string) ($user['password'] ?? ''),
            'nombre' => (string) ($user['nombre'] ?? ''),
            'tipo' => (string) ($user['tipo'] ?? ''),
            'ubicacion' => (string) ($user['ubicacion'] ?? ''),
            'direccion' => (string) ($user['direccion'] ?? ''),
            'gerencia' => (string) ($user['gerencia'] ?? ''),
            'activo' => (string) ($user['activo'] ?? ''),
        ];

        if ($id > 0) {
            $stmt = mysqli_prepare($conn, 'UPDATE `' . $table . '` SET `usuario` = ?, `password` = ?, `nombre` = ?, `tipo` = ?, `ubicacion` = ?, `direccion` = ?, `gerencia` = ?, `activo` = ? WHERE `id_Usuario` = ?');
            if (!$stmt) {
                return null;
            }

            mysqli_stmt_bind_param(
                $stmt,
                'ssssssssi',
                $fields['usuario'],
                $fields['password'],
                $fields['nombre'],
                $fields['tipo'],
                $fields['ubicacion'],
                $fields['direccion'],
                $fields['gerencia'],
                $fields['activo'],
                $id
            );

            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                return $id;
            }

            return null;
        }

        $stmt = mysqli_prepare($conn, 'INSERT INTO `' . $table . '` (`usuario`, `password`, `nombre`, `tipo`, `ubicacion`, `direccion`, `gerencia`, `activo`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        if (!$stmt) {
            return null;
        }

        mysqli_stmt_bind_param(
            $stmt,
            'ssssssss',
            $fields['usuario'],
            $fields['password'],
            $fields['nombre'],
            $fields['tipo'],
            $fields['ubicacion'],
            $fields['direccion'],
            $fields['gerencia'],
            $fields['activo']
        );

        $ok = mysqli_stmt_execute($stmt);
        $insertId = $ok ? (int) mysqli_insert_id($conn) : 0;
        mysqli_stmt_close($stmt);

        return $ok ? ($insertId > 0 ? $insertId : null) : null;
    }

    public function deleteById(int $id): bool
    {
        $conn = Db::connection();
        $table = $this->resolveTable();
        if ($table === null) {
            return false;
        }

        $stmt = mysqli_prepare($conn, 'DELETE FROM `' . $table . '` WHERE `id_Usuario` = ?');
        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return (bool) $ok;
    }

    private function resolveTable(): ?string
    {
        if ($this->tableName !== null) {
            return $this->tableName;
        }

        $conn = Db::connection();
        foreach (self::TABLE_CANDIDATES as $table) {
            $safeTable = mysqli_real_escape_string($conn, $table);
            $result = mysqli_query($conn, "SHOW TABLES LIKE '" . $safeTable . "'");
            if ($result && mysqli_num_rows($result) > 0) {
                $this->tableName = $table;
                return $this->tableName;
            }
        }

        return null;
    }
}
