<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckBatchesDueForCompletion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'batches:check-due';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check active batches whose end date has passed and mark them as Due for Completion.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = \Carbon\Carbon::today()->toDateString();

        // 1. Mark Batches Due for Completion
        $dueBatches = \App\Models\Batch::where('status', 'active')
            ->whereDate('end_date', '<', $today)
            ->where('is_deleted', 0)
            ->get();

        foreach ($dueBatches as $batch) {
            $batch->update(['status' => 'due_for_completion']);

            // Notify Center Coordinator
            $coordinator = $batch->center->user; // Assuming coordinator is linked to center.
            // Note: center has `user_id` but wait, let's notify all users with role center_coordinator at this center
            $coordinators = \App\Models\User::where('center_id', $batch->center_id)
                ->where('role', 'center_coordinator')
                ->where('is_active', 1)
                ->get();

            foreach ($coordinators as $coord) {
                \App\Services\NotificationService::notify(
                    $coord->id,
                    'Batch Due for Completion',
                    "Batch '{$batch->batch_name}' has reached its end date and is due for completion. Please review and complete it.",
                    route('batches.show', $batch->id)
                );
            }
        }

        // 2. Escalate Overdue Batches (Due for Completion for > 7 days)
        $sevenDaysAgo = \Carbon\Carbon::today()->subDays(7)->toDateString();
        
        $overdueBatches = \App\Models\Batch::where('status', 'due_for_completion')
            ->whereDate('end_date', '<=', $sevenDaysAgo)
            ->where('is_deleted', 0)
            ->get();

        foreach ($overdueBatches as $batch) {
            // Check if we already notified admins today (prevent spam)? For now, just notify.
            \App\Services\NotificationService::notifyDistrictAdmins(
                'Overdue Batch Escalation',
                "Batch '{$batch->batch_name}' at center '{$batch->center->center_name}' is overdue for completion by more than 7 days.",
                route('batches.show', $batch->id)
            );
        }

        $this->info("Processed {$dueBatches->count()} due batches and {$overdueBatches->count()} overdue batches.");
    }
}
