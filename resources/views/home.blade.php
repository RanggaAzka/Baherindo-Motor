@extends('layouts.main')

@section('content')
     <section class="relative bg-gray-900 text-white py-25">
    <img src="assets/stacey-lee-G4-0ZdlpDX4-unsplash.jpg" alt="Showroom" class="w-full h-[700px] object-cover opacity-70">
    <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-4">
      <h1 class="text-4xl md:text-5xl font-bold mb-4">{{$tentang['rider']}}</h1>
      <p class="text-lg md:text-xl mb-6">{{$tentang['home']}}</p>
      <a href="mobil" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg">Lihat Koleksi</a>
    </div>
  </section>
@endsection