<?php
session_start();
require_once 'backend/db.php';

// Cek login admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: /CinemaTox/cinematox-auth/login.html");
    exit;
}

/* ---------------- Tambah kolom status jika belum ada ---------------- */
$conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS status ENUM('pending','confirmed','cancelled') DEFAULT 'pending'");

/* ---------------- Tambah Film ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addMovie'])) {
    $title    = $_POST['movieTitle'];
    $desc     = $_POST['movieDescription'];
    $duration = $_POST['movieDuration'];
    $rating   = $_POST['movieRating'];
    $price    = $_POST['moviePrice'];
    $genre    = $_POST['movieGenre'];

    $poster_url = '';
    if (isset($_FILES['moviePoster']) && $_FILES['moviePoster']['error'] == 0) {
        $targetDir = "assets/src/img/movie-posters/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["moviePoster"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["moviePoster"]["tmp_name"], $targetFile)) {
            $poster_url = $targetFile;
        }
    }

    $sql = "INSERT INTO movies (title, poster_url, description, duration, rating, price, genre) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdds", $title, $poster_url, $desc, $duration, $rating, $price, $genre);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

/* ---------------- Hapus Film ---------------- */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM movies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

/* ---------------- Hapus Booking ---------------- */
if (isset($_GET['deleteBooking'])) {
    $id = intval($_GET['deleteBooking']);
    $sql = "DELETE FROM bookings WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin.php#bookingsSection");
    exit;
}

/* ---------------- Update Booking ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateBooking'])) {
    $id       = intval($_POST['booking_id']);
    $movie_id = intval($_POST['movie_id']);
    $seat     = $_POST['seat'];
    $status   = $_POST['status'];

    $sql = "UPDATE bookings SET movie_id = ?, seat = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issi", $movie_id, $seat, $status, $id);
    $stmt->execute();
    header("Location: admin.php#bookingsSection");
    exit;
}

/* ---------------- Ambil Data Film ---------------- */
$movies = [];
$sql = "SELECT * FROM movies";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $movies[] = $row;
    }
}

/* ---------------- Ambil Data Pemesanan ---------------- */
$bookings = [];
$sql = "SELECT b.*, m.title AS movie_title 
        FROM bookings b 
        LEFT JOIN movies m ON b.movie_id = m.id";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinemaTox Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/src/style/admin.css">
    <style>
        html { scroll-behavior: smooth; }
    </style>
