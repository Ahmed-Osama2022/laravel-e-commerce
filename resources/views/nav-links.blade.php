{{-- The 2nd navbar --}}
<div class="container d-none d-lg-block nav-links bg-white mb-3 shadow-sm rounded">
  <div class="d-flex align-items-center flex-row px-2 py-1">
    <div class="d-flex flex-row ">
      <style>
        .nav-links {
          /* background-color: hsl(0, 23%, 93%); */
        }

        #all-category-icon {
          transition: 0.2s ease transform;
        }

        .all-category-btn:hover #all-category-icon {
          transform: rotate(90deg);
        }

        .all-category-btn {
          transition: 0.15s ease all;
          font-weight: 500;
        }

        .all-category-btn:active {
          transform: scale(.95);
        }
        
        .main-nav-link {
          color: #495057;
          font-weight: 500;
          transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out;
          border-radius: 0.5rem;
        }

        .main-nav-link:hover {
          color: var(--bs-orange);
          background-color: rgba(var(--bs-orange-rgb), 0.05);
        }

        .main-nav-link.active {
          color: var(--bs-orange);
          font-weight: 600;
        }
      </style>
      <button class="border-0 d-flex all-category-btn flex-row align-items-center justify-content-between gap-2 btn text-orange py-2 px-3">
        <i class="fa-solid fa-layer-group fs-6" id="all-category-icon"></i>
        <span>All Categories</span>
      </button>
    </div>

    {{-- border between them --}}
    <div class="vr mx-3 text-secondary opacity-25"></div>
    
    {{-- Nav links --}}
    <div class="flex-grow-1">
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link main-nav-link active px-3 py-2" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link main-nav-link px-3 py-2" href="#">Shop</a>
        </li>
        <li class="nav-item">
          <a class="nav-link main-nav-link px-3 py-2" href="#">Top Offers <span class="badge bg-danger rounded-pill ms-1">New</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link main-nav-link px-3 py-2" href="#">Brands</a>
        </li>
        <li class="nav-item">
          <a class="nav-link main-nav-link px-3 py-2" href="#">Contact Us</a>
        </li>
      </ul>
    </div>

    {{-- Optional right-side links like order tracking --}}
    <div class="d-flex align-items-center">
        <a href="#" class="text-decoration-none text-muted small fw-medium hover-text-orange transition-color">
            <i class="fa-solid fa-truck-fast me-1"></i> Track Order
        </a>
    </div>

  </div>
</div>
