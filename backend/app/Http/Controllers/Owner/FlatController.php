<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use Illuminate\Http\Request;

class FlatController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Flat::class, 'flat');
    }
    public function flatForDropdown(Request $request)
    {
        return Flat::when((request()->has('user_id') && !empty(request()->user_id)), function ($query) use ($request) {
            $query->where('user_id', $request->user_id);
        })
            ->when((request()->has('owner_id') && !empty(request()->owner_id)), function ($query) use ($request) {
                $query->where('owner_id', $request->owner_id);
            })
            ->when((request()->has('tenant_id') && !empty(request()->tenant_id)), function ($query) use ($request) {
                $query->where('tenant_id', $request->tenant_id);
            })
            ->when((request()->has('floor') && !empty(request()->floor)), function ($query) use ($request) {
                $query->where('floor', $request->floor);
            })
            ->when((request()->has('number') && !empty(request()->number)), function ($query) use ($request) {
                $query->where('number', $request->number);
            })

            ->get();
    }
    public function index(Request $request)
    {
        return Flat::with('owner')
            ->when((request()->has('user_id') && !empty(request()->user_id)), function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            })
            ->when((request()->has('owner_id') && !empty(request()->owner_id)), function ($query) use ($request) {
                $query->where('owner_id', $request->owner_id);
            })
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['building_id' => 'required|exists:buildings,id', 'number' => 'required', 'owner_id' => 'required|exists:users,id']);
        //  $data['owner_id'] = auth()->id();
        $flat = Flat::create($data);
        return response()->json($flat, 201);
    }

    public function show(Flat $flat)
    {
        $flat->load('owner');
        return $flat;
    }

    public function update(Request $request, Flat $flat)
    {
        //   $flat->update($request->only('number', 'floor', 'tenant_id'));
        $flat->update($request->all());
        return $flat;

    }

    public function destroy(Flat $flat)
    {
        $flat->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
