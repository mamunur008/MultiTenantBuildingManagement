<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HouseOwner;
use Illuminate\Http\Request;


class HouseOwnerController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(HouseOwner::class, 'owner');
    }

    public function index()
    {
        $owners = HouseOwner::all();
        return response()->json($owners);
    }

    public function store(Request $request)
    {
        $this->authorize('create', HouseOwner::class);

        $owner = HouseOwner::create($request->all());

        return response()->json($owner);
    }

    public function show(HouseOwner $owner)
    {
        return response()->json($owner);
    }

    public function update(Request $request, HouseOwner $owner)
    {
        $owner->update($request->all());
        return response()->json($owner);
    }

    public function destroy(HouseOwner $owner)
    {
        $owner->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
