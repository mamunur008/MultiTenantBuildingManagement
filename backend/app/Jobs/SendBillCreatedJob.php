<?php
namespace App\Jobs;

use App\Models\Bill;
use App\Mail\BillCreatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBillCreatedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    // use Queueable;
    public function __construct(public int $billId)
    {
    }
    public function handle()
    {
        $bill = Bill::find($this->billId);
        if (!$bill)
            return;
        $tenantEmail = $bill->flat->tenant_id ? \App\Models\Tenant::find($bill->flat->tenant_id)?->email : null;
        if ($tenantEmail)
            Mail::to($tenantEmail)->send(new BillCreatedMail($bill));
    }
}
