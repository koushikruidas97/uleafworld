<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Investor;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Support\Facades\Hash;
use App\Mail\WelcomeInvestorMail;
use Illuminate\Support\Facades\Mail;


class InvestorController extends Controller
{
    // List investors visible to current user (admin sees all, agent sees own investors)
    public function index()
    {
        $investors = Agent::with('user', 'parent.user')->get(); // Ensure you're loading parent->user
        return view('investors.index', compact('investors'));
    }


    // public function agentinvestor()
    // {
    //     $user = session('user');
    //     $agent = Agent::where('user_id', $user->id)->first();
    //     $investors = Investor::with('user')->where('agent_id', $agent->id)->get();
    //     return view('investors.index', compact('investors'));
    // }
    public function agentinvestor()
    {
        $user = session('user');
        $agent = Agent::where('user_id', $user->id)->first();
    
        // Get all downline agents recursively
        $downlineAgents = $agent->downlineAgents();
        $agentIds = $downlineAgents->pluck('id')->toArray();
        $agentIds[] = $agent->id; // include current agent
    
        // Get investors of current + downline agents
        $investors = Investor::with('user')->whereIn('agent_id', $agentIds)->get();
    
        return view('investors.index', compact('investors'));
    }

    // Show create investor form
    public function create()
    {
        $user = session('user');

        if ($user->role == 'admin') {
            $agents = Agent::with('user')->get();
        } elseif ($user->role == 'agent') {
            $agent = Agent::where('user_id', $user->id)->first();
            $agents = collect([$agent]);
        } else {
            return redirect('/dashboard');
        }

        return view('investors.create', compact('agents'));
    }

    // Store investor + user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'agent_id' => 'required|exists:agents,id',
        ]);
    
        $plainPassword = $request->password;
    
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => 'investor',
        ]);
    
        Investor::create([
            'user_id' => $user->id,
            'agent_id' => $request->agent_id,
        ]);
    
        // Send email
        Mail::to($user->email)->send(new WelcomeInvestorMail($user, $plainPassword));
    
        return redirect()->route('investors.index')->with('success', 'Investor created successfully and email sent.');
    }

}
