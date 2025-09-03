<?php

namespace App\Console\Commands;

use App\Services\JackpotService;
use App\Services\WheelOfJackpotsService;
use Illuminate\Console\Command;

class DeleteOldJackpots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:delete-jackpots';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete jackpots that have expired';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $wheelsService = new WheelOfJackpotsService();
        $wheelsService->deleteOldJackpotData();

        $jackpotService = new JackpotService();
        $jackpotService->deleteOldJackpots();
    }
}
