<?php
class User {
    // Koneksi database dan nama tabel
    private $conn;
    private $table_name = "users";

    // Properti objek
    public $id;
    public $username;
    public $password;
    public $is_admin;

    // Konstruktor dengan koneksi database
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Metode untuk memeriksa login pengguna (admin).
     * @return bool
     */
    public function login() {
        // Query untuk mencari user berdasarkan username
        $query = "SELECT id, username, password, is_admin FROM " . $this->table_name . " WHERE username = ? LIMIT 0,1";

        // Menyiapkan statement
        $stmt = $this->conn->prepare($query);

        // Membersihkan data username
        $this->username = htmlspecialchars(strip_tags($this->username));

        // Mengikat username ke parameter
        $stmt->bindParam(1, $this->username);

        // Menjalankan query
        $stmt->execute();

        // Mengambil baris data
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Jika user ditemukan
        if ($row) {
            // Memverifikasi password
            if (password_verify($this->password, $row['password'])) {
                // Jika password cocok, isi properti objek
                $this->id = $row['id'];
                $this->is_admin = $row['is_admin'];
                return true;
            }
        }
        
        return false;
    }
}
?>