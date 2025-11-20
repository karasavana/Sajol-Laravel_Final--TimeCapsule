<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TimeCapsule</title>

    <!-- Bootstrap CDN -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    >

    <style>
      body {
        min-height: 100vh;
        margin: 0;
        display: flex;
        flex-direction: column;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background-color: #eef2ff;
      }

      main {
        flex: 1 0 auto;
        padding-block: 2.5rem;
      }

      .tc-hero-shell {
        background: radial-gradient(circle at top left, #818cf8, transparent 55%),
                    radial-gradient(circle at bottom right, #c4b5fd, transparent 55%),
                    #4f46e5;
        color: #f9fafb;
        border-radius: 1.5rem;
        padding: 3rem 1.5rem;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.4);
      }

      .tc-section-card {
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        padding: 2rem 2.25rem;
      }

      .tc-footer {
        font-size: 0.875rem;
        color: #e5e7eb;
        border-top: 1px solid rgba(15, 23, 42, 0.2);
        background: linear-gradient(90deg, #4f46e5, #6366f1);
      }
    </style>
  </head>
  <body>

    @include('partials.navbar')

    <main>
      <div class="container mt-4">
        @yield('content')
      </div>
    </main>

    <footer class="tc-footer py-3 mt-auto">
      <div class="container text-center">
        &copy; {{ date('Y') }} TimeCapsule. All rights reserved.
      </div>
    </footer>
  </body>
</html>
