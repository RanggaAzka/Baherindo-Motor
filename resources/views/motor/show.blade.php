@extends('layouts.main')

@section('title', 'Detail Motor | Baherindo Motor')

@section('content')
<section class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-16">
    <div class="max-w-5xl mx-auto px-6">

        <!-- Judul -->
        <div class="text-center mb-14">
            <h1 class="text-5xl font-extrabold text-gray-900 tracking-tight">
                Detail <span class="text-blue-600">Baherindo Motor</span>
            </h1>
            <p class="text-gray-600 mt-3 text-lg">Lihat informasi lengkap tentang motor pilihan Anda</p>
        </div>

        <!-- Kartu Motor -->
        <div class="bg-white shadow-xl hover:shadow-3xl rounded-3xl overflow-hidden border border-gray-100 transition-all duration-500">
            <!-- Gambar -->
            <div class="relative">
                <img 
                    src="{{ asset('storage/' . $motor->gambar_motor) }}" 
                    alt="{{ $motor['nama_motor'] }}" 
                    class="w-full h-96 object-cover hover:scale-105 transition-transform duration-700 ease-in-out"
                />
                <div class="absolute top-5 left-5 bg-blue-600 text-white text-sm px-4 py-1.5 rounded-full shadow-lg">
                    Tahun {{ $motor['tahun_motor'] }}
                </div>
            </div>

            <!-- Detail -->
            <div class="p-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    {{ $motor['nama_motor'] }}
                </h2>

                <div class="grid sm:grid-cols-2 gap-4 text-gray-700 mb-6">
                    <p><span class="font-semibold text-gray-900"> Harga:</span> Rp {{ number_format($motor['harga_motor'], 0, ',', '.') }}</p>
                    <p><span class="font-semibold text-gray-900"> Tahun:</span> {{ $motor['tahun_motor'] }}</p>
                    <p><span class="font-semibold text-gray-900"> Kilometer:</span> {{ number_format($motor['km_motor'], 0, ',', '.') }} km</p>
                    <p><span class="font-semibold text-gray-900"> Kondisi:</span> Siap Pakai</p>
                </div>

                <!-- Garis Pemisah -->
                <div class="border-t border-gray-200 my-8"></div>

                <!-- Tombol WhatsApp -->
                <div class="text-center">
                    <a href="https://wa.me/6281234567890?text=Halo%20Baherindo%20Motor,%20saya%20tertarik%20dengan%20{{ urlencode($motor['nama_motor']) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Hubungi via WhatsApp
                    </a>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-wrap items-center justify-center gap-4 mt-10">
                    <a href="{{ route('motor.edit', $motor->id) }}" 
                       class="px-6 py-3 bg-indigo-500 text-white rounded-xl font-medium hover:bg-indigo-600 hover:-translate-y-1 transition duration-300 ease-in-out shadow-md">
                         Edit Data
                    </a>

                    <form action="{{ route('motor.destroy', $motor->id) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-6 py-3 bg-red-500 text-white rounded-xl font-medium hover:bg-red-600 hover:-translate-y-1 transition duration-300 ease-in-out shadow-md">
                            Hapus Data
                        </button>
                    </form>

                    <a href="{{ url('/') }}" 
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-300 hover:-translate-y-1 transition duration-300 ease-in-out shadow-md">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
