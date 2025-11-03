<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Investment;
use App\Models\Commission;
use App\Models\Topup;
use App\Models\BinaryArchiver;
use App\Models\PersonalTeamBonus;
use App\Models\GlobalTeamBonus;
use App\Models\AwarenessReward;
use App\Models\FastTrackAchiever;
use App\Models\FastTrackBonus;
use App\Models\AwarenessRewardHistory;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     $user = Session::get('user');

    //     if ($user['role'] === 'admin') {
    //         return $this->adminDashboard();
    //     } elseif ($user['role'] === 'agent') {
    //         return $this->agentDashboard($user['id']);
    //     } elseif ($user['role'] === 'investor') {
    //         return $this->investorDashboard($user['id']);
    //     }

    //     return abort(403, 'Unauthorized');
    // }

    // public function adminIndex()
    // {
    //   return $this->adminDashboard();
    // }

    public function agentIndex()
    {
        $user = Session::get('user');
        // Load data for agent
        return $this->agentDashboard($user['id']);
    }
    
    public function investorIndex()
    {
        $user = Session::get('user');
        return $this->investorDashboard($user['id']);
    }





    protected function adminIndex(Request $request)
    {
        // Date filter
        $from = $request->input('from_date') ? Carbon::parse($request->input('from_date'))->startOfDay() : Carbon::today()->startOfDay();
        $to   = $request->input('to_date') ? Carbon::parse($request->input('to_date'))->endOfDay() : Carbon::today()->endOfDay();
    
        // Summary data within selected date range
        $totalUsers = User::whereBetween('created_at', [$from, $to])->count();
    
        $totalTopupAmount = Topup::whereBetween('created_at', [$from, $to])->sum('amount');
        $totalTopupPersons = Topup::whereBetween('created_at', [$from, $to])->distinct('user_id')->count('user_id');
    
       $totalBinaryAmount = BinaryArchiver::where('status', 'Matched')
            ->whereBetween('created_at', [$from, $to])
            ->sum('amount');
        
        $totalBinaryPersons = BinaryArchiver::where('status', 'Matched')
            ->whereBetween('created_at', [$from, $to])
            ->distinct('sponsor_id')
            ->count('sponsor_id');

    
        $totalPersonalIncome = PersonalTeamBonus::whereBetween('created_at', [$from, $to])->sum('amount');
        $totalPersonalPersons = PersonalTeamBonus::whereBetween('created_at', [$from, $to])->distinct('user_id')->count('user_id');
    
        $totalGlobalIncome = GlobalTeamBonus::whereBetween('created_at', [$from, $to])->sum('amount');
        $totalGlobalPersons = GlobalTeamBonus::whereBetween('created_at', [$from, $to])->distinct('user_id')->count('user_id');
    
        $totalAwarenessAmount = AwarenessRewardHistory::whereBetween('created_at', [$from, $to])->sum('amount');
        $totalAwarenessPersons = AwarenessReward::whereBetween('created_at', [$from, $to])->distinct('user_id')->count('user_id');
    
        $totalFastTrackAchievers = FastTrackAchiever::whereBetween('created_at', [$from, $to])->count();
        $totalFastTrackBonusAmount = FastTrackBonus::whereBetween('created_at', [$from, $to])->sum('amount');
    
        return view('dashboard.admin', compact(
            'from',
            'to',
            'totalUsers',
            'totalTopupAmount',
            'totalTopupPersons',
            'totalBinaryAmount',
            'totalBinaryPersons',
            'totalPersonalIncome',
            'totalPersonalPersons',
            'totalGlobalIncome',
            'totalGlobalPersons',
            'totalAwarenessAmount',
            'totalAwarenessPersons',
            'totalFastTrackAchievers',
            'totalFastTrackBonusAmount'
        ));
    }
    
    public function fastTrackAchievers(Request $request)
    {
        // Optional date filter (reuse same logic as adminIndex)
        $from = $request->input('from_date') 
            ? \Carbon\Carbon::parse($request->input('from_date'))->startOfDay() 
            : \Carbon\Carbon::today()->startOfDay();
    
        $to = $request->input('to_date') 
            ? \Carbon\Carbon::parse($request->input('to_date'))->endOfDay() 
            : \Carbon\Carbon::today()->endOfDay();
    
        // Fetch Fast Track Achievers within date range
        $achievers = \App\Models\FastTrackAchiever::with('user')
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    
        return view('dashboard.fast-track-achievers', compact('achievers', 'from', 'to'));
    }



   protected function agentDashboard($agentId)
    {
        $agent = User::findOrFail($agentId);
    
        // Wallet balances
        $fundWallet = $agent->fund_wallet ?? 0;
        $workingWallet = $agent->working_wallet ?? 0;
    
        // Total direct sponsors (direct users created under this agent)
        $totalSponsors = User::where('sponsor_id', $agent->id)->count();
    
        // Total team members (recursive count of all users under this agent)
        $totalTeamMembers = $this->getTeamMemberCount($agent->id);
    
        return view('dashboard.agent', compact(
            'fundWallet',
            'workingWallet',
            'totalSponsors',
            'totalTeamMembers'
        ));
    }
    
    /**
     * Recursive function to count full downline
     */
    protected function getTeamMemberCount($agentId)
    {
        $directs = User::where('sponsor_id', $agentId)->get();
        $count = $directs->count();
    
        foreach ($directs as $member) {
            $count += $this->getTeamMemberCount($member->id);
        }
    
        return $count;
    }


    protected function investorDashboard($investorId)
    {
        $totalInvested = Investment::where('investor_id', $investorId)->sum('amount');
        return view('dashboard.investor', compact('totalInvested'));
    }
}
