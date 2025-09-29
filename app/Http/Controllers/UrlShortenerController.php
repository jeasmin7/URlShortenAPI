<?php

namespace App\Http\Controllers;
    
    // app/Http/Controllers/UrlShortenerController.php
    use App\Models\urls;
    use App\Models\User;
    use Illuminate\Http\Request;
    use Illuminate\Support\Str;
    

    class UrlShortenerController extends Controller
    {
        public function store(Request $request)
        {
            $request->validate(['original_url' => 'required|url']);

            $shortCode = Str::random(6); // Generate a unique short code
            while (urls::where('short_code', $shortCode)->exists()) {
                $shortCode = Str::random(6);
            }

            $urls = auth()->user()->urls()->create([
                'original_url' => $request->original_url,
                'short_code' => $shortCode,
            ]);

            return response()->json(['short_url' => url($urls->short_code)], 201);
        }

        public function index()
        {
            $urls = auth()->user()->urls()->latest()->get();
            return response()->json($urls);
        }

        public function redirect($short_code)
        {
            $url = urls::where('short_code', $short_code)->firstOrFail();
            return redirect($url->original_url);
        }
    }