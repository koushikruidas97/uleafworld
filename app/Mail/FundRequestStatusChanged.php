<?php

namespace App\Mail; // ✅ Add this

use App\Models\FundRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FundRequestStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $request;

    public function __construct(FundRequest $request)
    {
        $this->request = $request;
    }

    public function build()
    {
        return $this->subject('Fund Request Status Updated')
            ->view('emails.fund-status');
    }
}
