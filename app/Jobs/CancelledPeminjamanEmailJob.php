<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use App\Mail\CancelledPeminjamanEmail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CancelledPeminjamanEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $peminjaman;
    protected $user;
    protected $admin;

    public function __construct(Peminjaman $peminjaman, User $user, User $admin)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
        $this->admin = $admin;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        \Mail::to($this->admin->email)->send(new CancelledPeminjamanEmail($this->peminjaman, $this->user, $this->admin));
    }
}
