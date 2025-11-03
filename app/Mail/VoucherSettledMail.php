<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class VoucherSettledMail extends Mailable
{
    use Queueable, SerializesModels;

    public $topup;
    public $month;
    public $voucherDate;
    public $interest;
    public $monthLabel;

    public function __construct($topup, $month, $voucherDate, $interest, $monthLabel)
    {
        $this->topup = $topup;
        $this->month = $month;
        $this->voucherDate = $voucherDate;
        $this->interest = $interest;
        $this->monthLabel = $monthLabel;
    }

    public function build()
    {
        return $this->subject('Voucher Settled Confirmation - Uleaf World')
                    ->view('emails.voucher_settled');
    }
}

