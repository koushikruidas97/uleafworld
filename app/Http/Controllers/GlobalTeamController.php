<?php
namespace App\Http\Controllers;

use App\Models\GlobalTeamId;
use App\Models\GlobalTeamBonus;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GlobalTeamController extends Controller
{
    public function showTree()
    {
        $userId = session('user.id');
        $role   = session('user.role');
    
        if ($role === 'admin') {
            // Admin -> Show full tree
            $roots = GlobalTeamId::whereNull('parent_id')
                ->with(['children', 'owner'])
                ->get();
        } else {
            // Normal user -> Show only their own tree
            $roots = GlobalTeamId::where('owner_user_id', $userId)
                ->with(['children', 'owner'])
                ->get();
        }
    
        return view('global.team_tree', compact('roots'));
    }

    public function showBonus(Request $request)
    {
        $userId = session('user.id');
        $role   = session('user.role');
    
        // Get date filters
        $from = $request->input('from');
        $to   = $request->input('to');
    
        // Base query
        $query = GlobalTeamBonus::with(['user', 'topupUser']);
    
        if ($role !== 'admin') {
            // Only their own bonuses
            $query->where('user_id', $userId);
        }
    
        // Apply date filters if provided
        if ($from && $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay()
            ]);
        }
    
        $bonuses = $query->latest()->get();
    
        // For agents only, calculate total bonus
        $totalBonus = 0;
        if ($role !== 'admin') {
            $totalBonus = $bonuses->sum('amount');
        }
    
        return view('global.team_bonus', compact('bonuses', 'from', 'to', 'totalBonus', 'role'));
    }
}