</head>
<body>
<div class="container-fluid admin-container">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
            <div class="position-sticky pt-3 d-flex flex-column" style="height: 100vh;">
                <h3 class="text-white text-center mb-4">Admin Panel</h3>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#dashboardSection">Dashboard</a>
                    </li>
                </ul>
                <div class="mt-auto p-3">
                    <a href="backend/api/auth/logout.php" class="btn btn-danger w-100">Logout</a>
                </div>
            </div>
        </nav>

        <!-- Main -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div id="dashboardSection" class="pt-4">
                <h1 class="h2">Dashboard</h1>

                <!-- Daftar Film -->
                <div id="moviesSection" class="mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Daftar Film</h3>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMovieModal">Tambah Film</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark table-striped">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Poster</th>
                                <th>Judul</th>
                                <th>Genre</th>
                                <th>Durasi</th>
                                <th>Rating</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($movies as $movie): ?>
                                <tr>
                                    <td><?= $movie['id']; ?></td>
                                    <td><?php if ($movie['poster_url']): ?>
                                            <img src="<?= htmlspecialchars($movie['poster_url']); ?>" style="width:60px">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($movie['title']); ?></td>
                                    <td><?= htmlspecialchars($movie['genre']); ?></td>
                                    <td><?= htmlspecialchars($movie['duration']); ?> min</td>
                                    <td><?= htmlspecialchars($movie['rating']); ?></td>
                                    <td>Rp <?= number_format($movie['price'],0,',','.'); ?></td>
                                    <td>
                                        <a href="admin.php?delete=<?= $movie['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus film ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Daftar Pemesanan -->
                <div id="bookingsSection" class="mt-5">
                    <h3>Daftar Pemesanan</h3>
                    <div class="table-responsive">
                        <table class="table table-dark table-striped">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>User ID</th>
                                <th>Film</th>
                                <th>Seat</th>
                                <th>Waktu Booking</th>
                                <th>Metode Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <form method="POST">
                                        <td><?= $booking['id']; ?></td>
                                        <td><?= $booking['user_id']; ?></td>
                                        <td>
                                            <select name="movie_id" class="form-select form-select-sm">
                                                <?php foreach ($movies as $movie): ?>
                                                    <option value="<?= $movie['id']; ?>" <?= ($booking['movie_id'] == $movie['id']) ? 'selected' : ''; ?>>
                                                        <?= htmlspecialchars($movie['title']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
    <div class="input-group">
        <input type="text" class="form-control form-control-sm" 
               id="selectedSeatInput<?= $booking['id']; ?>" 
               name="seat" 
               value="<?= htmlspecialchars($booking['seat']); ?>" 
               placeholder="Select seat" 
               readonly 
               required>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#seatSelectionModal<?= $booking['id']; ?>">
            Select Seat
        </button>
    </div>

    <!-- Modal Seat Selection -->
    <div class="modal fade" id="seatSelectionModal<?= $booking['id']; ?>" tabindex="-1" aria-labelledby="seatSelectionModalLabel<?= $booking['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-color: #2c2c2c; color: white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="seatSelectionModalLabel<?= $booking['id']; ?>">Select Your Seat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="seat-selection-container p-3 rounded" style="background-color: #3b3b3b;">
                        <div class="screen mb-3 text-center py-2 rounded" style="background-color: #666; font-weight: bold;">
                            SCREEN
                        </div>
                        <div class="seating-chart d-flex justify-content-center">
                            <div class="seat-map-wrapper p-3 rounded" style="background-color: #2c2c2c;">
                                <div class="seat-map d-flex flex-column align-items-center">
                                    <?php
                                    $rows = ['J','H','G','F','E','D','C','B','A'];
                                    foreach ($rows as $row) {
                                        echo '<div class="seat-row d-flex justify-content-center mb-2">';
                                        echo '<span class="row-label me-2">'.$row.'</span>';
                                        for ($i = 20; $i >= 1; $i--) {
                                            $seatId = $row.$i;
                                            $disabled = in_array($row, ['G','F','E']) ? 'not-available" disabled' : 'available';
                                            echo '<button type="button" class="seat-btn seat '.$disabled.' me-1" data-seat-id="'.$seatId.'">'.$seatId.'</button>';
                                        }
                                        echo '<span class="row-label ms-2">'.$row.'</span>';
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-sm confirmSeatBtn" data-input-id="selectedSeatInput<?= $booking['id']; ?>" data-bs-dismiss="modal">Confirm Selection</button>
                </div>
            </div>
        </div>
    </div>
</td>

                                        <td><?= $booking['booking_time']; ?></td>
                                        <td><?= htmlspecialchars($booking['payment_method']); ?></td>
                                        <td>
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="pending"   <?= ($booking['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="confirmed" <?= ($booking['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                                <option value="cancelled" <?= ($booking['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">
                                            <button type="submit" name="updateBooking" class="btn btn-primary btn-sm">Update</button>
                                            <a href="admin.php?deleteBooking=<?= $booking['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus booking ini?')">Hapus</a>
                                        </td>
                                    </form>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Tambah Film -->
            <div class="modal fade" id="addMovieModal" tabindex="-1" aria-labelledby="addMovieModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content bg-dark text-white">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addMovieModalLabel">Tambah Film Baru</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul</label>
                                    <input type="text" class="form-control" name="movieTitle" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Upload Poster</label>
                                    <input type="file" class="form-control" name="moviePoster" accept="image/*" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Genre</label>
                                    <input type="text" class="form-control" name="movieGenre" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea class="form-control" name="movieDescription" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Durasi</label>
                                    <input type="text" class="form-control" name="movieDuration" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Rating</label>
                                    <input type="number" step="0.1" class="form-control" name="movieRating" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Harga Tiket</label>
                                    <input type="number" class="form-control" name="moviePrice" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" name="addMovie" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.seat-btn.seat.available').forEach(btn => {
        btn.addEventListener('click', function () {
            this.closest('.seat-map').querySelectorAll('.seat-btn.seat.available').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    document.querySelectorAll('.confirmSeatBtn').forEach(confirmBtn => {
        confirmBtn.addEventListener('click', function () {
            const modal = this.closest('.modal');
            const activeSeat = modal.querySelector('.seat-btn.active');
            if (activeSeat) {
                const seatInput = document.getElementById(this.dataset.inputId);
                seatInput.value = activeSeat.dataset.seatId;
            }
        });
    });
});
</script>

</body>
</html>
