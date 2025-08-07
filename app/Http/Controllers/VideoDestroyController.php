<?php

namespace App\Http\Controllers;

use App\Http\Requests\VideoDestroyRequest;
use App\Models\Video;

class VideoDestroyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VideoDestroyRequest $request, Video $video)
    {
        $video->delete();

        return back();
    }
}
