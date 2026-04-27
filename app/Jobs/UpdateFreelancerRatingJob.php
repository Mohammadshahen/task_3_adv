<?php

namespace App\Jobs;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Throwable;

class UpdateFreelancerRatingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public int $freelancerId)
    {
    }

    public function handle(): void
    {
        $lockName = "freelancer_rating_refresh:{$this->freelancerId}";

        Cache::lock($lockName, 30)->block(10, function () {
            $average = Review::where('freelancer_id', $this->freelancerId)->avg('rating');
            $average = $average ? round((float) $average, 2) : 0.0;

            Cache::put($this->cacheKey(), $average, now()->addDay());
        });
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }

    public function cacheKey(): string
    {
        return "freelancer_average_rating:{$this->freelancerId}";
    }
}
