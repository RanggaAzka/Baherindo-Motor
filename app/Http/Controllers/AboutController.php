<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tentang = [
            'title' => 'Home Laravel',
            'rider' => 'Baherindo Motor',
            'tentangmotor' => 'Gajian? Saatnya upgrade motor/mobil dong! 🚀 Pilih motor/mobil kece, bayar santai! #Motor/mobilBaruGayaBaru"
"Motor/mobil impian, gak harus mahal! Promo gila-gilaan cuma di sini 🔥
"Yang lain masih mikir, kamu udah bisa mengendarai motor/mobil baru! 💨 Buruan sebelum kehabisan!"

'
        ];
         return view('about', compact('tentang'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
