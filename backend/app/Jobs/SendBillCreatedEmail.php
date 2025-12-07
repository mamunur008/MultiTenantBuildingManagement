<?php
namespace App\Jobs;


use App\Models\Bill;
use App\Mail\BillCreated;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;


class SendBillCreatedEmail implements ShouldQueue
{
    use Queueable;
    public function __construct(public Bill $bill)
    {
    }


    public function handle()
    {
        Mail::to($this->bill->flat->tenant->email)
            ->send(new BillCreated($this->bill));
    }
}