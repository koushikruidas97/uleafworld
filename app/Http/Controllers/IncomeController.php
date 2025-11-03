<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BinaryArchiver;
use App\Models\AwarenessReward;
use App\Models\GlobalTeamBonus;
use App\Models\FastTrackBonus;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IncomeController extends Controller
{
    //  public function index(Request $request)
    // {
    //     $query = User::query();
    
    //     // Ignore super admin (id = 1)
    //     $query->where('id', '!=', 1);
    
    //     // Optional: add your filters (search, date, etc.)
    //     if ($request->search_by && $request->mem_name_id) {
    //         $query->where($request->search_by, 'like', '%' . $request->mem_name_id . '%');
    //     }
    
    //     if ($request->start_date && $request->end_date) {
    //         $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
    //     }
    
    //     // Use pagination
    //     $users = $query->paginate(10);
    
    //     return view('admin.income.income', compact('users'));
    // }

   public function index(Request $request)
{
    $query = User::query()->where('id', '!=', 1);

    // 🔍 Filters
    if ($request->search_by && $request->mem_name_id) {
        $query->where($request->search_by, 'like', '%' . $request->mem_name_id . '%');
    }

    if ($request->start_date && $request->end_date) {
        $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
    }

    // 🧮 Paginate users
    $users = $query->paginate(10);

    // 💰 Per-user bonus totals
    foreach ($users as $user) {
        $user->creative_matching_total = DB::table('binary_archivers')
            ->where('sponsor_id', $user->id)
            ->sum('amount');

        $user->awareness_total = DB::table('awareness_reward_histories')
            ->where('user_id', $user->id)
            ->sum('amount');

        $user->personal_team_total = DB::table('personal_team_bonuses')
            ->where('user_id', $user->id)
            ->sum('amount');

        $user->global_team_total = DB::table('global_team_bonuses')
            ->where('user_id', $user->id)
            ->sum('amount');

        $user->fast_track_total = DB::table('fast_track_bonuses')
            ->where('user_id', $user->id)
            ->sum('amount');

        // 🧮 Combine all into total income
        $user->total_income =
            $user->creative_matching_total +
            // $user->awareness_total +
            $user->personal_team_total +
            $user->global_team_total +
            $user->fast_track_total;
    }

    // 🔝 Overall Totals (for all users)
    $totalCreative = DB::table('binary_archivers')->sum('amount');
    $totalAwareness = DB::table('awareness_reward_histories')->sum('amount');
    $totalPersonal = DB::table('personal_team_bonuses')->sum('amount');
    $totalGlobal = DB::table('global_team_bonuses')->sum('amount');
    $totalFastTrack = DB::table('fast_track_bonuses')->sum('amount');

    return view('admin.income.income', compact(
        'users',
        'totalCreative',
        'totalAwareness',
        'totalPersonal',
        'totalGlobal',
        'totalFastTrack'
    ));
}



    // Creative Matching Bonus
    public function creativeMatching($id)
    {
        $user = User::findOrFail($id);
         $bonuses = BinaryArchiver::where('sponsor_id', $user->id)
                             ->orderBy('updated_at', 'desc')
                             ->paginate(10);
        return view('admin.income.creative-matching', compact('user', 'bonuses'));
    }

    // Awareness Reward Bonus
   public function awarenessReward($id)
    {
        $user = User::findOrFail($id);
    
        // Latest active or completed reward record
        $reward = \App\Models\AwarenessReward::where('user_id', $user->id)
                    ->latest()
                    ->first();
    
        // Daily history
        $histories = \App\Models\AwarenessRewardHistory::where('user_id', $user->id)
                    ->orderBy('bonus_date', 'desc')
                    ->paginate(10);
    
        return view('admin.income.awareness-reward', compact('user', 'reward', 'histories'));
    }


    // Personal Team Bonus
    public function personalTeam($id)
    {
        $user = User::findOrFail($id);

        $bonuses = DB::table('personal_team_bonuses')
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.income.personal-team', compact('user', 'bonuses'));
    }

    // Global Team Tree
    public function globalTeamTree($id)
    {
        $user = User::findOrFail($id);

        $bonuses = DB::table('global_team_trees')
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.income.global-team-tree', compact('user', 'bonuses'));
    }

    // Global Team Level Bonuses
    public function globalTeamLevel($id)
    {
        $user = User::findOrFail($id);

        // $bonuses = DB::table('global_team_levels')
        //     ->where('user_id', $id)
        //     ->orderBy('created_at', 'desc')
        //     ->paginate(10);
            
            $bonuses = GlobalTeamBonus::with(['user','topupUser'])
                ->where('user_id', $id)
                ->paginate(10);

        return view('admin.income.global-team-level', compact('user', 'bonuses'));
    }
   public function fastTrack(Request $request, $id)
    {
        $user = User::findOrFail($id);
    
        // selected date (optional)
        $selectedDate = $request->date;
    
        $query = DB::table('fast_track_bonuses as fb')
            ->leftJoin('fast_track_achievers as fa', 'fb.user_id', '=', 'fa.user_id')
            ->leftJoin('topups as t', 'fb.from_topup_id', '=', 't.id')
            ->leftJoin('users as u', 't.user_id', '=', 'u.id') // ðŸ‘ˆ from_user
            ->where('fb.user_id', $user->id)
            ->select(
                'fb.id',
                'fb.amount',
                'fb.bonus_date',
                'u.name as from_user_name',
                'u.user_id as from_user_code',
                't.id as from_topup_id'
            )
            ->orderBy('fb.bonus_date', 'desc');
    
        // apply filter if date selected
        if ($selectedDate) {
            $query->whereDate('fb.bonus_date', \Carbon\Carbon::parse($selectedDate)->toDateString());
        }
    
        $bonuses = $query->get();
    
        $totalAmount = $bonuses->sum('amount');
    
        return view('admin.income.fast-track', compact('user', 'bonuses', 'totalAmount', 'selectedDate'));
    }
    
    
   public function agentFastTrack(Request $request)
    {
        // ✅ Get logged-in user from session
        $user = session('user');
        if (!$user) {
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }
    
        // Selected date (optional)
        $selectedDate = $request->date;
    
        // ✅ Query Fast Track Bonus data
        $query = DB::table('fast_track_bonuses as fb')
            ->where('fb.user_id', $user->id)
            ->select(
                DB::raw('DATE(fb.bonus_date) as bonus_date'),
                DB::raw('SUM(fb.amount) as total_amount')
            )
            ->groupBy(DB::raw('DATE(fb.bonus_date)'))
            ->orderBy('bonus_date', 'desc');
    
        // ✅ Apply date filter if selected
        if ($selectedDate) {
            $query->whereDate('fb.bonus_date', \Carbon\Carbon::parse($selectedDate)->toDateString());
        }
    
        $bonuses = $query->get();
    
        // ✅ Grand total of all listed bonuses
        $totalAmount = $bonuses->sum('total_amount');
    
        return view('income.fast-track', compact('user', 'bonuses', 'totalAmount', 'selectedDate'));
    }





}
