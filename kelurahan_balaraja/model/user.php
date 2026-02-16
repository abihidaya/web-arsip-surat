<?php
class User {
    private $conn;
    private $table = "users"; // sesuaikan dengan nama tabel kamu

    public function __construct($db) {
        $this->conn = $db;
    }

    // Cek login
    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            return false; // username tidak ada
        }

        $user = $result->fetch_assoc();

        // cek password (pakai MD5 agar ringan)
        if ($user['password'] === md5($password)) {
            return $user;
        }

        return false;
    }
}
?>
