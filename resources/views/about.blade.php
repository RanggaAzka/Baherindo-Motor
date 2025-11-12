@extends('layouts.main')

@section('content')
<section class="relative py-24 ">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 grid lg:grid-cols-2 gap-16 items-center">

        {{-- Gambar Rider --}}
        <div class="relative flex justify-center">
            <div class="absolute -top-8 -left-8 w-72 h-72 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
            <img 
                src="{{ asset('assets/rider.png') }}" 
                alt="Rider" 
                class="relative z-10 rounded-3xl shadow-2xl hover:scale-[1.03] transition-transform duration-500 ease-out w-full max-w-md"
            />
        </div>

        {{-- Konten Teks --}}
        <div class="space-y-6">
            <h2 class="text-5xl font-extrabold text-gray-900 leading-tight tracking-tight">
                <span class="block border-l-8 border-blue-600 pl-4">
                    {{ $tentang['rider'] }}
                </span>
            </h2>

            <p class="text-lg text-gray-600 leading-relaxed">
                {{ $tentang['tentangmotor'] }}
            </p>

            <div class="pt-6">
                <a href="#"
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-lg px-7 py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out">
                    Pelajari Lebih Lanjut
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         fill="none" 
                         viewBox="0 0 24 24" 
                         stroke-width="2" 
                         stroke="currentColor" 
                         class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 9l3 3m0 0l-3 3m3-3H8" />
                    </svg>
                </a>
            </div>
        </div>

    </div>

    {{-- Ornamen background --}}
    <div class="absolute bottom-0 right-0 w-64 h-64 bg-blue-200 rounded-full blur-3xl opacity-30 translate-x-1/3 translate-y-1/3"></div>
</section>
@endsection
