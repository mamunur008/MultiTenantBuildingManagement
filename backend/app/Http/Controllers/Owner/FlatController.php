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

    public function index()
    {
        return Flat::with('owner')->get();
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
