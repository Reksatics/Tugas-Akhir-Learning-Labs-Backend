<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index(Request $request)
{
    $barang = Barang::query();


    if ($request->search) {
        $barang->where('nama', 'like', '%'.$request->search.'%');
    }

    if ($request->kategori) {
        $barang->where('kategori', $request->kategori);
    }

    if ($request->kondisi) {
        $barang->where('kondisi', $request->kondisi);
    }

    $barang = $barang->get();

    
    $totalQty = $barang->sum('jumlah');
    $totalItems = $barang->count();
    $categories = $barang->groupBy('kategori')->count();
    $conditions = $barang->groupBy('kondisi')->count();

    return view('items.index', compact(
        'barang','totalQty','totalItems','categories','conditions'
    ));
}

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'jumlah'=>'required|integer|min:0',
            'kategori'=>'required',
            'kondisi'=>'required',
        ]);

        Barang::create($request->all());
        return redirect()->route('items.index')->with('success','Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Barang::findOrFail($id);
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'=>'required',
            'jumlah'=>'required|integer|min:0',
            'kategori'=>'required',
            'kondisi'=>'required',
        ]);

        $item = Barang::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('items.index')->with('success','Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Barang::findOrFail($id);
        $item->delete();
        return redirect()->route('items.index')->with('success','Barang berhasil dihapus');
    }
}
