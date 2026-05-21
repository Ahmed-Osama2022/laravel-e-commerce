<style>
  #fade-shape {
    opacity: 0;
    transform: translateY(100%);
    transition: opacity 0.4s ease, transform 0.4s ease;
    z-index: 1;
  }

  #carouselExampleCaptions:hover #fade-shape,
  #carouselExampleCaptions:focus-within #fade-shape {
    opacity: 16%;
    transform: translateY(0);
  }

  .carousel-caption {
    z-index: 200000000000000000;
  }


  /* for small screen sizes  */
  @media (max-width: 767px) {

    #carouselExampleCaptions:hover #fade-shape,
    #carouselExampleCaptions:focus-within #fade-shape {
      opacity: 0;
      transform: translateY(100%);
    }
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
      <div class="carousel-caption ">
        <h5>New Arrivals</h5>
        <p>Explore our latest collection this season.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=900&h=400&fit=crop" class="d-block w-100"
           alt="Sale items" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption ">
        <h5>Summer Sale</h5>
        <p>Up to 50% off on selected items.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=900&h=400&fit=crop" class="d-block w-100"
           alt="Featured products" style="height: 400px; object-fit: cover;">
      <div class="carousel-caption ">
        <h5>Featured Products</h5>
        <p>Handpicked favorites just for you.</p>
      </div>
    </div>


    {{-- FADE shape --}}
    <div id="fade-shape" class="bg-orange-light position-absolute bottom-0 right-0 start-0 end-0 w-100 p-5 h-100 ">

    </div>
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
