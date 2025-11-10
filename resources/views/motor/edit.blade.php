@extends('layouts.main')

@section('content')
<div class="bg-white rounded-2xl shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Form</h2>
    <form action="{{ route('motor.update', $motor->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 justify-center">
      @csrf
      @method('PUT')
      <div>
        <label for="name" class="block text-gray-700 font-medium mb-1 max-w-xl">Nama Motor</label>
        <input type="text" id="nama_motor" value="{{ $motor->nama_motor }}" name="nama_motor" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Masukkan nama Motor" required />
      </div>
      <div>
        <label for="price" class="block text-gray-700 font-medium mb-1">Harga Motor</label>
        <input type="number" id="harga_motor" value="{{ $motor->harga_motor }}" name="harga_motor" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Masukan Harga Motor" required />
      </div>
      <div>
        <label for="year" class="block text-gray-700 font-medium mb-1">Tahun Motor</label>
        <input type="number" id="tahun_motor" value="{{ $motor->tahun_motor }}" name="tahun_motor" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Masukan Tahun Motor" required />
      </div>
     <div>
        <label for="mileage" class="block text-gray-700 font-medium mb-1">Kilometer Motor</label>
        <input type="number" id="km_motor" value="{{ $motor->km_motor }}" name="km_motor" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Masukan Kilometer Motor" required />
      </div>
      <!-- <div>
        <label for="image" class="block text-gray-700 font-medium mb-1">Gambar Motor</label>
        <input type="file" name="gambar_motor" id="gambar_motor" accept=".jpg, .jpeg, .png" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Masukan Kilometer Motor" required />
      </div> -->
        <button type="submit" class="w-50 bg-indigo-500 text-white py-2 rounded-xl hover:bg-indigo-600 transition duration-200">
          Kirim 
        </button>
      </div>
    </form>
  </div>
  @endsection
  