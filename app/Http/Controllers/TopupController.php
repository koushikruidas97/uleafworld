<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Topup;
use App\Models\Plan;
use App\Models\User;
use App\Models\MatchingBonus;
use App\Models\AwarenessReward;
use App\Models\PersonalTeamBonus;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvestmentReceipt;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\GlobalTeamBonus;
use App\Models\GlobalTeamId;
use App\Models\UleafGlobalMatchingBonus;
use App\Models\UserFastTrackAchiever;
use App\Models\UserFastTrackBonus;
use App\Models\BinaryArchiver;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\WalletHistory;



use Illuminate\Support\Collection;


class TopupController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'amount'  => 'required|numeric|min:0.01',
            'user_id' => 'nullable|exists:users,id',
        ]);
        
        $userId = $request->user_id ?? session('user.id');
   
    
        $user = User::find($userId);
        $plan = Plan::find($request->plan_id);
    
        if (!$plan) {
            return redirect()->back()->with('error', 'Selected plan not found.');
        }
        
        
//         // Controller method থেকে
// $this->generateAdminBinaryPairs();

//          // $this->processBinaryMatchingBonus($user);
//          exit;
        
        $allUsers = User::where('is_active', 1)
            ->where('id', '!=', 1) // Admin বাদ
            ->get()
            ->toArray();

      
        
        
    
        //prevent multiple topups in Registration Plan (plan_id = 1)
        if ($request->plan_id == 1) {
            $alreadyTopup = Topup::where('user_id', $userId)
                                 ->where('plan_id', 1)
                                 ->exists();
    
            if ($alreadyTopup) {
                return redirect()->back()->with('error', 'You can activate Registration Plan only once.');
            }
        }
    
        if ($request->amount < $plan->min_amount) {
            return redirect()->back()->with('error', 'Minimum amount for this plan is ₹' . $plan->min_amount);
        }
    
        if ($user->fund_wallet < $request->amount) {
            return redirect()->back()->with('error', 'Insufficient wallet balance. Your current balance is ₹' . $user->fund_wallet);
        }
    
        try {
            DB::beginTransaction(); //  Start Transaction
    
            // Deduct amount from wallet
            $user->fund_wallet -= $request->amount;
    
            // if Registration Plan (2000), add BP
            if ($request->plan_id == 1 && $request->amount == 2000) {
                $user->total_bp += 800; // add Business Point
            }
    
            $user->save();
    
            // Create topup
            $topup = Topup::create([
                'user_id'     => $userId,
                'plan_id'     => $request->plan_id,
                'amount'      => $request->amount,
                'invested_at' => now(),
                'created_by'  => $userId,
            ]);
            
            // fast Track eligibility check
          // $this->checkFastTrackEligibility($user);
            

            
            // ===== Matching Bonus with Time Restriction =====
            //$sponsor = User::find($user->sponsor_id);
            
           
          
                // if ($sponsor) {
                //     $now = Carbon::now();
                
                 
                //         $position = $user->side; // Left or Right
                
                //         // Save this topup as latest activity
                //         // DB::table('side_topups')->updateOrInsert(
                //         //     ['user_id' => $sponsor->id, 'side' => $position],
                //         //     ['topup_user_id' => $user->id, 'time' => $now]
                //         // );
                        
                //         DB::table('side_topups')->updateOrInsert(
                //             ['user_id' => $sponsor->id, 'side' => $position],
                //             [
                //                 'topup_user_id' => $user->id,
                //                 'time'          => $now,
                //                 'created_at'    => now(),
                //                 'updated_at'    => now(),
                //             ]
                //         );

                //         // Fetch opposite side topup
                //         $opposite = ($position == 'Left') ? 'Right' : 'Left';
                //         $oppositeTopup = DB::table('side_topups')
                //                           ->where('user_id', $sponsor->id)
                //                           ->where('side', $opposite)
                //                           ->first();
                
                //         if ($oppositeTopup) {
                //             // Check last matching bonus time for this sponsor
                //             $lastMatch = MatchingBonus::where('user_id', $sponsor->id)
                //                                       ->latest()
                //                                       ->first();
                
                //             $canMatch = true;
                
                //             if ($lastMatch) {
                //                 $lastMatchTime = Carbon::parse($lastMatch->created_at);
                
                //                 // Same hour → block, wait until next hour
                //                 if ($lastMatchTime->format('Y-m-d H') === $now->format('Y-m-d H')) {
                //                     $canMatch = false;
                //                 }
                //             }
                
                //             if ($canMatch) {
                //                 // ✅ Valid Pair Found
                //                 $bonusAmount = 500; // 1 pair = 500
                
                //                 MatchingBonus::create([
                //                     'user_id'       => $sponsor->id,
                //                     'topup_user_id' => $user->id,
                //                     'pairs'         => 1,
                //                     'amount'        => $bonusAmount,
                //                     'bonus_date'    => $now->toDateString(),
                //                 ]);
                
                //                 $sponsor->increment('working_wallet', $bonusAmount);
                
                //                 // Reset both sides after matching
                //                 DB::table('side_topups')
                //                     ->where('user_id', $sponsor->id)
                //                     ->delete();
                //             }
                //         }
                    
                // }
                
                
                
              // ===== Binary Matching Bonus =====
                //$this->processBinaryMatchingBonus($user);
                
                 $this->processBinaryMatchingForUser((int)$user->id);



    
            // ===== Awareness Reward (2% × 50 days) =====
            if ($request->plan_id == 1 && $request->amount == 2000) {
                AwarenessReward::create([
                    'user_id'        => $user->id,
                    'topup_id'       => $topup->id,
                    'package_amount' => $request->amount,
                    'daily_bonus'    => ($request->amount * 0.02), // 2% of 2000 = 40/day
                    'total_days'     => 50,
                    'remaining_days' => 50,
                    'status'         => 'active',
                    'start_date'     => now(),
                ]);
            }
    
            // ===== Personal Team Level Bonus =====
            if ($request->plan_id == 1 && $request->amount == 2000) {
                $bonusLevels = [
                    1 => 0.20,
                    2 => 0.15,
                    3 => 0.10,
                    4 => 0.10,
                    5 => 0.09,
                    6 => 0.09,
                    7 => 0.06,
                    8 => 0.06,
                    9 => 0.05,
                    10 => 0.05,
                    11 => 0.05,
                ];
    
                $level = 1;
                $sponsor = User::find($user->sponsor_id);
    
                while ($sponsor && $level <= 11) {
                    $bonusAmount = (($user->total_bp * 0.20) * $bonusLevels[$level]);
    
                    PersonalTeamBonus::create([
                        'user_id'         => $sponsor->id,
                        'topup_user_id'   => $user->id,
                        'level'           => $level,
                        'bp'              => $user->total_bp,
                        'bonus_percentage'=> $bonusLevels[$level],
                        'amount'          => $bonusAmount,
                    ]);
                    
                    $sponsor->increment('working_wallet', $bonusAmount);
    
                    // Move to next upline sponsor
                    $sponsor = User::find($sponsor->sponsor_id);
                    $level++;
                }
            }
    
            // ===== GLOBAL TEAM LEVEL BONUS (ULEAF GLOBAL TEAM) =====
            // Only for Registration Plan topup (2000)
            if ($request->plan_id == 1 && $request->amount == 2000) {
                $this->processGlobalTeamForTopup($user, $topup);
            }
    
            DB::commit(); //  Commit only if everything succeeds
    
            // Send email (safe to keep outside transaction)
            if ($user && $plan) {
              // Mail::to($user->email)->send(new InvestmentReceipt($topup, $user, $plan));
            }
    
            return redirect()->back()->with('success', 'Topup submitted successfully.');
    
        } catch (\Exception $e) {
            DB::rollBack(); //  Rollback everything if any error
    
            return redirect()->back()->with('error', 'Topup failed: ' . $e->getMessage());
        }
    }
    
  
