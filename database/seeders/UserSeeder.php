<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class UserSeeder extends Seeder
{
        private int $totalRecords = 1000000;
        private int $batchSize    = 5000; // Adjust based on memory
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cache::flush(); // Clear cache before seeding

        $this->command->info("Seeding production data ({$this->totalRecords} users)...");
        $batches   = ceil($this->totalRecords / $this->batchSize);
        $startTime = microtime(true);

        for ($batch = 0; $batch < $batches; $batch++) {
            $count = min($this->batchSize, $this->totalRecords - ($batch * $this->batchSize));

            // Create batch of users with addresses
            User::factory()->count($count)->create();

            // Optional: clear memory after batch
            gc_collect_cycles();

            // Report progress every 10 batches
            if (($batch + 1) % 10 === 0 || $batch + 1 === $batches) {
                $this->reportProgress($startTime, $batch + 1, $batches);
            }
        }

        $this->reportFinalStats($startTime);
    }

    /**
     * Report progress to the console
     */

    private function reportProgress(float $startTime, int $completedBatches, int $totalBatches): void
    {
        $elapsed = microtime(true) - $startTime;
        $recordsProcessed = min($completedBatches * $this->batchSize, $this->totalRecords);
        $recordsPerSecond = $recordsProcessed / max($elapsed, 1);

        $this->command->info(sprintf(
            "Progress: %d/%d records (%.2f%%) - %.2f records/sec",
            $recordsProcessed,
            $this->totalRecords,
            ($recordsProcessed / $this->totalRecords) * 100,
            $recordsPerSecond
        ));
    }
    /**
     * Report final statistics after seeding
     */

    private function reportFinalStats(float $startTime): void
    {
        $totalTime = microtime(true) - $startTime;
        $recordsPerSecond = $this->totalRecords / max($totalTime, 1);

        $this->command->info(sprintf(
            "Seeding completed in %.2f minutes (%.2f records/sec)",
            $totalTime / 60,
            $recordsPerSecond
        ));
    }
}
