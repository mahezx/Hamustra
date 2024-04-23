<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Carbon;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResultSubmissionPeminjamanEmail extends Mailable implements ShouldQueue
{
    use Queueable;

    public $peminjaman;
    public $user;

    public function __construct(Peminjaman $peminjaman, User $user)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
        
    }

    public function build()
    {
        $date = Carbon::parse($this->peminjaman->created_at)->locale('id')->translatedFormat('d F Y');

        return $this->subject('Hasil Approval Pengajuan | '.$this->user->username.' | Pada Tanggal '.$date)
                    ->view('email.result_submission_peminjaman_email');
                
    }
}
