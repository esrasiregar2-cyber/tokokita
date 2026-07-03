<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|min:3',
            'pengarang' => 'required|min:3',
            'tahun_terbit' => 'required|numeric',
            'sinopsis' => 'nullable|string',
            'sampul_buku' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('sampul_buku')) {
            $data['sampul_buku'] =
                $request->file('sampul_buku')
                        ->store('sampul', 'public');
        }

        Buku::create($data);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Berhasil menambahkan buku!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required|min:3',
            'pengarang' => 'required|min:3',
            'tahun_terbit' => 'required|numeric',
            'sinopsis' => 'nullable|string',
            'sampul_buku' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('sampul_buku')) {

            // hapus gambar lama
            if (
                $buku->sampul_buku &&
                Storage::disk('public')->exists($buku->sampul_buku)
            ) {
                Storage::disk('public')->delete($buku->sampul_buku);
            }

            // simpan gambar baru
            $data['sampul_buku'] =
                $request->file('sampul_buku')
                        ->store('sampul', 'public');
        }

        $buku->update($data);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil diupdate!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if (
            $buku->sampul_buku &&
            Storage::disk('public')->exists($buku->sampul_buku)
        ) {
            Storage::disk('public')->delete($buku->sampul_buku);
        }

        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus!');
    }

    public function exportPdf()
    {
        $bukus = Buku::all();

        $pdf = Pdf::loadView('buku.pdf', compact('bukus'));

        return $pdf->download('katalog-buku.pdf');
    }
}