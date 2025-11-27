<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Vue Marketplace')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-blue-500 text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
      <h1 class="text-2xl font-semibold">Vue Marketplace</h1>
      <nav class="flex items-center space-x-8">
        <a href="/beranda" class="flex items-center gap-2 text-sm text-white hover:text-gray-200 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h14a1 1 0 001-1V10" />
          </svg>
          Home
        </a>

        <a href="/produk" class="flex items-center gap-2 text-sm text-white hover:text-gray-200 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h2l.4 2M7 13h10l4-8H5.4M7 13l-1.293 2.707a1 1 0 00.217 1.09l.09.083A1 1 0 007 17h10a1 1 0 00.707-.293l.09-.083a1 1 0 00.217-1.09L17 13M7 13V6m10 7V6" />
          </svg>
          Produk
        </a>

        <a href="/kontak" class="flex items-center gap-2 text-sm text-white hover:text-gray-200 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2h14a2 2 0 002-2V8z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 8l-9 6-9-6" />
          </svg>
          Kontak
        </a>
      </nav>
    </div>
  </header>

  <!-- Konten Halaman -->
  <main class="max-w-7xl mx-auto px-6 py-8 grow w-full">
    @yield('content')
  </main>

  <!-- Footer Modern -->
  <footer class="bg-blue-500 text-white">
    <div class="max-w-7xl mx-auto px-4 py-12">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
        <!-- About -->
        <div>
          <a href="{{ url('/') }}" class="text-xl font-bold inline-block mb-3">Vue Marketplace</a>
          <p class="text-sm text-blue-100/90">
            Marketplace modern untuk memenuhi kebutuhan digital Anda. 
            Kami menyediakan produk teknologi terbaik dengan pelayanan cepat dan aman.
          </p>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="font-semibold mb-3">Navigasi Cepat</h4>
          <ul class="space-y-2 text-sm">
            <li><a href="{{ url('/') }}" class="hover:text-blue-200">Beranda</a></li>
            <li><a href="{{ url('/produk') }}" class="hover:text-blue-200">Produk</a></li>
            <li><a href="{{ url('/kontak') }}" class="hover:text-blue-200">Kontak</a></li>
            <li><a href="{{ url('/tentang') }}" class="hover:text-blue-200">Tentang Kami</a></li>
          </ul>
        </div>

        <!-- Contact & Social -->
        <div>
          <h4 class="font-semibold mb-3">Hubungi Kami</h4>
          <p class="text-sm">Email: <a href="mailto:vue@example.com" class="hover:text-blue-200">vue@example.com</a></p>
          <p class="text-sm">Tel: +62 812 3456 7890</p>

          <div class="mt-4 flex items-center space-x-3">
            <!-- Facebook -->
            <a href="#" class="p-2 rounded-md bg-white/10 hover:bg-white/20 transition" aria-label="Facebook">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 4.98 3.66 9.11 8.44 9.95v-7.04H8.08v-2.9h2.36V9.41c0-2.34 1.39-3.63 3.52-3.63.99 0 1.86.07 2.11.11v2.45h-1.45c-1.14 0-1.36.54-1.36 1.33v1.75h2.72l-.35 2.9h-2.37V22C18.34 21.17 22 17.05 22 12.07z"/></svg>
            </a>
            <!-- Instagram -->
            <a href="#" class="p-2 rounded-md bg-white/10 hover:bg-white/20 transition" aria-label="Instagram">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm8.5 4a1 1 0 11-.001 2.001A1 1 0 0115.5 6zM12 8.5A3.5 3.5 0 1012 15.5 3.5 3.5 0 0012 8.5zM7 7h10v10H7V7z"/></svg>
            </a>
            <!-- LinkedIn -->
            <a href="#" class="p-2 rounded-md bg-white/10 hover:bg-white/20 transition" aria-label="LinkedIn">
              <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.026-3.036-1.852-3.036-1.853 0-2.136 1.445-2.136 2.939v5.666H9.349V9h3.414v1.561h.049c.476-.9 1.637-1.852 3.368-1.852 3.602 0 4.268 2.37 4.268 5.456v6.287zM5.337 7.433a2.062 2.062 0 11.001-4.123 2.062 2.062 0 01-.001 4.123zM6.9 20.452H3.773V9H6.9v11.452z"/></svg>
            </a>
          </div>
        </div>
      </div>

      <div class="mt-8 pt-6 border-t border-white/10 text-sm text-blue-100/80 flex flex-col sm:flex-row justify-between items-center">
        <div>&copy; {{ date('Y') }} Vue Marketplace. Semua hak dilindungi.</div>
        <div class="mt-3 sm:mt-0">Dibuat dengan ❤ oleh Tim Vue Marketplace</div>
      </div>
    </div>
  </footer>

  @yield('scripts')
</body>
</html>
