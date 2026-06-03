<?php

require_once __DIR__ . '/mysql_compat.php';
require_once __DIR__ . '/../bootstrap/app.php';

class DBController
{
    private $conn;

    function __construct()
    {
        $this->conn = Db::connection();
    }

    function connectDB()
    {
        return Db::connection();
    }

    function selectDB($conn)
    {
        $config = require BASE_PATH . '/config/database.php';
        mysqli_select_db($conn, $config['database']);
    }

    function runQuery($query)
    {
        $result = mysqli_query($this->conn, $query);
        if ($result === false) {
            die("Query error: " . mysqli_error($this->conn));
        }

        $resultset = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $resultset[] = $row;
        }
        mysqli_free_result($result);

        return $resultset;
    }

    function runInsert($query)
    {
        $result = mysqli_query($this->conn, $query);
        if ($result === false) {
            die("Insert error: " . mysqli_error($this->conn));
        }
        return mysqli_insert_id($this->conn);
    }

    function numRows($query)
    {
        $result = mysqli_query($this->conn, $query);
        if ($result === false) {
            die("Count error: " . mysqli_error($this->conn));
        }
        $rowcount = mysqli_num_rows($result);
        mysqli_free_result($result);
        return $rowcount;
    }
}

function extraecampos($tabla, $iniciar)
{
    $db_handle = new DBController();
    $q_cols = "SHOW COLUMNS FROM $tabla";
    $r_cols = $db_handle->runQuery($q_cols);
    $num_cols = $db_handle->numRows($q_cols);

    $col = [];
    for ($i = $iniciar; $i < $num_cols; $i++) {
        $col[] = $r_cols[$i]['Field'];
    }

    return $col;
}

function valores(array $campos, $post)
{
    $values = [];
    foreach ($campos as $campo) {
        $values[] = isset($post[$campo]) ? $post[$campo] : '';
    }
    return $values;
}
