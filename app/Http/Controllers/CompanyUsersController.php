<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;

class CompanyUsersController extends Controller
{
    public function create(Company $company)
    {
        $me = Auth::user();
        $myRole = DB::table('roles')->where('id', $me->role_id)->value('name');

        // Admins can only manage users for their own company
        if ($myRole === 'Admin' && $me->company_id !== $company->id) {
            abort(403);
        }

        // SuperAdmin may create for any company
        return view('companies.users.create', ['company' => $company]);
    }

    public function index(Company $company)
    {
        $me = Auth::user();
        $myRole = DB::table('roles')->where('id', $me->role_id)->value('name');

        if ($myRole === 'Admin' && $me->company_id !== $company->id) {
            abort(403);
        }

        $users = User::where('company_id', $company->id)->paginate(20);

        return view('companies.users.index', ['company' => $company, 'users' => $users]);
    }

    public function store(Request $request, Company $company)
    {
        $me = Auth::user();
        $myRole = DB::table('roles')->where('id', $me->role_id)->value('name');

        if ($myRole === 'Admin' && $me->company_id !== $company->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:Admin,Member',
        ]);

        $roleId = DB::table('roles')->where('name', $request->role)->value('id');
        $password = substr(bin2hex(random_bytes(6)), 0, 12);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role_id' => $roleId,
            'company_id' => $company->id,
        ]);

        $credentials = ['email' => $request->email, 'password' => $password, 'company' => $company->name];

        return redirect()->route('companies.users.index', $company)->with(['status' => 'User created.', 'credentials' => $credentials]);
    }
}
