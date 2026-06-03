<?php

if (!function_exists('mysql_connect')) {
    $GLOBALS['mysql_compat_connection'] = null;

    function mysql_connect($host = null, $username = null, $password = null)
    {
        require_once __DIR__ . '/../bootstrap/app.php';

        if ($username === 'kpcertif_verific') {
            $config = require BASE_PATH . '/config/database.php';
            $username = $config['username'];
            $password = $config['password'];
            $host = $config['host'];
        }
        $conn = mysqli_connect($host, $username, $password);
        if ($conn) {
            mysqli_set_charset($conn, 'utf8');
            $GLOBALS['mysql_compat_connection'] = $conn;
        }
        return $conn;
    }

    function mysql_select_db($database_name, $link_identifier = null)
    {
        require_once __DIR__ . '/../bootstrap/app.php';

        if ($database_name === 'kpcertif_verificacion') {
            $config = require BASE_PATH . '/config/database.php';
            $database_name = $config['database'];
        }
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        return $conn ? mysqli_select_db($conn, $database_name) : false;
    }

    function mysql_query($query, $link_identifier = null)
    {
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        return $conn ? mysqli_query($conn, $query) : false;
    }

    function mysql_fetch_assoc($result)
    {
        return mysqli_fetch_assoc($result);
    }

    function mysql_fetch_row($result)
    {
        return mysqli_fetch_row($result);
    }

    function mysql_num_rows($result)
    {
        return mysqli_num_rows($result);
    }

    function mysql_num_fields($result)
    {
        return mysqli_num_fields($result);
    }

    function mysql_field_name($result, $field_offset)
    {
        $fields = mysqli_fetch_fields($result);
        return isset($fields[$field_offset]) ? $fields[$field_offset]->name : false;
    }

    function mysql_insert_id($link_identifier = null)
    {
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        return $conn ? mysqli_insert_id($conn) : false;
    }

    function mysql_error($link_identifier = null)
    {
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        return $conn ? mysqli_error($conn) : 'No active MySQL connection';
    }

    function mysql_errno($link_identifier = null)
    {
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        return $conn ? mysqli_errno($conn) : 0;
    }

    function mysql_set_charset($charset, $link_identifier = null)
    {
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        return $conn ? mysqli_set_charset($conn, $charset) : false;
    }

    function mysql_close($link_identifier = null)
    {
        $conn = $link_identifier ?: ($GLOBALS['mysql_compat_connection'] ?? null);
        if (!$conn) {
            return false;
        }
        if (($GLOBALS['mysql_compat_connection'] ?? null) === $conn) {
            $GLOBALS['mysql_compat_connection'] = null;
        }
        return mysqli_close($conn);
    }
}
