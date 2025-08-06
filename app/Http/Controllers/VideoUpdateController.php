<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoUpdateController extends Controller
{
    public function __invoke(Request $request, Video $video)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required|max:1000',
        ]);

        $video->update($request->only('title', 'description'));

        return back();
    }
}
