{{-- Navbar --}}
<nav class="navbar navbar-expand-lg bg-light">
  <style>
    .navbar {
      background-color: hsl(0, 0%, 99%) !important;
    }

    #cart,
    #search-btn {
      transition: 0.15s ease-in-out transform;
    }

    #cart:active,
    #search-btn:active {
      transform: scale(.9);
    }
  </style>
  <div class="container-fluid justify-content-between">
    <a class="navbar-brand" href="#">
      {{-- logo image --}}
      <img src="{{ asset('images/logo.jpg') }}" class="img-fluid rounded-pill" width="37" height="37" alt="logo image">
      <span>Brand name</span>
    </a>

    <form class="d-flex" role="search">
      <input class="form-control rounded-5 me-2" type="search" placeholder="Search" aria-label="Search" />
      {{-- <button class="btn btn-outline-success" type="submit">Search</button> --}}
      <button id="search-btn" class="btn btn-outline-orange  rounded-circle" type="submit"></i>
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
      {{-- <p class="text-blue-custom">blue</p> --}}
    </form>


    {{-- The cart icon --}}
    <a href="#" id="cart" class="d-none d-lg-block me-3 rounded-pill bg-orange px-3 py-2 position-relative"
       style="width: fit-content;">
      {{-- <i class="fa-solid fa-cart-shopping text-white" style="font-size: 14px"></i> --}}
      <i class="fa-solid fa-bag-shopping text-white" style="font-size: 16px"></i>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-blue-dark">
        3
      </span>
    </a>

    {{-- Button fpr the phone menu --}}
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">

      <span class="navbar-toggler-icon"></span>

    </button>
  </div>
</nav>
