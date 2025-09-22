// assets/js/admin.js

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const loginSection = document.getElementById('loginSection');
    const dashboardSection = document.getElementById('dashboardSection');

    // Mengecek apakah admin sudah login (dengan memeriksa sesi di backend)
    // Untuk saat ini, kita akan membuat logika sederhana.
    // Nanti bisa diperbaiki dengan endpoint untuk cek sesi
    if (localStorage.getItem('is_admin') === 'true') {
        showDashboard();
        fetchMovies();
        fetchBookings();
    } else {
        showLogin();
    }

    loginForm.addEventListener('submit', function(event) {
        event.preventDefault();
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;

        fetch('http://localhost/CinemaTox/api/auth/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.message === "Login successful." && data.is_admin) {
                localStorage.setItem('is_admin', 'true');
                alert("Login Berhasil!");
                showDashboard();
                fetchMovies();
                fetchBookings();
            } else {
                alert("Login gagal: " + data.message);
            }
        });
    });

    function showLogin() {
        loginSection.classList.remove('d-none');
        dashboardSection.classList.add('d-none');
    }

    function showDashboard() {
        loginSection.classList.add('d-none');
        dashboardSection.classList.remove('d-none');
    }

    function fetchMovies() {
        // Ambil data film dari endpoint admin
        fetch('http://localhost/CinemaTox/api/admin/movie/read.php')
            .then(response => response.json())
            .then(data => {
                // Tampilkan data di tabel
                console.log("Movies:", data);
            });
    }

    function fetchBookings() {
        // Ambil data pemesanan dari endpoint admin
        fetch('http://localhost/CinemaTox/api/admin/booking/read.php')
            .then(response => response.json())
            .then(data => {
                // Tampilkan data di tabel
                console.log("Bookings:", data);
            });
    }
});