<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use App\Models\KategoriBukuRelasi;
use Illuminate\Support\Facades\DB;

class KategoriBukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori_buku = KategoriBuku::leftJoin('kategoribuku_relasi', 'kategori_buku.id', '=', 'kategoribuku_relasi.kategori_id')
        ->leftJoin('buku', 'kategoribuku_relasi.buku_id', '=', 'buku.id')
        ->leftJoin('stok_buku', 'buku.id', '=', 'stok_buku.buku_id')
        ->select('kategori_buku.id', 'kategori_buku.nama_kategori', DB::raw('SUM(stok_buku.jumlah_buku) as jumlah_buku'))
        ->groupBy('kategori_buku.id', 'kategori_buku.nama_kategori')
        ->get();

    // dd($kategori_buku);
        return view('data.kategori_buku.index', compact('kategori_buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validatedData = $request->validate([
                'kategoriBuku' => 'required|string|unique:kategori_buku,nama_kategori',
            ]);
            
            KategoriBuku::create([
                'nama_kategori' => $validatedData['kategoriBuku'],
                'is_enable' => true,
            ]);
           
            DB::commit();
            
            return redirect()->route('data.kategori_buku')->with(['success' => "Kategori buku baru berhasil ditambahkan"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $books = Buku::with('kategoriBuku', 'kategoriBuku_Relasi', 'stokBuku')->whereHas('kategoriBuku_Relasi', function ($query) use ($id) {
            $query->where('kategori_id', $id);
        })->get();

        return $books->toArray();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'kategoriBuku' => 'required|string|max:255',
            ]);
    
            $kategoriBuku = KategoriBuku::findOrFail($id);

            $kategoriBuku->update([
                'nama_kategori' => $request->kategoriBuku
            ]);
    
            DB::commit();
            return redirect()->back()->with(['success' => "Kategori buku berhasil diupdate"]);
           
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $kategoriBuku = KategoriBuku::findOrFail($id);
            $kategoriBuku->delete();
            
            DB::commit();
            return redirect()->back()->with(['success' => "Kategori buku berhasil dihapus"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }
}
