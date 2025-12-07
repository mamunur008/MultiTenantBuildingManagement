<?php

namespace App\Http\Controllers;

use App\Models\BillCategory;
use Illuminate\Http\Request;

class BillCategoryController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(BillCategory::class, 'bill_category');
    }

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return BillCategory::all();
        }
        return BillCategory::where('owner_id', auth()->id())->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        return BillCategory::create([
            'name' => $request->name,
            'owner_id' => auth()->id(),
        ]);
    }

    public function show(BillCategory $bill_category)
    {
        return $bill_category;
    }

    public function update(Request $request, BillCategory $bill_category)
    {
        $bill_category->update($request->only('name'));
        return $bill_category;

    }

    public function destroy(BillCategory $bill_category)
    {
        $bill_category->delete();
        return response()->json(['message' => 'Category deleted']);
    }
}
