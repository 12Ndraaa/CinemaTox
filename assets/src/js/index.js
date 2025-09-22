document.addEventListener('DOMContentLoaded', function() {
    // ----------------------------------------------------
    // Bagian 1: Fungsionalitas dari Kode Anda
    // ----------------------------------------------------

    // Scroll to top button functionality
    const scrollTop = document.querySelector('.scroll-top');
    if (scrollTop) {
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollTop.classList.add('active');
            } else {
                scrollTop.classList.remove('active');
            }
        });

        scrollTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Custom select dropdown for payment method
    const customSelect = document.getElementById('customPaymentSelect');
    if (customSelect) {
        const selectedOption = customSelect.querySelector('.selected-option');
        const options = customSelect.querySelectorAll('.option');

        selectedOption.addEventListener('click', function() {
            customSelect.classList.toggle('active');
        });

        options.forEach(option => {
            option.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                const text = this.textContent.trim();
                const iconHTML = this.querySelector('img').outerHTML;
                selectedOption.innerHTML = `${iconHTML} ${text}`;
                selectedOption.setAttribute('data-value', value);
                customSelect.classList.remove('active');
            });
        });

        document.addEventListener('click', function(e) {
            if (!customSelect.contains(e.target)) {
                customSelect.classList.remove('active');
            }
        });
    }

    // Flatpickr for date selection
    flatpickr("#date", {
        dateFormat: "Y-m-d",
        minDate: "today"
    });

    // ----------------------------------------------------
    // Bagian 2: Integrasi dengan Backend
    // ----------------------------------------------------

    const movieCardsContainer = document.getElementById('movieCardsContainer');

    // Mengambil data film dari backend dan menampilkannya di modal
    fetch('http://localhost/CinemaTox/api/user/movie/read.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.records) {
                movieCardsContainer.innerHTML = ''; // Kosongkan container
                data.records.forEach(movie => {
                    const movieCardHtml = `
                        <div class="col">
                            <div class="movie-card movie-card-option" data-id="${movie.id}" data-title="${movie.title}" data-poster="${movie.poster_url}">
                                <img src="${movie.poster_url}" class="img-fluid rounded-start" alt="${movie.title} Poster">
                                <div class="card-body">
                                    <h5 class="card-title">${movie.title}</h5>
                                    <p class="card-text">${movie.description}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    movieCardsContainer.innerHTML += movieCardHtml;
                });
                
                // Menambahkan event listener ke kartu film yang baru dibuat
                document.querySelectorAll('.movie-card-option').forEach(card => {
                    card.addEventListener('click', function() {
                        document.querySelectorAll('.movie-card-option').forEach(c => c.classList.remove('selected'));
                        this.classList.add('selected');

                        const movieId = this.getAttribute('data-id');
                        const movieTitle = this.getAttribute('data-title');

                        document.getElementById('selectedMovieDisplay').value = movieTitle;
                        document.getElementById('movieInput').value = movieId;
                        
                        const movieSelectionModal = bootstrap.Modal.getInstance(document.getElementById('movieSelectionModal'));
                        movieSelectionModal.hide();
                    });
                });
            } else {
                movieCardsContainer.innerHTML = '<p class="text-center">No movies found.</p>';
            }
        })
        .catch(error => console.error('Error fetching movies:', error));


    // Mengirim data pemesanan ke backend saat form disubmit
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(event) {
            event.preventDefault();

            // Validasi sederhana (menggantikan logika validasi Anda yang lama)
            const movieId = document.getElementById('movieInput').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('showTimeInput').value;
            const seats = document.getElementById('seats').value;
            const customerName = document.getElementById('customerName').value;
            const paymentMethod = customSelect.querySelector('.selected-option').getAttribute('data-value');

            if (!movieId || !date || !time || !seats || !customerName || !paymentMethod) {
                alert('Please fill in all fields.');
                return;
            }

            const formData = {
                movie_id: movieId,
                show_date: date,
                show_time: time,
                seats_selected: seats,
                customer_name: customerName,
                payment_method: paymentMethod
            };
            
            fetch('http://localhost/CinemaTox/api/user/booking/create.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.message === "Booking was created.") {
                    alert("Booking confirmed!\n\nMovie: " + document.getElementById('selectedMovieDisplay').value + "\nDate: " + date + "\nTime: " + time + "\nTickets: " + seats + "\nPayment: " + paymentMethod + "\n\nA confirmation has been sent.");
                    bookingForm.reset();
                } else {
                    alert("Pemesanan gagal: " + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Terjadi kesalahan saat pemesanan.");
            });
        });
    }

    // Fungsionalitas tombol pilih waktu
    document.querySelectorAll('.time-option').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('selectedTimeDisplay').value = this.textContent;
            document.getElementById('showTimeInput').value = this.textContent;
            // Tutup modal
            var modal = bootstrap.Modal.getInstance(document.getElementById('timeSelectionModal'));
            if (modal) modal.hide();
        });
    });

    // Tambahkan logika lain seperti pemilihan kursi dan waktu di sini
    // (Misalnya, Anda bisa menambahkan event listener untuk tombol-tombol di modal)
});