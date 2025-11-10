@extends('layouts.main')

@section('title', 'Welcome to Baherindo Motor')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Welcome to Baherindo Motor
    </h1>

    <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-200">
        <!-- Gambar Motor -->
        <img src="{{ asset('storage/' . $motor->gambar_motor) }}" 
             alt="{{ $motor['nama_motor'] }}" 
             class="w-full h-64 object-cover rounded-xl mb-4">

        <!-- Detail Motor -->
        <h2 class="text-xl font-semibold text-gray-800 mb-2">
            {{ $motor['nama_motor'] }}
        </h2>
        <p class="text-gray-600">
            <span class="font-medium">Harga:</span> 
            Rp {{ number_format($motor['harga_motor'], 0, ',', '.') }}
        </p>
        <p class="text-gray-600">
            <span class="font-medium">Tahun:</span> 
            {{ $motor['tahun_motor'] }}
        </p>
        <p class="text-gray-600">
            <span class="font-medium">Kilometer:</span> 
            {{ number_format($motor['km_motor'], 0, ',', '.') }} km
        </p>

        <!-- Tombol WhatsApp -->
        <a href="https://wa.me/6281234567890" 
           target="_blank" 
           class="block bg-green-500 text-white text-center py-2 rounded-xl mt-4 hover:bg-green-600 transition duration-200">
            💬 WhatsApp
        </a>

        <!-- Tombol Aksi -->
        <div class="flex items-center gap-4 mt-6">
            <form action="{{ route('motor.destroy', $motor->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition duration-200">
                    Hapus Data
                </button>
            </form>

            <a href="{{ route('motor.edit', $motor->id) }}" 
               class="px-4 py-2 bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 transition duration-200">
                Edit Data
            </a>
        </div>
    </div>
</div>
@endsection
