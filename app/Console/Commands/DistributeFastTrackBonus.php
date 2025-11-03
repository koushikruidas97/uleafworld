<?php


namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Topup;
use App\Models\User;
use App\Models\FastTrackAchiever;
use App\Models\FastTrackBonus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DistributeFastTrackBonus extends Command
{
    protected $signature = 'bonus:distribute-fasttrack';
    protected $description = 'Distribute Fast Track bonus among achievers';

    public function handle()
    {
        Log::info('🚀 Fast Track Bonus job started');

         $today = Carbon::today();
       // $today = Carbon::parse('2025-10-28');

        // ✅ Step 1: Update Fast Track Achievers (new ones only)
        $this->updateFastTrackAchievers();

        // ✅ Step 2: Fetch today’s topups
        $todaysTopups = Topup::whereDate('created_at', $today)->with('user')->get();

        if ($todaysTopups->isEmpty()) {
            Log::info('ℹ️ No topups found for today.');
            $this->info('No topups to process.');
            return;
        }

        // ✅ Step 3: Fetch all active achievers
        $achievers = FastTrackAchiever::with('user')->where('active', true)->get();
        $achieverCount = $achievers->count();

        if ($achieverCount <= 0) {
            Log::info('ℹ️ No active Fast Track achievers to distribute bonus.');
            return;
        }

        foreach ($todaysTopups as $topup) {
            $bonusPool = 240; // Fixed bonus per topup
            $share = $bonusPool / $achieverCount;

            DB::beginTransaction(); // 🔒 Start transaction for each topup

            try {
                foreach ($achievers as $achiever) {
                    $user = $achiever->user;
                    if (!$user) continue;

                    // Skip if max earning reached
                    if ($achiever->earned_amount >= $achiever->max_earning) {
                        $achiever->active = false;
                        $achiever->save();
                        continue;
                    }

                    $earning = min($share, $achiever->max_earning - $achiever->earned_amount);

                    // Create bonus entry
                    FastTrackBonus::create([
                        'user_id'       => $user->id,
                        'amount'        => $earning,
                        'bonus_date'    => $today,
                        'from_topup_id' => $topup->id,
                    ]);

                    // Update achiever
                    $achiever->earned_amount += $earning;
                    if ($achiever->earned_amount >= $achiever->max_earning) {
                        $achiever->active = false;
                    }
                    $achiever->save();

                    // Update user wallet
                    $user->working_wallet += $earning;
                    $user->save();

                    Log::info("💸 User {$user->id} received ₹{$earning} from Topup ID {$topup->id}");
                }

                DB::commit(); // ✅ All updates succeeded
                Log::info("✅ Transaction committed successfully for Topup ID {$topup->id}");

            } catch (\Exception $e) {
                DB::rollBack(); // ❌ Rollback if any error
                Log::error("❌ Transaction failed for Topup ID {$topup->id}: " . $e->getMessage());
            }
        }

        Log::info('✅ Fast Track Bonus distribution completed successfully.');
        $this->info('Fast Track Bonus distribution completed successfully.');
    }

    /**
     * Step 1: Update Fast Track Achievers list
     */
    private function updateFastTrackAchievers()
    {
        $today = Carbon::today();
        //$today = Carbon::parse('2025-10-28');

        // Fetch users who are NOT already achievers
        $users = User::whereDoesntHave('fastTrackAchiever')->get();

        foreach ($users as $user) {
            // Count directs who did a topup today with plan_id = 1
            $directsCount = User::where('sponsor_id', $user->id)
                ->whereHas('topups', function ($q) use ($today) {
                    $q->whereDate('created_at', $today)
                      ->where('plan_id', 1);
                })
                ->count();

            // Only create achiever if 3 or more directs topped up today
            if ($directsCount >= 3) {
                FastTrackAchiever::create([
                    'user_id'        => $user->id,
                    'package_amount' => $user->active_package ?? 2000,
                    'earned_amount'  => 0,
                    'max_earning'    => ($user->active_package ?? 2000) * 6,
                    'active'         => 1,
                ]);

                Log::info("🎯 User {$user->id} became a Fast Track Achiever today ({$today}).");
            }
        }
    }
}

