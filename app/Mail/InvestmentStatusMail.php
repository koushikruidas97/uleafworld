<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvestmentStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
   public $investment;

    public function __construct($investment)
    {
        $this->investment = $investment;
    }
    
    public function build()
    {
        return $this->subject('Investment Status - Uleaf World')
                    ->markdown('emails.investment.status');
    }
}
