<?php

namespace App\Http\Controllers;

use App\Models\Data_Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DataBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Data_Barang::with('kategori_barang')->paginate(5);
        // dd($barang);
        return view('barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:data_barangs,kode_barang',
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'harga' => 'required|numeric'
        ]);

        Data_Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga
        ]);

        return redirect()->route('barang.index')->with('success', 'data barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(data_barang $data_barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($kode_barang)
    {
        $barang = Data_Barang::where('kode_barang', $kode_barang)->first();
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $kode_barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga' => 'required|numeric'
        ]);

        Data_Barang::where('kode_barang', $kode_barang)->update([
            'nama_barang' => $request->nama_barang,
            'harga' => $request->harga
        ]);

        return redirect()->route('barang.index')->with('success', 'data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($kode_barang)
    {
        Data_Barang::where('kode_barang', $kode_barang)->delete();
        return redirect()->route('barang.index')->with('success', 'data berhasil dihapus');
    }
}
