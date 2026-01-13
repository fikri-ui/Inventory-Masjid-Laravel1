<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Barangklr;
use Illuminate\Http\Request;

class BarangklrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Barangklr::all();
        return view('barangklr.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $barangs = \App\Models\Barang::all(); 
    return view('barangklr.create', compact('barangs'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $barang = \App\Models\Barang::find($request->barang_id);
    if ($barang->stok < $request->jumlah) {
        return redirect()->back()->with('error', 'Stok tidak mencukupi! Stok saat ini: ' . $barang->stok);
    }
    Barangklr::create([
        'barang_id'  => $request->barang_id,
        'jumlah'     => $request->jumlah,
        'keterangan' => $request->keterangan,
        'tanggal'    => $request->tanggal,
    ]);
    $barang->stok = $barang->stok - $request->jumlah;
    $barang->save();
    return redirect('/barangklr')->with('success', 'Data barang keluar berhasil disimpan!');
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
        $row = Barangklr::findOrFail($id);
        $barangs = \App\Models\Barang::all(); 
        return view('barangklr.edit', compact('row', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, string $id)
{
    $row = Barangklr::findOrFail($id);
    $barangLama = \App\Models\Barang::findOrFail($row->barang_id);
    $barangLama->stok = $barangLama->stok + $row->jumlah;
    $barangLama->save();
    $row->update([
        'barang_id'  => $request->barang_id,
        'jumlah'     => $request->jumlah,
        'keterangan' => $request->keterangan,
        'tanggal'    => $request->tanggal,
    ]);
    $barangBaru = \App\Models\Barang::findOrFail($request->barang_id);
    $barangBaru->stok = $barangBaru->stok - $request->jumlah;
    $barangBaru->save();
    return redirect('/barangklr')->with('success', 'Data barang keluar dan stok berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Barangklr::findOrFail($id);
        $barang = \App\Models\Barang::findOrFail($row->barang_id);
        $barang->stok = $barang->stok + $row->jumlah;
        $barang->save();
        $row->delete();
        return redirect('/barangklr')->with('success', 'Data barang keluar berhasil dihapus dan stok dikembalikan!');
    }

    public function cetak()
{
    // Mengambil semua data transaksi barang keluar beserta relasi barangnya
    $rows = \App\Models\Barangklr::with('barang')->get();
    
    // Kita arahkan ke file view baru
    return view('barangklr.cetak', compact('rows'));
}
}
