<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BinaryArchiver;
use App\Models\AwarenessReward;
use Carbon\Carbon;

class RewardController extends Controller
{
    // ===== User rewards (only matching bonus fetch from BinaryArchiver) =====
   public function userRewards(Request $request)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }
    
        $query = BinaryArchiver::where('sponsor_id', $user->id);
    
        // ✅ Apply Date Filter if provided
        if ($request->filled('from') && $request->filled('to')) {
            $from = \Carbon\Carbon::parse($request->from)->startOfDay();
            $to = \Carbon\Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('created_at', [$from, $to]);
        }
    
        $rewards = $query->orderBy('matched_at', 'desc')->get();
    
        // ✅ Calculate Total Bonus
        $totalBonus = $query->sum('amount');
    
        return view('rewards.user', compact('rewards', 'totalBonus'));
    }


    // ===== Admin view all users matching bonus =====
    public function adminRewards()
    {
        $rewards = BinaryArchiver::with('sponsor')
                                 ->orderBy('updated_at', 'desc')
                                 ->get();

        return view('rewards.admin', compact('rewards'));
    }

    // ===== Awareness rewards (unchanged) =====
    public function showAwarenessRewards()
    {
        $userId = session('user.id'); // logged-in user ID
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $rewards = AwarenessReward::where('user_id', $userId)
                                  ->orderBy('created_at', 'desc')
                                  ->get();

        return view('rewards.awareness', compact('rewards'));
    }
    
   public function agentAwarenessReward()
    {
        // ✅ Get logged-in user from session
        $user = session('user');
    
        if (!$user) {
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }
    
        // Latest active or completed reward record
        $reward = \App\Models\AwarenessReward::where('user_id', $user->id)
                    ->latest()
                    ->first();
    
        // Daily history
        $histories = \App\Models\AwarenessRewardHistory::where('user_id', $user->id)
                    ->orderBy('bonus_date', 'desc')
                    ->paginate(10);
    
        return view('rewards.awareness', compact('user', 'reward', 'histories'));
    }

}
