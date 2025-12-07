<?php
namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        return Tenant::with('flat')->paginate(20);
    }
    public function store(Request $r)
    {
        $r->validate(['name' => 'required', 'email' => 'required|email', 'owner_id' => 'required|exists:users,id', 'user_id' => 'required|exists:users,id']);
        return Tenant::create($r->all());
    }
    public function show(Tenant $tenant)
    {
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
