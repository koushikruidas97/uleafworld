<?php
// app/Http/Controllers/BonusController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Topup;
use App\Models\UserFastTrackBonus;
use App\Models\PersonalTeamBonus;
use App\Models\UleafGlobalMatchingBonus;
use Carbon\Carbon;

class BonusController extends Controller
{
    public function myMatchingBonus()
    {
        $userId = session('user.id');

        // Example: Count active topups (Plan ID = 1 means activation)
        $leftMP = Topup::where('user_id', $userId)
                        ->where('plan_id', 1) // only activation plans
                        ->count(); 

        $rightMP = $leftMP; // For demo, assuming equal (replace with real left/right tree counts)

        $pairs = min($leftMP, $rightMP); // Matching pairs
        $pairsToday = min($pairs, 18); // Max 18 pairs per day
        $bonusToday = $pairsToday * 500;

        $bonusMonthly = $bonusToday * 30; 
        if ($bonusMonthly > 270000) {
            $bonusMonthly = 270000;
        }

        return view('user.bonus.matching', compact('pairsToday', 'bonusToday', 'bonusMonthly', 'leftMP', 'rightMP'));
    }

    public function adminMatchingBonus()
    {
        $users = User::withCount([
            'topups as left_mp' => function ($q) {
                $q->where('plan_id', 1);
            },
            'topups as right_mp' => function ($q) {
                $q->where('plan_id', 1);
            }
        ])->get();

        $bonusData = $users->map(function ($user) {
            $pairs = min($user->left_mp, $user->right_mp);
            $pairsToday = min($pairs, 18);
            $bonusToday = $pairsToday * 500;
            $bonusMonthly = min($bonusToday * 30, 270000);

            return [
                'user' => $user,
                'pairsToday' => $pairsToday,
                'bonusToday' => $bonusToday,
                'bonusMonthly' => $bonusMonthly,
            ];
        });

        return view('admin.bonus.matching', compact('bonusData'));
    }
    
    public function personalTeamBonus(Request $request)
    {
        $userId = session('user.id');
    
        $query = PersonalTeamBonus::with('topupUser')
                    ->where('user_id', $userId);
    
        // ✅ Apply date filter if provided
        if ($request->filled('from') && $request->filled('to')) {
            $from = \Carbon\Carbon::parse($request->from)->startOfDay();
            $to = \Carbon\Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('created_at', [$from, $to]);
        }
    
        $bonuses = $query->orderBy('created_at', 'desc')->get();
    
        // ✅ Calculate total bonus for this range
        $totalBonus = $query->sum('amount');
    
        return view('bonus.personal_team_bonus', compact('bonuses', 'totalBonus'));
    }

    
   public function fastTrackReport(Request $request)
    {
        $userId = session('user.id');
    
        // Fetch the first FastTrack achiever entry (first track)
        $achiever = \App\Models\UserFastTrackAchiever::where('user_id', $userId)
                        ->orderBy('created_at', 'asc') // first one created
                        ->first();
    
        // If you want the bonus log related to this achiever
        $bonuses = $achiever
                    ? \App\Models\UserFastTrackBonus::where('user_id', $userId)
                        ->orderBy('bonus_date', 'asc')
                        ->get()
                    : collect(); // empty collection if no achiever
    
        return view('bonus.fasttrack', compact('achiever', 'bonuses'));
    }

    
    public function globalMatchingBonusReport()
    {
        $userId = session('user.id');
    
        $bonuses = UleafGlobalMatchingBonus::where('user_id', $userId)
                    ->orderBy('bonus_date', 'desc')
                    ->get();
    
        //return view('bonus.global-matching', compact('bonuses'));
    }



}

?>