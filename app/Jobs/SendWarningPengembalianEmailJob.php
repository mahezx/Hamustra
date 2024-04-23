<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use App\Mail\SendWarningPengembalianEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendWarningPengembalianEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $peminjaman;
    protected $user;

    public function __construct(Peminjaman $peminjaman, User $user)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
    }

    public function handle()
    {
        Mail::to($this->user->email)->send(new SendWarningPengembalianEmail($this->peminjaman, $this->user));
    }
}