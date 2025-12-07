<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;
use App\Models\Bill;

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
