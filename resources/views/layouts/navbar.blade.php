<nav class="bg-gradient-to-r from-red-600 to-red-700 text-white shadow-xl">
  <div class="container mx-auto flex justify-between items-center px-6 py-4">
    
    <!-- Logo & Brand -->
    <div class="flex items-center space-x-3">
      <img src="{{ asset('assets/motor-removebg-preview.png') }}" alt="Logo" class="w-10 h-10 object-contain">
      <span class="text-xl font-extrabold tracking-wide uppercase">Baherindo Motor</span>
    </div>

    <!-- Navigation Links -->
    <div class="hidden md:flex space-x-8 font-medium">
      <a href="{{ url('about') }}" class="hover:text-gray-100 hover:underline underline-offset-4 transition duration-300">Tentang</a>
      <a href="{{ url('mobil') }}" class="hover:text-gray-100 hover:underline underline-offset-4 transition duration-300">Showroom Mobil</a>
      <a href="{{ url('welcome') }}" class="hover:text-gray-100 hover:underline underline-offset-4 transition duration-300">Showroom Motor</a>
      <a href="{{ url('contact') }}" class="hover:text-gray-100 hover:underline underline-offset-4 transition duration-300">Kontak</a>
    </div>

    <!-- Tombol Hubungi Kami -->
    <a href="https://wa.me/6281234567890" target="_blank"
       class="hidden md:inline-flex items-center px-5 py-2 bg-white text-red-700 font-semibold rounded-full shadow-md hover:bg-gray-100 transition duration-300 ease-in-out">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 mr-2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      Hubungi Kami
    </a>

    <!-- Mobile Menu Button -->
    <button class="md:hidden flex items-center text-white focus:outline-none">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </div>
</nav>
