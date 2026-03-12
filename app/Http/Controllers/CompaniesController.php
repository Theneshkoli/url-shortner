<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\User;

class CompaniesController extends Controller
{
    public function __construct()
    {
        // Controller uses route middleware; no extra construction required.
    }

    public function index()
    {
        $user = Auth::user();

        // Only SuperAdmin can view/manage companies
        $role = DB::table('roles')->where('id', $user->role_id)->value('name');
        if ($role === 'SuperAdmin') {
            $companies = Company::paginate(20);
        } elseif ($role === 'Admin') {
            // Admins can view only their own company
            $companies = Company::where('id', $user->company_id)->paginate(20);
        } else {
            abort(403);
        }

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        $user = Auth::user();
        $role = DB::table('roles')->where('id', $user->role_id)->value('name');
        if ($role !== 'SuperAdmin') {
            abort(403);
        }

        return view('companies.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $role = DB::table('roles')->where('id', $user->role_id)->value('name');
        if ($role !== 'SuperAdmin') {
            abort(403);
        }

        $request->validate(['name' => 'required|string|max:255']);

        $company = Company::create(['name' => $request->name]);

        // Create an Admin user for this company and show credentials to SuperAdmin
        $adminRoleId = DB::table('roles')->where('name', 'Admin')->value('id');

        $password = substr(bin2hex(random_bytes(6)), 0, 12);
        $email = 'admin+' . uniqid() . '@example.com';

        User::create([
            'name' => $request->name . ' Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $adminRoleId,
            'company_id' => $company->id,
        ]);

        $credentials = ['email' => $email, 'password' => $password, 'company' => $company->name];

        return redirect()->route('companies.index')->with(['status' => 'Company created. Admin user created and credentials below.', 'credentials' => $credentials]);
    }
}

