<?php

namespace App\Jobs;

use App\Models\Bid;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendBidAcceptedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public Bid $bid)
    {
    }

    public function handle(): void
    {
        $this->bid->loadMissing('freelancer', 'project');

        if (! $this->bid->freelancer?->email || ! $this->bid->project) {
            return;
        }

        Mail::raw(
            "Congratulations! Your bid for project '{$this->bid->project->title}' has been accepted.",
            function ($message) {
                $message->to($this->bid->freelancer->email)
                    ->subject('Your bid has been accepted');
            }
        );
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }
}
