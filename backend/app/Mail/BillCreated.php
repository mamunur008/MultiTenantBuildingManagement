<?php
namespace App\Mail;


use App\Models\Bill;
use Illuminate\Mail\Mailable;


class BillCreated extends Mailable
{
    public function __construct(public Bill $bill)
    {
    }


    public function build()
    {
        return $this->subject('New Bill Created')
            ->view('emails.bill_created');
    }
}