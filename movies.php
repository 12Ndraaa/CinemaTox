<?php
include 'includes/navbar.php';
require_once 'backend/db.php'; // Pastikan path sesuai

// Ambil data film dari database
$sql = "SELECT * FROM movies";
$result = $conn->query($sql);

// Cek apakah user admin
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinemaTox | Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/CinemaTox/assets/src/style/style.css">
    <style>
        :root {
    --primary-dark: #0f0f10;
    --secondary-dark: #1a1a1d;
    --accent-gold: #d4af37;
    --light-text: #e6e6e6;
    --dark-text: #333;
    --border-color: rgba(212, 175, 55, 0.2);
}

body {
    background: linear-gradient(120deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
    color: var(--light-text);
    font-family: 'Segoe UI', Arial, sans-serif;
    scroll-behavior: smooth;
}

.section-title {
    text-align: center;
    color: var(--accent-gold);
    font-weight: 700;
    letter-spacing: 1px;
    text-shadow: 0 2px 8px rgba(15,15,16,0.27);
    font-size: 2.5rem;
    text-transform: uppercase;
    margin-bottom: 60px;
    position: relative;
    display: block; /* ubah dari inline-block ke block */
}
.section-title::after {
    content: '';
    position: absolute;
    width: 60%;
    height: 4px;
    background-color: var(--accent-gold);
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
}

.card.movie-card {
    background: var(--secondary-dark);
    border-radius: 15px;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
    border: 1.5px solid var(--border-color);
    color: var(--light-text);
    transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    margin-bottom: 30px;
}

.card.movie-card:hover {
    transform: translateY(-12px) scale(1.05);
    box-shadow: 0 25px 40px rgba(212, 175, 55, 0.2), 0 2px 12px 0 rgba(255,193,7,0.13);
    border-color: var(--accent-gold);
}

.card.movie-card .card-title {
    color: var(--accent-gold);
    font-weight: bold;
    font-size: 1.6rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

.card.movie-card .btn {
    border-radius: 8px;
    font-weight: bold;
    background-color: var(--accent-gold);
    color: var(--dark-text);
    border: none;
    transition: background 0.3s, color 0.3s;
}
.card.movie-card .btn:hover {
    background-color: #fff3cd;
    color: var(--accent-gold);
}

.movie-poster {
    height: 400px;
    overflow: hidden;
    border-radius: 10px 10px 0 0;
}
.movie-poster img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease-in-out;
}
.card.movie-card:hover .movie-poster img {
    transform: scale(1.15);
}

.card-body {
    padding: 25px;
}

@media (max-width: 768px) {
    .movie-poster {
        height: 250px;
    }
    .section-title {
        text-align: center;
        font-size: 1.6rem;
        margin-bottom: 30px;
    }
    .card-body {
        padding: 15px;
    }
}
.admin-btn {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <section class="py-5 min-vh-100">
        <div class="container">
            <h2 class="mb-4 text-center section-title">Now Showing</h2>
            <?php if ($isAdmin): ?>
                <div class="mb-4 text-end">
                    <a href="backend/api/movies.php?action=create" class="btn btn-warning">Tambah Film</a>
                </div>
            <?php endif; ?>
            <div class="row">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($movie = $result->fetch_assoc()): ?>
                        <div class="col-md-4">
                            <div class="card movie-card">
                                <div class="movie-poster">
                                    <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($movie['description']); ?></p>
                                    <p class="card-text"><small class="text-white"><?php echo htmlspecialchars($movie['genre']); ?> | <?php echo htmlspecialchars($movie['duration']); ?> min</small></p>
                                    <?php if ($isAdmin): ?>
                                        <a href="backend/api/movies.php?action=edit&id=<?php echo $movie['id']; ?>" class="btn btn-outline-light admin-btn">Edit</a>
                                        <a href="backend/api/movies.php?action=delete&id=<?php echo $movie['id']; ?>" class="btn btn-danger admin-btn" onclick="return confirm('Yakin hapus film ini?')">Hapus</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-white">Belum ada film yang ditampilkan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>