//   public function store(Request $request)
// {
//     $request->validate([
//         'plan_id' => 'required|exists:plans,id',
//         'amount'  => 'required|numeric|min:0.01',
//         'user_id' => 'nullable|exists:users,id',
//     ]);

//     DB::beginTransaction();
//     try {
//         $userId = $request->user_id ?? session('user.id');
//         $user   = User::findOrFail($userId);
//         $plan   = Plan::findOrFail($request->plan_id);

//         // Activate user on top-up
       
       

//         // Process Binary Matching
//         $activeUsers = User::where('is_active', 1)
//             ->where('id', '!=', 269) // exclude root
//             ->get()
//             ->toArray();

//          $this->processBinaryMatchingForUser((int)$user->id);

//         DB::commit();
//         return response()->json(['success' => true, 'message' => 'Topup and binary matching processed successfully']);

//     } catch (\Exception $e) {
//         DB::rollBack();
//         return response()->json(['success' => false, 'message' => $e->getMessage()]);
//     }
// }






/**
 * Collect all active descendant IDs starting from the immediate child on given side.
 * DFS iterative to avoid deep recursion.
 */
protected function getActiveSubtreeIds(int $parentId, string $side): array
{
    $root = User::where('parent_id', $parentId)->where('side', $side)->first();
    if (!$root) return [];

    $ids = [];
    $stack = [$root];

    while (!empty($stack)) {
        $node = array_pop($stack);
        if (!$node) continue;

        if ((int)$node->is_active === 1) {
            $ids[] = (int)$node->id;
        }

        // push children (both sides)
        $children = User::where('parent_id', $node->id)->get();
        foreach ($children as $child) {
            $stack[] = $child;
        }
    }

    // unique & re-index
    return array_values(array_unique($ids));
}

/**
 * Main routine — call this after a user top-up (user becomes active).
 * It will traverse uplines and ensure waiting rows get updated when counterpart appears,
 * and create matched rows when possible. Leftover single-side become waiting rows.
 */
// protected function processBinaryMatchingForUser(int $topupUserId)
// {
//     // optional: skip admin id if you don't want to process it
//     // if ($topupUserId == 269) return;

//     $topupUser = User::find($topupUserId);
//     if (!$topupUser) return;

//     // traverse uplines
//     $current = $topupUser;
//     while ($current && $current->parent_id) {

//         $parent = User::find($current->parent_id);
//         if (!$parent) break;

//         // 1) gather all active left & right ids under this parent
//         $leftIds  = $this->getActiveSubtreeIds($parent->id, 'Left');   // array of ids
//         $rightIds = $this->getActiveSubtreeIds($parent->id, 'Right');  // array of ids

//         // 2) get already used ids from binary_archivers for this sponsor (both left and right columns)
//         $archived = DB::table('binary_archivers')
//             ->where('sponsor_id', $parent->id)
//             ->get();

//         $usedLeftIds  = $archived->pluck('left_user_id')->filter()->map(fn($v) => (int)$v)->unique()->values()->all();
//         $usedRightIds = $archived->pluck('right_user_id')->filter()->map(fn($v) => (int)$v)->unique()->values()->all();

//         // 3) available (unused) ids
//         $availableLeft  = array_values(array_diff($leftIds, $usedLeftIds));
//         $availableRight = array_values(array_diff($rightIds, $usedRightIds));

//         // Convert to queues for deterministic FIFO matching
//         // (oldest active user matched first)
//         $leftQueue  = $availableLeft;   // left users waiting to be paired/archived
//         $rightQueue = $availableRight;

//         // 4) FIRST: fill existing waiting rows (preferred behavior)
//         // - If there's a waiting row that has left_user_id set but right_user_id NULL -> fill right
//         // - If there's a waiting row that has right_user_id set but left_user_id NULL -> fill left
//         //
//         // We'll fetch waiting rows ordered by created_at (oldest first)
//         $waitingRows = DB::table('binary_archivers')
//             ->where('sponsor_id', $parent->id)
//             ->where('status', 'Waiting')
//             ->orderBy('created_at', 'asc')
//             ->get();

//         foreach ($waitingRows as $row) {
//             // If row has left set and right empty, try to fill from $rightQueue
//             if ($row->left_user_id && !$row->right_user_id && !empty($rightQueue)) {
//                 $r = array_shift($rightQueue);

//                 DB::table('binary_archivers')->where('id', $row->id)->update([
//                     'right_user_id' => $r,
//                     'right_user_parent_id' => User::find($r)->parent_id ?? null,
//                     'status' => 'Matched',
//                     'note' => 'Binary pair matched',
//                     'matched_at' => now(),
//                     'updated_at' => now(),
//                 ]);

//                 // mark this right as used (already removed from queue)
//                 continue;
//             }

//             // If row has right set and left empty, try to fill from $leftQueue
//             if ($row->right_user_id && !$row->left_user_id && !empty($leftQueue)) {
//                 $l = array_shift($leftQueue);

//                 DB::table('binary_archivers')->where('id', $row->id)->update([
//                     'left_user_id' => $l,
//                     'left_user_parent_id' => User::find($l)->parent_id ?? null,
//                     'status' => 'Matched',
//                     'note' => 'Binary pair matched',
//                     'matched_at' => now(),
//                     'updated_at' => now(),
//                 ]);

//                 continue;
//             }

//             // If row is completely empty (both null) — we can fill L & R if both queues available
//             if (!$row->left_user_id && !$row->right_user_id && !empty($leftQueue) && !empty($rightQueue)) {
//                 $l = array_shift($leftQueue);
//                 $r = array_shift($rightQueue);

//                 DB::table('binary_archivers')->where('id', $row->id)->update([
//                     'left_user_id' => $l,
//                     'left_user_parent_id' => User::find($l)->parent_id ?? null,
//                     'right_user_id' => $r,
//                     'right_user_parent_id' => User::find($r)->parent_id ?? null,
//                     'status' => 'Matched',
//                     'note' => 'Binary pair matched',
//                     'matched_at' => now(),
//                     'updated_at' => now(),
//                 ]);

//                 continue;
//             }

//             // otherwise no suitable queue item to fill this waiting row
//         }

//         // 5) SECOND: pair remaining left & right queues directly into new matched rows
//         while (!empty($leftQueue) && !empty($rightQueue)) {
//             $l = array_shift($leftQueue);
//             $r = array_shift($rightQueue);

