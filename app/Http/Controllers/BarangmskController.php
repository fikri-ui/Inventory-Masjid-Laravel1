<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Barangmsk;
use Illuminate\Http\Request;

class BarangmskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Barangmsk::all();
        return view('barangmsk.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $barangs = \App\Models\Barang::all(); 
    return view('barangmsk.create', compact('barangs'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    Barangmsk::create([
        'barang_id' => $request->barang_id,
        'jumlah'    => $request->jumlah,
        'sumber'    => $request->sumber,
        'tanggal'   => $request->tanggal,
    ]);
    $barang = \App\Models\Barang::find($request->barang_id);
    if ($barang) {
        $barang->stok = $barang->stok + $request->jumlah;
        $barang->save();
    }
    return redirect('/barangmsk')->with('success', 'Data berhasil disimpan dan stok bertambah!');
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
        $row = Barangmsk::findOrFail($id);
        $barangs = \App\Models\Barang::all(); 
        return view('barangmsk.edit', compact('row', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $row = Barangmsk::findOrFail($id);
    $barang = \App\Models\Barang::findOrFail($row->barang_id);
    $barang->stok = $barang->stok - $row->jumlah;
    $barang->save();
    $row->update([
        'barang_id' => $request->barang_id,
        'jumlah'    => $request->jumlah,
        'sumber'    => $request->sumber,
        'tanggal'   => $request->tanggal,
    ]);
    $barangBaru = \App\Models\Barang::findOrFail($request->barang_id);
    $barangBaru->stok = $barangBaru->stok + $request->jumlah;
    $barangBaru->save();
    return redirect('/barangmsk')->with('success', 'Data dan stok berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Barangmsk::findOrFail($id);
        $barang = \App\Models\Barang::findOrFail($row->barang_id);
        $barang->stok = $barang->stok - $row->jumlah;
        $barang->save();
        $row->delete();
        return redirect('/barangmsk')->with('success', 'Data barang masuk berhasil dihapus dan stok dikurangi!');
    }

public function cetak()
{
    $rows = Barangmsk::with('barang')->get();
    return view('barangmsk.cetak', compact('rows'));
}


}
