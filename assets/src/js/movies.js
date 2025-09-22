fetch('backend/api/movies.php')
  .then(res => res.json())
  .then(data => {
    document.getElementById('moviesList').innerHTML = data.map(movie => `
      <div class="col-md-4 mb-4">
        <div class="card movie-card h-100">
          <img src="${movie.poster}" class="card-img-top" alt="${movie.title}">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">${movie.title}</h5>
            <p class="card-text mb-1"><strong>Genre:</strong> ${movie.genre}</p>
            <p class="card-text mb-1"><strong>Duration:</strong> ${movie.duration}</p>
            <p class="card-text flex-grow-1">${movie.description}</p>
          </div>
        </div>
      </div>
    `).join('');
  });