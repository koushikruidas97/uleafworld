<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeAgentMail;
class AgentController extends Controller
{
    // List all agents with parent info
    public function index()
    {
        $agents = User::with('user', 'parent.user')
            ->orderBy('id', 'desc')
            ->get();
        return view('admin.agents.index', compact('agents'));
    }

    // Show form to create new agent
    public function create()
    {
        // Get all agents for parent selection
        $agents = Agent::with('user')->get();
        return view('admin.agents.create', compact('agents'));
    }

    // Store new agent and user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'parent_id' => 'nullable|exists:agents,id',
        ]);
    
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'agent',
        ]);
    
        Agent::create([
            'user_id' => $user->id,
            'parent_id' => $request->parent_id,
        ]);
    
        // Send welcome email
        Mail::to($user->email)->send(new WelcomeAgentMail($user, $request->password));
    
        return redirect()->route('agents.index')->with('success', 'Agent created successfully');
    }

    public function downagent()
    {
        $user = session('user');
        $user_id = $user->id;

        // Get current agent
        $currentAgent = Agent::where('user_id', $user_id)->first();

        if (!$currentAgent) {
            return redirect()->back()->with('error', 'Agent not found.');
        }

        // Get all downline agents
        $downlineAgents = $this->getDownlineAgents($currentAgent->id);

        return view('admin.agents.index', [
            'agents' => $downlineAgents
        ]);
    }
    protected function getDownlineAgents($agentId, &$downlines = [])
    {
        $children = Agent::where('parent_id', $agentId)->get();

        foreach ($children as $child) {
            $downlines[] = $child;
            $this->getDownlineAgents($child->id, $downlines);
        }

        return $downlines;
    }
}
