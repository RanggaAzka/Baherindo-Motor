@extends('layouts.main')

@section('content')
    <section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-center">
      <img src="assets/rider.png" alt="Team Image" class="rounded-xl shadow-lg" />
      <div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">{{$tentang['rider']}}</h3>
        <p class="text-gray-600 leading-relaxed">
         {{$tentang['tentangmotor']}}
        </p>
      </div>
    </div>
  </section>
@endsection