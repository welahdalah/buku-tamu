<?php

namespace App\Http\Controllers;

use App\Models\Keperluan;
use Illuminate\Http\Request;

class KeperluanController extends Controller
{
    public function index()
{
    $keperluans = Keperluan::all();
    return view('admin.keperluan.index', compact('keperluans'));
}

    public function create()
    {
        return view('admin.keperluan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Keperluan::create($request->all());

        return redirect()->route('keperluan.index')
                         ->with('success', 'Keperluan berhasil ditambahkan');
    }

       public function edit($id)
    {
        $keperluan = Keperluan::findOrFail($id);
        return view('admin.keperluan.edit', compact('keperluan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $keperluan = Keperluan::findOrFail($id);
        $keperluan->update($request->all());

        return redirect()->route('keperluan.index')
                         ->with('success', 'Keperluan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $keperluan = Keperluan::findOrFail($id);
        $keperluan->delete();

        return redirect()->route('keperluan.index')
                         ->with('success', 'Keperluan berhasil dihapus');
    }
}