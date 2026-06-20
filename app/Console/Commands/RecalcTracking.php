<?php

namespace App\Console\Commands;

use App\Helpers\StatusTracker;
use Illuminate\Console\Command;

/**
 * Hitung ulang penyelesaian tracking (last_step) untuk semua PO,
 * termasuk per-PI pada PO gabungan. Idempotent & hanya maju.
 *
 * Pakai:
 *   php artisan tracking:recalc
 */
class RecalcTracking extends Command
{
    protected $signature   = 'tracking:recalc';
    protected $description = 'Recalculate procurement tracking completion (fixes PI stuck as partial on combined POs)';

    public function handle(): int
    {
        $this->info('Recalculating tracking completion...');

        StatusTracker::recalcAllCompletions();

        $this->info('Done. Tracking completion has been recalculated.');

        return self::SUCCESS;
    }
}
