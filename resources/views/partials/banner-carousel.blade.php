<style>
  .carousel-item img {
    filter: brightness(0.7);
    height: 60vh;
    min-height: 500px;
    object-fit: cover;
  }

  .carousel-item.active img {
    animation: kenBurns 15s ease-out forwards;
  }

  @keyframes kenBurns {
    0% { transform: scale(1); }
    100% { transform: scale(1.15); }
  }

  #fade-shape {
    background: linear-gradient(90deg, rgba(15, 44, 89, 0.8) 0%, rgba(0, 0, 0, 0) 100%);
    opacity: 0.6;
    z-index: 1;
    pointer-events: none;
  }

  .carousel-caption {
    z-index: 99;
    top: 20%;
    right: 10%;
    left: 10%;
    bottom: auto;
    color: var(--bs-carousel-caption-color);
  }

  .carousel-caption .btn { transition: transform 0.3s ease; }
  .carousel-caption .btn:hover { transform: translateY(-3px) scale(1.03); }

  @media (min-width: 768px) {
    .carousel-caption {
      top: 25%;
      left: 13%;
      right: auto;
      max-width: 50%;
    }
  }

  @media (max-width: 767px) {
    .carousel-caption {
      top: 15%;
    }
    .carousel-caption h1 {
      font-size: 2.25rem;
    }
    .carousel-caption p {
      font-size: 1rem !important;
      margin-bottom: 1.5rem !important;
    }
    .carousel-action-btns {
      flex-direction: row !important;
      align-items: center !important;
      gap: 0.75rem !important;
    }
    .carousel-action-btns .btn {
      padding: 0.6rem 1.2rem !important;
      font-size: 0.9rem !important;
    }
  }
</style>

<div id="heroBannerCarousel" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-indicators z-3">
    <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>

  <div class="carousel-inner position-relative" style="overflow: hidden;">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&q=80&fit=crop" class="d-block w-100" alt="Store front">
      <div class="carousel-caption text-center text-md-start">
        <h1 class="h1-font display-4 fw-bold">New Arrivals</h1>
        <p class="fs-5 mb-4">Explore our latest collection this season and refresh your style.</p>
        <div class="carousel-action-btns d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-3">
          <button class="btn btn-orange text-white border-2 fs-6 fw-bold px-4 py-3">Shop Now <i class="fa-solid fa-chevron-right ms-2"></i></button>
          <button class="btn btn-outline-light border-2 px-4 py-3 fs-6 fw-bold">Learn More</button>
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=1600&q=80&fit=crop" class="d-block w-100" alt="Sale items">
      <div class="carousel-caption text-center text-md-start">
        <h1 class="h1-font display-4 fw-bold">Summer Sale</h1>
        <p class="fs-5 mb-4">Up to 50% off on selected premium items today.</p>
        <div class="carousel-action-btns d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-3">
          <button class="btn btn-orange text-white border-2 fs-6 fw-bold px-4 py-3">Shop Now <i class="fa-solid fa-chevron-right ms-2"></i></button>
          <button class="btn btn-outline-light border-2 px-4 py-3 fs-6 fw-bold">Learn More</button>
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1600&q=80&fit=crop" class="d-block w-100" alt="Featured products">
      <div class="carousel-caption text-center text-md-start">
        <h1 class="h1-font display-4 fw-bold">Featured Products</h1>
        <p class="fs-5 mb-4">Handpicked favorites curated just for you.</p>
        <div class="carousel-action-btns d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-3">
          <button class="btn btn-orange text-white border-2 fs-6 fw-bold px-4 py-3">Shop Now <i class="fa-solid fa-chevron-right ms-2"></i></button>
          <button class="btn btn-outline-light border-2 px-4 py-3 fs-6 fw-bold">Learn More</button>
        </div>
      </div>
    </div>

    <div id="fade-shape" class="position-absolute bottom-0 end-0 start-0 w-100 h-100"></div>
  </div>

  <button class="carousel-control-prev z-3" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next z-3" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
