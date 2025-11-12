@extends('layouts.main')

@section('title', 'Hubungi Kami | Baherindo Motor')

@section('content')
<section class="relative min-h-screen">

    <!-- Ornamen Latar -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-200 rounded-full blur-3xl opacity-30 -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-red-200 rounded-full blur-3xl opacity-20 translate-x-1/3 translate-y-1/3"></div>

    <div class="max-w-6xl mx-auto px-6 lg:px-12 relative z-10 grid lg:grid-cols-2 gap-16 items-center">

        <!-- Bagian Info Kontak -->
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6 tracking-tight border-l-8 border-blue-600 pl-4">
                Hubungi <span class="text-blue-600">Baherindo Motor</span>
            </h1>
            <p class="text-gray-700 mb-8 text-lg leading-relaxed">
                Kami siap membantu Anda! Jika ada pertanyaan, saran, atau ingin bekerja sama, 
                jangan ragu untuk menghubungi kami melalui informasi berikut:
            </p>

            <div class="space-y-6 text-gray-800 text-base">
                <p class="flex items-center gap-3">
                    <span class="text-blue-600 text-xl">📍</span>
                    <span><strong>Alamat:</strong> {{ $alamat }}</span>
                </p>
                <p class="flex items-center gap-3">
                    <span class="text-blue-600 text-xl">📞</span>
                    <span><strong>Telepon:</strong> {{ $telepon }}</span>
                </p>
                <p class="flex items-center gap-3">
                    <span class="text-blue-600 text-xl">📧</span>
                    <span><strong>Email:</strong> {{ $email }}</span>
                </p>
                <p class="flex items-center gap-3">
                    <span class="text-blue-600 text-xl">💬</span>
                    <a href="https://wa.me/6281234567890" target="_blank" class="text-blue-600 hover:underline font-semibold">
                        Chat via WhatsApp
                    </a>
                </p>
            </div>
        </div>

        <!-- Formulir Kontak -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 lg:p-10 border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan Cepat</h2>

            <form action="#" method="POST" class="space-y-5">
                <div>
                    <label for="nama" class="block text-gray-700 font-medium mb-1">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <div>
                    <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email Anda"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <div>
                    <label for="pesan" class="block text-gray-700 font-medium mb-1">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pesan Anda..."
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-1 transition duration-300 ease-in-out">
                    Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</section>
@endsection
