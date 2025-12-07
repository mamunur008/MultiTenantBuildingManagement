<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Building::class, 'building');
    }

    public function index(Request $request)
    {
        return Building::with('owner')
            ->when((request()->has('owner_id') && !empty(request()->owner_id)), function ($query) use ($request) {
                $query->where('owner_id', $request->owner_id);
            })
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'owner_id' => 'required|exists:users,id', 'address' => 'required']);
        //   $data['owner_id'] = auth()->id();
        $building = Building::create($data);
        return response()->json($building, 201);
    }

    public function show(Building $building)
    {
        $building->load('owner');
        return $building;
    }

    public function update(Request $request, Flat $building)
    {
        dd($building);
        $building->update($request->only('number', 'floor', 'tenant_id'));
        return $building;

    }

    public function destroy(Building $building)
    {
        $building->delete();
        return response()->json(['message' => 'Deleted']);
    }

}