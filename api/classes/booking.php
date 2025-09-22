<?php
class Booking {
    // Koneksi database dan nama tabel
    private $conn;
    private $table_name = "bookings";

    // Properti objek
    public $id;
    public $movie_id;
    public $show_date;
    public $show_time;
    public $seats_selected;
    public $customer_name;
    public $payment_method;

    // Konstruktor dengan koneksi database
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Metode untuk membuat pemesanan baru (digunakan oleh user).
     * @return bool
     */
    public function create() {
        // Query untuk menambah pemesanan baru
        $query = "INSERT INTO " . $this->table_name . " 
                  SET movie_id=:movie_id, show_date=:show_date, show_time=:show_time, 
                      seats_selected=:seats_selected, customer_name=:customer_name, 
                      payment_method=:payment_method";

        // Menyiapkan statement
        $stmt = $this->conn->prepare($query);

        // Membersihkan data
        $this->movie_id = htmlspecialchars(strip_tags($this->movie_id));
        $this->show_date = htmlspecialchars(strip_tags($this->show_date));
        $this->show_time = htmlspecialchars(strip_tags($this->show_time));
        $this->seats_selected = htmlspecialchars(strip_tags($this->seats_selected));
        $this->customer_name = htmlspecialchars(strip_tags($this->customer_name));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));

        // Mengikat nilai
        $stmt->bindParam(":movie_id", $this->movie_id);
        $stmt->bindParam(":show_date", $this->show_date);
        $stmt->bindParam(":show_time", $this->show_time);
        $stmt->bindParam(":seats_selected", $this->seats_selected);
        $stmt->bindParam(":customer_name", $this->customer_name);
        $stmt->bindParam(":payment_method", $this->payment_method);

        // Menjalankan query
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * Metode untuk mengambil semua data pemesanan (hanya untuk admin).
     * @return PDOStatement
     */
    public function read() {
        // Query untuk mengambil semua pemesanan dengan informasi film
        $query = "SELECT b.*, m.title AS movie_title 
                  FROM " . $this->table_name . " b
                  LEFT JOIN movies m ON b.movie_id = m.id 
                  ORDER BY b.created_at DESC";

        // Menyiapkan statement query
        $stmt = $this->conn->prepare($query);

        // Menjalankan query
        $stmt->execute();

        return $stmt;
    }
}
?>