<?php

namespace App\Jobs;

use App\Enums\BidStatus;
use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Throwable;

class RejectOtherBidsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public array $rejectedBidIds)
    {
    }

    public function handle(): void
    {
        $rejectedBids = Bid::whereIn('id', $this->rejectedBidIds)
            ->with('freelancer', 'project')
            ->get();

        foreach ($rejectedBids as $bid) {
            if (! $bid->freelancer?->email) {
                continue;
            }

            Mail::raw(
                "Your bid for project '{$bid->project->title}' was not selected this time.",
                function ($message) use ($bid) {
                    $message->to($bid->freelancer->email)
                        ->subject('Bid status update');
                }
            );
        }
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }
}