//             DB::table('binary_archivers')->insert([
//                 'sponsor_id' => $parent->id,
//                 'child_id' => null,
//                 'left_user_id' => $l,
//                 'left_user_parent_id' => User::find($l)->parent_id ?? null,
//                 'right_user_id' => $r,
//                 'right_user_parent_id' => User::find($r)->parent_id ?? null,
//                 'status' => 'Matched',
//                 'amount' => $topupUser->topup_amount ?? 0,
//                 'note' => 'Binary pair matched',
//                 'created_at' => now(),
//                 'matched_at' => now(),
//                 'updated_at' => now(),
//             ]);
//         }

//         // 6) THIRD: leftover single-side -> insert waiting rows OR if there are existing waiting rows without that side, fill them
//         // leftover leftQueue -> need waiting rows for Right
//         foreach ($leftQueue as $l) {
//             // skip if already archived as left somewhere (safety)
//             $exists = DB::table('binary_archivers')
//                 ->where('sponsor_id', $parent->id)
//                 ->where('left_user_id', $l)
//                 ->exists();

//             if ($exists) continue;

//             // Try to find an existing waiting row that has right_user_id set but left_user_id NULL — this is symmetric check, but we handled earlier.
//             $waitingToFill = DB::table('binary_archivers')
//                 ->where('sponsor_id', $parent->id)
//                 ->whereNull('left_user_id')
//                 ->whereNull('right_user_id') // prefer fully empty slot first
//                 ->orderBy('created_at', 'asc')
//                 ->first();

//             if ($waitingToFill) {
//                 DB::table('binary_archivers')->where('id', $waitingToFill->id)->update([
//                     'left_user_id' => $l,
//                     'left_user_parent_id' => User::find($l)->parent_id ?? null,
//                     'status' => 'Waiting',
//                     'note' => 'Waiting for Right',
//                     'updated_at' => now(),
//                 ]);
//             } else {
//                 DB::table('binary_archivers')->insert([
//                     'sponsor_id' => $parent->id,
//                     'child_id' => null,
//                     'left_user_id' => $l,
//                     'left_user_parent_id' => User::find($l)->parent_id ?? null,
//                     'right_user_id' => null,
//                     'right_user_parent_id' => null,
//                     'status' => 'Waiting',
//                     'amount' => $topupUser->topup_amount ?? 0,
//                     'note' => 'Waiting for Right',
//                     'created_at' => now(),
//                     'matched_at' => null,
//                     'updated_at' => now(),
//                 ]);
//             }
//         }

//         // leftover rightQueue -> waiting rows for Left
//         foreach ($rightQueue as $r) {
//             $exists = DB::table('binary_archivers')
//                 ->where('sponsor_id', $parent->id)
//                 ->where('right_user_id', $r)
//                 ->exists();

//             if ($exists) continue;

//             $waitingToFill = DB::table('binary_archivers')
//                 ->where('sponsor_id', $parent->id)
//                 ->whereNull('left_user_id')
//                 ->whereNull('right_user_id')
//                 ->orderBy('created_at', 'asc')
//                 ->first();

//             if ($waitingToFill) {
//                 DB::table('binary_archivers')->where('id', $waitingToFill->id)->update([
//                     'right_user_id' => $r,
//                     'right_user_parent_id' => User::find($r)->parent_id ?? null,
//                     'status' => 'Waiting',
//                     'note' => 'Waiting for Left',
//                     'updated_at' => now(),
//                 ]);
//             } else {
//                 DB::table('binary_archivers')->insert([
//                     'sponsor_id' => $parent->id,
//                     'child_id' => null,
//                     'left_user_id' => null,
//                     'left_user_parent_id' => null,
//                     'right_user_id' => $r,
//                     'right_user_parent_id' => User::find($r)->parent_id ?? null,
//                     'status' => 'Waiting',
//                     'amount' => $topupUser->topup_amount ?? 0,
//                     'note' => 'Waiting for Left',
//                     'created_at' => now(),
//                     'matched_at' => null,
//                     'updated_at' => now(),
//                 ]);
//             }
//         }

//         // go up one level
//         $current = $parent;
//     } // end while uplines
// }




