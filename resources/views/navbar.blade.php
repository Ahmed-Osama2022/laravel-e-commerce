{{-- Navbar --}}
<nav class="navbar navbar-expand-lg bg-white border-bottom border-1 sticky-top">
  <style>
    .navbar {
      /* background-color: hsl(0, 0%, 99%) !important; */
    }

    #cart,
    #search-btn {
      transition: 0.15s ease-in-out transform;
    }

    #cart:active,
    #search-btn:active {
      transform: scale(.9);
    }

    #cart i {
      transition: all 0.2s ease;
    }
    #cart:hover i {
      transform: scale(1.15);
      color: var(--bs-orange, #ff5722) !important;
    }

    /* Search Overlay */
    .search-overlay {
      position: fixed;
      inset: 0;
      background: rgba(10, 28, 58, 0.96); /* Using the brand blue-dark color */
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      z-index: 1050; /* Standard Bootstrap modal z-index (9999 is too aggressive) */
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.25s ease, visibility 0.25s ease;
    }

    .search-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .search-overlay__close {
      position: absolute;
      top: 1.25rem;
      right: 1.5rem;
      background: none;
      border: none;
      color: #fff;
      font-size: 1.75rem;
      cursor: pointer;
      transition: color 0.2s ease;
    }

    .search-overlay__close:hover,
    .search-overlay__close:active {
      color: var(--bs-orange, #ff5722);
    }

    .search-overlay__label {
      color: #fff;
      font-size: 1.1rem;
      margin-bottom: 0.25rem;
    }

    .search-overlay__hint {
      color: rgba(255, 255, 255, 0.6);
      margin-bottom: 1.5rem;
    }

    .search-overlay__input-wrapper {
      display: flex;
      align-items: center;
      width: 100%;
      max-width: 600px;
      border-bottom: 2px solid #fff;
      transition: border-color 0.2s ease;
    }

    .search-overlay__input-wrapper:focus-within {
      border-bottom-color: var(--bs-orange, #ff5722);
    }

    .search-overlay__input {
      flex: 1;
      background: none;
      border: none;
      outline: none;
      color: #fff;
      font-size: 1.25rem;
      padding: 0.5rem 0;
    }

    .search-overlay__input::placeholder {
      color: rgba(255, 255, 255, 0.85);
    }

    .search-overlay__input::-webkit-search-cancel-button {
      display: none;
    }

    .search-overlay__submit {
      background: none;
      border: none;
      color: #fff;
      font-size: 1.25rem;
      cursor: pointer;
      transition: color 0.2s ease;
    }

    .search-overlay__submit:hover,
    .search-overlay__submit:active {
      color: var(--bs-orange, #ff5722);
    }
  </style>

  <div class="container justify-content-between">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{ asset('images/logo.jpg') }}" class="img-fluid rounded-pill me-2 border border-2" width="37" height="37" alt="logo image" style="border-color: var(--bs-blue-custom) !important">
      <span class="text-blue-custom fw-bold fs-4">Brand name</span>
    </a>

    {{-- Desktop: normal search bar --}}
    <form class="d-none d-md-flex" role="search">
      <input class="form-control rounded-5 me-2" type="search" placeholder="Search by any products or category"
             aria-label="Search" />
      <button id="search-btn-desktop" class="btn btn-outline-blue-custom rounded-circle" type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
    </form>

    {{-- Right-side actions --}}
    <div class="d-flex align-items-center">
      {{-- Mobile: icon only, triggers overlay --}}
      <button id="search-btn" class="d-md-none btn btn-outline-blue-custom rounded-circle me-3" type="button">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>

      {{-- Sign In / Register --}}
      <a href="#" class="d-none d-lg-flex align-items-center text-decoration-none text-dark fw-medium me-4 hover-text-orange transition-color">
        <i class="fa-regular fa-user fs-5 me-2 text-blue-custom"></i>
        <span>Sign in / Register</span>
      </a>

      {{-- Cart icon --}}
      <a href="#" id="cart" class="d-none d-lg-block me-3 py-1 px-2 position-relative" style="width: fit-content;">
        <i class="fa-solid fa-bag-shopping text-blue-custom" style="font-size: 20px"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-orange">
          3
        </span>
      </a>

      {{-- Mobile menu toggler --}}
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
              aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </div>
</nav>

{{-- <hr class="container my-1" /> --}}

{{-- Search Overlay (mobile only) --}}
<div id="search-overlay" class="search-overlay d-md-none">
  <button id="search-close" class="search-overlay__close" type="button">
    <i class="fa-solid fa-xmark"></i>
  </button>

  {{-- <form class="search-overlay__form" action="{{ route('search') }}" method="GET"> --}}
  <form class="search-overlay__form" action="" method="GET">
    <h5 class="search-overlay__label">Search Our Site</h5>
    <p class="search-overlay__hint">I'm looking for…</p>

    <div class="search-overlay__input-wrapper">
      <input id="search-overlay-input" class="search-overlay__input" type="search" name="q"
             placeholder="Products, categories..." autocomplete="off" />
      <button class="search-overlay__submit" type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
    </div>
  </form>
</div>

<script>
  const searchToggle = document.getElementById('search-btn');
  const searchOverlay = document.getElementById('search-overlay');
  const searchClose = document.getElementById('search-close');
  const searchInput = document.getElementById('search-overlay-input');

  searchToggle.addEventListener('click', () => {
    searchOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    searchInput.focus();
  });

  searchClose.addEventListener('click', closeSearch);

  function closeSearch() {
    searchOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeSearch();
  });

  searchOverlay.addEventListener('click', e => {
    if (e.target === searchOverlay) closeSearch();
  });
</script>
