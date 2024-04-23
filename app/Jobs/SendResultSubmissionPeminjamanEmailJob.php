<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use App\Mail\RequestPeminjamanEmail;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\ResultSubmissionPeminjamanEmail;

class SendResultSubmissionPeminjamanEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $peminjaman;
    protected $user;

    public function __construct(Peminjaman $peminjaman, User $user)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        \Mail::to($this->user->email)->send(new ResultSubmissionPeminjamanEmail($this->peminjaman, $this->user));
    }
}
