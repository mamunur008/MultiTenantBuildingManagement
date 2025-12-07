<?php
namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        return Tenant::with('flat')->paginate(20);
    }
    public function store(Request $r)
    {
        $r->validate(['name' => 'required', 'email' => 'required|email', 'owner_id' => 'required|exists:users,id', 'user_id' => 'nullable|exists:users,id']);

        if (!$r->has('user_id')) {
            $usr = User::create([
                'name' => $r->name,
                'email' => $r->email,
                'password' => bcrypt('password'),
                'role' => 'tenant',
            ]);
            $r->merge(['user_id' => $usr->id]);


        }


        return Tenant::create($r->all());
    }
    public function show(Tenant $tenant)
    {
        $tenant->load('flat', 'owner', 'user');
        return $tenant;
    }
    public function update(Request $r, Tenant $tenant)
    {
        $tenant->update($r->all());
        return $tenant;
    }
    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return response()->noContent();
    }
}
