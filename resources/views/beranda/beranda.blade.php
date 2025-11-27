@extends('index')

@section('title', 'Beranda - Vue Marketplace')

@section('content')
<!-- Hero Section -->
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl shadow-xl p-10 mb-12 overflow-hidden">
  <div class="relative z-10 max-w-4xl">
    <h1 class="text-5xl font-extrabold mb-6 leading-tight">Belanja Lebih Mudah di Vue Marketplace</h1>
    <p class="text-xl text-blue-100 mb-8 max-w-2xl">
      Temukan produk pilihan dengan harga menarik. Nikmati pengalaman belanja cepat, aman, dan nyaman hanya di satu tempat.
    </p>
    <a href="/produk" class="bg-white text-blue-700 font-semibold px-8 py-4 rounded-2xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300">
      Jelajahi Produk
    </a>
  </div>

  <!-- Dekorasi SVG Modern -->
  <div class="absolute right-[-150px] bottom-[-150px] opacity-20">
    <svg width="800" height="800" viewBox="0 0 200 200">
      <circle cx="100" cy="100" r="120" fill="white"/>
      <circle cx="60" cy="60" r="40" fill="white" opacity="0.5"/>
    </svg>
  </div>

  <!-- Efek gradient lembut -->
  <div class="absolute inset-0 bg-gradient-to-tr from-white/10 to-transparent"></div>
</section>

<!-- Keunggulan -->
<section class="mb-12">
    <h2 class="text-2xl font-semibold text-center text-gray-800 mb-8">Mengapa Memilih Vue Marketplace?</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl hover:-translate-y-1 transition-all">
            <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                <i class="fa-solid fa-box text-blue-700 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Produk Berkualitas</h3>
            <p class="text-gray-600 text-sm">Setiap produk telah dikurasi agar Anda mendapatkan kualitas terbaik.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl hover:-translate-y-1 transition-all">
            <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                <i class="fa-solid fa-tags text-blue-700 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Harga Kompetitif</h3>
            <p class="text-gray-600 text-sm">Dapatkan harga menarik dengan promo setiap minggu.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl hover:-translate-y-1 transition-all">
            <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mb-4">
                <i class="fa-solid fa-headset text-blue-700 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Layanan Cepat</h3>
            <p class="text-gray-600 text-sm">Tim support siap membantu Anda dengan cepat dan ramah.</p>
        </div>
    </div>
</section>

<!-- Produk Rekomendasi -->
<section>
    <h2 class="text-2xl font-semibold text-center text-gray-800 mb-8">Rekomendasi Produk</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden hover:-translate-y-1 transition-all">
            <img src="https://source.unsplash.com/400x250/?smartphone" alt="Smartphone" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-gray-800">Smartphone</h3>
                <p class="text-sm text-gray-500 mt-1">Ponsel cepat dengan kamera jernih dan desain modern.</p>
                <button class="mt-4 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Lihat Detail</button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden hover:-translate-y-1 transition-all">
            <img src="https://source.unsplash.com/400x250/?smartwatch" alt="Smartwatch" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-gray-800">Smartwatch</h3>
                <p class="text-sm text-gray-500 mt-1">Pantau kesehatan dan aktivitas harian dengan gaya.</p>
                <button class="mt-4 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Lihat Detail</button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden hover:-translate-y-1 transition-all">
            <img src="https://source.unsplash.com/400x250/?camera" alt="Kamera" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-gray-800">Kamera</h3>
                <p class="text-sm text-gray-500 mt-1">Abadikan momen berharga dengan hasil profesional.</p>
                <button class="mt-4 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Lihat Detail</button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden hover:-translate-y-1 transition-all">
            <img src="https://source.unsplash.com/400x250/?speaker" alt="Speaker" class="w-full h-40 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-gray-800">Speaker Bluetooth</h3>
                <p class="text-sm text-gray-500 mt-1">Suara jernih dengan bass kuat untuk hiburan Anda.</p>
                <button class="mt-4 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Lihat Detail</button>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Efek animasi muncul lembut saat scroll
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('section').forEach(sec => {
        sec.classList.add('opacity-0', 'translate-y-6', 'transition', 'duration-700');
        observer.observe(sec);
    });
</script>
@endsection
