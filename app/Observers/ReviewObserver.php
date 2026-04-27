<?php

namespace App\Observers;

use App\Jobs\UpdateFreelancerRatingJob;
use App\Models\Review;

class ReviewObserver
{
    public function created(Review $review): void
    {
        UpdateFreelancerRatingJob::dispatch($review->freelancer_id);
    }
}
