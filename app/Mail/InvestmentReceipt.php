<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvestmentReceipt extends Mailable
{
    use Queueable, SerializesModels;

    public $investment, $investor, $plan;

    public function __construct($investment, $investor, $plan)
    {
        $this->investment = $investment;
        $this->investor = $investor;
        $this->plan = $plan;
    }

    public function build()
    {
        return $this->subject('Your Investment Payment Receipt')
                    ->view('emails.investment-receipt');
    }
}

