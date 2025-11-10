@extends('layouts.main')

@section('title', 'Contact baherindo motor')

@section('content')
 <div class="max-w-2xl mx-auto mt-28 bg-white p-8 rounded-lg shadow min-h-screen">
    <h1 class="text-3xl font-bold text-blue-600 mb-4">Hubungi Kami</h1>
    <p class="text-gray-700 mb-6">
      Silakan hubungi kami melalui informasi berikut jika ada pertanyaan, saran, atau kerja sama.
    </p>

    <div class="space-y-4 text-gray-800">
      <p><strong>📍 Alamat:</strong> {{ $alamat }}</p>
      <p><strong>📞 Telepon:</strong> {{ $telepon }}</p>
      <p><strong>📧 Email:</strong> {{ $email }}</p>
      {{-- <p><strong>🌐 Instagram:</strong> <a href="https://instagram.com/xirpl_official" target="_blank" class="text-blue-500 hover:underline">@xirpl_official</a></p> --}}
    </div>
  </div>
@endsection  