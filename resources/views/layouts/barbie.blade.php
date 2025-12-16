<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Barbie Themed') - My Laravel App</title>
    <link rel="stylesheet" href="{{ asset('css/barbie.css') }}">
  </head>
  <body>
    <div class="bubble b1" aria-hidden="true"></div>
    <div class="bubble b2" aria-hidden="true"></div>

    <header class="barbie-container" style="padding-top:1rem;padding-bottom:0.6rem">
      <div class="barbie-header">
        <div class="barbie-logo">Kathleen M. Juntilla</div>
        <nav class="barbie-nav">
          <a href="/home">Home</a>
          <a href="/about">About</a>
          <a href="/contact">Contact</a>
        </nav>
      </div>
    </header>

    <main class="barbie-container">
      @yield('content')
    </main>

    <footer class="barbie-container" style="margin-top:1rem;text-align:center;font-size:0.9rem;color:#6b6b6b">
      Made with ❤️ — KATHY 2025
    </footer>
  </body>
</html>
