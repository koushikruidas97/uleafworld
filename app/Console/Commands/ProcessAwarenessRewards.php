<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AwarenessReward;
use App\Models\AwarenessRewardHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ProcessAwarenessRewards extends Command
{
    protected $signature = 'rewards:process';
    protected $description = 'Process daily awareness rewards';

    public function handle()
    {
         $today = Carbon::today();
       // $today = Carbon::parse('2025-10-28');

        Log::info("🎯 Awareness Reward Processing started for {$today}");

        // Step 1: Get active rewards
        $rewards = AwarenessReward::where('status', 'active')->get();

        foreach ($rewards as $reward) {
            // Step 2: Ensure remaining days > 0
            if ($reward->remaining_days > 0) {

                // Step 3: Check if today’s reward is already given (prevent duplicate)
                $alreadyGiven = AwarenessRewardHistory::where('reward_id', $reward->id)
                    ->whereDate('bonus_date', $today)
                    ->exists();

                if ($alreadyGiven) {
                    Log::info("⏭ Skipped duplicate for user {$reward->user_id} reward {$reward->id}");
                    continue;
                }

                // Step 4: Create daily history record
                AwarenessRewardHistory::create([
                    'reward_id'  => $reward->id,
                    'user_id'    => $reward->user_id,
                    'bonus_date' => $today,
                    'amount'     => $reward->daily_bonus,
                ]);

                // Step 5: Update remaining days and status
                $reward->remaining_days -= 1;
                if ($reward->remaining_days <= 0) {
                    $reward->status = 'completed';
                }
                $reward->save();

                Log::info("✅ Reward given to user {$reward->user_id} (Reward ID: {$reward->id})");
            }
        }

        $this->info('🎉 Daily Awareness Rewards processed successfully!');
    }
    // public function handle()
    // {
    //     // 🎯 Define your date range
    //     $startDate = Carbon::parse('2025-10-11');
    //     $endDate   = Carbon::parse('2025-10-13');
    
    //     Log::info("🎯 Awareness Reward Processing started for range {$startDate->toDateString()} → {$endDate->toDateString()}");
    
    //     // Step 1: Get all active rewards
    //     $rewards = AwarenessReward::where('status', 'active')->get();
    
    //     // Step 2: Loop through each day in the range
    //     for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
    
    //         Log::info("📅 Processing date: {$date->toDateString()}");
    
    //         foreach ($rewards as $reward) {
    //             // Skip if no remaining days left
    //             if ($reward->remaining_days <= 0) continue;
    
    //             // Step 3: Prevent duplicate for this date
    //             $alreadyGiven = AwarenessRewardHistory::where('reward_id', $reward->id)
    //                 ->whereDate('bonus_date', $date)
    //                 ->exists();
    
    //             if ($alreadyGiven) {
    //                 Log::info("⏭ Skipped duplicate for user {$reward->user_id} on {$date->toDateString()}");
    //                 continue;
    //             }
    
    //             // Step 4: Create reward history record
    //             AwarenessRewardHistory::create([
    //                 'reward_id'  => $reward->id,
    //                 'user_id'    => $reward->user_id,
    //                 'bonus_date' => $date->toDateString(),
    //                 'amount'     => $reward->daily_bonus,
    //             ]);
    
    //             // Step 5: Update remaining days and status
    //             $reward->remaining_days -= 1;
    //             if ($reward->remaining_days <= 0) {
    //                 $reward->status = 'completed';
    //             }
    //             $reward->save();
    
    //             Log::info("✅ Reward given to user {$reward->user_id} on {$date->toDateString()} (Reward ID: {$reward->id})");
    //         }
    //     }
    
    //     $this->info('🎉 Awareness Rewards generated successfully for the full date range!');
    //     Log::info('🏁 Awareness Reward processing completed successfully for all dates.');
    // }

}
