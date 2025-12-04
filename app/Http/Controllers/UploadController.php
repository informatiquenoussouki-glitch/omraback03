<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:4096',
        ]);

        $path = $request->file('file')->store('omras', 'public'); // storage/app/public/omras/...
        return response()->json([
            'path' => $path,
            'url'  => asset('storage/'.$path),
        ]);
    }
}

