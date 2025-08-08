<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portofolio Aing</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      AOS.init({ duration: 1000, once: true });
    });
  </script>
</head>
<body class="bg-white text-gray-800 font-sans">

  <!-- FULLSCREEN WELCOME -->
  <section class="h-screen flex flex-col justify-center items-center text-center px-4">
    <img 
    src="{{ !empty($informasi?->foto) ? asset('image/' . $informasi->foto) : 'https://via.placeholder.com/150' }}" 
    alt="Foto Aing" 
    class="w-36 h-36 rounded-full shadow-lg mb-6" 
    data-aos="zoom-in"
/>

    <h1 class="text-4xl md:text-5xl font-bold mb-2" data-aos="fade-up">Halo, Aing <span class="text-blue-600"> {{ $informasi->nama_lengkap ?? 'Tanpa Nama' }}</span></h1>
    <p class="text-gray-600 max-w-xl mb-4" data-aos="fade-up" data-aos-delay="100">
     {{ $informasi->nama_panggilan ?? 'Kosong' }} {{ $informasi->deskripsi ?? 'Kosong' }}
    </p>
    <a href="#projects" class="mt-4 px-6 py-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition" data-aos="fade-up" data-aos-delay="200">
      Jelajahi Proyek {{ $informasi->nama_panggilan ?? 'Kosong' }}
    </a>
  </section>

  <!-- GMAIL -->
  <section class="py-10 bg-gray-50 text-center" data-aos="fade-in">
    <p class="text-lg">📧 Hubungi {{ $informasi->nama_panggilan ?? 'Kosong' }} di: <a href="mailto:aing.dev@gmail.com" class="text-blue-600 underline">{{ $informasi->email ?? 'Kosong' }}</a></p>
  </section>

  <!-- PROJECTS -->
  <section id="projects" class="py-20 px-4 bg-white">
    <h2 class="text-3xl font-semibold text-center mb-12" data-aos="fade-up">Proyek Terbaru</h2>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
      <!-- Project 1 -->
      <div class="bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-lg transition" data-aos="fade-up">
        <h3 class="text-xl font-semibold mb-2">Website Portfolio</h3>
        <p class="text-gray-600">Situs personal yang menampilkan karya dan keahlian, dibangun dengan Tailwind + Laravel.</p>
      </div>
      <!-- Project 2 -->
      <div class="bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
        <h3 class="text-xl font-semibold mb-2">Toko Online</h3>
        <p class="text-gray-600">Platform e-commerce dengan fitur keranjang, checkout, dan dashboard admin.</p>
      </div>
      <!-- Project 3 -->
      <div class="bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
        <h3 class="text-xl font-semibold mb-2">UI Kit Mobile</h3>
        <p class="text-gray-600">Desain antarmuka mobile modern dengan pendekatan clean minimalis.</p>
      </div>
    </div>
  </section>

  <!-- SKILLS -->
  <section class="py-20 px-4 bg-gray-50">
    <h2 class="text-3xl font-semibold text-center mb-10" data-aos="fade-up">Skill Aing</h2>
    <div class="flex flex-wrap justify-center gap-4 max-w-3xl mx-auto">
      @forelse ($skills as $item)
                                <span class="bg-gray-100 text-gray-700 text-sm font-medium px-4 py-2 rounded-full transition hover:bg-blue-800 hover:text-white">{{ $item->nama }}</span>
                            @empty
                                <p class="text-gray-400">Belum ada skill.</p>
                            @endforelse
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="py-6 text-center text-sm text-gray-500">
    © 2025 {{ $informasi->nama_panggilan ?? 'Kosong' }} | Dibuat dengan ❤️ pakai TailwindCSS & AOS
  </footer>
</body>
</html>
