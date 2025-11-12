@extends('layouts.main')

@section('title', 'Welcome to Baherindo Motor')

@section('content')
<section class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-16">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Judul Halaman -->
        <h1 class="text-4xl font-extrabold text-gray-900 text-center mb-12 tracking-tight">
            Selamat Datang di <span class="text-blue-600">Baherindo Motor</span>
        </h1>

        <!-- Kartu Mobil -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 hover:shadow-3xl transition-all duration-500">
            <!-- Gambar Mobil -->
            <div class="relative">
                <img 
                    src="{{ asset('storage/' . $mobil->gambar_mobil) }}" 
                    alt="{{ $mobil['nama_mobil'] }}" 
                    class="w-full h-[420px] object-cover hover:scale-105 transition-transform duration-500 ease-in-out"
                />
                <div class="absolute top-5 left-5 bg-blue-600 text-white text-sm px-4 py-1.5 rounded-full shadow-lg">
                    {{ $mobil['tahun_mobil'] }}
                </div>
                <div class="absolute bottom-5 right-5 bg-white/80 backdrop-blur-md text-gray-800 px-4 py-2 rounded-lg text-sm font-medium shadow-md">
                    IDR {{ number_format($mobil['harga_mobil'], 0, ',', '.') }}
                </div>
            </div>

            <!-- Detail Mobil -->
            <div class="p-10">
                <h2 class="text-3xl font-semibold text-gray-800 mb-6">
                    {{ $mobil['nama_mobil'] }}
                </h2>

                <div class="grid md:grid-cols-2 gap-6 text-gray-700">
                    <p><span class="font-semibold text-gray-900"> Harga:</span> Rp {{ number_format($mobil['harga_mobil'], 0, ',', '.') }}</p>
                    <p><span class="font-semibold text-gray-900"> Tahun:</span> {{ $mobil['tahun_mobil'] }}</p>
                    <p><span class="font-semibold text-gray-900"> Kilometer:</span> {{ number_format($mobil['km_mobil'], 0, ',', '.') }} km</p>
                    <p><span class="font-semibold text-gray-900"> Kondisi:</span> Siap Jalan</p>
                </div>

                <div class="mt-10 flex flex-col md:flex-row items-center justify-center gap-4">
                    <!-- Tombol WhatsApp -->
                    <a href="https://wa.me/6281234567890?text=Halo%20Baherindo%20Motor,%20saya%20tertarik%20dengan%20{{ urlencode($mobil['nama_mobil']) }}"
                       target="_blank"
                       class="w-full md:w-auto flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-xl shadow-md transition-all duration-300 ease-in-out transform hover:-translate-y-1">
                         Hubungi via WhatsApp
                    </a>

                    <!-- Tombol Edit -->
                    <a href="{{ route('mobil.edit', $mobil->id) }}" 
                       class="w-full md:w-auto flex items-center justify-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-3 px-6 rounded-xl shadow-md transition-all duration-300 ease-in-out transform hover:-translate-y-1">
                         Edit Data
                    </a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('mobil.destroy', $mobil->id) }}" method="POST" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mobil ini?')" 
                          class="w-full md:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-6 rounded-xl shadow-md transition-all duration-300 ease-in-out transform hover:-translate-y-1">
                             Hapus Data
                        </button>
                    </form>
                </div>

                <!-- Tombol Kembali -->
                <div class="text-center mt-8">
                    <a href="{{ url('/') }}" 
                       class="inline-block bg-gray-100 text-gray-700 font-medium py-2 px-6 rounded-xl hover:bg-gray-200 transition duration-300">
                         Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
