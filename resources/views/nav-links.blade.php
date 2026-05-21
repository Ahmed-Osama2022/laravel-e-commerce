{{-- The 2nd navbar --}}
<div class="d-none d-lg-block nav-links bg-white">
  <div class="container-fluid d-flex align-items-center flex-row shadow-sm">
    <div class="d-flex flex-row ">
      <style>
        .nav-links {
          background-color: hsl(0, 23%, 93%);
        }

        #all-category-icon {
          transition: 0.15s ease transform;
        }

        #all-category-icon:hover {
          transform: rotate(90deg);
        }

        .all-category-btn {
          transition: 0.15s ease transform;
        }

        .all-category-btn:active {
          transform: scale(.95);
        }
      </style>
      <button
              class="border-0 d-flex all-category-btn flex-row align-items-center justify-content-between gap-2 btn btn-outline-orange">
        <i class="fa-solid fa-bars-staggered fs-6" id="all-category-icon"></i>
        <span class="">All Categories</span>
      </button>

    </div>
    {{-- border between them --}}
    <div class="opacity-75 text-muted"> | </div>
    {{-- Nav links --}}
    <div class="">
      <ul class="nav nav-fill">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Active</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="#">Link</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="#">Link</a>
        </li>
      </ul>
    </div>

  </div>

</div>
