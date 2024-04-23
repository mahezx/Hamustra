<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use Illuminate\Console\Command;

class AutoLatePeminjamanCommand extends Command
{
    protected $signature = 'peminjaman:auto-late-peminjaman-command';

    protected $description = 'Sebuah function yang akan tertrigger otomatis apabila ada peminjaman yang telat mengembalikan buku yang dipinjam';

    public function handle()
    {

        try{
            $today = now()->toDateString();
            $status = 'borrowed';

            $latePeminjaman = Peminjaman::with('buku', 'user')
                ->where('status_peminjaman', $status)
                ->whereDate('tanggal_pengembalian', '<', $today)
                ->get();

            foreach ($latePeminjaman as $peminjaman) {
                $peminjaman->status_peminjaman = 'late';
                $peminjaman->save();
            }

            $this->info('Update ' . count($latePeminjaman) . ' peminjaman yang diubah menjadi telat');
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
