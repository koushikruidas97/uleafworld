<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\FundRequest;
use App\Models\User;
use App\Mail\FundRequestStatusChanged;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class depositController extends Controller
{
    public function showDepositForm()
    {
        $userId = session('user.id');
    
        $fundRequests = FundRequest::where('user_id', $userId)
                        ->latest()
                        ->take(5)
                        ->get();
        return view('deposit.create', compact('fundRequests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'payment_id' => 'nullable'
        ]);
       
         $path = $request->file('payment_screenshot')->store('screenshots', 'public');
        FundRequest::create([
            'user_id' => session('user.id'),
            'amount' => $request->amount,
            'screenshot' => $path, // this will be 'public/payments/filename.jpg'
            'payment_id' =>$request->payment_id,
            'created_by' => session('user.id'),
        ]);
        return redirect()->back()->with('success', 'Your deposit request has been submitted.');
    }
   public function fundWallet()
    {
        $userId = session('user.id');
    
        // Get user
        $user = User::findOrFail($userId);
    
        // Get latest 5 fund requests
        $fundRequests = FundRequest::where('user_id', $userId)
                        ->latest()
                        ->take(5)
                        ->get();
    
        return view('wallet.fund-wallet', compact('fundRequests', 'user'));
    }
    
  public function dipositRequest()
    {
        $fundRequests = FundRequest::with('user')->where('status', 'pending')->latest()->get();
        return view('admin.deposit.request', compact('fundRequests'));
    }

    public function changeDepositStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);
    
        $fundRequest = FundRequest::findOrFail($id);
        $fundRequest->status = $request->status;
        $fundRequest->save();
    
        // Optional: credit wallet if approved
        if ($request->status === 'approved') {
            $user = User::find($fundRequest->user_id);
            $user->fund_wallet += $fundRequest->amount;
            $user->save();
        }
    
        // Send email
        Mail::to($fundRequest->user->email)->send(new FundRequestStatusChanged($fundRequest));
    
        return redirect()->back()->with('success', 'Fund request status updated.');
    }
   public function allDepositList()
    {
        $fundRequests = FundRequest::with('user') 
                            ->where('status', 'approved')
                            ->latest()
                            ->get();
    
        return view('admin.deposit.all-deposit', compact('fundRequests'));
    }
    
    public function showAdminDepositForm()
    {
        $users = User::get();
        return view('admin.deposit.create', compact('users'));
    }
   public function AdminDepositstore(Request $request)
    {
        $request->validate([
            'user_id'            => 'required|exists:users,id',
            'amount'             => 'required|numeric|min:1',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'payment_id'         => 'nullable|string',
           
        ]);
        $status='approved';
        try {
            DB::beginTransaction();
    
          
            $path = $request->file('payment_screenshot')->store('screenshots', 'public');
    
           
            $fundRequest = FundRequest::create([
                'user_id'    => $request->user_id,
                'amount'     => $request->amount,
                'screenshot' => $path,
                'payment_id' => $request->payment_id,
                'created_by' => session('user.id'),
                'status'     => $status, // directly store status
            ]);
    
           
            if ($status === 'approved') {
                $user = User::findOrFail($request->user_id);
                $user->fund_wallet += $request->amount;
                $user->save();
            }
    
            DB::commit();
    
            return redirect()->back()->with('success', 'Deposit request submitted successfully.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Deposit failed: ' . $e->getMessage());
        }
    }

}
