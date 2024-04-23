<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Carbon;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class CancelledPeminjamanEmail extends Mailable implements ShouldQueue
{
    use Queueable;

    public $peminjaman;
    public $user;
    public $admin;

    public function __construct(Peminjaman $peminjaman, User $user, User $admin)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
        $this->admin = $admin;
        
    }

    public function build()
    {
        $date = Carbon::parse($this->peminjaman->created_at)->locale('id')->translatedFormat('d F Y');

        return $this->subject('Peminjaman Buku Dibatalkan | '.$this->user->username.' | Pada Tanggal '.$date)
                    ->view('email.cancelled_peminjaman_email');
                
    }
}
