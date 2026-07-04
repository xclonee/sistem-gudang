<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs=Barang::latest()->paginate(10);
        return view ('barang.index',compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'=>'required|unique:barangs|max:50',
            'nama_barang'=>'required|string|max:255',
            'kategori'=>'nullable|string|max:100',
            'satuan'=>'nullable|string|max:50',
            'stok'=>'required|integer|min:0',
            'harga_beli'=>'required|numeric|min:0',
            'harga_jual'=>'required|numeric|min:0',
            'gambar'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');
        if ($request->hasFile('gambar')){
            $data['gambar']= $request->file('gambar')->store('barangs','public');
        }
        

        Barang::create($data);
        return redirect()->route('barangs.index')->with('success','Barang berhasil ditambahkan!');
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
    public function edit(Barang $barang)
    {
        return view('barangs.edit',compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang'=>'required|unique:barangs,kode_barang,'.$barang->id.'|max:50',
            'nama_barang'=>'required|string|max:255',
            'kategori'=>'nullable|string|max:100',
            'satuan'=>'nullable|string|max:50',
            'stok'=>'required|integer|min:0',
            'harga_beli'=>'required|numeric|min:0',
            'harga_jual'=>'required|numeric|min:0',
            'gambar'=>'nullable|image|mimes:jpeg,png,jpg,gif/max:2048',
        ]);

        $barang->update($request->all());
        return redirect()->route('barangs.index')->with('success','Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route ('barangs.index')->with('success','Barang berhasil dihapus!');
    }
}
