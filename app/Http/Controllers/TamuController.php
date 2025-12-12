<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



class TamuController extends Controller
{
      public function index(Request $request)
    {

            $today = now()->format('Y-m-d');
    $data = Tamu::whereDate('tgl_berkunjung', $today)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
                
    return view('tamu.index', compact('data'));
        $filter = $request->input('filter', 'today');
        
        $query = Tamu::query();

        switch ($filter) {
            case 'today':
                $query->whereDate('tgl_berkunjung', today());
                break;
            case 'week':
                $query->whereBetween('tgl_berkunjung', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('tgl_berkunjung', now()->month)
                      ->whereYear('tgl_berkunjung', now()->year);
                break;
            case 'all':
                break;
        }

        $totalTamus = Tamu::count();
        $todayCount = Tamu::whereDate('tgl_berkunjung', today())->count();

    
        return view('admin.kepuasan.index', compact('tamus', 'totalTamus', 'todayCount', 'avgOverall'));
    }



public function history()

{
    $allData = Tamu::orderBy('tgl_berkunjung', 'desc')->paginate(20);
    
    return view('tamu.history', [
        'data' => $allData
    ]);
}


    public function create()
    {
        return view('tamu.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required',
        'foto' => 'required|string',
        'instansi' => 'required|max:100',
        'alamat' => 'nullable',
        'no_hp' => 'nullable|max:20',
        'tujuan' => 'required' ,
        'tgl_berkunjung' => 'required|date',
        'ket' => 'nullable',
        'email' => 'required',
        'rating_text' => 'nullable|in:Tidak Puas,Cukup Puas,Puas,Sangat Puas',
    ]);

    $data = $request->except('foto');
    
    if ($request->foto) {
        $imageData = $request->foto;
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        
        $imageName = 'tamu/'.Str::random(40).'.jpg';
        $path = public_path('storage/'.$imageName);
        
        // Buat folder jika belum ada
        if (!file_exists(public_path('storage/tamu'))) {
            mkdir(public_path('storage/tamu'), 0755, true);
        }
        
        file_put_contents($path, base64_decode($imageData));
        $data['foto'] = $imageName;
    }

    Tamu::create($data);
    
    return redirect()->route('tamu.index');
}
    public function show(Tamu $tamu)
    {
        return view('tamu.show', compact('tamu'));
    }

    public function edit($id)
    {
        $tamu = Tamu::findOrFail($id);
        return view('tamu.edit', compact('tamu'));
    }

    public function update(Request $request, Tamu $tamu)
{
    $validated = $request->validate([
        'nama' => 'required|max:100',
        'foto' => 'nullable|string', 
        'instansi' => 'required|max:100',
        'alamat' => 'nullable',
        'no_hp' => 'nullable|max:20',
        'tujuan' => 'required',
        'tgl_berkunjung' => 'required|date',
        'ket' => 'nullable',
        'email' => 'required',
        'gender' => 'required|in:LAKI,PEREMPUAN',
    ]);

    $data = $request->except('foto');
    
  
    if ($request->foto && Str::startsWith($request->foto, 'data:image')) {
        if ($tamu->foto) {
            Storage::disk('public')->delete($tamu->foto);
        }
        
        $image = $request->foto;
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'tamu/'.Str::random(40).'.jpg';
        
        Storage::disk('public')->put($imageName, base64_decode($image));
        $data['foto'] = $imageName;
    }

    $tamu->update($data);

    return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil diperbarui');
}

    public function destroy(Tamu $tamu)
    {
        
        if ($tamu->foto) {
            Storage::disk('public')->delete($tamu->foto);
        }
        
        $tamu->delete();

        return redirect()->route('admin.tamudata')->with('success', 'Data tamu berhasil dihapus');
    }


public function rate(Request $request)
{
    $validated = $request->validate([
        'tamu_id' => 'required|integer|exists:tamus,id',
        'ratings.pelayanan' => 'required|integer|min:1|max:4',
        'ratings.fasilitas' => 'required|integer|min:1|max:4',
        'ratings.kebersihan' => 'required|integer|min:1|max:4',
    ]);

    $tamu = Tamu::findOrFail($request->tamu_id);
    
  
    if ($tamu->rating_text) {
        return response()->json([
            'success' => false,
            'message' => 'Tamu ini sudah memberikan rating sebelumnya'
        ], 422);
    }
    
   
    $pelayananText = $this->convertRatingToText($request->ratings['pelayanan']);
    $fasilitasText = $this->convertRatingToText($request->ratings['fasilitas']);
    $kebersihanText = $this->convertRatingToText($request->ratings['kebersihan']);
    
   
    $average = ($request->ratings['pelayanan'] + $request->ratings['fasilitas'] + $request->ratings['kebersihan']) / 3;
    $ratingText = $this->getRatingText($average);
    
    $tamu->update([
        'rating_pelayanan' => $pelayananText,
        'rating_fasilitas' => $fasilitasText,
        'rating_kebersihan' => $kebersihanText,
        'rating_average' => round($average, 1),
        'rating_text' => $ratingText
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Rating berhasil disimpan',
        'average' => round($average, 1),
        'rating_text' => $ratingText
    ]);
}


private function convertRatingToText($rating)
{
    switch ($rating) {
        case 1: return 'Tidak Puas';
        case 2: return 'Cukup Puas';
        case 3: return 'Puas';
        case 4: return 'Sangat Puas';
    }
}


private function getRatingText($numericRating)
{
    if ($numericRating >= 3.5) return 'Sangat Puas';
    if ($numericRating >= 2.5) return 'Puas';
    if ($numericRating >= 1.5) return 'Cukup Puas';
    return 'Tidak Puas';
}

 public function checkout($id)
    {
        $tamu = Tamu::findOrFail($id);
        
        if (!$tamu->check_out) {
            $tamu->check_out = now();
            $tamu->save();
            
            return redirect()->route('admin.tamudata')->with('success', 'Tamu ' . $tamu->nama . ' berhasil check out');
        }
        
        return redirect()->route('admin.tamudata')->with('info', 'Tamu ' . $tamu->nama . ' sudah check out sebelumnya');
    }

    public function checkoutAll()
    {
        $tamus = Tamu::whereDate('created_at', today())
                    ->whereNull('check_out')
                    ->get();
        
        if ($tamus->count() > 0) {
            foreach ($tamus as $tamu) {
                $tamu->check_out = now();
                $tamu->save();
            }
            
            return redirect()->route('admin.tamudata')->with('success', 'Semua tamu hari ini (' . $tamus->count() . ' orang) berhasil check out');
        }
        
        return redirect()->route('admin.tamudata')->with('info', 'Tidak ada tamu yang perlu di check out');
    }
}


