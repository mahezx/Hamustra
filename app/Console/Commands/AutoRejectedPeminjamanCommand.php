<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use Illuminate\Console\Command;

class AutoRejectedPeminjamanCommand extends Command
{
    protected $signature = 'peminjaman:auto-rejected-peminjaman-command';

    protected $description = 'Sebuah function yang akan tertrigger otomatis apabila ada peminjaman yang telat mengambil buku, ketika peminjaman tersebut telah diallowed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try{
            $today = now()->toDateString();
            $status = 'allowed';

            $latePeminjaman = Peminjaman::with('buku', 'user')
                ->where('status_peminjaman', $status)
                ->whereDate('tanggal_peminjaman', '<', $today)
                ->get();

            foreach ($latePeminjaman as $peminjaman) {
                $peminjaman->status_peminjaman = 'rejected';
                $peminjaman->keterangan_lainnya = 'Peminjaman ditolak dikarenakan kamu telat dalam meminjam bukunya, sebagaimana tertuliskan dalam tanggal peminjamannya. Sehingga kami memutuskan untuk menolak dan membatalkan peminjaman mu';
                $peminjaman->save();
            }

            $this->info('Update ' . count($latePeminjaman) . ' peminjaman yang diubah menjadi ditolak');
        }catch (\Exception $e) {
            $errorMessage = 'Error: ' . $e->getMessage();
            $stackTrace = $e->getTraceAsString();
        
            // Log the error
            Log::error($errorMessage);
            Log::error($stackTrace);
        
            // Display the error in the console
            $this->error($errorMessage);
            $this->error($stackTrace);
        }
    }
}
