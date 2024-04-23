<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\StokBuku;
use App\Models\UlasanBuku;
use App\Exports\BukuExport;
use App\Imports\BukuImport;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use App\Models\KategoriBukuRelasi;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buku = Buku::with('kategoriBuku', 'kategoriBuku_Relasi','stokBuku')->get();
        return view('data.buku.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoriBuku = KategoriBuku::get();
        return view('data.buku.create', compact('kategoriBuku'));
    }

    public function getKategoriBuku()
    {
        $kategoriBuku = KategoriBuku::pluck('nama_kategori', 'id')->toArray();

        return response()->json($kategoriBuku);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validatedData = $request->validate([
                'judulBuku' => 'required|string',
                'cover' => 'required',
                'jumlahHalaman' => 'required|integer',
                'penulisBuku' => 'required|string',
                'penerbitBuku' => 'required|string',
                'tahunTerbit' => 'required|integer',
                'hargaBuku' => 'required|integer',
                'deskripsiBuku' => 'required|string',
                'jumlahBuku' => 'required|integer',
                'kategoriBuku' => 'required'
            ]);

            if ($request->hasFile('cover')) {
                $photo = $request->file('cover');
                $destinationPath = 'public/cover';
                $filename = 'cover_' . uniqid() . '_' . time() . '.' . $photo->getClientOriginalExtension();
                $urlCover = 'cover/' . $filename;
                $storedPath = $photo->storeAs($destinationPath, $filename);
            }
            
            $buku = Buku::create([
                'judul' => $validatedData['judulBuku'],
                'penulis' => $validatedData['penulisBuku'],
                'penerbit' => $validatedData['penerbitBuku'],
                'tahun_terbit' => $validatedData['tahunTerbit'],
                'deskripsi_buku' => $validatedData['deskripsiBuku'],
                'harga' => $validatedData['hargaBuku'],
                'cover' => $urlCover,
                'jumlah_halaman' =>  $validatedData['jumlahHalaman'],
                'is_enable' => true,
            ]);

            $kategoriBukuIds = $request->input('kategoriBuku');

            foreach ($kategoriBukuIds as $kategoriBukuId) {
                KategoriBukuRelasi::create([
                    'buku_id' => $buku->id,
                    'kategori_id' => $kategoriBukuId
                ]);
            }

            StokBuku::create([
                'buku_id' => $buku->id,
                'jumlah_buku' => $validatedData['jumlahBuku'],
            ]);
           
            DB::commit();
            
            return redirect()->route('data.buku')->with(['success' => "Buku baru berhasil ditambahkan"]);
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
    public function show($id)
    {
        $buku = Buku::with('kategoriBuku', 'kategoriBuku_Relasi', 'stokBuku', 'ulasanBuku')->findOrFail($id);
        $kategoriBuku = KategoriBukuRelasi::with('buku','kategoriBuku')->where('buku_id', $buku->id)->get();
        $ulasan = UlasanBuku::with('buku','user')->where('buku_id', $buku->id)->get();
        $averageRating = $ulasan->avg('rating');
        $ratingCount = $ulasan->count();
        return view('data.buku.detail', compact('buku', 'kategoriBuku', 'ulasan', 'averageRating', 'ratingCount'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::with('kategoriBuku', 'kategoriBuku_Relasi', 'stokBuku')->findOrFail($id);
        $selectedKategori = $buku->kategoriBuku_Relasi->pluck('kategori_id')->toArray();
        $kategoriBuku = KategoriBuku::get();
        return view('data.buku.edit', compact('buku', 'kategoriBuku', 'selectedKategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $buku = Buku::with('kategoriBuku', 'kategoriBuku_Relasi', 'stokBuku')->findOrFail($id);
            // $kategoriBukuu = KategoriBukuRelasi::where('buku_id', $buku->id)->get();
            $stokBuku = StokBuku::where('buku_id', $buku->id)->first();
            $old_cover = $buku->cover;
            $input = $request->all();

            if ($request->hasFile('cover')) {
                $photo = $request->file('cover');
                $destinationPath = 'public/cover';
                $filename = 'cover_' . uniqid() . '_' . time() . '.' . $photo->getClientOriginalExtension();
                $urlCover = 'cover/' . $filename;
                $storedPath = $photo->storeAs($destinationPath, $filename);
            
                $input['cover'] = $urlCover;
            
                if ($old_cover) {
                    Storage::delete('public/' . $old_cover);
                }

            } else {
                $input['cover'] = $old_cover;
            }

            $buku->update([
                'judul' => $input['judulBuku'],
                'penulis' => $input['penulisBuku'],
                'penerbit' => $input['penerbitBuku'],
                'tahun_terbit' => $input['tahunTerbit'],
                'deskripsi_buku' => $input['deskripsiBuku'],
                'harga' => $input['hargaBuku'],
                'cover' => $input['cover'],
                'jumlah_halaman' => $input['jumlahHalaman'],
                'is_enable' => true,
            ]);

            $kategoriBukuIds = $input['kategoriBuku'];

            $kategoriBukus = KategoriBukuRelasi::where('buku_id', $buku->id)->get();
            foreach ($kategoriBukus as $kategoriBuku) {
                if (in_array($kategoriBuku->kategori_id, $kategoriBukuIds)) {
                    $kategoriBuku->update([
                        'buku_id' => $buku->id,
                    ]);
                } else {
                    $kategoriBuku->delete();
                }
            }
            
            foreach ($kategoriBukuIds as $kategoriBukuId) {
                if (!$kategoriBukus->contains('kategori_id', $kategoriBukuId)) {
                    KategoriBukuRelasi::create([
                        'buku_id' => $buku->id,
                        'kategori_id' => $kategoriBukuId
                    ]);
                }
            }
            

            $stokBuku->update([
                'buku_id' => $buku->id,
                'jumlah_buku' => $input['jumlahBuku'],
            ]);
    
            DB::commit();
            
            return redirect()->route('data.buku')->with(['success' => "Buku berhasil diupdate"]);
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
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $buku = Buku::findOrFail($id);
            $kategoriBuku = KategoriBukuRelasi::where('buku_id', $buku->id)->get();
            $stokBuku = StokBuku::where('buku_id', $buku->id)->delete(); 

            foreach ($kategoriBuku as $item) {
                $item->delete();
            }

            $buku->delete();
            
            DB::commit();
            return redirect()->route('data.buku')->with(['success' => "Buku berhasil dihapus"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    public function exportBuku()
    {
        return Excel::download(new BukuExport(), 'Data-Buku.xlsx');
    }

    public function importBuku(Request $request)
    {
        try {
            $this->validate($request, [
                'importFile' => 'required|mimes:csv,xls,xlsx'
            ]);

            $file = $request->file('importFile');

            $nama_file = rand() . $file->getClientOriginalName();

            $file->move('storage/import', $nama_file);

            Excel::import(new BukuImport, public_path('storage/import/' . $nama_file));

            return redirect('/data/buku')->with(['success' => "Data berhasil diimport."]);
        } catch (\Throwable $th) {
            return redirect('/data/buku')->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    public function downloadTemplateImportBuku()
    {
        $file_path = public_path("import/Template-Data-Buku.xlsx");

        if (file_exists($file_path)) {
            return response()->download($file_path);
        } else {
            return redirect('/data/buku')->with('error', 'File not found.');
        }
    }
}
