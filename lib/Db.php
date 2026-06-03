<?php

class Db
{
    private static ?mysqli $connection = null;

    public static function connection(): mysqli
    {
        if (self::$connection instanceof mysqli) {
            return self::$connection;
        }

        $config = require BASE_PATH . '/config/database.php';
        $conn = mysqli_connect(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            (int) $config['port']
        );

        if (!$conn) {
            die('DB connect error: ' . mysqli_connect_error());
        }

        mysqli_set_charset($conn, $config['charset']);
        mysqli_query($conn, "SET NAMES {$config['charset']} COLLATE {$config['collation']}");

        self::$connection = $conn;
        $GLOBALS['mysql_compat_connection'] = $conn;

        return self::$connection;
    }

    public static function escape(string $value): string
    {
        return mysqli_real_escape_string(self::connection(), $value);
    }
}

