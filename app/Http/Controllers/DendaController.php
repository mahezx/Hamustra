<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use App\Exports\DendaExport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Jobs\SendDendaEmailJob;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Queue;

class DendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $today = Carbon::today('Asia/Jakarta');
        $denda = Denda::with('peminjaman', 'user')->where('status_denda', 'belum_lunas')->get();
        return view('denda.index', compact('denda', 'today'));
    }

    /**
     * Display the specified resource.
     */             
    public function show($id)
    {
        $denda = Denda::with('peminjaman', 'user')->findOrFail($id);
        $ulasan = UlasanBuku::with('buku','user')->where('buku_id', $denda->peminjaman->buku_id)->get();
        $averageRating = $ulasan->avg('rating');
        $ratingCount = $ulasan->count();
        return view('denda.detail', compact('denda','averageRating','ratingCount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function approval_denda(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $denda = Denda::with('peminjaman', 'user')->findOrFail($id);
            $peminjaman = Peminjaman::findOrFail($denda->peminjaman_id);
            $user = User::findOrFail($denda->user_id);
            $jumlahYangDibayar = $request->input('jumlahDibayar');
            $statusDendanya = '';

            if($jumlahYangDibayar == $denda->total_denda){
                $statusDendanya = 'lunas';
                $denda->update([
                    'status_denda' => $statusDendanya,
                    'jumlah_dibayar' => $jumlahYangDibayar,
                ]);
                $peminjaman->update([
                    'status_peminjaman' => 'returned'
                ]);
            }elseif($jumlahYangDibayar < $denda->total_denda){
                $statusDendanya = 'belum_lunas';
                $denda->update([
                    'status_denda' => $statusDendanya,
                    'jumlah_dibayar' => $jumlahYangDibayar,
                ]);
            }

            Queue::push(new SendDendaEmailJob($peminjaman, $user, $denda));

            DB::commit();
            
            return redirect()->route('denda')->with(['success' => "Data denda ". $denda->user->username ." berhasil diubah"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    public function exportDenda($year)
    {
        return Excel::download(new DendaExport($year), 'Data-Denda ('. $year  .').xlsx');
    }

}
