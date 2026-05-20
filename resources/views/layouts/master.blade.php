<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">

  {{-- Fontawesome --}}
  {{-- <link rel="stylesheet" href="{{ asset('css/all.min.css') }}"> --}}
  {{-- ======== BootstrapCSS ============= --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <title>Laravel | E-commerce</title>
</head>

<body>
  <header>
    {{-- NAVBAR --}}
    @include('navbar')
  </header>

  <main class="my-3">
    {{-- <section id=""></section> --}}
    @yield('content')
  </main>

  <footer class="mt-3">
    @include('footer')
  </footer>
</body>

</html>
