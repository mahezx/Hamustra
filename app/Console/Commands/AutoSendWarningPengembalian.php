<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use App\Jobs\SendWarningPengembalianEmailJob;

class AutoSendWarningPengembalian extends Command
{
    protected $signature = 'peminjaman:auto-send-warning-pengembalian-command';
    protected $description = 'Sebuah function yang akan tertrigger otomatis apabila ada peminjaman yang memiliki tenggat 1 hari dalam konteks tanggal_pengembaliannya';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $tomorrow = Carbon::tomorrow()->toDateString();
            $latePeminjaman = Peminjaman::whereDate('tanggal_pengembalian', $tomorrow)->where('status_peminjaman', 'borrowed')->get();
            foreach ($latePeminjaman as $peminjaman) {
                $user = User::findOrFail($peminjaman->user_id);
                Queue::push(new SendWarningPengembalianEmailJob($peminjaman, $user));
            }
            $this->info('Mengirim email peringatan pengembalian buku ' . count($latePeminjaman) . 'orang ');
        } catch (\Exception $e) {
            $errorMessage = 'Error: ' . $e->getMessage();
            $stackTrace = $e->getTraceAsString();
            Log::error($errorMessage);
            Log::error($stackTrace);
            $this->error($errorMessage);
            $this->error($stackTrace);
        }
    }
}
