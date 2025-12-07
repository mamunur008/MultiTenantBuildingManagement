<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;
use App\Models\Bill;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BillCreatedMail extends Mailable
{
    public $bill;
    public function __construct(Bill $bill)
    {
        $this->bill = $bill;
    }
    public function build()
    {
        return $this->subject('New bill created')->view('emails.bill-created')->with(['bill' => $this->bill]);
    }
}
