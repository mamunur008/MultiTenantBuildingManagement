<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;
use App\Models\Bill;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BillPaidMail extends Mailable
{
    public $bill;
    public function __construct(Bill $bill)
    {
        $this->bill = $bill;
    }
    public function build()
    {
        return $this->subject('Bill paid')->view('emails.bill-paid')->with(['bill' => $this->bill]);
    }
}
