<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideoStoreController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $video = $request->user()->videos()->create($request->only('title'));

        return response()->json([
            'id' => $video->id
        ]);
    }
}
