@extends('layouts.master')


@section('content')
  <style>
    .category-card {
      transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .category-card:hover {
      transform: translateY(-10px);
    }

    .category-img {
      transition: transform 0.7s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .category-card:hover .category-img {
      transform: scale(1.1);
    }

    .bg-gradient-dark {
      background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.3) 50%, rgba(0, 0, 0, 0) 100%);
    }

    .product-card {
      transition: all 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 1rem 3rem rgba(0, 0, 0, .1) !important;
    }

    .product-img {
      transition: transform 0.4s ease;
      transform: scale(1);
    }

    .product-card:hover .product-img {
      transform: scale(1.08);
    }

    .product-action-overlay {
      transition: opacity 0.3s ease;
      background: linear-gradient(to top, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0) 100%);
    }

    .product-card:hover .product-action-overlay {
      opacity: 1;
    }

    .transition-opacity {
      transition: opacity 0.3s ease;
    }

    .hover-text-orange-dark:hover {
      color: var(--bs-orange, #ff5722);
      filter: brightness(0.8);
    }

    .vendor-avatar-container {
      border: 3px solid transparent;
    }

    .vendor-card-link:hover .vendor-avatar-container {
      transform: translateY(-6px);
      box-shadow: 0 1rem 3rem rgba(0, 0, 0, .1) !important;
      border: 3px solid var(--bs-orange, #ff5722);
    }

    .vendor-card-link:hover .vendor-name {
      color: var(--bs-orange, #ff5722) !important;
    }
  </style>

  <section id="banner">
    @include('partials.banner-carousel')
  </section>

  <!-- Featured Categories -->
  <section id="featured-categories" class="container my-5 py-5" data-aos="fade-down">
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-3 display-6">Featured Categories</h2>
      <p class="text-muted fs-5">Browse our most popular product categories this season</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="0">
        <a href="#" class="text-decoration-none d-block">
          <div
               class="card bg-dark text-white border-0 overflow-hidden rounded-4 category-card position-relative shadow-sm transition-transform h-100">
            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=400&fit=crop"
                 class="card-img opacity-75 category-img" alt="Shoes" style="height: 350px; object-fit: cover;">
            <div class="card-img-overlay d-flex flex-column justify-content-end p-4 bg-gradient-dark">
              <h3 class="card-title fw-bold m-0 fs-3">Sneakers</h3>
              <p class="card-text mb-3 text-white-50">Latest models</p>
              <span class="btn btn-outline-light rounded-pill align-self-start px-4 fw-bold">Shop Now</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="150">
        <a href="#" class="text-decoration-none d-block">
          <div
               class="card bg-dark text-white border-0 overflow-hidden rounded-4 category-card position-relative shadow-sm transition-transform h-100">
            <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600&h=400&fit=crop"
                 class="card-img opacity-75 category-img" alt="Watches" style="height: 350px; object-fit: cover;">
            <div class="card-img-overlay d-flex flex-column justify-content-end p-4 bg-gradient-dark">
              <h3 class="card-title fw-bold m-0 fs-3">Watches</h3>
              <p class="card-text mb-3 text-white-50">Luxury & Style</p>
              <span class="btn btn-outline-light rounded-pill align-self-start px-4 fw-bold">Shop Now</span>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-4"data-aos="zoom-in"  data-aos-delay="300">
        <a href="#" class="text-decoration-none d-block">
          <div
               class="card bg-dark text-white border-0 overflow-hidden rounded-4 category-card position-relative shadow-sm transition-transform h-100">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600&h=400&fit=crop"
                 class="card-img opacity-75 category-img" alt="Clothing" style="height: 350px; object-fit: cover;">
            <div class="card-img-overlay d-flex flex-column justify-content-end p-4 bg-gradient-dark">
              <h3 class="card-title fw-bold m-0 fs-3">Clothing</h3>
              <p class="card-text mb-3 text-white-50">New Arrivals</p>
              <span class="btn btn-outline-light rounded-pill align-self-start px-4 fw-bold">Shop Now</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Browse by Vendor -->
  <section id="browse-by-vendor" class="bg-light py-5" data-aos="fade-down">
    <div class="container py-4">
      <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="fw-bold mb-2">Shop by Vendor</h2>
        <p class="text-muted m-0 fs-5">Discover unique products from our top sellers</p>
      </div>
      <a href="#" class="text-orange fs-5 fw-bold text-decoration-none hover-text-orange-dark transition-colors">All Vendors <i class="fa-solid fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
      <!-- Vendor Card 1 -->
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="0">
        <a href="#" class="text-decoration-none text-center d-block vendor-card-link">
          <div class="vendor-avatar-container mx-auto mb-3 rounded-circle overflow-hidden shadow-sm bg-white d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; transition: all 0.3s ease;">
             <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&h=200&fit=crop" alt="Tech Haven" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
          </div>
          <h5 class="fw-bold text-dark m-0 vendor-name transition-colors">Tech Haven</h5>
          <small class="text-muted">124 Products</small>
        </a>
      </div>
      <!-- Vendor Card 2 -->
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="100">
        <a href="#" class="text-decoration-none text-center d-block vendor-card-link">
          <div class="vendor-avatar-container mx-auto mb-3 rounded-circle overflow-hidden shadow-sm bg-white d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; transition: all 0.3s ease;">
             <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=200&h=200&fit=crop" alt="Gift & Co." class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
          </div>
          <h5 class="fw-bold text-dark m-0 vendor-name transition-colors">Gift & Co.</h5>
          <small class="text-muted">86 Products</small>
        </a>
      </div>
      <!-- Vendor Card 3 -->
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="150">
        <a href="#" class="text-decoration-none text-center d-block vendor-card-link">
          <div class="vendor-avatar-container mx-auto mb-3 rounded-circle overflow-hidden shadow-sm bg-white d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; transition: all 0.3s ease;">
             <img src="https://images.unsplash.com/photo-1528698827591-e19ccd7bc23d?w=200&h=200&fit=crop" alt="Home Decor" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
          </div>
          <h5 class="fw-bold text-dark m-0 vendor-name transition-colors">Home Decor</h5>
          <small class="text-muted">215 Products</small>
        </a>
      </div>
      <!-- Vendor Card 4 -->
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="200">
        <a href="#" class="text-decoration-none text-center d-block vendor-card-link">
          <div class="vendor-avatar-container mx-auto mb-3 rounded-circle overflow-hidden shadow-sm bg-white d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; transition: all 0.3s ease;">
             <img src="https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=200&h=200&fit=crop" alt="Sports Gear" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
          </div>
          <h5 class="fw-bold text-dark m-0 vendor-name transition-colors">Sports Gear</h5>
          <small class="text-muted">142 Products</small>
        </a>
      </div>
      <!-- Vendor Card 5 -->
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="300">
        <a href="#" class="text-decoration-none text-center d-block vendor-card-link">
          <div class="vendor-avatar-container mx-auto mb-3 rounded-circle overflow-hidden shadow-sm bg-white d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; transition: all 0.3s ease;">
             <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=200&h=200&fit=crop" alt="Fashion Store" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
          </div>
          <h5 class="fw-bold text-dark m-0 vendor-name transition-colors">Fashion Store</h5>
          <small class="text-muted">300+ Products</small>
        </a>
      </div>
      <!-- Vendor Card 6 -->
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="350">
        <a href="#" class="text-decoration-none text-center d-block vendor-card-link">
          <div class="vendor-avatar-container mx-auto mb-3 rounded-circle overflow-hidden shadow-sm bg-white d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; transition: all 0.3s ease;">
             <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=200&h=200&fit=crop" alt="Beauty Hub" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
          </div>
          <h5 class="fw-bold text-dark m-0 vendor-name transition-colors">Beauty Hub</h5>
          <small class="text-muted">95 Products</small>
        </a>
      </div>
    </div>
    </div>
  </section>

  {{-- Offers Banner --}}
  @include('partials.offers-banner')

  <!-- Popular Products -->
  <section id="popular-products" class="container my-5 py-5" data-aos="fade-down">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
          <h2 class="fw-bold mb-2">Popular Products</h2>
          <p class="text-muted m-0 fs-5">Our top-selling items this week</p>
        </div>
        <a href="#" class="text-orange fs-5 fw-bold text-decoration-none hover-text-orange-dark transition-colors">View All <i
             class="fa-solid fa-arrow-right ms-1"></i></a>
      </div>
      <div class="row g-4">
        <!-- Product Card 1 -->
        <div class="col-6 col-lg-3 col-md-4" data-aos="zoom-in" data-aos-delay="0">
          <div class="card bg-white h-100 border-0 shadow-sm rounded-4 product-card overflow-hidden">
            <div class="position-relative overflow-hidden">
              <span class="badge bg-orange position-absolute top-0 start-0 m-3 z-3 fs-6 rounded-pill px-3 py-2">-20%</span>
              <div style="height: 250px" class="overflow-hidden bg-white d-flex align-items-center">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop"
                     class="card-img-top product-img" alt="Headphones">
              </div>
              <div
                   class="product-action-overlay position-absolute bottom-0 w-100 p-3 d-flex justify-content-center opacity-0 transition-opacity">
                <button class="btn btn-white text-blue-custom shadow-sm rounded-circle me-2 fw-bold"
                        style="width: 45px; height: 45px"><i class="fa-regular fa-heart"></i></button>
                <button class="btn btn-orange text-white shadow-sm rounded-pill px-4 fw-bold">Add to Cart</button>
              </div>
            </div>
            <div class="card-body p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <small class="text-muted text-uppercase fw-bold"
                         style="font-size: 0.75rem; letter-spacing: 1px;">Electronics</small>
                  <div class="text-warning small fw-bold"><i class="fa-solid fa-star"></i> 4.8</div>
                </div>
                <h5 class="card-title fw-bold text-truncate text-blue-dark">Premium Wireless Headphones</h5>
              </div>
              <div class="d-flex align-items-center mt-3">
                <span class="fs-4 fw-bold text-orange me-2">$199.00</span>
                <span class="text-muted text-decoration-line-through small fw-bold">$249.00</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Card 2 -->
        <div class="col-6 col-lg-3 col-md-4" data-aos="zoom-in" data-aos-delay="150">
          <div class="card bg-white h-100 border-0 shadow-sm rounded-4 product-card overflow-hidden">
            <div class="position-relative overflow-hidden">
              <div style="height: 250px" class="overflow-hidden bg-white d-flex align-items-center">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop"
                     class="card-img-top product-img" alt="Smartwatch">
              </div>
              <div
                   class="product-action-overlay position-absolute bottom-0 w-100 p-3 d-flex justify-content-center opacity-0 transition-opacity">
                <button class="btn btn-white text-blue-custom shadow-sm rounded-circle me-2 fw-bold"
                        style="width: 45px; height: 45px"><i class="fa-regular fa-heart"></i></button>
                <button class="btn btn-orange text-white shadow-sm rounded-pill px-4 fw-bold">Add to Cart</button>
              </div>
            </div>
            <div class="card-body p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <small class="text-muted text-uppercase fw-bold"
                         style="font-size: 0.75rem; letter-spacing: 1px;">Accessories</small>
                  <div class="text-warning small fw-bold"><i class="fa-solid fa-star"></i> 4.5</div>
                </div>
                <h5 class="card-title fw-bold text-truncate text-blue-dark">Minimalist Smartwatch</h5>
              </div>
              <div class="d-flex align-items-center mt-3">
                <span class="fs-4 fw-bold text-orange me-2">$89.00</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Card 3 -->
        <div class="col-6 col-lg-3 col-md-4" data-aos="zoom-in" data-aos-delay="300">
          <div class="card bg-white h-100 border-0 shadow-sm rounded-4 product-card overflow-hidden">
            <div class="position-relative overflow-hidden">
              <span class="badge bg-blue-custom position-absolute top-0 start-0 m-3 z-3 fs-6 rounded-pill px-3 py-2">NEW</span>
              <div style="height: 250px" class="overflow-hidden bg-white d-flex align-items-center">
                <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=400&h=400&fit=crop"
                     class="card-img-top product-img" alt="Camera">
              </div>
              <div
                   class="product-action-overlay position-absolute bottom-0 w-100 p-3 d-flex justify-content-center opacity-0 transition-opacity">
                <button class="btn btn-white text-blue-custom shadow-sm rounded-circle me-2 fw-bold"
                        style="width: 45px; height: 45px"><i class="fa-regular fa-heart"></i></button>
                <button class="btn btn-orange text-white shadow-sm rounded-pill px-4 fw-bold">Add to Cart</button>
              </div>
            </div>
            <div class="card-body p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <small class="text-muted text-uppercase fw-bold"
                         style="font-size: 0.75rem; letter-spacing: 1px;">Photography</small>
                  <div class="text-warning small fw-bold"><i class="fa-solid fa-star"></i> 4.9</div>
                </div>
                <h5 class="card-title fw-bold text-truncate text-blue-dark">Vintage Polaroid Camera</h5>
              </div>
              <div class="d-flex align-items-center mt-3">
                <span class="fs-4 fw-bold text-orange me-2">$120.00</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Card 4 -->
        <div class="col-6 col-lg-3 col-md-4" data-aos="zoom-in" data-aos-delay="450">
          <div class="card bg-white h-100 border-0 shadow-sm rounded-4 product-card overflow-hidden">
            <div class="position-relative overflow-hidden">
              <span class="badge bg-orange position-absolute top-0 start-0 m-3 z-3 fs-6 rounded-pill px-3 py-2">-50%</span>
              <div style="height: 250px" class="overflow-hidden bg-white d-flex align-items-center">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop"
                     class="card-img-top product-img" alt="Sneakers">
              </div>
              <div
                   class="product-action-overlay position-absolute bottom-0 w-100 p-3 d-flex justify-content-center opacity-0 transition-opacity">
                <button class="btn btn-white text-blue-custom shadow-sm rounded-circle me-2 fw-bold"
                        style="width: 45px; height: 45px"><i class="fa-regular fa-heart"></i></button>
                <button class="btn btn-orange text-white shadow-sm rounded-pill px-4 fw-bold">Add to Cart</button>
              </div>
            </div>
            <div class="card-body p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <small class="text-muted text-uppercase fw-bold"
                         style="font-size: 0.75rem; letter-spacing: 1px;">Footwear</small>
                  <div class="text-warning small fw-bold"><i class="fa-solid fa-star"></i> 4.7</div>
                </div>
                <h5 class="card-title fw-bold text-truncate text-blue-dark">Running Sneakers Red</h5>
              </div>
              <div class="d-flex align-items-center mt-3">
                <span class="fs-4 fw-bold text-orange me-2">$69.00</span>
                <span class="text-muted text-decoration-line-through small fw-bold">$138.00</span>
              </div>
            </div>
          </div>
        </div>

      </div>
  </section>
@endsection
