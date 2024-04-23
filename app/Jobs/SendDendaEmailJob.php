<?php

namespace App\Jobs;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Denda;
use App\Mail\DendaEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendDendaEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $peminjaman;
    protected $user;
    protected $denda;

    public function __construct(Peminjaman $peminjaman, User $user, Denda $denda)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
        $this->denda = $denda;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        \Mail::to($this->user->email)->send(new DendaEmail($this->peminjaman, $this->user, $this->denda));
    }

}
