@extends('layouts.main')

@section('title', 'Welcome to Baherindo Motor')

@section('content')
<section class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-16">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-12">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">
                     Koleksi Motor <span class="text-red-600">Baherindo</span>
                </h1>
                <p class="text-gray-600 mt-2 text-lg">Temukan motor impian Anda dengan performa terbaik dan harga bersahabat.</p>
            </div>
            <a href="{{ route('motor.create') }}" 
               class="inline-flex items-center mt-6 sm:mt-0 px-6 py-3 bg-gradient-to-r from-red-500 to-red-700 text-white font-semibold rounded-xl shadow-md hover:shadow-xl transform hover:-translate-y-1 transition duration-300 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="h-5 w-5 mr-2" fill="none" 
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M12 4v16m8-8H4" />
                </svg>
                Tambah Motor
            </a>
        </div>

        <!-- Grid Motor -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($motor as $m)
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-1">
                <!-- Gambar Motor -->
                <a href="{{ route('motor.show', $m->id) }}">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('storage/'.$m->gambar_motor) }}" 
                             alt="{{ $m['nama_motor'] }}" 
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        <div class="absolute top-4 left-4 bg-red-600 text-white text-xs px-3 py-1 rounded-full shadow">
                            {{ $m['tahun_motor'] }}
                        </div>
                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent p-4">
                            <h2 class="text-white font-semibold text-lg truncate">
                                {{ $m['nama_motor'] }}
                            </h2>
                        </div>
                    </div>
                </a>

                <!-- Detail Motor -->
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-500 text-sm">Harga</span>
                        <span class="text-xl font-bold text-gray-900">Rp {{ number_format($m['harga_motor'], 0, ',', '.') }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-gray-600 text-sm mb-4">
                        <p> Tahun: <span class="font-medium text-gray-800">{{ $m['tahun_motor'] }}</span></p>
                        <p> KM: <span class="font-medium text-gray-800">{{ number_format($m['km_motor'], 0, ',', '.') }} km</span></p>
                    </div>

                    <!-- Tombol Detail -->
                    <a href="{{ route('motor.show', $m->id) }}" 
                       class="block w-full text-center bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 shadow-md hover:shadow-lg transition-all duration-300">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Jika Tidak Ada Motor -->
        @if($motor->isEmpty())
        <div class="text-center py-20">
            <h3 class="text-gray-600 text-lg">Belum ada data motor yang tersedia.</h3>
        </div>
        @endif

    </div>
</section>
@endsection
