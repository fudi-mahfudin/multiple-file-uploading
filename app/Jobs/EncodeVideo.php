<?php

namespace App\Jobs;

use App\Events\EncodeVideoComplete;
use App\Events\EncodeVideoProgress;
use App\Events\EncodeVideoStart;
use App\Models\Video;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Illuminate\Support\Str;
use ProtoneMedia\LaravelFFMpeg\Filesystem\Media;

class EncodeVideo implements ShouldQueue
{
    use Queueable;

    public $timeout = 3600; // Avoid jobs timeout, 1hours

    /**
     * Create a new job instance.
     */
    public function __construct(public Video $video)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // encode video
        event(new EncodeVideoStart($this->video));

        FFMpeg::fromDisk('public')
            ->open($this->video->video_path)
            ->export()
            ->toDisk('public')
            ->inFormat(new \FFMpeg\Format\Video\X264())
            ->onProgress(function ($percentage) {
                event(new EncodeVideoProgress($this->video, $percentage));
            })
            ->afterSaving(function ($exporter, Media $media) {
                Storage::disk('public')->delete($this->video->video_path);
                $this->video->update([
                    'encoded' => true,
                    'video_path' => $media->getPath(),
                ]);
                event(new EncodeVideoComplete($this->video));
            })
            ->save('videos/' . Str::uuid() . '.mp4');
    }
}
