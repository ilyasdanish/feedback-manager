<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Closure;
use Illuminate\Support\Facades\Config;
class ApiAuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $request->validate([
            'key' => 'required',
            'secret' => 'required',
        ]);

        $expectedKey = config('app.api_key');
        $expectedSecret = config('app.api_secret');

        if ($request->key !== $expectedKey || $request->secret !== $expectedSecret) {
            return response()->json(['error' => 'Invalid API key or secret'], 401);
        }

        return response()->json(['message' => 'Authentication successful']);
    }
}
