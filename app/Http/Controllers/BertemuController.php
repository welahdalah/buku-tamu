<?php

namespace App\Http\Controllers;

use App\Models\Bertemu;
use Illuminate\Http\Request;

class BertemuController extends Controller
{
    public function index()
    {
        $bertemus = Bertemu::latest()->get();
        return view('admin.bertemu.index', compact('bertemus'));
    }

    public function create()
    {
        return view('admin.bertemu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Bertemu::create($request->all());

        return redirect()->route('bertemu.index')
                        ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $bertemu = Bertemu::findOrFail($id);
        return view('admin.bertemu.edit', compact('bertemu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $bertemu = Bertemu::findOrFail($id);
        $bertemu->update($request->all());

        return redirect()->route('bertemu.index')
                        ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $bertemu = Bertemu::findOrFail($id);
        $bertemu->delete();

        return redirect()->route('bertemu.index')
                        ->with('success', 'Data berhasil dihapus');
    }
}

