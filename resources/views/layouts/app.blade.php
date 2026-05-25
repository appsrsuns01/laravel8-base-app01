<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - @yield('title')</title>

    <!-- MDB icon -->
    {{-- Fungsi asset() akan otomatis mengarah ke folder `public`. Jadi Anda tidak perlu menuliskan kata "public" lagi di dalam kurung. --}}
    {{-- <link rel="icon" href="img/mdb-favicon.ico" type="image/x-icon" /> --}}
    <link href="{{ asset('img/mdb-favicon.ico') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->
    {{-- <link rel="stylesheet" href="{{ asset('fontawesome_6.0.0/css/all.min.css') }}"/> --}}
    <link rel="stylesheet" href="{{ asset('fontawesome_7.2.0_pro/css/all.min.css') }}"/>
    
    
    <!-- Google Fonts Roboto -->
    <!-- <link rel='stylesheet' id='roboto-subset.css-css'  href='https://mdbcdn.b-cdn.net/wp-content/themes/mdbootstrap4/docs-app/css/mdb5/fonts/roboto-subset.css?ver=3.9.0-update.5' type='text/css' media='all' /> -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap"/>

    <!-- MDB Pro 8.2.0 -->
    {{-- <link rel="stylesheet" href="{{ asset('css/more-colors.min.css') }}" /> --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/bimon3-colors-part3.css') }}" />  --}}
    {{-- style free di atas, ternyata punya size besar, tapi customisasi warna nya lebih beragam --}}
    
    {{-- core style --}}
    <link rel="stylesheet" href="{{ asset('css/mdb.pro.css') }}" />
    
    {{-- style untuk custom colors utk props (bg, text, border) , file size lebih kecil, tidak ada duplikasi utility class dengan css core di atas --}}
    <link rel="stylesheet" href="{{ asset('css/more-colors-only.min.css') }}" /> 

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/mystyle.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/text-background-colors.css') }}" />

    @stack('styles')


</head>
<body>
    <header>
      @include('layouts.partials.sidebar')
      <span id="dpl-auth-modal"></span>
      @include('layouts.partials.navbar')
    </header>

    <main class="pt-5 mdb-docs-layout">
      @include('layouts.partials.alerts')
      @yield('content')
    </main>

    @include('layouts.partials.footer')
    

    <!-- MDB Plugins - disertakan sebelum core mdb -->
    <script src="{{ asset('js/plugins/mdb.plugin.countdown.bundle.js') }}"></script>
    <script src="{{ asset('js/plugins/mdb.plugin.input-mask.bundle.js') }}"></script>

    <!-- core MDB -->
    <!-- <script type="text/javascript" src="https://mdbcdn.b-cdn.net/wp-content/themes/mdbootstrap4/docs-app/js/dist/mdb5/standard/core.min.js"></script> -->
    <script type="text/javascript" src="{{ asset('js/mdb.pro.umd.bundle.js') }}"></script>
    <script>
      // Dispatch event when MDB runtime is available so components can initialize reliably.
      (function emitMdbLoaded() {
        function fire() {
          try {
            document.dispatchEvent(new Event('mdb:loaded'));
            console.info('event: mdb:loaded dispatched');
          } catch (e) {
            // ignore
          }
        }

        if (typeof mdb !== 'undefined') {
          fire();
          return;
        }

        var t = setInterval(function () {
          if (typeof mdb !== 'undefined') {
            clearInterval(t);
            fire();
          }
        }, 50);
      })();
    </script>
    
    {{-- Script tambahan khusus untuk komponen sidenav agar responsif ketika layar resize. --}}
    {{-- [2] Script diedit di mode LARAVEL karena load mdb.pro.umd.bundle.js gagal mendeteksi komponen sidenav --}}
    {{-- Jika tidak menggunakan komponen sidenav, script ini bisa dihapus. --}}
    <script type="text/javascript" src="{{ asset('js/sidebar.js') }}"></script>

    
    
    <!-- Custom Scripts -->
    @stack('scripts')
</body>
</html>