<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    // ===================== INDEX =====================
    public function index()
    {
        $data_produk = Produk::all();
        return view('produk.index', compact('data_produk'));
    }

    // ===================== CREATE =====================
    public function create()
    {
        return view('produk.create');
    }

    // ===================== STORE =====================
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_produk' => 'required|min:3',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('produk_images', 'public');
            $validatedData['gambar'] = $path;
        }

        Produk::create($validatedData);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    // ===================== EDIT =====================
    public function edit($id)
    {
        $data_produk = Produk::findOrFail($id);
        return view('produk.edit', compact('data_produk'));
    }

    // ===================== UPDATE =====================
    public function update(Request $request, $id)
    {
        $data_produk = Produk::findOrFail($id);

        $data = $request->validate([
            'nama_produk' => 'required|min:3',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {

            if (
                $data_produk->gambar &&
                Storage::disk('public')->exists($data_produk->gambar)
            ) {
                Storage::disk('public')->delete($data_produk->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('produk_images', 'public');
        }

        $data_produk->update($data);

        return redirect('/produk')->with('success', 'Produk berhasil diupdate!');
    }

    // ===================== DELETE =====================
    public function destroy($id)
    {
        $data_produk = Produk::findOrFail($id);

        if (
            $data_produk->gambar &&
            Storage::disk('public')->exists($data_produk->gambar)
        ) {
            Storage::disk('public')->delete($data_produk->gambar);
        }

        $data_produk->delete();

        return redirect('/produk')->with('success', 'Data produk berhasil dihapus!');
    }

    // ===================== EXPORT PDF =====================
    public function exportPdf()
{
    $data_produk = Produk::all();

    $pdf = Pdf::loadView('produk.pdf', [
        'data_produk' => $data_produk
    ]);

    return $pdf->stream('Laporan-Inventaris-TokoKita.pdf');
}

    // ===================== CUSTOMER =====================
    public function customer()
    {
        $data_produk = Produk::all();
        return view('customer.index', compact('data_produk'));
    }
}