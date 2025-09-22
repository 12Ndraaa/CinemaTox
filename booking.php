<?php
session_start();
require_once 'backend/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking | CinemaTox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <link rel="stylesheet" href="./assets/src/style/style.css">
    <style>
        body {
            background: linear-gradient(120deg, #18191a 0%, #232526 100%);
            color: #fff;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .section-title {
            text-align: center;
            color: #ffc107;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 2px 8px rgba(15,15,16,0.27);
            font-size: 2.5rem;
            text-transform: uppercase;
            margin-bottom: 60px;
            position: relative;
            display: block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 60%;
            height: 4px;
            background-color: #ffc107;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }
        .booking-form {
            background: #232526;
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(255, 193, 7, 0.13), 0 2px 12px 0 rgba(67, 233, 123, 0.09);
            border: 2px solid #ffc10744;
        }
        .form-label {
            color: #ffc107;
            font-weight: 500;
        }
        .form-control, .form-select {
            background: #292929;
            color: #fff;
            border: 2px solid #ffc10733;
            border-radius: 12px;
            padding: 0.7rem 1rem;
            font-size: 1rem;
            transition: border-color 0.2s, background 0.2s;
            box-shadow: none;
        }
        .form-control:focus, .form-select:focus {
            background: #232526;
            color: #fff;
            border-color: #ffc107;
            box-shadow: 0 0 0 0.15rem rgba(255,193,7,.18);
        }
        .btn-primary, .btn-warning, .btn-secondary {
            border-radius: 12px;
            font-weight: bold;
            border: none;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .btn-primary {
            background: linear-gradient(90deg, #ffc107 60%, #ff9800 100%);
            color: #232526;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: linear-gradient(90deg, #ff9800 60%, #ffc107 100%);
            color: #232526;
        }
        .btn-warning {
            background: #ffc107;
            color: #232526;
        }
        .btn-warning:hover, .btn-warning:focus {
            background: #ff9800;
            color: #232526;
        }
        .alert-success, .alert-danger {
            border-radius: 10px;
            font-weight: 500;
            color: #000000ff;
        }
        /* Seat selection modal */
        .seat-selection-container {
            background: #232526;
            border-radius: 16px;
        }
        .seat-map-wrapper {
            background: #292929;
            border-radius: 12px;
        }
        .seat-btn.seat {
            background: #444;
            color: #fff;
            border: 2px solid #ffc10733;
            border-radius: 8px;
            margin: 2px;
            min-width: 38px;
            min-height: 38px;
            font-weight: bold;
            transition: background 0.2s, border-color 0.2s;
        }
        .seat-btn.seat.available:hover, .seat-btn.seat.available.active {
            background: #ffc107;
            color: #232526;
            border-color: #ffc107;
        }
        .seat-btn.seat.not-available {
            background: #222;
            color: #888;
            border-color: #444;
            cursor: not-allowed;
        }
        .seat-btn.seat.sweetbox {
            background: #ff9800;
            color: #fff;
            border-color: #ffc107;
        }
        .screen {
            background: #ffc107;
            color: #232526;
            font-weight: bold;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .row-label {
            font-weight: bold;
            color: #ffc107;
            font-size: 1.1rem;
        }
        @media (max-width: 768px) {
            .booking-form {
                padding: 1rem;
            }
            .section-title {
                font-size: 1.5rem;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <section id="booking" class="py-5 bg-dark text-white">
        <div class="container">
            <h2 class="text-center section-title">Book Your Tickets</h2>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Booking berhasil!</div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Booking gagal. Pastikan semua data terisi.</div>
            <?php endif; ?>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="booking-form p-4 rounded" style="background-color: #2c2c2c;">
                        <form id="bookingForm" method="POST" action="backend/api/booking.php" autocomplete="off">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customerName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="customerName" name="customer_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="movie" class="form-label">Select Movie</label>
                                    <select class="form-select" id="movie" name="movie_id" required>
                                        <option value="" selected disabled>Choose a movie</option>
                                        <?php
                                        $sql = "SELECT id, title FROM movies ORDER BY title ASC";
                                        $result = $conn->query($sql);
                                        if ($result && $result->num_rows > 0):
                                            while ($row = $result->fetch_assoc()):
                                        ?>
                                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></option>
                                        <?php endwhile; endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="date" class="form-label">Show Date</label>
                                    <input type="date" class="form-control" id="date" name="show_date" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Show Time</label>
                                    <select class="form-select" name="show_time" required>
                                        <option value="10:00">10:00</option>
                                        <option value="13:00">13:00</option>
                                        <option value="16:00">16:00</option>
                                        <option value="19:00">19:00</option>
                                        <option value="21:30">21:30</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tickets" class="form-label">Number of Tickets</label>
                                    <input type="number" class="form-control" id="tickets" name="tickets" min="1" max="10" required>
                                </div>
                            </div>
                            <div class="mb-3">
    <label class="form-label">Selected Seat</label>
    <div class="input-group">
        <input type="text" class="form-control" id="selectedSeatInput" name="seat" placeholder="Select seat" required readonly>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#seatSelectionModal">
            Select Seat
        </button>
    </div>
</div>
                            <div class="mb-3">
                                <label for="payment" class="form-label">Payment Method</label>
                                <select class="form-select" id="payment" name="payment_method" required>
                                    <option value="" selected disabled>Select payment method</option>
                                    <option value="debit">Debit Card</option>
                                    <option value="ovo">OVO</option>
                                    <option value="gopay">GoPay</option>
                                </select>
                            </div>
                            <button type="submit" class="btn w-100" style="background-color: #ffc107; color: black; font-weight: bold;">Complete Booking</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Seat Selection -->
    <div class="modal fade" id="seatSelectionModal" tabindex="-1" aria-labelledby="seatSelectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-color: #2c2c2c; color: white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="seatSelectionModalLabel">Select Your Seat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="seat-selection-container p-3 rounded" style="background-color: #3b3b3b;">
                        <div class="screen mb-3 text-center py-2 rounded" style="background-color: #666; font-weight: bold;">
                            SCREEN
                        </div>
                        <div class="seating-chart d-flex justify-content-center">
                            <div class="seat-map-wrapper p-3 rounded" style="background-color: #2c2c2c;">
                                <div class="seat-map d-flex flex-column align-items-center">
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">J</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat available regular me-1" data-seat-id="J<?php echo $i; ?>">J<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">J</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">H</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat available regular me-1" data-seat-id="H<?php echo $i; ?>">H<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">H</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">G</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat not-available me-1" data-seat-id="G<?php echo $i; ?>" disabled>G<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">G</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">F</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat not-available me-1" data-seat-id="F<?php echo $i; ?>" disabled>F<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">F</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">E</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat not-available me-1" data-seat-id="E<?php echo $i; ?>" disabled>E<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">E</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">D</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat available regular me-1" data-seat-id="D<?php echo $i; ?>">D<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">D</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">C</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat available regular me-1" data-seat-id="C<?php echo $i; ?>">C<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">C</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center mb-2">
                                        <span class="row-label me-2">B</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat available regular me-1" data-seat-id="B<?php echo $i; ?>">B<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">B</span>
                                    </div>
                                    <div class="seat-row d-flex justify-content-center">
                                        <span class="row-label me-2">A</span>
                                        <?php for ($i = 20; $i >= 1; $i--): ?>
                                            <button type="button" class="seat-btn seat available sweetbox me-1" data-seat-id="A<?php echo $i; ?>">A<?php echo $i; ?></button>
                                        <?php endfor; ?>
                                        <span class="row-label ms-2">A</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmSeat">Confirm Selection</button>
                </div>
            </div>
        </div>
    </div>
        <!-- flatpickr -->
     <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Flatpickr untuk input tanggal dengan dark theme
    flatpickr("#date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        theme: "dark"
    });

    // Seat selection logic
    let selectedSeat = '';
    document.querySelectorAll('.seat-btn.seat.available').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.seat-btn.seat.available').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            selectedSeat = btn.getAttribute('data-seat-id');
        });
    });
    document.getElementById('confirmSeat').addEventListener('click', function() {
        if (selectedSeat) {
            document.getElementById('selectedSeatInput').value = selectedSeat;
            var seatModal = bootstrap.Modal.getInstance(document.getElementById('seatSelectionModal'));
            seatModal.hide();
        }
    });
    </script>
</body>
</html>