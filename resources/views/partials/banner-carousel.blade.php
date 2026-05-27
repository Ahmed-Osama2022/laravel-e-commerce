<style>
  .carousel-item img {
    filter: brightness(0.65);
    /* filter: grayscale(35%); */
  }
  .carousel-item.active img {
    animation: zoomIn 4s ease-out;
    animation-direction: alternate;
    animation-iteration-count: infinite;
  }
  @keyframes zoomIn {
    0% { transform: scale(1); }
    100% { transform: scale(1.2); }
  }

  #fade-shape {
    background: #0f2c59; /* use new deep blue */
    background: linear-gradient(90deg, rgba(15, 44, 89, 0.8) 0%, rgba(0, 0, 0, 0) 100%);

    opacity: 50%;
    /* transform: translateY(100%); */
    /* transition: opacity 0.4s ease, transform 0.4s ease; */
    z-index: 1;
  }

  .carousel-caption .btn { transition: transform 0.3s ease; }
  .carousel-caption .btn:hover { transform: translateY(-3px) scale(1.03); }

  /* #carouselExampleCaptions:hover #fade-shape,
  #carouselExampleCaptions:focus-within #fade-shape {
    opacity: 20%;
    transform: translateY(0);
  } */

  .carousel-caption {
    z-index: 99999999;
  }

  /* for small screen sizes  */
  @media (max-width: 767px) {

    /* #carouselExampleCaptions:hover #fade-shape,
    #carouselExampleCaptions:focus-within #fade-shape {
      opacity: 0;
      transform: translateY(100%);
    } */
  }

  /* Override the default behaviour of the carousel captions */
  .carousel-caption {
    /* top: 50%; */
    /* bottom: auto; */
    /* transform: translateY(-50%); */
    /* backdrop-filter: blur(2px); */
    top: 3.25rem;
    right: unset;
    left: 13%;
    padding-top: 1.25rem;
    padding-bottom: 1.25rem;
    color: var(--bs-carousel-caption-color);

  }
</style>

<div id="carouselExampleCaptions" class="carousel slide position-relative" data-bs-ride="false">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true"
            aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>

  {{-- <div class="carousel-inner position-relative" style="border-radius: 8px; overflow: hidden;"> --}}
  <div class="carousel-inner position-relative" style="overflow: hidden;">
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=900&h=400&fit=crop" class="d-block w-100"
           alt="Store front" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption text-center text-md-start">
        <h1 class="h1-font">New Arrivals</h1>
        <p class="">Explore our latest collection this season.</p>

        <div class="d-flex align-items-center flex-row mt-5 pt-3 gap-3">
          <button class="btn btn-orange text-white border-2 fs-6 fw-bold px-4 py-3">Shop Now <span class="ms-2"> > </span>
          </button>
          <button class="btn btn-outline-orange border-2 text-white fs-6 fw-bold px-4 py-3">Learn More</button>
        </div>
      </div>
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=900&h=400&fit=crop" class="d-block w-100"
           alt="Sale items" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption text-center text-md-start">
        <h1 class="h1-font ">Summer Sale</h1>
        <p>Up to 50% off on selected items.</p>

  <div class="d-flex align-items-center flex-row mt-5 pt-3 gap-3">
          <button class="btn btn-orange text-white border-2 fs-6 fw-bold px-4 py-3">Shop Now <span class="ms-2"> > </span>
          </button>
          <button class="btn btn-outline-orange border-2 text-white fs-6 fw-bold px-4 py-3">Learn More</button>
        </div>
      </div>
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=900&h=400&fit=crop" class="d-block w-100"
           alt="Featured products" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption text-center text-md-start">
        <h1 class="h1-font">Featured Products</h1>
        <p>Handpicked favorites just for you.</p>

          <div class="d-flex align-items-center flex-row mt-5 pt-3 gap-3">
          <button class="btn btn-orange text-white border-2 fs-6 fw-bold px-4 py-3">Shop Now <span class="ms-2"> > </span>
          </button>
          <button class="btn btn-outline-orange border-2 text-white fs-6 fw-bold px-4 py-3">Learn More</button>
        </div>
      </div>
    </div>




    {{-- FADE shape --}}
    <div id="fade-shape" class="bg-blue-custom position-absolute bottom-0 right-0 start-0 w-100 p-5 h-100"></div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>



</div>
