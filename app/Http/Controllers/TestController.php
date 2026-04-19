<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Laravel работает!',
            'status' => 'ok',
            'time' => now()->toDateTimeString()
        ]);
    }

    public function ping()
    {
        return response()->json(['ping' => 'pong']);
    }
}