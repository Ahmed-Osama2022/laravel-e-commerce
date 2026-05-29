<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  {{-- ======== BootstrapCSS ============= --}}
  {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
  @vite(['resources/scss/app.scss', 'resources/js/app.js'])


  {{-- CSS --}}
  {{-- AOS - Animate on scroll library --}}
  <link rel="stylesheet" href="{{ asset('css/AOS.css') }}">
  {{-- Special Styles --}}
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">

  <title>Laravel | E-commerce</title>
</head>

<body>
  <header>
    {{-- NAVBAR --}}
    @include('navbar')
    @include('nav-links')
    @include('nav-links-mobile')
  </header>

  <main class="">
    {{-- <section id=""></section> --}}
    @yield('content')
  </main>

  <footer class="mt-3">
    @include('footer')
  </footer>

   {{-- AOS - Animate on scroll library --}}
  <script src="{{ asset('js/AOS.js') }}"></script>
  <script>
    AOS.init({
      offset: 100,            // Triggers the animation a little later so the user actually sees it enter
      delay: 0,
      duration: 800,          // A slightly slower, more elegant entrance
      easing: 'ease-out-cubic', // Feels much more natural for UI content than 'ease-in-out'
      once: false,             // 🌟 Important: Only animate once! Prevents distracting re-animations on scroll up
      mirror: false,
    });
  </script>
</body>

</html>
