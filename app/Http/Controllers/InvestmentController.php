<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Investment;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Support\Facades\Auth;
use App\Models\Commission;
use App\Mail\InvestmentReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\InvestmentStatusMail;
class InvestmentController extends Controller
{
    public function index()
    {
        $investments = Investment::with('plan', 'investor')
            ->orderBy('id', 'desc')
            ->get();
        return view('investments.index', compact('investments'));
    }

    public function create()
    {
        $investors = User::where('role', 'agent')->get();
        $plans = Plan::all();
        return view('investments.create', compact('investors', 'plans'));
    }

    public function store(Request $request)
    {
        $user = session('user'); // Get logged-in user from session
    
        // If admin, get investor_id from request
        // If agent/investor, use their session user id
        $investorId = ($user->role === 'admin') 
                        ? $request->investor_id 
                        : $user->id;
    
        $request->merge(['investor_id' => $investorId]); // Add to request
    
        $request->validate([
            'investor_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'amount' => 'required|numeric|min:1',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
    
        $plan = Plan::findOrFail($request->plan_id);
        $investor = User::findOrFail($investorId);
    
        $path = $request->file('payment_screenshot')->store('screenshots', 'public');
    
        $investment = Investment::create([
            'investor_id' => $investorId,
            'plan_id' => $request->plan_id,
            'amount' => $request->amount,
            'payment_screenshot' => $path,
        ]);
    
        Mail::to($investor->email)->send(new InvestmentReceipt($investment, $investor, $plan));
    
        if ($user->role === 'admin') {
            return redirect()->route('investments.index')
                ->with('success', 'Investment submitted and receipt sent to investor email.');
        } else {
            return redirect()->route('investor.investorinvestments')
                ->with('success', 'Your investment has been submitted successfully!');
        }
    }



    public function viewCommissions($id)
    {
        $investment = Investment::with('investor')->findOrFail($id);
        $commissions = Commission::where('investment_id', $id)->with('agent')->get();

        return view('commissions.commissions', compact('investment', 'commissions'));
    }
    // view investment investor wise
    public function viewInvestment($investorid)
    {
        $investments = Investment::with('investor')
            ->where('investor_id', $investorid)
            ->get();

        return view('investments.investmentbyinvestor', compact('investments'));
    }

    public function close($id)
    {
        $investment = Investment::findOrFail($id);
        $investment->closed_at = now();
        $investment->save();

        return back()->with('success', 'Investment account closed.');
    }

    public function viewInvestmentbyagent($investorid)
    {
        $investments = Investment::with('investor')
            ->where('investor_id', $investorid)
            ->get();

        return view('investments.investmentbyinvestor', compact('investments'));
    }
    public function viewagentCommissions($id)
    {
        $user = session('user');
        $investment = Investment::with('investor')->findOrFail($id);

        $commissions = Commission::where('investment_id', $id)
            ->where('agent_id', $user->id)
            ->with('agent')
            ->get();

        return view('commissions.commissions', compact('investment', 'commissions'));
    }

    public function viewInvestmentbyinvestor()
    {
         $user = session('user');
          $investments = Investment::with('investor')
            ->where('investor_id', $user->id)
            ->get();

        return view('investments.investmentbyinvestor', compact('investments'));
    }
    
    public function downloadReceipt($id)
    {
        $investment = Investment::with(['investor', 'plan'])->findOrFail($id);
    
        $pdf = Pdf::loadView('pdf.investment-receipt', compact('investment'));
    
        return $pdf->download('Investment_Receipt_'.$investment->id.'.pdf');
    }
    public function approve($id)
    {
        $investment = Investment::findOrFail($id);
        $investment->status = 'approved';
        $investment->save();
    
        Mail::to($investment->investor->email)->send(new InvestmentStatusMail($investment));
    
        return back()->with('success', 'Investment approved and email sent.');
    }
    
    public function reject($id)
    {
        $investment = Investment::findOrFail($id);
        $investment->status = 'rejected';
        $investment->save();
    
        Mail::to($investment->investor->email)->send(new InvestmentStatusMail($investment));
    
        return back()->with('success', 'Investment rejected and email sent.');
    }
}
