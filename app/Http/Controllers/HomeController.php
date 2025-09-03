<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function publicmassage(request $request)
    {
        return response()->json(['message' => 'This is Public Message']);
    }
    
    function privatemassage(request $request)
    {
        return response()->json(['message' => 'This is Private Message']);
    }

    function secretmassage(request $request)
    {
        return response()->json(['message' => 'This is Secret Message']);
    }

    function download(request $request)
    {
        if(!auth()->check()){
            return redirect()->route('login');
        }
        return response()->json(['message' => 'This is Download Message']);
    }
}
