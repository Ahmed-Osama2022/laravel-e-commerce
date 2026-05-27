{{-- Footer template --}}
<div class="bg-blue-custom text-white pt-5 pb-4 mt-5 border-top-orange">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4 mb-4">
        <a class="navbar-brand d-inline-flex align-items-center mb-3 text-white text-decoration-none" href="#">
          <img src="{{ asset('images/logo.jpg') }}" class="img-fluid rounded-pill me-2 border border-2 border-white" width="45" height="45" alt="logo image">
          <span class="fs-4 fw-bold">Brand name</span>
        </a>
        <p class="text-white-50 pe-md-4">Your one-stop destination for premium products. We offer the best quality items at the most competitive prices.</p>
        <div class="d-flex gap-3 mt-4">
          <a href="#" class="text-white-50 hover-text-white transition-colors fs-5"><i class="fa-brands fa-facebook"></i></a>
          <a href="#" class="text-white-50 hover-text-white transition-colors fs-5"><i class="fa-brands fa-twitter"></i></a>
          <a href="#" class="text-white-50 hover-text-white transition-colors fs-5"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="text-white-50 hover-text-white transition-colors fs-5"><i class="fa-brands fa-linkedin"></i></a>
        </div>
      </div>
      
      <div class="col-md-2 col-6 mb-4">
        <h5 class="fw-bold mb-3 text-uppercase text-white">Shop</h5>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Men's Fashion</a></li>
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Women's Fashion</a></li>
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Electronics</a></li>
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Home & Living</a></li>
        </ul>
      </div>

      <div class="col-md-2 col-6 mb-4">
        <h5 class="fw-bold mb-3 text-uppercase text-white">Support</h5>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Help Center</a></li>
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Track Order</a></li>
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Returns & Refunds</a></li>
          <li><a href="#" class="text-white-50 text-decoration-none hover-text-white transition-colors">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3 text-uppercase text-white">Stay Updated</h5>
        <p class="text-white-50 mb-3">Subscribe to our newsletter to get updates on our latest offers!</p>
        <form class="d-flex bg-white rounded-pill p-1 shadow-sm">
          <input type="email" class="form-control border-0 rounded-pill bg-transparent ps-3" placeholder="Enter your email address" required>
          <button type="submit" class="btn btn-orange text-white rounded-pill px-4 fw-bold">Subscribe</button>
        </form>
      </div>
    </div>

    <hr class="border-white-50 my-4">

    <div class="row align-items-center text-white-50 small">
      <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
        &copy; {{ date('Y') }} Brand name. All rights reserved.
      </div>
      <div class="col-md-6 text-center text-md-end">
        <a href="#" class="text-white-50 text-decoration-none me-3 hover-text-white">Privacy Policy</a>
        <a href="#" class="text-white-50 text-decoration-none hover-text-white">Terms of Service</a>
      </div>
    </div>
  </div>
</div>

<style>
  .border-top-orange { border-top: 4px solid var(--bs-orange) !important; }
  .hover-text-white:hover { color: #fff !important; }
  .transition-colors { transition: color 0.2s ease-in-out; }
  .btn-white { background-color: #fff; border: 1px solid #ddd; }
  .btn-white:hover { background-color: #f8f9fa; }
</style>
