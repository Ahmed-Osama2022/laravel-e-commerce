{{-- Navbar --}}
<nav class="navbar navbar-expand-lg bg-light">
  <div class="container-fluid justify-content-between">
    <a class="navbar-brand" href="#">
      {{-- logo image --}}
      <img src="{{ asset('images/logo.jpg') }}" class="img-fluid rounded-pill" width="57" height="57" alt="logo image">
      <span>Brand name</span>
    </a>

    <form class="d-flex" role="search">
      <input class="form-control rounded-5 me-2" type="search" placeholder="Search" aria-label="Search" />
      {{-- <button class="btn btn-outline-success" type="submit">Search</button> --}}
      <button class="btn btn-outline-orange  rounded-circle" type="submit"></i>
        {{-- <i class="fas fa-search"></i> --}}
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
      {{-- <p class="text-blue-custom">blue</p> --}}
    </form>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">

      <span class="navbar-toggler-icon"></span>

    </button>


    <div class="collapse navbar-collapse flex-grow-0" id="navbarSupportedContent">
      <ul class="navbar-nav  mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>

        {{-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li> --}}

      </ul>


    </div>
  </div>
</nav>
