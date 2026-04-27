<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    @stack('after-styles')
  </head>
  <body  class="bg-gray-100 font-sans antialiased">
      <div>
        @include('includes.header')
      
      <main class="container mx-auto my-8 py-8">
        @yield('content')
      </main>
      
        @include('includes.footer')
      </div>
      <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
      <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstarp.min.js') }}"></script>
    <script>
        $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        setTimeout(function () {
          document.querySelectorAll('.alert').forEach(function (alert) {
              new bootstrap.Alert(alert).close();
          });
        }, 3000);
    </script>
    @stack('after-scripts')
  </body>

  </html>