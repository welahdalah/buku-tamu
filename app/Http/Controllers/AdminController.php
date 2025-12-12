<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\unit;
use App\Models\Bertemu;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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

    public function tamudata()
    {

        // Debugging: Pastikan method terpanggil
        \Log::info('AdminController@tamudata diakses');

        // Ambil data tamu terbaru
        $tamus = \App\Models\Tamu::paginate(10); 

        // Kembalikan view dengan data
        
    return view('admin.tamudata', ['tamus' => $tamus]);
    
    }

public function datakepuasan()
{
    $tamus = Tamu::whereNotNull('rating_pelayanan')
                ->orderBy('tgl_berkunjung', 'desc')
                ->paginate(10);
                
    return view('admin.datakepuasan', compact('tamus')); 
}
 

public function datakeperluan()
{
    return view('admin.datakeperluan'); 
}

   public function dashcontent()
    {
        // Hitung total data
        $totalUnit = Unit::count();
        $totalTamu = Tamu::count();
        $totalPegawai = Bertemu::count();
        $tamuHariIni = Tamu::whereDate('created_at', today())->count();
        
        // Data untuk chart kepuasan
        $kepuasan = [
            'pelayanan' => [
                'Sangat Puas' => Tamu::where('rating_pelayanan', 'Sangat Puas')->count(),
                'Puas' => Tamu::where('rating_pelayanan', 'Puas')->count(),
                'Cukup Puas' => Tamu::where('rating_pelayanan', 'Cukup Puas')->count(),
                'Tidak Puas' => Tamu::where('rating_pelayanan', 'Tidak Puas')->count(),
            ],
            'fasilitas' => [
                'Sangat Puas' => Tamu::where('rating_fasilitas', 'Sangat Puas')->count(),
                'Puas' => Tamu::where('rating_fasilitas', 'Puas')->count(),
                'Cukup Puas' => Tamu::where('rating_fasilitas', 'Cukup Puas')->count(),
                'Tidak Puas' => Tamu::where('rating_fasilitas', 'Tidak Puas')->count(),
            ],
            'kebersihan' => [
                'Sangat Puas' => Tamu::where('rating_kebersihan', 'Sangat Puas')->count(),
                'Puas' => Tamu::where('rating_kebersihan', 'Puas')->count(),
                'Cukup Puas' => Tamu::where('rating_kebersihan', 'Cukup Puas')->count(),
                'Tidak Puas' => Tamu::where('rating_kebersihan', 'Tidak Puas')->count(),
            ]
        ];

        return view('admin.dashcontent', compact(
            'totalUnit',
            'totalTamu',
            'totalPegawai', 
            'tamuHariIni',
            'kepuasan'
        ));
    }
}
