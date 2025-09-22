<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!-- Navigation -->
<link rel="stylesheet" href="../assets/src/style/style.css">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CinemaTox</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="./movies.php">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./booking.php">Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#facilities">Facilities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="btn btn-danger" href="/CinemaTox/backend/api/auth/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light me-2" href="./cinematox-auth/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-warning me-2" href="./cinematox-auth/register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>