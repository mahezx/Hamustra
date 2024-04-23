<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Denda;
use App\Models\StokBuku;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Jobs\SendDendaEmailJob;
use App\Models\KategoriBukuRelasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use App\Jobs\SendResultSubmissionPeminjamanEmailJob;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index_peminjaman()
    {
        $peminjaman = Peminjaman::with('buku', 'user', 'denda')
        ->where('status_peminjaman', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();
    
    $peminjamanTerima = Peminjaman::with('buku', 'user', 'denda')
        ->where('status_peminjaman', 'allowed')
        ->orderBy('created_at', 'desc')
        ->get();
        return view('transaksi.peminjaman.index', compact('peminjaman', 'peminjamanTerima'));
    }

   
    public function detail_approval_peminjaman($id)
    {
        $peminjaman = Peminjaman::with('buku', 'user','denda')
        ->findOrFail($id);
        $kategoriBuku = KategoriBukuRelasi::with('buku','kategoriBuku')->where('buku_id', $peminjaman->buku->id)->get();
        $ulasan = UlasanBuku::with('buku','user')->where('buku_id', $peminjaman->buku_id)->get();
        $averageRating = $ulasan->avg('rating');
        $ratingCount = $ulasan->count();
        return view('transaksi.peminjaman.detail', compact('peminjaman','kategoriBuku','averageRating','ratingCount'));
    }

    public function showPenerimaan(Request $request, $id)
    {
        $peminjamanDetail = Peminjaman::with('buku', 'user','denda')->findOrFail($id);
        return response()->json([
            'kode_peminjaman' => $peminjamanDetail->kode_peminjaman,
            'nama_peminjam' => $peminjamanDetail->user->nama_lengkap,
            'email_peminjam' => $peminjamanDetail->user->email,
            'status_peminjaman' => $peminjamanDetail->status_peminjaman,
            'tanggal_peminjaman' => $peminjamanDetail->tanggal_peminjaman,
            'tanggal_pengembalian' => $peminjamanDetail->tanggal_pengembalian,
            'buku' => $peminjamanDetail->buku->toArray(),
            'denda' => $peminjamanDetail->denda->toArray(),
        ]);
    }

    public function approval_request(Request $request, $id)
    {
        DB::beginTransaction();
    
        try {
            $peminjaman = Peminjaman::with('buku', 'user', 'denda')->findOrFail($id);
            $input = $request->all();
            $statusPeminjaman = $input['statusPeminjaman'];
            $keteranganLainnya = $input['keteranganLainnya'];
            $jumlahBukuTersedia = $peminjaman->buku->stokBuku->jumlah_buku;
            Log::info($jumlahBukuTersedia);
            $user = User::where('id', $peminjaman->user_id)->first();
    
            if ($statusPeminjaman === 'allowed') {

                if(is_null($jumlahBukuTersedia) || $jumlahBukuTersedia === 0){
                    throw new \Exception("Stok buku tidak tersedia.");
                }

                if ($jumlahBukuTersedia === 1) {
                    $peminjaman->update([
                        'status_peminjaman' => 'allowed',
                    ]);

                    $pendingPeminjamans = Peminjaman::where('buku_id', $peminjaman->buku_id)
                        ->where('status_peminjaman', 'pending')
                        ->where('id', '!=', $id) 
                        ->get();
                        
                    foreach ($pendingPeminjamans as $pendingPeminjaman) {
                        $pendingPeminjaman->update([
                            'status_peminjaman' => 'rejected',
                            'keterangan_lainnya' => 'Buku yang ingin dipinjam tidak tersedia.'
                        ]);
                    }
                }

                $peminjaman->update([
                    'status_peminjaman' => 'allowed',
                ]);

            }else{

                $peminjaman->update([
                    'status_peminjaman' => 'rejected',
                    'keterangan_lainnya' => $keteranganLainnya
                ]);
            }
    
           
    
            Queue::push(new SendResultSubmissionPeminjamanEmailJob($peminjaman, $user));   
    
            DB::commit();
            
            return redirect()->route('transaksi.peminjaman')->with(['success' => "Status peminjaman berhasil diubah"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => $e->getMessage()]);
        }
    }
    




    public function approval_peminjaman(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::with('buku', 'user','denda')->where('id', $id)->first();
            $statusPeminjaman = $request->input('statusPeminjaman');
            $tanggalPeminjaman = $request->input('tanggalpeminjaman');
            $tanggalPengembalian = $request->input('tanggalpengembalian');
            $keteranganLainnya = ($statusPeminjaman !== 'rejected') ? null : $request->input('keteranganLainnya');
            $user = User::where('id', $peminjaman->user_id)->first();

            if ($peminjaman->jumlah_buku == 0) {
                return redirect()->route('transaksi.peminjaman')->with(['error' => "Jumlah buku tidak mencukupi"]);
            }
            
            $tanggalPeminjamanCarbon = Carbon::parse($tanggalPeminjaman);
            $tanggalPengembalianCarbon = Carbon::parse($tanggalPengembalian);

            $intervalInDays = $tanggalPeminjamanCarbon->diffInDays($tanggalPengembalianCarbon);

            if ($intervalInDays !== 5) {
                return back()->withInput()->with(['error' => "Tanggal pengembalian harus tepat 5 hari setelah tanggal peminjaman"]);
            }

            $peminjaman->update([
                'tanggal_peminjaman' => $tanggalPeminjaman,
                'tanggal_pengembalian' => $tanggalPengembalian,
                'status_peminjaman' => $statusPeminjaman,
                'keterangan_lainnya' => $keteranganLainnya
            ]);

            if ($statusPeminjaman == 'rejected') {
                Queue::push(new SendResultSubmissionPeminjamanEmailJob($peminjaman, $user));   
            }

            DB::commit();
            
            return redirect()->route('transaksi.peminjaman')->with(['success' => "Status peminjaman berhasil diubah"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }



    public function index_pengembalian()
    {
        $pengembalian = Peminjaman::with('buku', 'user','denda')
        ->where('status_peminjaman','borrowed') 
        ->orderBy('created_at', 'desc')
        ->get();

        $telat = Peminjaman::with('buku', 'user','denda')
        ->where('status_peminjaman','late') 
         ->orderBy('created_at', 'desc')
        ->get();
        return view('transaksi.pengembalian.index', compact('pengembalian', 'telat'));
    }

    public function detail_approval_pengembalian($id)
    {
        $pengembalian = Peminjaman::with('buku', 'user','denda')
        ->findOrFail($id);
        $kategoriBuku = KategoriBukuRelasi::with('buku','kategoriBuku')->where('buku_id', $pengembalian->buku->id)->get();
        $ulasan = UlasanBuku::with('buku','user')->where('buku_id', $pengembalian->buku_id)->get();
        $averageRating = $ulasan->avg('rating');
        $ratingCount = $ulasan->count();
        return view('transaksi.pengembalian.detail', compact('pengembalian','kategoriBuku','ratingCount','averageRating'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function approval_pengembalian(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::with('buku', 'user','denda')->where('id', $id)->first();
            $statusPeminjaman = $request->input('statusPeminjaman');
            $kategoriDenda = $request->input('kategoriDenda');
            $totalDenda = $request->input('totalDenda');
            $user = User::where('id', $peminjaman->user_id)->first();

            $peminjaman->update([
                'status_peminjaman' => $statusPeminjaman,
            ]);

            if($kategoriDenda === 'buku_rusak'){
                if($totalDenda < 15000){
                    return back()->withInput()->with(['error' => "Total denda tidak boleh kurang dari Rp.15.000"]);
                }

                $denda = Denda::create([
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => $peminjaman->user_id,
                    'kategori_denda' => $kategoriDenda,
                    'total_denda' => $totalDenda,
                    'jumlah_dibayar' => 0,
                    'status_denda' => 'belum_lunas',
                    'is_enable' => true,
                ]);

                Queue::push(new SendDendaEmailJob($peminjaman, $user, $denda));
                
            }elseif($kategoriDenda === 'buku_hilang'){
                $denda = Denda::create([
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => $peminjaman->user_id,
                    'kategori_denda' => $kategoriDenda,
                    'total_denda' => $peminjaman->buku->harga,
                    'jumlah_dibayar' => 0,
                    'status_denda' => 'belum_lunas',
                    'is_enable' => true,
                ]);

                Log::info($denda);

                Queue::push(new SendDendaEmailJob($peminjaman, $user, $denda));
            }

            // dd($user, $peminjaman, $denda);

            DB::commit();
            
            return redirect()->route('transaksi.pengembalian')->with(['success' => "Status peminjaman berhasil diubah"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    public function showTelat(Request $request, $id)
    {
        $peminjamanDetail = Peminjaman::with('buku', 'user','denda')->findOrFail($id);
        return response()->json([
            'kode_peminjaman' => $peminjamanDetail->kode_peminjaman,
            'nama_peminjam' => $peminjamanDetail->user->nama_lengkap,
            'email_peminjam' => $peminjamanDetail->user->email,
            'status_peminjaman' => $peminjamanDetail->status_peminjaman,
            'tanggal_peminjaman' => $peminjamanDetail->tanggal_peminjaman,
            'tanggal_pengembalian' => $peminjamanDetail->tanggal_pengembalian,
            'buku' => $peminjamanDetail->buku->toArray(),
            'denda' => $peminjamanDetail->denda->toArray(),
        ]);
    }

    public function approval_pengembalian_telat(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::with('buku', 'user','denda')->findOrFail($id);
            $kategoriDenda = $request->input('kategoriDenda');
            $totalDenda = $request->input('totalDendaSebenarnya');
            $totalDendaInput = $request->input('totalDenda');
            $user = User::where('id', $peminjaman->user_id)->first();
            // dd($request->all());

            $peminjaman->update([
                'status_peminjaman' => 'fine',
            ]);

            if($kategoriDenda === 'telat_pengembalian'){

               $denda = Denda::create([
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => $peminjaman->user_id,
                    'kategori_denda' => $kategoriDenda,
                    'total_denda' => $totalDenda,
                    'jumlah_dibayar' => 0,
                    'status_denda' => 'belum_lunas',
                    'is_enable' => true,
                ]);

                Queue::push(new SendDendaEmailJob($peminjaman, $user, $denda));

            }elseif($kategoriDenda === 'buku_rusak'){
                if($totalDendaInput < 15000 || $totalDendaInput > 25000){
                    return back()->withInput()->with(['error' => "Total denda tidak boleh kurang dari Rp.15.000 dan tidak boleh lebih dari Rp.25.000!"]);
                }

                $denda = Denda::create([
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => $peminjaman->user_id,
                    'kategori_denda' => $kategoriDenda,
                    'total_denda' => $totalDenda,
                    'jumlah_dibayar' => 0,
                    'status_denda' => 'belum_lunas',
                    'is_enable' => true,
                ]);

                Queue::push(new SendDendaEmailJob($peminjaman, $user, $denda));
            }elseif($kategoriDenda === 'buku_hilang'){
                $denda = Denda::create([
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => $peminjaman->user_id,
                    'kategori_denda' => $kategoriDenda,
                    'total_denda' => $peminjaman->buku->harga,
                    'jumlah_dibayar' => 0,
                    'status_denda' => 'belum_lunas',
                    'is_enable' => true,
                ]);

                Queue::push(new SendDendaEmailJob($peminjaman, $user, $denda));
                
            }

            DB::commit();
            
            return redirect()->route('transaksi.pengembalian')->with(['success' => "Status peminjaman berhasil diubah"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }
}
