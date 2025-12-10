<?php
    include'config.php';
?>

<?php
class Database {
    private $conn;
    public function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8");
    }

    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $this->bindParams($stmt, $params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    public function execute($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $this->bindParams($stmt, $params);
        }
        return $stmt->execute();
    }

    // Hàm bind tham số động
    private function bindParams($stmt, $params) {
        $types = str_repeat('s', count($params)); // tất cả dạng string, có thể sửa sau
        $stmt->bind_param($types, ...$params);
    }

    public function close() {
        $this->conn->close();
    }
}
?>
