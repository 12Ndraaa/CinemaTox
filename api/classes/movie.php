<?php
class Movie {
    // Koneksi database dan nama tabel
    private $conn;
    private $table_name = "movies";

    // Properti objek
    public $id;
    public $title;
    public $poster_url;
    public $description;
    public $duration;
    public $rating;
    public $price;

    // Konstruktor dengan koneksi database
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Metode untuk mengambil semua data film.
     * Digunakan untuk halaman user dan admin.
     * @return PDOStatement
     */
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Metode untuk mengambil data satu film berdasarkan ID.
     * @param int $id ID film
     * @return bool
     */
    public function readSingle($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->title = $row['title'];
            $this->poster_url = $row['poster_url'];
            $this->description = $row['description'];
            $this->duration = $row['duration'];
            $this->rating = $row['rating'];
            $this->price = $row['price'];
            return true;
        }
        return false;
    }

    /**
     * Metode untuk menambah film baru (hanya untuk admin).
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET 
                  title=:title, poster_url=:poster_url, description=:description, 
                  duration=:duration, rating=:rating, price=:price";
        $stmt = $this->conn->prepare($query);

        // Membersihkan data
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->poster_url = htmlspecialchars(strip_tags($this->poster_url));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->duration = htmlspecialchars(strip_tags($this->duration));
        $this->rating = htmlspecialchars(strip_tags($this->rating));
        $this->price = htmlspecialchars(strip_tags($this->price));

        // Mengikat nilai
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":poster_url", $this->poster_url);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":duration", $this->duration);
        $stmt->bindParam(":rating", $this->rating);
        $stmt->bindParam(":price", $this->price);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Metode untuk memperbarui film (hanya untuk admin).
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET 
                  title=:title, poster_url=:poster_url, description=:description, 
                  duration=:duration, rating=:rating, price=:price 
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        // Membersihkan data
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->poster_url = htmlspecialchars(strip_tags($this->poster_url));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->duration = htmlspecialchars(strip_tags($this->duration));
        $this->rating = htmlspecialchars(strip_tags($this->rating));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Mengikat nilai
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":poster_url", $this->poster_url);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":duration", $this->duration);
        $stmt->bindParam(":rating", $this->rating);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Metode untuk menghapus film (hanya untuk admin).
     * @return bool
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
