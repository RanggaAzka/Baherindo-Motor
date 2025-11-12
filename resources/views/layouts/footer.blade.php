<footer class="bg-gradient-to-r from-red-700 to-red-600 text-white py-10 mt-20">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8 text-center md:text-left">

    <!-- Logo & Brand -->
    <div>
      <div class="flex items-center justify-center md:justify-start mb-3">
        <img src="{{ asset('assets/motor-removebg-preview.png') }}" alt="Baherindo Motor" class="w-12 h-12 mr-2">
        <h2 class="text-2xl font-extrabold tracking-wide">Baherindo Motor</h2>
      </div>
      <p class="text-gray-200 text-sm leading-relaxed">
        Dealer terpercaya untuk kendaraan bermotor berkualitas.  
        Kami melayani penjualan dan pembelian motor dan mobil bekas terbaik.
      </p>
    </div>

    <!-- Navigasi Cepat -->
    <div>
      <h3 class="text-lg font-semibold mb-4 border-l-4 border-white pl-2">Navigasi</h3>
      <ul class="space-y-2 text-gray-200">
        <li><a href="/welcome" class="hover:text-white transition">🏍️ Showroom Motor</a></li>
        <li><a href="/mobil" class="hover:text-white transition">🚗 Showroom Mobil</a></li>
        <li><a href="/about" class="hover:text-white transition">ℹ️ Tentang Kami</a></li>
        <li><a href="/contact" class="hover:text-white transition">📞 Kontak</a></li>
      </ul>
    </div>

    <!-- Kontak -->
    <div>
      <h3 class="text-lg font-semibold mb-4 border-l-4 border-white pl-2">Hubungi Kami</h3>
      <ul class="space-y-2 text-gray-200">
        <li>📍 Jl. Raya Otomotif No. 45, Bogor</li>
        <li>📞 +62 812-3456-7890</li>
        <li>✉️ baherindo.motor@gmail.com</li>
      </ul>
      <div class="flex justify-center md:justify-start space-x-4 mt-4">
        <a href="#" class="hover:text-gray-100 transition transform hover:scale-110">
          <i class="fab fa-facebook text-xl"></i>
        </a>
        <a href="#" class="hover:text-gray-100 transition transform hover:scale-110">
          <i class="fab fa-instagram text-xl"></i>
        </a>
        <a href="#" class="hover:text-gray-100 transition transform hover:scale-110">
          <i class="fab fa-whatsapp text-xl"></i>
        </a>
      </div>
    </div>

  </div>

  <!-- Garis Pemisah -->
  <div class="border-t border-red-400 mt-10"></div>

  <!-- Copyright -->
  <div class="text-center text-gray-100 text-sm mt-4">
    © {{ date('Y') }} <strong>Rangga Azka</strong> · All Rights Reserved
  </div>
</footer>
