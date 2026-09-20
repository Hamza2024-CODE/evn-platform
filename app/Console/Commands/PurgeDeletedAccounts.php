<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PurgeDeletedAccounts extends Command
{
    protected $signature = 'accounts:purge-deleted';

    protected $description = 'Permanently purge accounts that have been marked for deletion for more than 3 days';

    public function handle(): int
    {
        $cutoff = now()->subDays(3);
        $usersToPurge = User::whereNotNull('deletion_requested_at')
            ->where('deletion_requested_at', '<=', $cutoff)
            ->get();

        $count = $usersToPurge->count();

        foreach ($usersToPurge as $user) {
            $user->delete();
        }

        $this->info("Purged {$count} deleted account(s) older than 3 days.");
        return Command::SUCCESS;
    }
}
