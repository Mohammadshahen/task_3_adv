<?php

namespace App\Jobs;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendProjectPostedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public Project $project)
    {
    }

    public function handle(): void
    {
        $this->project->loadMissing('client');

        if (! $this->project->client?->email) {
            return;
        }

        Mail::raw(
            "Your project '{$this->project->title}' has been published. We will notify suitable freelancers soon.",
            function ($message) {
                $message->to($this->project->client->email)
                    ->subject("Project published: {$this->project->title}");
            }
        );
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }
}
