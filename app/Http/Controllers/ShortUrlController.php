<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShortUrlController extends Controller
{
    

    public function index(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Determine base query depending on role / authentication
        if (! $user) {
            $query = ShortUrl::where('is_public', true);
        } elseif ($user->isSuperAdmin()) {
            $query = ShortUrl::query();
        } elseif ($user->isAdmin() || $user->isMember()) {
            $query = ShortUrl::where('company_id', $user->company_id);
        } else {
            $query = ShortUrl::where('is_public', true);
        }

        $shortUrls = $query->paginate(20);

        return view('short_urls.index', ['shortUrls' => $shortUrls]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', ShortUrl::class);

        $request->validate([
            'original_url' => 'required|url',
            'company_id' => 'nullable|integer',
        ]);

        $code = bin2hex(random_bytes(6));

        $user = Auth::user();
        $roleName = $user->role_id ? DB::table('roles')->where('id', $user->role_id)->value('name') : null;

        $companyId = $request->company_id;
        if ($roleName === 'Admin') {
            // Admins create URLs for their company only
            $companyId = $user->company_id;
        }

        $short = ShortUrl::create([
            'code' => $code,
            'original_url' => $request->original_url,
            'created_by' => Auth::id(),
            'company_id' => $companyId,
        ]);

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json($short, 201);
        }

        return redirect()->route('short-urls.index')->with('status', 'Short URL created.');
    }

    public function resolve($code)
    {
        $short = ShortUrl::where('code', $code)->firstOrFail();

        // If the short URL is private, require authentication
        if (empty($short->is_public) && ! \Illuminate\Support\Facades\Auth::check()) {
            abort(403);
        }

        // Basic scheme validation to avoid protocol-relative or invalid redirects
        $url = $short->original_url;
        if (! preg_match('/^https?:\/\//i', $url)) {
            abort(400);
        }

        // Increment visits and redirect safely to external URLs
        $short->increment('visits');

        return redirect()->away($url);
    }
}