protected function processBinaryMatchingForUser(int $topupUserId)
{
    $topupUser = User::find($topupUserId);
    if (!$topupUser) return;

    $current = $topupUser;
    while ($current && $current->parent_id) {

        $parent = User::find($current->parent_id);
        if (!$parent) break;

        // collect active subtree user IDs
        $leftIds  = $this->getActiveSubtreeIds($parent->id, 'Left');
        $rightIds = $this->getActiveSubtreeIds($parent->id, 'Right');

        $archived = DB::table('binary_archivers')
            ->where('sponsor_id', $parent->id)
            ->get();

        $usedLeftIds  = $archived->pluck('left_user_id')->filter()->map(fn($v) => (int)$v)->unique()->values()->all();
        $usedRightIds = $archived->pluck('right_user_id')->filter()->map(fn($v) => (int)$v)->unique()->values()->all();

        $availableLeft  = array_values(array_diff($leftIds, $usedLeftIds));
        $availableRight = array_values(array_diff($rightIds, $usedRightIds));

        $leftQueue  = $availableLeft;
        $rightQueue = $availableRight;

        // fetch existing waiting rows
        $waitingRows = DB::table('binary_archivers')
            ->where('sponsor_id', $parent->id)
            ->where('status', 'Waiting')
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($waitingRows as $row) {
            // left waiting fill
            if ($row->left_user_id && !$row->right_user_id && !empty($rightQueue)) {
                $r = array_shift($rightQueue);

                [$pairAmount, $note] = $this->calculateBinaryPairAmount($parent->id);

                DB::table('binary_archivers')->where('id', $row->id)->update([
                    'right_user_id' => $r,
                    'right_user_parent_id' => User::find($r)->parent_id ?? null,
                    'status' => 'Matched',
                    'amount' => $pairAmount,
                    'note' => $note,
                    'matched_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($pairAmount > 0) {
                    User::where('id', $parent->id)->increment('working_wallet', $pairAmount);
                }

                continue;
            }

            // right waiting fill
            if ($row->right_user_id && !$row->left_user_id && !empty($leftQueue)) {
                $l = array_shift($leftQueue);

                [$pairAmount, $note] = $this->calculateBinaryPairAmount($parent->id);

                DB::table('binary_archivers')->where('id', $row->id)->update([
                    'left_user_id' => $l,
                    'left_user_parent_id' => User::find($l)->parent_id ?? null,
                    'status' => 'Matched',
                    'amount' => $pairAmount,
                    'note' => $note,
                    'matched_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($pairAmount > 0) {
                    User::where('id', $parent->id)->increment('working_wallet', $pairAmount);
                }

                continue;
            }
        }

        // create new pairs
        while (!empty($leftQueue) && !empty($rightQueue)) {
            $l = array_shift($leftQueue);
            $r = array_shift($rightQueue);

            [$pairAmount, $note] = $this->calculateBinaryPairAmount($parent->id);

            DB::table('binary_archivers')->insert([
                'sponsor_id' => $parent->id,
                'child_id' => null,
                'left_user_id' => $l,
                'left_user_parent_id' => User::find($l)->parent_id ?? null,
                'right_user_id' => $r,
                'right_user_parent_id' => User::find($r)->parent_id ?? null,
                'status' => 'Matched',
                'amount' => $pairAmount,
                'note' => $note,
                'created_at' => now(),
                'matched_at' => now(),
                'updated_at' => now(),
            ]);

            if ($pairAmount > 0) {
                User::where('id', $parent->id)->increment('working_wallet', $pairAmount);
            }
        }

        // handle leftover sides
        foreach ($leftQueue as $l) {
            $exists = DB::table('binary_archivers')
                ->where('sponsor_id', $parent->id)
                ->where('left_user_id', $l)
                ->exists();

            if (!$exists) {
                DB::table('binary_archivers')->insert([
                    'sponsor_id' => $parent->id,
                    'left_user_id' => $l,
                    'left_user_parent_id' => User::find($l)->parent_id ?? null,
                    'status' => 'Waiting',
                    'amount' => 0,
                    'note' => 'Waiting for Right',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach ($rightQueue as $r) {
            $exists = DB::table('binary_archivers')
                ->where('sponsor_id', $parent->id)
                ->where('right_user_id', $r)
                ->exists();

            if (!$exists) {
                DB::table('binary_archivers')->insert([
                    'sponsor_id' => $parent->id,
                    'right_user_id' => $r,
                    'right_user_parent_id' => User::find($r)->parent_id ?? null,
                    'status' => 'Waiting',
                    'amount' => 0,
                    'note' => 'Waiting for Left',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $current = $parent;
    }
}

/**
 * Calculate binary pair amount based on time-based flashout logic.
 */
protected function calculateBinaryPairAmount(int $sponsorId): array
{
    $now = now();
    $time = $now->format('H:i:s');
    $date = $now->toDateString();

    $morningStart = '06:00:00';
    $morningEnd   = '14:59:59';
    $eveningStart = '15:00:00';
    // $eveningEnd   = '18:00:00';
    $nightEnd     = '23:59:59';

    $pairAmount = 200;
    $note = 'Binary pair matched successfully';

    // count today’s matched pairs for this sponsor
    $todayPairs = DB::table('binary_archivers')
        ->where('sponsor_id', $sponsorId)
        ->whereDate('matched_at', $date)
        ->where('status', 'Matched')
        ->count();

    // apply time-based rules
    if ($time >= $morningStart && $time <= $morningEnd) {
        if ($todayPairs >= 15) {
            $pairAmount = 0;
            $note = 'Flashout: Morning pair limit reached';
        }
    } elseif ($time >= $eveningStart && $time <= $nightEnd) {
        if ($todayPairs >= 30) { // 15 morning + 15 evening
            $pairAmount = 0;
            $note = 'Flashout: Evening pair limit reached';
        }
    } else {
        $pairAmount = 0;
        $note = 'Flashout: Outside valid time window';
    }

    return [$pairAmount, $note];
}






















// protected function binaryPlacement(User $parent, User $child,$topupUserId)
// {
//     // Step A: Check if child did topup (temporary store)
   
//     // by default child->id, but if topup, use topup id

//     // Step B: Place child into BinaryArchiver slot for parent
//     $archiver = BinaryArchiver::where('sponsor_id', $parent->id)
//         ->where('status', 'waiting')
//         ->first();

//     if (!$archiver) {
//         $archiver = BinaryArchiver::create([
//             'sponsor_id' => $parent->id,
//             'status'     => 'waiting',
//             'note'       => 'Waiting for opposite side',
//         ]);
//     }

//     // Step C: Left/Right placement
//     if ($parent->left_user_id == $child->id || $child->side == 'Left') {
//         $archiver->left_user_id = $topupUserId;
//     } elseif ($parent->right_user_id == $child->id || $child->side == 'Right') {
//         $archiver->right_user_id = $topupUserId;
//     }

//     $archiver->save();
    
//             BinaryArchiver::create([
//             'sponsor_id' => $parent->id,
//             'status'     => 'waiting',
//             'note'       => 'New slot for next matching',
//         ]);
// }



/**
 * Binary Placement Logic
 */
// protected function binaryPlacement(User $parent, User $child)
// {
//     // Step 4: Place child into BinaryArchiver slot for parent
//     $archiver = BinaryArchiver::where('sponsor_id', $parent->id)
//         ->where('status', 'waiting')
//         ->first();

//     if (!$archiver) {
//         $archiver = BinaryArchiver::create([
//             'sponsor_id' => $parent->id,
//             'status' => 'waiting',
//             'note' => 'Waiting for opposite side',
//         ]);
//     }

//     // Step 5: Check parent side (left/right)
//     if ($parent->left_user_id == $child->id || $child->side == 'Left') {
//         $archiver->left_user_id = $child->id;
//     } elseif ($parent->right_user_id == $child->id || $child->side == 'Right') {
//         $archiver->right_user_id = $child->id;
//     }

//     $archiver->save();

//     // Step 6: Check if pair completed
//     if ($archiver->left_user_id && $archiver->right_user_id) {
//         $bonusAmount = 500;
//         $archiver->update([
//             'status'     => 'paired',
//             'amount'     => $bonusAmount,
//             'matched_at' => now(),
//             'note'       => "Pair matched: Left {$archiver->left_user_id} | Right {$archiver->right_user_id}",
//         ]);

//         // Credit parent wallet
//         $parent->increment('working_wallet', $bonusAmount);

//         WalletHistory::create([
//             'user_id' => $parent->id,
//             'amount'  => $bonusAmount,
//             'type'    => 'binary_bonus',
//             'note'    => "Pair matched: Left {$archiver->left_user_id} | Right {$archiver->right_user_id}",
//         ]);

//         // Create new waiting slot for next pair
//         BinaryArchiver::create([
//             'sponsor_id' => $parent->id,
//             'status'     => 'waiting',
//             'note'       => 'New slot for next matching',
//         ]);
//     }
// }


    //  protected function processBinaryMatchingBonus(User $user) {
    //      step 1 : first user ke ignore karon se hobe root
    //      step 2 : check je user ta top up koreche tar side ki ache (left/right)
    //      step 3 : tar side ki ache and tar parent ke ache 
    //      step 4 : jokhon e parent peye jabe akhan theke call hobe akta method bainary placement 
    //      jekhane BinaryArchiver table sponsor_id = parent_id and left_side id topup user er id ta bosbe
    //      step 5 : abar check hobe parent er side ki ache (left na right) abar kono parent jadi thake abar call hobe bainary placement method okhane gia bosbe 
    //      step 6 : ar modhye check hobe tader modhye pair hoyeche kina jadi hoi 500 taka amount save hobe with status
    //  }
    
    
    
    
//   protected function processBinaryMatchingBonus(User $user) 
// {
//     $bonusAmount = 500;
//     $now = Carbon::now();

//     $sponsor = User::find($user->sponsor_id);

//     while ($sponsor && $sponsor->id != 0 && $sponsor->id != 1) { // Stop at root and ignore Super Admin (id=1)

//         // Determine child side relative to sponsor
//         $position = null;
//         if ($sponsor->left_user_id === null || $sponsor->left_user_id == $user->id) {
//             $position = 'Left';
//         } elseif ($sponsor->right_user_id === null || $sponsor->right_user_id == $user->id) {
//             $position = 'Right';
//         }

//         if (!$position) {
//             // Both sides filled, move up
//             $user = $sponsor;
//             $sponsor = User::find($sponsor->sponsor_id);
//             continue;
//         }

//         // Get waiting slot with empty side
//         $archiver = BinaryArchiver::where('sponsor_id', $sponsor->id)
//             ->where('status', 'waiting')
//             ->where(function($q) use($position) {
//                 $q->whereNull($position.'_user_id');
//             })
//             ->first();

//         // Create new slot if none available
//         if (!$archiver) {
//             $archiver = BinaryArchiver::create([
//                 'sponsor_id' => $sponsor->id,
//                 'status' => 'waiting',
//                 'note' => 'Fresh waiting slot created',
//             ]);
//         }

//         // Assign user to side
//         if ($position === 'Left' && !$archiver->left_user_id) {
//             $archiver->left_user_id = $user->id;
//         } elseif ($position === 'Right' && !$archiver->right_user_id) {
//             $archiver->right_user_id = $user->id;
//         }

//         $archiver->save();

//         // Check if pair complete
//         if ($archiver->left_user_id && $archiver->right_user_id) {

//             // ✅ Valid pair, credit bonus
//             $archiver->update([
//                 'status' => 'paired',
//                 'amount' => $bonusAmount,
//                 'matched_at' => $now,
//                 'note' => "Pair matched: Left {$archiver->left_user_id} | Right {$archiver->right_user_id}"
//             ]);

//             $sponsor->increment('working_wallet', $bonusAmount);

//             WalletHistory::create([
//                 'user_id' => $sponsor->id,
//                 'amount' => $bonusAmount,
//                 'type' => 'binary_bonus',
//                 'note' => "Pair matched: Left {$archiver->left_user_id} | Right {$archiver->right_user_id}"
//             ]);

//             // Prepare new waiting slot for next pair
//             BinaryArchiver::create([
//                 'sponsor_id' => $sponsor->id,
//                 'status' => 'waiting',
//                 'note' => 'New slot for next matching'
//             ]);
//         }

//         // Move up the tree
//         $user = $sponsor;
//         $sponsor = User::find($sponsor->sponsor_id);
//     }
// }





    /**
     * Recursive Side MP calculation
     */
     
     private function getSideMP($userId, $side)
    {
        $user = User::find($userId);
        if (!$user) return 0;

        $child = User::where('parent_id', $userId)->where('side', $side)->first();
        if (!$child) return 0;

        $mpCount = Topup::where('user_id', $child->id)->where('plan_id', 1)->count();

        $downlineUsers = User::where('parent_id', $child->id)->get();
        foreach ($downlineUsers as $downline) {
            $mpCount += $this->getSideMP($downline->id, 'Left');
            $mpCount += $this->getSideMP($downline->id, 'Right');
        }

        return $mpCount;
    }

    
   
    
//   private function processGlobalTeamForTopup(User $topupUser, Topup $topup)
//     {
//         // Global team shares
//         $levelShares = [
//             1 => 0.40,
//             2 => 0.1667,
//             3 => 0.1667,
//             4 => 0.1667,
//             5 => 0.10,
//         ];
    
//         // Pool fraction
//         $globalPoolFraction = 0.375;
    
//         // --- FIND PLACEMENT ---
//         // If no GTID exists yet, this new one will be root (parent_id = null).
//         $placementId = null;
//         if (GlobalTeamId::count() > 0) {
//             // findAvailablePlacement() will search all root nodes (parent_id = null)
//             $placementId = $this->findAvailablePlacement(null);
//         }
    
//         // Create NEW GlobalTeamId (root if $placementId == null)
//         $globalId = GlobalTeamId::create([
//             'external_id'   => 'GTID-' . strtoupper(uniqid()),
//             'owner_user_id' => $topupUser->id,
//             'parent_id'     => $placementId,
//             'current_level' => 0,
//             'is_closed'     => false,
//             'status'        => 'active',
//         ]);
    
//         $level   = 1;
//         $upline  = User::find($topupUser->sponsor_id);
    
//         while ($upline && $level <= 5) {
//             // Base Bonus %
//             $bonusPercentage = $globalPoolFraction * $levelShares[$level];
    
//             // Base amount (per new join)
//             $baseAmount = round($topupUser->total_bp * $bonusPercentage, 2);
    
//             // Final Amount (direct sponsor join korlei pabe)
//             $amount = $baseAmount;
//             $bonusBP = $amount;
    
//             // Insert Global Team Bonus record
//             GlobalTeamBonus::create([
//                 'user_id'          => $upline->id,
//                 'topup_user_id'    => $topupUser->id,
//                 'global_team_id'   => $globalId->id,
//                 'level'            => $level,
//                 'bp'               => $bonusBP,
//                 'bonus_percentage' => $bonusPercentage,
//                 'amount'           => $amount,
//             ]);
    
//             // Update upline wallet & bp
//             $upline->working_wallet += $amount;
//             $upline->total_bp       += $bonusBP;
//             $upline->save();
    
//             // Progress global id level
//             $globalId->current_level = $level;
//             $globalId->save();
    
//             // Move to next upline
//             $upline = User::find($upline->sponsor_id);
//             $level++;
//         }
    
//         // If completed 5 levels => close this ID
//         if ($globalId->current_level >= 5) {
//             $globalId->is_closed = true;
//             $globalId->status    = 'closed';
//             $globalId->save();
    
//             // Matching bonus when closing 
//             // $this->giveUleafMatchingBonus($globalId->owner_user_id);
//             // $this->giveUleafGlobalMatchingBonus($globalId->owner_user_id);
    
//             // Regenerate 3 virtual IDs for this owner and place them in tree
//             $this->regenerateGlobalIds($globalId->owner_user_id, 3, $globalId->id);
//         }
//     }



// inside your TopupController (replace your processGlobalTeamForTopup or modify accordingly)

private function processGlobalTeamForTopup(User $topupUser, Topup $topup)
{
    // Global team shares
    $levelShares = [
        1 => 0.40,
        2 => 0.1667,
        3 => 0.1667,
        4 => 0.1667,
        5 => 0.10,
    ];

    // Pool fraction
    $globalPoolFraction = 0.375;

    // --- FIND PLACEMENT ---
    $placementId = null;
    if (GlobalTeamId::count() > 0) {
        $placementId = $this->findAvailablePlacement(null);
    }

    // Create NEW GlobalTeamId (root if $placementId == null)
    $globalId = GlobalTeamId::create([
        'external_id'   => 'GTID-' . strtoupper(uniqid()),
        'owner_user_id' => $topupUser->id,
        'parent_id'     => $placementId,
        'current_level' => 0,
        'is_closed'     => false,
        'status'        => 'active',
    ]);

    // Evaluate ancestors in GT tree and pay bonuses if their level thresholds are met
    $this->evaluateAncestorsForGlobalBonuses($globalId, $topup, $levelShares, $globalPoolFraction);

    // Note: if you still need to immediately award something to sponsor chain,
    // you can keep that logic separately. This block focuses purely on GT tree-driven payouts.
}



private function evaluateAncestorsForGlobalBonuses(GlobalTeamId $createdNode, Topup $topup, array $levelShares, float $globalPoolFraction)
{
    $ancestor = $createdNode->parent_id ? GlobalTeamId::find($createdNode->parent_id) : null;
    $level = 1;

    while ($ancestor && $level <= 5) {

        // Get nodes exactly at depth = $level under this ancestor
        $nodesAtLevel = $this->getDescendantsAtLevel($ancestor->id, $level);

        if ($nodesAtLevel->count() > 0) {
            // Avoid duplicate payout for same ancestor + level + same node
            $alreadyPaid = GlobalTeamBonus::where('user_id', $ancestor->owner_user_id)
                ->where('global_team_id', $ancestor->id)
                ->where('level', $level)
                ->where('topup_user_id', $createdNode->owner_user_id) // prevent duplicate payment for same join
                ->exists();

            if (!$alreadyPaid) {
                // Calculate base BP as sum of owner.total_bp of only available nodes
                // $ownerIds = $nodesAtLevel->pluck('owner_user_id')->unique()->toArray();
                // $baseBP = User::whereIn('id', $ownerIds)->sum('total_bp');
                
                // Use only the newly joined user's BP (not cumulative)
                $newUser = User::find($createdNode->owner_user_id);
                $baseBP = $newUser ? $newUser->total_bp : 0;


                $bonusPercentage = $globalPoolFraction * ($levelShares[$level] ?? 0);
                $amount = round($baseBP * $bonusPercentage, 2);

                if ($amount > 0) {
                    GlobalTeamBonus::create([
                        'user_id'          => $ancestor->owner_user_id,
                        'topup_user_id'    => $createdNode->owner_user_id,
                        'global_team_id'   => $ancestor->id,
                        'level'            => $level,
                        'bp'               => $baseBP,
                        'bonus_percentage' => $bonusPercentage,
                        'amount'           => $amount,
                    ]);

                    // Update owner wallet & bp
                    $owner = User::find($ancestor->owner_user_id);
                    if ($owner) {
                        $owner->increment('working_wallet', $amount);
                        $owner->increment('total_bp', $amount);
                    }
                }

                // Update ancestor level progress
                if ($ancestor->current_level < $level) {
                    $ancestor->current_level = $level;
                    $ancestor->save();
                }

                // Close at level-5
                if ($ancestor->current_level >= 5) {
                    $ancestor->is_closed = true;
                    $ancestor->status    = 'closed';
                    $ancestor->save();

                    // if (method_exists($this, 'giveUleafMatchingBonus')) {
                    //     $this->giveUleafMatchingBonus($ancestor->owner_user_id);
                    // }
                    // if (method_exists($this, 'giveUleafGlobalMatchingBonus')) {
                    //     $this->giveUleafGlobalMatchingBonus($ancestor->owner_user_id);
                    // }

                    $this->regenerateGlobalIds($ancestor->owner_user_id, 3, $ancestor->id);
                }
            }
        }

        // Move up
        $ancestor = $ancestor->parent_id ? GlobalTeamId::find($ancestor->parent_id) : null;
        $level++;
    }
}


/**
 * Return collection of GlobalTeamId nodes at exact depth $level under $startId.
 * level = 1 => direct children, level = 2 => grandchildren, etc.
 */
private function getDescendantsAtLevel($startId, $level)
{
    $current = [$startId];

    for ($i = 0; $i < $level; $i++) {
        $current = GlobalTeamId::whereIn('parent_id', $current)->pluck('id')->toArray();
        if (empty($current)) {
            return collect();
        }
    }

    return GlobalTeamId::whereIn('id', $current)->get();
}


    
    /**
     * Get exact nth-level downline count for a user (level = 1 => direct sponsors)
     * This returns **only** the count of users exactly at that level beneath $userId.
     */
    private function getTeamCountAtLevel($userId, $level)
    {
        if ($level <= 0) return 0;
    
        // level 1 -> direct sponsored users
        $currentLevelIds = User::where('sponsor_id', $userId)->pluck('id');
    
        if ($level == 1) {
            return $currentLevelIds->count();
        }
    
        // iterate down to nth level
        for ($i = 2; $i <= $level; $i++) {
            if ($currentLevelIds->isEmpty()) {
                return 0;
            }
    
            $currentLevelIds = User::whereIn('sponsor_id', $currentLevelIds)->pluck('id');
        }
    
        return $currentLevelIds->count();
    }

    /**
     * Find available placement slot.
     * If $startFromId is null => search across all root nodes (parent_id = null)
     * else start BFS from given node id and try to find a node with less than 3 children.
     */
    private function findAvailablePlacement($startFromId = null)
    {
        // build initial queue
        if ($startFromId) {
            $queue = [$startFromId];
        } else {
            // all roots
            $queue = GlobalTeamId::whereNull('parent_id')->pluck('id')->toArray();
        }
    
        while (!empty($queue)) {
            $current = array_shift($queue);
    
            // Count children
            $childrenCount = GlobalTeamId::where('parent_id', $current)->count();
    
            if ($childrenCount < 3) {
                return $current;
            }
    
            // enqueue children
            $children = GlobalTeamId::where('parent_id', $current)->pluck('id')->toArray();
            if (!empty($children)) {
                $queue = array_merge($queue, $children);
            }
        }
    
        // No placement found in current tree(s). Return null -> caller will create new root.
        return null;
    }

    /**
     * Regenerate N GlobalTeamId (virtual IDs) for a given owner.
     * $startFrom parameter hints where to start searching placements (often the closed GTID id).
     */
    private function regenerateGlobalIds($ownerUserId, $count = 3, $startFrom = null)
    {
        for ($i = 0; $i < $count; $i++) {
            // try to find placement starting from closed id; if not found, search all roots
            $placement = $this->findAvailablePlacement($startFrom);
    
            // if still null, findAvailablePlacement(null) will search all roots; if still null -> create as new root
            if (!$placement) {
                $placement = $this->findAvailablePlacement(null);
            }
    
            $newGT = GlobalTeamId::create([
                'external_id'   => 'GTID-' . strtoupper(uniqid()),
                'owner_user_id' => $ownerUserId,
                'parent_id'     => $placement, // null allowed -> means new root
                'current_level' => 0,
                'is_closed'     => false,
                'status'        => 'active',
            ]);
    
            // After creating one, we can continue searching for next placement — using same $startFrom
            // This will fill available child slots progressively.
        }
    }
    
    
   private function giveUleafMatchingBonus($userId)
    {
        $today = Carbon::today();
    
        $earnedToday = UleafMatchingBonus::where('user_id', $userId)
            ->whereDate('date', $today)
            ->sum('uleaf_point');
    
        if ($earnedToday >= 10) return;
    
        $uleafPoint = 1;
        $amount = 1000;
    
        if (($earnedToday + $uleafPoint) > 10) {
            $uleafPoint = 10 - $earnedToday;
            $amount = $uleafPoint * 1000;
        }
    
        DB::transaction(function () use ($userId, $uleafPoint, $amount, $today) {
            UleafMatchingBonus::create([
                'user_id'    => $userId,
                'uleaf_point'=> $uleafPoint,
                'amount'     => $amount,
                'date'       => $today,
            ]);
    
            $user = User::find($userId);
            $user->working_wallet += $amount;
            $user->save();
        });
    }
    
    public function giveUleafGlobalMatchingBonus($userId)
    {
        $today = Carbon::today();
    
        $todayPoints = UleafGlobalMatchingBonus::where('user_id', $userId)
            ->whereDate('bonus_date', $today)
            ->sum('points');
    
        if ($todayPoints >= 10) return;
    
        $pointsToGive = min(1, (10 - $todayPoints));
        $amount = $pointsToGive * 1000;
    
        UleafGlobalMatchingBonus::create([
            'user_id'   => $userId,
            'points'    => $pointsToGive,
            'amount'    => $amount,
            'bonus_date'=> $today,
        ]);
    
        $user = User::find($userId);
        $user->working_wallet += $amount;
        $user->save();
    }

    
   


    public function create()
    {
        $userId = session('user.id');
    
        if (!$userId) {
            return redirect()->route('login')->with('error', 'User not logged in.');
        }
    
        $plans = Plan::all();
        $user = User::find($userId); // fetch user from DB
        return view('topup.create', compact('plans', 'user'));
    }

    

    public function selfTopupReport(Request $request)
    {
        $userId = session('user.id');
    
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please login to view your report.');
        }
    
        $query = Topup::where('user_id', $userId)->orderBy('invested_at', 'desc');
    
        if ($request->filled('from_date')) {
            $query->whereDate('invested_at', '>=', Carbon::parse($request->from_date));
        }
    
        if ($request->filled('to_date')) {
            $query->whereDate('invested_at', '<=', Carbon::parse($request->to_date));
        }
    
        $topups = $query->paginate(10);
    
        return view('topup.index', compact('topups'));
    }
    
    // private function checkFastTrackEligibility(User $topupUser)
    // {
    //     try {
    //         $usersToCheck = collect([$topupUser]);
    
    //         // Also include the upline/sponsor of the top-up user
    //         if ($topupUser->sponsor_id) {
    //             $sponsor = User::find($topupUser->sponsor_id);
    //             if ($sponsor) {
    //                 $usersToCheck->push($sponsor);
    //             }
    //         }
    
    //         // Step 1: Check eligibility for each user in the list
    //         foreach ($usersToCheck as $user) {
    //             // Skip if already a FastTrack achiever
    //             if (UserFastTrackAchiever::where('user_id', $user->id)->exists()) {
    //                 continue;
    //             }
    
    //             // Count directs with Registration Plan (plan_id = 1)
    //             $directsCount = User::where('sponsor_id', $user->id)
    //                                 ->whereHas('topups', fn($q) => $q->where('plan_id', 1))
    //                                 ->count();
    
    //             if ($directsCount >= 3) {
    //                 // User qualifies → save as FastTrack achiever
    //                 UserFastTrackAchiever::create([
    //                     'user_id'        => $user->id,
    //                     'package_amount' => $user->active_package ?? 2000,
    //                     'earned_amount'  => 0,
    //                     'max_earning'    => ($user->active_package ?? 2000) * 6,
    //                     'active'         => 1,
    //                 ]);
    //             }
    //         }
    
    //     } catch (\Exception $e) {
    //         Log::error("FastTrack eligibility check failed for User ID {$topupUser->id}: " . $e->getMessage());
    //     }
    // }

    
    
    
    public function downloadReceipt($id)
    {
        $topup = Topup::findOrFail($id);
        $user = User::findOrFail($topup->user_id);
        $plan = Plan::findOrFail($topup->plan_id);
    
        $pdf = PDF::loadView('pdf.receipt', compact('topup', 'user', 'plan'));
        return $pdf->download('receipt_'.$topup->id.'.pdf');
    }
    public function downlinetopupcreate()
    {
        $userId = session('user.id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }
    
        $plans = Plan::all();
        $user = User::find($userId); // For wallet balance
    
        return view('topup.downline-create', compact('plans', 'user'));
    }
    public function downlinetopupstore(Request $request)
    {
        $request->validate([
            'downline_mem_code' => 'required|exists:users,user_id',
            'plan_id' => 'required|exists:plans,id',
            'amount' => 'required|numeric|min:0.01',
        ]);
    
        $agentId = session('user.id');
        if (!$agentId) {
            return redirect()->back()->with('error', 'User not logged in.');
        }
    
        $agent = User::find($agentId);
        $plan = Plan::find($request->plan_id);
        $downlineUser = User::where('user_id', $request->downline_mem_code)->first();
    
        if (!$downlineUser) {
            return redirect()->back()->with('error', 'Invalid Downline Member Code.');
        }
    
        if ($downlineUser->parent_id !== $agent->id) {
            return redirect()->back()->with('error', 'This user is not your direct downline.');
        }
    
        if ($request->amount < $plan->min_investment) {
            return redirect()->back()->with('error', 'Minimum amount for this plan is ₹' . $plan->min_investment);
        }
    
        if ($agent->fund_wallet < $request->amount) {
            return redirect()->back()->with('error', 'Insufficient wallet balance. Your current balance is ₹' . $agent->fund_wallet);
        }
    
        // Deduct from agent
        $agent->fund_wallet -= $request->amount;
        $agent->save();
    
        // Create topup for downline
        $topup = Topup::create([
            'user_id' => $downlineUser->id,
            'plan_id' => $request->plan_id,
            'amount' => $request->amount,
            'invested_at' => now(),
            'created_by' => $agentId,
        ]);
    
        // Optional: Send receipt
         //Mail::to($downlineUser->email)->send(new InvestmentReceipt($topup, $downlineUser, $plan));
    
        return redirect()->back()->with('success', 'Topup successfully made for ' . $downlineUser->name);
    }
    
    public function toupReport(Request $request)
    {
        $query = Topup::orderBy('invested_at', 'desc');
    
        if ($request->filled('from_date')) {
            $query->whereDate('invested_at', '>=', $request->from_date);
        }
    
        if ($request->filled('to_date')) {
            $query->whereDate('invested_at', '<=', $request->to_date);
        }
    
        $topups = $query->paginate(10);
    
        return view('admin.topup.report', compact('topups'));
    }
    
    // public function viewVouchers($id)
    // {
    //     $topup = Topup::with('plan')->findOrFail($id);
    //     $investedDate = Carbon::parse($topup->invested_at);
    //     $now = Carbon::now();
    //     $months = $investedDate->diffInMonths($now);
    //     $roi = $topup->plan->roi_percentage ?? 0;
    //     $amount = $topup->amount;
    
    //     $vouchers = collect();
    
    //     for ($i = 1; $i <= $months; $i++) {
    //         $voucherDate = $investedDate->copy()->addMonths($i);
    //         $interest = $amount * $roi / 100;
    
    //         $vouchers->push([
    //             'month' => $voucherDate->format('F Y'), // Ex: July 2025
    //             'date' => $voucherDate->format('d M Y'),
    //             'interest' => number_format($interest, 2),
    //             'month_number' => $i
    //         ]);
    //     }
    
    //     // Sort in descending order
    //     $vouchers = $vouchers->sortByDesc(fn($v) => Carbon::createFromFormat('d M Y', $v['date']))->values();
    
    //     return view('admin.topup.vouchers', compact('topup', 'vouchers'));
    // }
    
    public function viewVouchers($id)
    {
        $topup = Topup::with('plan')->findOrFail($id);
        $investedDate = Carbon::parse($topup->invested_at);
        
        // If topup is closed, don't generate vouchers after closed date
        $endDate = $topup->closed_at ? Carbon::parse($topup->closed_at) : Carbon::now();
    
        // Calculate how many months between invested date and end date (closed_at or now)
        $months = $investedDate->diffInMonths($endDate);
    
        $roi = $topup->plan->roi_percentage ?? 0;
        $amount = $topup->amount;
    
        $vouchers = collect();
    
        for ($i = 1; $i <= $months; $i++) {
            $voucherDate = $investedDate->copy()->addMonths($i);
    
            // Extra safeguard: skip if voucher date is after closed_at
            if ($voucherDate->gt($endDate)) {
                break;
            }
    
            $interest = $amount * $roi / 100;
    
            $vouchers->push([
                'month' => $voucherDate->format('F Y'), // e.g., July 2025
                'date' => $voucherDate->format('d M Y'),
                'interest' => number_format($interest, 2),
                'month_number' => $i
            ]);
        }
    
        // Sort vouchers in descending order by date
        $vouchers = $vouchers->sortByDesc(fn($v) => Carbon::createFromFormat('d M Y', $v['date']))->values();
    
        return view('admin.topup.vouchers', compact('topup', 'vouchers'));
    }

    
    public function downloadVoucher($id, $month)
    {
        $topup = Topup::with('plan', 'user')->findOrFail($id);
        $investedDate = \Carbon\Carbon::parse($topup->invested_at);
        $roi = $topup->plan->roi_percentage ?? 0;
        $amount = $topup->amount;
        $voucherDate = $investedDate->copy()->addMonths($month);
        $monthLabel = $voucherDate->format('F Y'); // Example: July 2025

        $interest = $amount * $roi / 100;
    
        $data = [
            'company' => 'Adrizaa United Pvt Ltd',
            'user' => $topup->user ?? null,
            'topup' => $topup,
            'voucher_date' => $voucherDate,
            'month_number' => $month,
            'month_label' => $monthLabel,
            'interest' => $interest,
        ];

    
        $pdf = Pdf::loadView('admin.topup.voucher_pdf', $data);
        return $pdf->download("voucher-month-{$month}.pdf");
    }

 





    public function agentviewVouchers($id){
        $topup = Topup::with('plan')->findOrFail($id);
        $investedDate = Carbon::parse($topup->invested_at);
        
        // If topup is closed, don't generate vouchers after closed date
        $endDate = $topup->closed_at ? Carbon::parse($topup->closed_at) : Carbon::now();
    
        // Calculate how many months between invested date and end date (closed_at or now)
        $months = $investedDate->diffInMonths($endDate);
    
        $roi = $topup->plan->roi_percentage ?? 0;
        $amount = $topup->amount;
    
        $vouchers = collect();
    
        for ($i = 1; $i <= $months; $i++) {
            $voucherDate = $investedDate->copy()->addMonths($i);
    
            // Extra safeguard: skip if voucher date is after closed_at
            if ($voucherDate->gt($endDate)) {
                break;
            }
    
            $interest = $amount * $roi / 100;
    
            $vouchers->push([
                'month' => $voucherDate->format('F Y'), // e.g., July 2025
                'date' => $voucherDate->format('d M Y'),
                'interest' => number_format($interest, 2),
                'month_number' => $i
            ]);
        }
    
        // Sort vouchers in descending order by date
        $vouchers = $vouchers->sortByDesc(fn($v) => Carbon::createFromFormat('d M Y', $v['date']))->values();
    
        //return view('admin.topup.vouchers', compact('topup', 'vouchers'));
    
        return view('topup.vouchers', compact('topup', 'vouchers'));
        
    }
    public function agentdownloadVoucher($id, $month){
        $topup = Topup::with('plan', 'user')->findOrFail($id);
        $investedDate = \Carbon\Carbon::parse($topup->invested_at);
        $roi = $topup->plan->roi_percentage ?? 0;
        $amount = $topup->amount;
        $voucherDate = $investedDate->copy()->addMonths($month);
        $monthLabel = $voucherDate->format('F Y'); // Example: July 2025

        $interest = $amount * $roi / 100;
    
        $data = [
            'company' => 'Adrizaa United Pvt Ltd',
            'user' => $topup->user ?? null,
            'topup' => $topup,
            'voucher_date' => $voucherDate,
            'month_number' => $month,
            'month_label' => $monthLabel,
            'interest' => $interest,
        ];

    
        $pdf = Pdf::loadView('admin.topup.voucher_pdf', $data);
        return $pdf->download("voucher-month-{$month}.pdf");
    }
   
   
    
    public function rewardIncome(Request $request)
    {
        $userId = session('user.id');
    
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please login to view your report.');
        }
    
        $query = Topup::where('user_id', $userId)->orderBy('invested_at', 'desc');
    
        if ($request->filled('from_date')) {
            $query->whereDate('invested_at', '>=', Carbon::parse($request->from_date));
        }
    
        if ($request->filled('to_date')) {
            $query->whereDate('invested_at', '<=', Carbon::parse($request->to_date));
        }
    
        $topups = $query->paginate(10);
    
        return view('income.reward-income', compact('topups'));
    }
    
    public function levelIncome(Request $request)
    {
        $user = session('user');
    
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your report.');
        }
    
        // Step 1: Get all downline user IDs
        $downlines = $this->getAllDownlines($user->id); // recursive function
        $downlineUserIds = $downlines->pluck('id')->toArray();
    
        // Step 2: Query topups for all downline users
        $query = Topup::whereIn('user_id', $downlineUserIds)
            ->with('user') // to get user info with topup
            ->orderBy('invested_at', 'desc');
    
        // Step 3: Apply date filters
        if ($request->filled('from_date')) {
            $query->whereDate('invested_at', '>=', Carbon::parse($request->from_date));
        }
    
        if ($request->filled('to_date')) {
            $query->whereDate('invested_at', '<=', Carbon::parse($request->to_date));
        }
    
        // Step 4: Paginate results
        $topups = $query->paginate(10);
    
        return view('income.level-income', compact('topups'));
    }
    private function getAllDownlines($userId)
    {
        $downlines = collect();
    
        $direct = User::where('parent_id', $userId)->get();
    
        foreach ($direct as $member) {
            $downlines->push($member);
            $downlines = $downlines->merge($this->getAllDownlines($member->id));
        }
    
        return $downlines;
    }
    
     public function adminTopupcreate()
    {
        $plans = Plan::all();
        $users = User::get(); // fetch user from DB
        return view('admin.topup.create', compact('plans', 'users'));
    }

}
