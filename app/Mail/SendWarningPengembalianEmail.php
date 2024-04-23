<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendWarningPengembalianEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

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
        return $this->subject('Peringatan Pengembalian Buku | '.$this->user->username)
                    ->view('email.warning_pengembalian_buku_email');
    }
}
