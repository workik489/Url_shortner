<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function redirect($code)
    {
        if($code) {
            $url = ShortUrl::where('short_code', $code)->firstOrFail();
            return redirect($url->original_url);
        }else{
            return redirect()->route('dashboard');
        }
    }
}
