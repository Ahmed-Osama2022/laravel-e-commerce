<style>
  .navlinks-mobile ul {
    list-style: none;
    /* background-color: hsla(0, 0%, 100%, .1); */
    background-color: hsla(0, 0%, 95%, 1);
    /* backdrop-filter: blur(4px); */
  }

  .navlinks-mobile ul li,
  .navlinks-mobile ul li {
    color: var(--blue-light-color);
  }

  .navlinks-mobile ul li.active,
  .navlinks-mobile ul li:hover {
    color: var(--orange-color);
  }

  .navlinks-mobile {
    position: fixed;
    right: 0;
    left: 0;
    bottom: 0;
    z-index: 20;
  }

  /* Fix issue for overlap */
  .navlinks-mobile .items {
    margin-block: -14px;
  }
</style>

{{-- For < Desktop screens (Mobile & Tablets) --}}
<div class="navlinks-mobile d-block d-lg-none" data-aos="fade-up">
  <div class="items">
    <ul class="d-flex gap-3 flex-row p-4 justify-content-around align-items-center rounded shadow">
      <a href="{{ route('home') }}">
        <li class="{{ Route::is('home') ? 'active' : '' }}"><i class="fa-solid fa-house fs-4"></i></li>
      </a>

      <a href="/about">
        <li class="{{ request()->is('about') ? 'active' : '' }}"><i class="fa-solid fa-user fs-4"></i></li>
      </a>

      <a href="/services">
        <li class="{{ request()->is('services') ? 'active' : '' }}"><i class="fa-solid fa-screwdriver-wrench fs-4"></i>
        </li>
      </a>

      <a href="/work">
        <li class="{{ request()->is('work') ? 'active' : '' }}"><i class="fa-solid fa-laptop-code fs-4"></i></li>
      </a>

      <a href="/contact">
        <li class="{{ request()->is('contact') ? 'active' : '' }}"><i class="fa-solid fa-envelope fs-4"></i></li>
      </a>

    </ul>
  </div>
</div>
