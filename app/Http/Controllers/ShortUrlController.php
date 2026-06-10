<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role->name === 'SuperAdmin') {
            $urls = ShortUrl::with(['user', 'company'])->latest()->get();
        } elseif ($user->role->name === 'Admin') {
            $urls = ShortUrl::with(['user', 'company'])
                ->where('company_id', $user->company_id)
                ->latest()
                ->get();
        } elseif ($user->role->name === 'Member') {
            $urls = ShortUrl::with(['user', 'company'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } else {
            abort(403);
        }

        return view('short_urls.index', compact('urls'));
    }

    public function create()
    {
        if (!in_array(auth()->user()->role->name, ['Admin', 'Member'])) {
            abort(403);
        }

        return view('short_urls.create');
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role->name, ['Admin','Member'])) {
            abort(403);
        }
        $user = auth()->user();
        $company_id = $user->company_id;

        $request->validate([
            'original_url' => ['required', 'url']
        ]);

        do {
            $shortCode = Str::random(6);
        } while (ShortUrl::where('short_code', $shortCode)->exists());

        ShortUrl::create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
            'user_id' => auth()->id(),
            'company_id' => $company_id
        ]);

        return redirect()->route('dashboard')->with('success','Created');
    }
}