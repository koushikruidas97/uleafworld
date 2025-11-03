<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeAgentMail;
use App\Models\Topup;
class AccountsController extends Controller
{
    public function memberFormShow()
    {
        $user = session('user');
        $userData = User::where('id', $user->id)->first();
        return view('agent.create', compact('userData'));
    }


   
   private function findPlacement($nodeId, $side)
    {
        // Check if side available directly
        $exists = User::where('parent_id', $nodeId)->where('side', $side)->first();
    
        if (!$exists) {
            // Free slot found
            return $nodeId;
        }
        return $this->findPlacement($exists->id, $side);
    }
    
    public function create(Request $request)
    {
        $authUser = session('user'); // Currently logged-in user
    
        $request->validate([
            'intro'        => 'required|string',
            'name'         => 'required|string',
            'mobile'       => 'required|digits:10',
            'email'        => 'required|email',
            'pan_no'       => 'nullable|string',
            'country'      => 'nullable|string',
            'state_select' => 'nullable|string',
            'side'         => 'required|string|in:Left,Right', // must select
        ]);
    
        $sponsor = User::where('user_id', $request->intro)->first();
        if (!$sponsor) {
            return back()->withErrors(['intro' => 'Invalid referral/intro ID'])->withInput();
        }
    
        $sponsor_id = $sponsor->id;
        $finalSide  = $request->side;
    
        // 🔥 Recursive placement finder
        $parent_id = $this->findPlacement($sponsor->id, $finalSide);
    
        $password = rand(100000, 999999);
    
        $newUser = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'mobile'     => $request->mobile,
            'password'   => Hash::make($password),
            'role'       => 'agent',
            'parent_id'  => $parent_id,   // actual placement
            'sponsor_id' => $sponsor_id,  // always introducer
            'side'       => $finalSide,
            'created_by' => $authUser->id,
            'pan_no'     => $request->pan_no,
            'country'    => $request->country,
            'state'      => $request->state_select,
        ]);
    
       Mail::to($newUser->email)->send(new WelcomeAgentMail($newUser, $password));
    
        return redirect()->route('agent.memberFormShow')->with('success', 'Member created and credentials sent via email.');
    }



   public function AdminviewMember(Request $request)
    {
        // Start query for all users
        $query = User::with('parent'); // eager load parent user relationship
    
        // Search by user ID or name
        if ($request->filled('mem_name_id') && $request->filled('search_by')) {
            if ($request->search_by == 'mem_code') {
                $query->where('user_id', 'like', '%' . $request->mem_name_id . '%');
            } elseif ($request->search_by == 'mem_name') {
                $query->where('name', 'like', '%' . $request->mem_name_id . '%');
            }
        }
    
        // Date filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
    
        $members = $query->orderBy('id', 'desc')->paginate(10);
    
        return view('admin.agents.index', compact('members'));
    }
    
    private function buildUserTree($parentId = null)
    {
        $users = \App\Models\User::where('parent_id', $parentId)
                    ->where('role', '!=', 'admin') // Skip admins
                    ->get();
    
        $tree = [];
        foreach ($users as $user) {
            $tree[] = [
                'id' => $user->id,
                'user_id' => $user->user_id,
                'name' => $user->name,
                'email' => $user->email,
                'mobile' => $user->mobile,
                'role' => $user->role,
               
                'fund_wallet' => $user->fund_wallet,
                'working_wallet' => $user->working_wallet,
                'children' => $this->buildUserTree($user->id), // Recursive
            ];
        }
    
        return $tree;
    }


    
    public function userTreeView()
    {
        $tree = $this->buildUserTree(null); // Start from top-level users
        return view('tree.index', compact('tree'));
    }



    public function viewMember(Request $request)
    {
        $user = session('user');
    
        // --- Fetch direct members ---
        $directMembers = User::where('sponsor_id', $user->id)->get();
       
    
        // --- Fetch all downline members recursively ---
        $teamMembers = $this->getAllDownlines($user->id);
    
        // --- Filtered results ---
        $query = User::query();
        $query->whereIn('id', $teamMembers->pluck('id')); // Only downline
    
        if ($request->filled('mem_name_id') && $request->filled('search_by')) {
            if ($request->search_by == 'mem_code') {
                $query->where('user_id', 'like', '%' . $request->mem_name_id . '%');
            } elseif ($request->search_by == 'mem_name') {
                $query->where('name', 'like', '%' . $request->mem_name_id . '%');
            }
        }
    
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
    
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
    
        $members = $query->paginate(10);
    
        return view('agent.member-view', compact('members', 'directMembers', 'teamMembers'));
    }
    
    public function myDirect()
    {
      $user = session('user'); // logged in user
    
        // Fetch direct members (assuming you store sponsor_id in users table)
        $directMembers = \App\Models\User::where('sponsor_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    
        return view('agent.my-direct', compact('directMembers'));
    }
    
    public function myTeam()
    {
        $user = session('user');
    
        // Step 1: Get all direct IDs first
        $allTeamIds = [];
    
        // Use a queue-style loop to collect all indirects recursively
        $queue = [$user->id];
    
        while (!empty($queue)) {
            $currentSponsorIds = \App\Models\User::whereIn('sponsor_id', $queue)
                ->pluck('id')
                ->toArray();
    
            if (empty($currentSponsorIds)) {
                break;
            }
    
            $allTeamIds = array_merge($allTeamIds, $currentSponsorIds);
            $queue = $currentSponsorIds; // Continue to next level
        }
    
        // Step 2: Fetch team members from collected IDs
        $teamMembers = \App\Models\User::whereIn('id', $allTeamIds)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    
        return view('agent.my-team', compact('teamMembers'));
    }



    // --- Helper function to fetch all team recursively ---
    private function getAllDownlines($parentId)
    {
        $downlines = collect();
    
        $children = User::where('parent_id', $parentId)->get();
    
        foreach ($children as $child) {
            $downlines->push($child);
            $downlines = $downlines->merge($this->getAllDownlines($child->id));
        }
    
        return $downlines;
    }
    
     public function directMember(Request $request)
    {
       $user = session('user');

        // Get all downline users recursively
        $downlines = $this->getAllDownlines($user->id);
        $downlineIds = $downlines->pluck('id')->toArray();
    
        // Query to allow search/filter on all downline users
        $query = User::whereIn('id', $downlineIds);
    
        // Optional search by user_id or name
        if ($request->filled('mem_name_id') && $request->filled('search_by')) {
            if ($request->search_by == 'mem_code') {
                $query->where('user_id', 'like', '%' . $request->mem_name_id . '%');
            } elseif ($request->search_by == 'mem_name') {
                $query->where('name', 'like', '%' . $request->mem_name_id . '%');
            }
        }
    
        // Optional date filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
    
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
    
        $members = $query->paginate(10);
    
        // Now passing $members to the view (not $directMembers)
        return view('agent.direct-member-list', compact('members'));
    }


    
    public function myProfile()
    {
        $user = session('user');
        $profileData = User::where('id', $user->id)->first();

        return view('accounts.my-profile', compact('profileData'));
    }
   public function profileUpdate(Request $request)
    {
        $user = session('user'); 
    
       $validation = Validator::make($request->all(), [
            'gurdian' => 'nullable|string|max:100',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'country' => 'nullable|string',
            'state_select' => 'nullable|string',
            'mobile' => 'required|digits:10',
        ]);

    
        if ($validation->fails()) {
            return back()->withErrors($validation)->withInput();
        }
    
        // Find user
        $profile = User::find($user->id);
    
        // Update profile fields
        $profile->gurdian = $request->gurdian;
        $profile->dob = $request->dob;
        $profile->mobile = $request->mobile;
        $profile->gender = $request->gender;
        $profile->country = $request->country;
        $profile->state = $request->state_select; // or $request->state_single;
        $profile->save();
    
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
    public function myBank()
    {
        $user = session('user');
        $bankData = User::find($user->id);
    
        return view('accounts.my-bank', compact('bankData'));
    }
    
    public function bankUpdate(Request $request)
    {
        $user = session('user');
    
        $validation = Validator::make($request->all(), [
            'ifsc'     => 'nullable|string|max:100',
            'bnk_nm'   => 'nullable|string|max:100',
            'branch'   => 'nullable|string|max:100',
            'acc_no'   => 'nullable|string|max:100',
            'acc_nm'   => 'nullable|string|max:100',
            'acc_type' => 'nullable|string|max:100',
            'pan_no'   => 'nullable|string|max:10|min:10',
        ]);
    
        if ($validation->fails()) {
            return back()->withErrors($validation)->withInput();
        }
    
        $bankData = User::find($user->id);
    
        $bankData->ifsc     = $request->ifsc;
        $bankData->bnk_nm   = $request->bnk_nm;
        $bankData->branch   = $request->branch;
        $bankData->acc_no   = $request->acc_no;
        $bankData->acc_nm   = $request->acc_nm;
        $bankData->acc_type = $request->acc_type;
        $bankData->pan_no   = $request->pan_no;
        $bankData->save();
    
        return redirect()->back()->with('success', 'Bank details updated successfully!');
    }
    
    public function passwordUpdate(Request $request)
    {
        $user = session('user');
        $currentUser = User::find($user->id);
    
        // Validate inputs
        $validator = Validator::make($request->all(), [
            'cur_pwd'   => 'required|string',
            'new_pwd'   => 'required|string|min:6',
            'conf_pwd'  => 'required|same:new_pwd',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        // Check current password
        if (!Hash::check($request->cur_pwd, $currentUser->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }
    
        // Update password
        $currentUser->password = Hash::make($request->new_pwd);
        $currentUser->save();
    
        return back()->with('success', 'Password changed successfully.');
    }
    
    public function changePassword(){
        return view('accounts.change-password');
    }


public function levelView(Request $request)
{
    $user = session('user');

    if (!$user) {
        return redirect()->route('login')->with('error', 'Please login first.');
    }

    $allDownlines = $this->getAllDownlines($user->id);

    $filtered = $allDownlines;

    if ($request->filled('mem_name_id') && $request->filled('search_by')) {
        if ($request->search_by == 'mem_code') {
            $filtered = $filtered->filter(function ($member) use ($request) {
                return str_contains($member->user_id, $request->mem_name_id);
            });
        } elseif ($request->search_by == 'mem_name') {
            $filtered = $filtered->filter(function ($member) use ($request) {
                return str_contains(strtolower($member->name), strtolower($request->mem_name_id));
            });
        }
    }

    if ($request->filled('start_date')) {
        $filtered = $filtered->filter(function ($member) use ($request) {
            return $member->created_at >= $request->start_date;
        });
    }

    if ($request->filled('end_date')) {
        $filtered = $filtered->filter(function ($member) use ($request) {
            return $member->created_at <= $request->end_date;
        });
    }

    $members = $filtered->values();

    $directMembers = User::where('parent_id', $user->id)->get();
    $teamMembers = $allDownlines;

    // ✅ Commission and required direct mapping
   $levelStructure = [
        1 => ['rate' => 0.50],
        2 => ['rate' => 0.30],
        3 => ['rate' => 0.30],
        4 => ['rate' => 0.25],
        5 => ['rate' => 0.25],
        6 => ['rate' => 0.20],
        7 => ['rate' => 0.20],
        8 => ['rate' => 0.20],
        9 => ['rate' => 0.15],
        10 => ['rate' => 0.15],
    ];


    $levelStats = [];

   $totalDirects = $directMembers->count();

    foreach ($levelStructure as $level => $info) {
        $levelUsers = $this->getLevelUsers($user->id, $level);
        $total = $levelUsers->count();
    
        $active = $levelUsers->filter(function ($u) {
            return Topup::where('user_id', $u->id)->exists();
        })->count();
    
        $inactive = $total - $active;
    
        $userIds = $levelUsers->pluck('id')->toArray();
        $business = Topup::whereIn('user_id', $userIds)->sum('amount');
    
        // ✅ New unlocking logic
        if ($level <= 5) {
            $requiredDirects = 1;
            $levelOpen = $totalDirects >= 1 ? 'Yes' : 'No';
        } elseif ($level >= 6 && $level <= 10) {
            $requiredDirects = 2;
            $levelOpen = $totalDirects >= 2 ? 'Yes' : 'No';
        } else {
            $requiredDirects = 0;
            $levelOpen = 'Yes'; // For levels beyond 10, assume open
        }
    
        $levelStats[] = [
            'level' => $level,
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'business' => number_format($business, 2),
            'income' => '0.00',
            'open' => $levelOpen,
            'required' => $requiredDirects,
            'rate' => $info['rate'],
        ];
    }



    return view('agent.level-view', compact('members', 'directMembers', 'teamMembers', 'levelStats'));
}

/**
 * Get all users at a specific level below a given user ID.
 */
public function getLevelUsers($userId, $targetLevel, $currentLevel = 1)
{
    $results = collect();

    $directs = User::where('parent_id', $userId)->get();

    if ($currentLevel == $targetLevel) {
        return $directs;
    }

    foreach ($directs as $direct) {
        $results = $results->merge(
            $this->getLevelUsers($direct->id, $targetLevel, $currentLevel + 1)
        );
    }

    return $results;
}

public function viewTree($userId = null)
{
    $user = session('user'); // jeta tumi already use korchho

    if ($user->role === 'admin' && !$userId) {
        // Admin -> root theke tree
        $root = User::whereNull('parent_id')->first(); 
    } else {
        // Member -> nijer tree
        $root = User::findOrFail($userId ?? $user->id);
    }

    return view('tree.binary-tree-view', compact('root'));
}

public function agentCreate(){
    $users = User::get();
    return view('admin.agents.create', compact('users'));
}
public function agentStore(Request $request)
{
    $authUser = session('user'); // Currently logged-in user

    $request->validate([
        'intro'        => 'required|string',
        'name'         => 'required|string',
        'mobile'       => 'required|digits:10',
        'email'        => 'required|email',
        'pan_no'       => 'nullable|string',
        'country'      => 'nullable|string',
        'state_select' => 'nullable|string',
        'side'         => 'required|string|in:Left,Right', // must select
    ]);

    $sponsor = User::where('user_id', $request->intro)->first();
    if (!$sponsor) {
        return back()->withErrors(['intro' => 'Invalid referral/intro ID'])->withInput();
    }

    $sponsor_id = $sponsor->id;
    $finalSide  = $request->side;

    // 🔥 Recursive placement finder
    $parent_id = $this->findPlacement($sponsor->id, $finalSide);

    $password = rand(100000, 999999);

    $newUser = User::create([
        'name'       => $request->name,
        'email'      => $request->email,
        'mobile'     => $request->mobile,
        'password'   => Hash::make($password),
        'role'       => 'agent',
        'parent_id'  => $parent_id,   // actual placement
        'sponsor_id' => $sponsor_id,  // always introducer
        'side'       => $finalSide,
        'created_by' => $authUser->id,
        'pan_no'     => $request->pan_no,
        'country'    => $request->country,
        'state'      => $request->state_select,
    ]);

    Mail::to($newUser->email)->send(new WelcomeAgentMail($newUser, $password));

    return redirect()->route('admin.agents.create')->with('success', 'Member created and credentials sent via email.');
}
// Show edit form
public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('admin.agents.edit', compact('user'));
}

// Update user details
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'mobile' => 'required|string|max:15', // validate mobile
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->mobile = $request->mobile; // update mobile

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return redirect()->route('agents.index')->with('success', 'User updated successfully.');
}


}

