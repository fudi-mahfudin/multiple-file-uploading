<?php

namespace App\Http\Controllers;

use App\Models\Video;

class VideoDestroyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Video $video)
    {
        $video->delete();

        return back();
    }
}
