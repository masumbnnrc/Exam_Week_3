{{-- resources/views/layouts/master.blade.php --}}
<!doctype html>
<html lang="en">
  <head>
    @include('partials.head')
    @stack('head')
  </head>
  <body>
    @include('partials.navbar')
    <main>
      @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
  </body>
</html>
