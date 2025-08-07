<?php

namespace App\Http\Controllers;

use App\Http\Requests\VideoFileStoreRequest;
use App\Jobs\EncodeVideo;
use App\Models\Video;
use Illuminate\Http\UploadedFile;
use Pion\Laravel\ChunkUpload\Handler\ContentRangeUploadHandler;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;
use Illuminate\Support\Str;

class VideoFileStoreController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VideoFileStoreRequest $request, Video $video)
    {
        $receiver = new FileReceiver(
            UploadedFile::fake()->createWithContent('file', $request->getContent()),
            $request,
            ContentRangeUploadHandler::class
        );

        $save = $receiver->receive();

        if ($save->isFinished()) {
            return $this->storeAndAttachFile($save->getFile(), $video); // UplaodedFile
        }

        $save->handler();
    }

    protected function storeAndAttachFile(UploadedFile $file, Video $video)
    {
        $video->update([
            'video_path' => $file->storeAs('videos', Str::uuid(), 'public')
        ]);

        EncodeVideo::dispatch($video);
    }
}
