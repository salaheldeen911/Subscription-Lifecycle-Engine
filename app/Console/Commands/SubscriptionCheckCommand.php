<?php

namespace App\Console\Commands;

use App\Jobs\ProcessSubscriptionLifecycleJob;
use Illuminate\Console\Command;

class SubscriptionCheckCommand extends Command
{
    protected $signature = 'subscriptions:process-lifecycle';

    protected $description = 'Dispatch job to process expired trials and past due subscriptions';

    public function handle(): void
    {
        ProcessSubscriptionLifecycleJob::dispatch();
    }
}
