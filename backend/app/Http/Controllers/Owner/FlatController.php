<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use Illuminate\Http\Request;
use App\Http\Resources\FlatResource;
use Illuminate\Support\Facades\Cache;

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
        $filters = [
            'user_id' => 'user_id',
            'owner_id' => 'owner_id',
            'tenant_id' => 'tenant_id',
            'floor' => 'floor',
            'number' => 'number',
        ];

        // Generate a unique cache key based on request filters
        $cacheKey = 'flats_' . md5(json_encode($request->only(array_keys($filters))));

        $flats = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($request, $filters) {

            $query = Flat::query();

            // Owner name filter
            $query->when($request->filled('owner_name'), function ($q) use ($request) {
                $q->whereHas('owner', function ($owner) use ($request) {
                    $owner->where('name', 'like', '%' . $request->owner_name . '%');
                });
            });

            // Dynamic flat filters
            $query->when($filters, function ($q) use ($request, $filters) {
                foreach ($filters as $key => $column) {
                    if ($request->filled($key)) {
                        $q->where($column, $request->$key);
                    }
                }
            });

            // Global search
            $query->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;

                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%")
                        ->orWhere('number', 'like', "%$search%")
                        ->orWhere('floor', 'like', "%$search%")
                        ->orWhereHas('owner', function ($owner) use ($search) {
                            $owner->where('name', 'like', "%$search%");
                        });
                });
            });

            // Sorting
            $sortField = $request->get('sort_by', 'id');
            $sortOrder = $request->get('sort_dir', 'desc');

            if ($sortField === 'owner_name') {
                $query->join('users', 'users.id', '=', 'flats.owner_id')
                    ->select('flats.*')
                    ->orderBy('users.name', $sortOrder);
            } else {
                $query->orderBy($sortField, $sortOrder);
            }

            return $query->with('owner')->paginate(20);
        });

        return FlatResource::collection($flats);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['building_id' => 'required|exists:buildings,id', 'number' => 'required', 'owner_id' => 'required|exists:users,id']);
        //  $data['owner_id'] = auth()->id();
        $flat = Flat::create($data);
        Cache::flush();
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
        Cache::flush();
        return $flat;

    }

    public function destroy(Flat $flat)
    {
        $flat->delete();
        Cache::flush();
        return response()->json(['message' => 'Deleted']);
    }
}
