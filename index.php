<?php
session_start();
require_once 'backend/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinemaTox | Premium Movie Experience</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/src/style/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="container">
                <h1>Experience Movies Like Never Before</h1>
                <p>Premium cinema experience with state-of-the-art technology</p>
                <a href="booking.php" class="btn btn-gold">Book Now</a>
            </div>
        </div>
    </section>

    <!-- Now Showing Section -->
    <section id="movies" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Now Showing</h2>
            <div class="row">
                <?php
                $sql = "SELECT * FROM movies ORDER BY id DESC LIMIT 6";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0):
                    while ($movie = $result->fetch_assoc()):
                ?>
                <div class="col-md-4 mb-4">
                    <div class="movie-card">
                        <div class="movie-poster">
                            <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                        </div>
                        <div class="movie-info">
                            <h3 class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></h3>
                            <div class="movie-meta">
                                <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($movie['genre']); ?></span>
                                <span class="duration"><?php echo htmlspecialchars($movie['duration']); ?> min</span>
                            </div>
                            <p><?php echo htmlspecialchars($movie['description']); ?></p>
                            <div class="price">Rp <?php echo number_format($movie['price'],0,',','.'); ?></div>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada film yang ditampilkan.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="py-5">
        <div class="container">
            <h2 class="text-center section-title">Our Facilities</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-film"></i>
                        </div>
                        <h3>4K Projection</h3>
                        <p>Crystal clear 4K resolution with Dolby Vision for vibrant, lifelike images.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-volume-up"></i>
                        </div>
                        <h3>Dolby Atmos</h3>
                        <p>Immersive 360° sound system that transports you into the movie world.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="facility-card">
                        <div class="facility-icon">
                            <i class="fas fa-couch"></i>
                        </div>
                        <h3>Luxury Seating</h3>
                        <p>Premium recliner seats with ample legroom and adjustable backrest.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-dark">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="section-title">Contact Us</h2>
                    <p>Have questions? We'd love to hear from you!</p>
                    <address>
                        <strong>CinemaTox Head Office</strong><br>
                        Jl. Cinema Raya No. 123<br>
                        Jakarta, Indonesia 12345<br>
                        <i class="fas fa-phone"></i> +62 123 4567 8910<br>
                        <i class="fas fa-envelope"></i> info@cinematox.com
                    </address>
                </div>
                <div class="col-md-6">
                    <h3>Opening Hours</h3>
                    <p>Monday - Friday: 10:00 - 22:00</p>
                    <p>Saturday - Sunday: 09:00 - 23:00</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scroll to Top Button -->
    <div class="scroll-top">
        <i class="fas fa-arrow-up"></i>
    </div>
    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
     <script src="./assets/src/js/index.js"></script>
</body>
</html>

