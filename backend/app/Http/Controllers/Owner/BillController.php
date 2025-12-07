<?php
namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;
use App\Jobs\SendBillCreatedJob;
use App\Jobs\SendBillPaidJob;

class BillController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Bill::class, 'bill');
    }

    public function index()
    {
        return Bill::where('owner_id', auth()->id())->with(['flat', 'category'])->paginate(20);
    }

    public function store(Request $r)
    {
        $data = $r->validate(['flat_id' => 'required|exists:flats,id', 'bill_category_id' => 'required|exists:bill_categories,id', 'amount' => 'required|numeric', 'month' => 'required']);
        $data['owner_id'] = auth()->id();
        $bill = Bill::create($data);
        SendBillCreatedJob::dispatch($bill->id);
        return response()->json($bill, 201);
    }

    public function show(Bill $bill)
    {
        $bill->load('owner');
        return $bill;
    }

    public function update(Request $r, Bill $bill)
    {
        $old = $bill->status;
        $bill->update($r->only('amount', 'month', 'status'));
        if ($old !== 'paid' && $bill->status === 'paid') {
            $bill->paid_at = now();
            $bill->save();
            SendBillPaidJob::dispatch($bill->id);
            SendBillCreatedJob::dispatch($bill->id);
        }
        return $bill;
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return response()->noContent();
    }
}
