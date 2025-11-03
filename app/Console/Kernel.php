<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Investment;
use App\Models\Commission;
use App\Models\Investor;
use App\Models\InterestVoucher;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
     
    protected $commands = [
        Commands\TestCommand::class,
        ];
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('rewards:process')->dailyAt('00:10'); // protidin raat 12:10 e run hobe
        // $schedule->command('bonus:distribute-fasttrack')->everyMinute();
        $schedule->command('test:log')->everyMinute();
    }




    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
