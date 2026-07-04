<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangMasuks = BarangMasuk::with(['barang','supplier'])->latest()->paginate(10);
        return view('Barang-masuk.index', compact('barangMasuks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $barangs = Barang::all();
        return view('Barang-masuk.create', compact('suppliers','barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'=>'required|exists:suppliers,id',
            'barang_id'=>'required|exists:barangs,id',
            'jumlah'=>'required|integer|min:1',
            'harga_beli'=>'required|numeric|min:0',
            'tanggal_masuk'=>'required|date',
            'keterangan'=>'nullable|string',
        ]);
        BarangMasuk::create($request->all());

        //update stok barang
        $barang=Barang::findOrFail($request->barang_id);
        $barang->stok+=$request->jumlah;
        $barang->save();

        return redirect()->route('barang-masuks.index')->with('success','Barang masuk berhasil ditambahkan');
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
    public function edit(BarangMasuk $barangMasuk)
    {
        $suppliers = Supplier::all();
        $barangs = Barang::all();
        return view('Barang-masuk.edit', compact('barangMasuk', 'suppliers', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $request->validate([
            'supplier_id'=>'required|exists:suppliers,id',
            'barang_id'=>'required|exists:barangs,id',
            'jumlah'=>'required|integer|min:1',
            'harga_beli'=>'required|numeric|min:0',
            'tanggal_masuk'=>'required|date',
            'keterangan'=>'nullable|string',
        ]);

        // Jika barang berubah, kembalikan stok lama dan tambahkan ke barang baru
        if ($barangMasuk->barang_id != $request->barang_id) {
            // Kurangi stok dari barang lama
            $barangLama = Barang::findOrFail($barangMasuk->barang_id);
            $barangLama->stok -= $barangMasuk->jumlah;
            $barangLama->save();

            // Tambahkan stok ke barang baru
            $barangBaru = Barang::findOrFail($request->barang_id);
            $barangBaru->stok += $request->jumlah;
            $barangBaru->save();
        } else {
            // Jika barang sama, update selisih jumlah
            $selisih = $request->jumlah - $barangMasuk->jumlah;
            $barang = Barang::findOrFail($request->barang_id);
            $barang->stok += $selisih;
            $barang->save();
        }

        $barangMasuk->update($request->all());

        return redirect()->route('barang-masuks.index')->with('success','Barang masuk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        //Kurangi stok kembali
        $barang=Barang::findOrFail($barangMasuk->barang_id);
        $barang->stok-=$barangMasuk->jumlah;
        $barang->save();

        $barangMasuk->delete();
        return redirect()->route('barang-masuks.index')->with('success','Barang masuk berhasil dihapus');
    }

    /**
     * Export barang masuk to Excel
     */
    public function export()
    {
        $barangMasuks = BarangMasuk::with(['barang','supplier'])->get();

        // Create CSV content
        $output = fopen('php://output', 'w');
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="Laporan_Barang_Masuk_' . date('Y-m-d_H-i-s') . '.xlsx"');
        
        // Add BOM for UTF-8 Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['No', 'Supplier', 'Barang', 'Kode Barang', 'Jumlah', 'Satuan', 'Harga Beli', 'Total Harga', 'Tanggal Masuk', 'Keterangan']);
        
        // Data
        $no = 1;
        foreach ($barangMasuks as $item) {
            $totalHarga = $item->harga_beli * $item->jumlah;
            fputcsv($output, [
                $no++,
                $item->supplier->nama ?? '-',
                $item->barang->nama_barang ?? '-',
                $item->barang->kode_barang ?? '-',
                $item->jumlah,
                $item->barang->satuan ?? 'pcs',
                number_format($item->harga_beli, 0, ',', '.'),
                number_format($totalHarga, 0, ',', '.'),
                date('d-m-Y', strtotime($item->tanggal_masuk)),
                $item->keterangan ?? '-'
            ]);
        }
        
        fclose($output);
        exit;
    }
}
