<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Denda;
use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Carbon;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class DendaEmail extends Mailable implements ShouldQueue
{
    use Queueable;

    public $peminjaman;
    public $user;
    public $denda;

    public function __construct(Peminjaman $peminjaman, User $user, Denda $denda)
    {
        $this->peminjaman = $peminjaman;
        $this->user = $user;
        $this->denda = $denda;
        
    }

    public function build()
    {
        $date = Carbon::parse($this->denda->created_at)->locale('id')->translatedFormat('d F Y');

        return $this->subject('Denda Peminjaman | '.$this->user->username.' | Pada Tanggal '.$date)
                    ->view('email.send_denda_email');
                
    }
}
