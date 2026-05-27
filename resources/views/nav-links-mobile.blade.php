<style>
  .navlinks-mobile {
    position: fixed;
    right: 0;
    left: 0;
    bottom: 0;
    z-index: 1030; /* Matches Bootstrap fixed/sticky z-index */
  }

  .navlinks-mobile-ul {
    list-style: none;
    margin: 0;
    background-color: #ffffff;
    /* Soft shadow to separate from content */
    box-shadow: 0 -0.125rem 0.25rem rgba(10, 28, 58, 0.075);
  }

  .navlinks-mobile-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #495057; /* Matches desktop main-nav-link default color */
    text-decoration: none;
    padding: 0.5rem 0;
    font-size: 0.75rem;
    font-weight: 500;
    transition: color 0.2s ease-in-out, transform 0.2s ease;
  }

  .navlinks-mobile-link i {
    font-size: 1.25rem;
    margin-bottom: 0.15rem;
    transition: transform 0.2s ease;
  }

  .navlinks-mobile-link:hover,
  .navlinks-mobile-link.active {
    color: var(--bs-orange, #ff5722); /* Orange accent */
  }

  .navlinks-mobile-link:active i {
    transform: scale(0.9);
  }
</style>

{{-- For < Desktop screens (Mobile & Tablets) --}}
<div class="navlinks-mobile d-block d-lg-none" data-aos="fade-up">
  <ul class="navlinks-mobile-ul d-flex flex-row justify-content-around align-items-center w-100">
    
    <!-- Home -->
    <li class="flex-grow-1 text-center">
      <a href="{{ route('home') }}" class="navlinks-mobile-link {{ Route::is('home') ? 'active' : '' }}" aria-label="Home">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
    </li>

    <!-- Categories / Shop -->
    <li class="flex-grow-1 text-center">
      <a href="/shop" class="navlinks-mobile-link {{ request()->is('shop') ? 'active' : '' }}" aria-label="Shop">
        <i class="fa-solid fa-layer-group"></i>
        <span>Categories</span>
      </a>
    </li>

    <!-- Cart -->
    <li class="flex-grow-1 text-center">
      <a href="/cart" class="navlinks-mobile-link {{ request()->is('cart') ? 'active' : '' }}" aria-label="Cart">
        <div class="position-relative">
          <i class="fa-solid fa-bag-shopping"></i>
          <!-- Optional badge inside cart -->
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-orange" style="font-size: 0.6rem; padding: 0.2em 0.4em;">
            3
          </span>
        </div>
        <span>Cart</span>
      </a>
    </li>

    <!-- Profile -->
    <li class="flex-grow-1 text-center">
      <a href="/profile" class="navlinks-mobile-link {{ request()->is('profile') ? 'active' : '' }}" aria-label="Profile">
        <i class="fa-regular fa-user"></i>
        <span>Profile</span>
      </a>
    </li>

  </ul>
</div>
