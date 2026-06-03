<?php
require_once __DIR__ . '/bootstrap/app.php';

class DBController {
    private $conn;

    function __construct() {
        $this->conn = Db::connection();
    }

    public function getConnection() {
        return $this->conn;
    }

    // SELECT que regresa arreglo de filas asociativas
    public function runQuery($query) {
        $result = mysqli_query($this->conn, $query);
        if ($result === false) {
            die("Query error: " . mysqli_error($this->conn));
        }

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);

        return $rows;
    }

    // INSERT / UPDATE / DELETE que regresa el último ID insertado
    public function runInsert($query) {
        $ok = mysqli_query($this->conn, $query);
        if ($ok === false) {
            die("Insert error: " . mysqli_error($this->conn));
        }
        return mysqli_insert_id($this->conn);
    }

    public function runExecute($query) {
        $ok = mysqli_query($this->conn, $query);
        if ($ok === false) {
            die("Query error: " . mysqli_error($this->conn));
        }
        return $ok;
    }

    // Devuelve el número de filas
    public function numRows($query) {
        $result = mysqli_query($this->conn, $query);
        if ($result === false) {
            die("Count error: " . mysqli_error($this->conn));
        }
        $n = mysqli_num_rows($result);
        mysqli_free_result($result);
        return $n;
    }
}
?>
