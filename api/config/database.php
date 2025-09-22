<?php
class Database {
    // Properti koneksi database
    private $host = 'localhost';
    private $db_name = 'cinematox1903'; // Ganti dengan nama database Anda
    private $username = 'root'; // Ganti dengan username database Anda
    private $password = ''; // Ganti dengan password database Anda
    public $conn;

    /**
     * Metode untuk mendapatkan koneksi database
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;

        try {
            // Membuat objek PDO untuk koneksi
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // Mengatur encoding karakter
            $this->conn->exec("set names utf8");
            
            // Mengatur mode error agar PDO memunculkan exception
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>