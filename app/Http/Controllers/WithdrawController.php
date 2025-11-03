<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdrawal;
class WithdrawController extends Controller
{
    // Show the form
   public function withdrawFormShow()
    {
        $userId = session('user')->id ?? null;
    
        if (!$userId) {
            return redirect()->back()->withErrors(['user' => 'User not found in session']);
        }
    
        // Fetch fresh user from DB
        $user = \App\Models\User::find($userId);
    
        return view('withdraw.create', compact('user'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'wallet_name' => 'required|in:working',
            'amount' => 'required|numeric|min:1',
            'pay_through' => 'required|in:bank',
            'bank_name' => 'required|string|max:255',
            'acc_name' => 'required|string|max:255',
            'acc_no' => 'required|string|max:50',
            'ifsc' => 'required|string|max:20',
        ]);
    
        $sessionUser = session('user');
    
        if (!$sessionUser) {
            return redirect()->back()->withErrors(['user' => 'User session expired or invalid.']);
        }
    
        // Fetch fresh user from DB
        $user = \App\Models\User::find($sessionUser->id);
        $amount = $request->amount;
    
        if ($request->wallet_name === 'working' && $amount > $user->working_wallet) {
            return redirect()->back()->withErrors(['amount' => 'Insufficient balance in Working Wallet.'])->withInput();
        }
    
        // Deduct and save
        $user->working_wallet -= $amount;
        $user->save();
    
        // Insert withdrawal request
        \DB::table('withdrawals')->insert([
            'agent_id'     => $user->id,
            'wallet_name'  => $request->wallet_name,
            'amount'       => $amount,
            'pay_through'  => $request->pay_through,
            'bank_name'    => $request->bank_name,
            'acc_name'     => $request->acc_name,
            'acc_no'       => $request->acc_no,
            'ifsc'         => $request->ifsc,
            'pan_no'       => $request->pan_no,
            'redeem_with'  => $request->redeem_with,
            'status'       => 'pending',
            'created_at'   => now(),
        ]);
    
        return redirect()->back()->with('success', 'Withdrawal request submitted successfully.');
    }
    public function index(Request $request)
    {
        $query = \DB::table('withdrawals')
                    ->where('agent_id', session('user')->id);
    
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
    
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
    
        $withdrawals = $query->latest()->paginate(10);
    
        return view('withdraw.index', compact('withdrawals'));
    }
    
     public function pending()
    {
        $withdrawals = Withdrawal::with('agent')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.withdraw.pending', compact('withdrawals'));
    }

    // Approve withdrawal
    public function approve($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->status = 'approved';
        $withdrawal->save();

        return redirect()->back()->with('success', 'Withdrawal approved successfully.');
    }

    // All withdrawals list (for admin overview)
    public function all()
    {
        $withdrawals = Withdrawal::with('agent')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.withdraw.all', compact('withdrawals'));
    }


}
